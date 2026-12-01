<?php

session_start();

require_once 'Database.php';
require_once 'Authorization.php';

Authorization::requireRole('user');

$db = Database::connect();

$user = $_SESSION['user'];

$result = $db->query("
    SELECT produk.*, kategori.nama_kategori
    FROM produk
    INNER JOIN kategori
    ON produk.id_kategori = kategori.id_kategori
");

// Gambar Korean Fashion
function gambarProduk($kategori) {

    $kategori = strtolower($kategori);

    if ($kategori == 'kaos') {
        return 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=700&q=85';
    }

    if ($kategori == 'kemeja') {
        return 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=700&q=85';
    }

    if ($kategori == 'celana') {
        return 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=700&q=85';
    }

    if ($kategori == 'jaket') {
        return 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=700&q=85';
    }

    return 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=700&q=85';
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Korean Fashion Store</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #444;
        }

        header {
            background: linear-gradient(135deg, #db2777, #f9a8d4);
            color: white;
            padding: 25px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 4px 15px rgba(219,39,119,0.2);
        }

        header h1 {
            font-size: 30px;
            margin-bottom: 5px;
        }

        header p {
            font-size: 14px;
        }

        .btn-logout {
            background: white;
            color: #db2777;
            padding: 12px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #fce7f3;
            transform: translateY(-3px);
        }

        .container {
            width: 90%;
            max-width: 1250px;
            margin: 35px auto;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 40px;
            border-left: 6px solid #ec4899;
            box-shadow: 0 5px 20px rgba(236,72,153,0.08);
        }

        .welcome h2 {
            color: #db2777;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #777;
            margin-bottom: 6px;
        }

        .banner {
            background: linear-gradient(135deg, #fbcfe8, #fce7f3);
            border-radius: 25px;
            padding: 40px 25px;
            text-align: center;
            margin-bottom: 40px;
        }

        .banner h2 {
            color: #be185d;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .banner p {
            color: #9d174d;
            font-size: 15px;
        }

        .judul {
            text-align: center;
            margin-bottom: 30px;
        }

        .judul h2 {
            color: #db2777;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .judul p {
            color: #888;
        }

        .produk-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .produk-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(236,72,153,0.10);
            transition: 0.3s;
        }

        .produk-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 10px 25px rgba(236,72,153,0.18);
        }

        .produk-card img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            display: block;
            background: #fce7f3;
        }

        .produk-info {
            padding: 20px;
        }

        .kategori {
            display: inline-block;
            background: #fce7f3;
            color: #be185d;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .produk-info h3 {
            color: #444;
            font-size: 19px;
            margin-bottom: 12px;
        }

        .detail {
            color: #888;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .harga {
            color: #db2777;
            font-size: 21px;
            font-weight: bold;
            margin-top: 15px;
        }

        .stok {
            background: #fce7f3;
            color: #be185d;
            padding: 7px 12px;
            display: inline-block;
            border-radius: 10px;
            font-size: 12px;
            margin-top: 12px;
        }

        .kosong {
            background: white;
            padding: 35px;
            border-radius: 15px;
            text-align: center;
            color: #be185d;
            grid-column: 1 / -1;
        }

        footer {
            background: #fce7f3;
            color: #be185d;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
            line-height: 1.8;
        }

        @media(max-width: 600px) {

            header {
                padding: 22px;
            }

            .container {
                width: 94%;
            }

            .produk-card img {
                height: 240px;
            }

            .banner h2 {
                font-size: 25px;
            }

        }

    </style>

</head>

<body>

    <header>

        <div>
            <h1>♡ KOREAN FASHION STORE ♡</h1>
            <p>Simple outfit, pretty every day!</p>
        </div>

        <a href="logout.php" class="btn-logout">
            Logout
        </a>

    </header>

    <div class="container">

        <div class="welcome">

            <h2>
                Hai, <?= htmlspecialchars($user['nama']); ?>! ♡
            </h2>

            <p>
                Username:
                <?= htmlspecialchars($user['username']); ?>
            </p>

            <p>Role: User</p>

            <p>
                Selamat datang! Temukan outfit Korean style
                favoritmu di sini.
            </p>

        </div>

        <div class="banner">

            <h2>♡ Korean Style Collection ♡</h2>

            <p>
                Cute, simple, and stylish outfit for your everyday look.
            </p>

        </div>

        <div class="judul">

            <h2>♡ Our Fashion Collection ♡</h2>

            <p>
                Koleksi pakaian pilihan untuk tampil lebih percaya diri.
            </p>

        </div>

        <div class="produk-container">

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <div class="produk-card">

                        <img
                            src="<?= htmlspecialchars(gambarProduk($row['nama_kategori'])); ?>"
                            alt="<?= htmlspecialchars($row['nama_produk']); ?>"
                            loading="lazy"
                        >

                        <div class="produk-info">

                            <span class="kategori">
                                <?= htmlspecialchars($row['nama_kategori']); ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($row['nama_produk']); ?>
                            </h3>

                            <p class="detail">
                                Ukuran:
                                <?= htmlspecialchars($row['ukuran']); ?>
                            </p>

                            <p class="detail">
                                Warna:
                                <?= htmlspecialchars($row['warna']); ?>
                            </p>

                            <p class="harga">
                                Rp <?= number_format(
                                    $row['harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>
                            </p>

                            <span class="stok">
                                Stok: <?= htmlspecialchars($row['stok']); ?>
                            </span>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="kosong">
                    Belum ada produk yang tersedia.
                </div>

            <?php endif; ?>

        </div>

    </div>

    <footer>

        <p>♡ 2026 Korean Fashion Store ♡</p>

        <p>Sistem Informasi Penjualan Toko Pakaian</p>

    </footer>

</body>

</html>