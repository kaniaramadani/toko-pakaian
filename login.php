<?php

session_start();

require_once 'Database.php';
require_once 'Authentication.php';

$db = Database::connect();
$auth = new Authentication($db);

$pesan = "";

// Mengarahkan berdasarkan role
if (isset($_SESSION['user'])) {

    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: index.php");
        exit;
    }

    if ($_SESSION['user']['role'] === 'user') {
        header("Location: user.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($auth->login($username, $password)) {

        if ($_SESSION['user']['role'] === 'admin') {
            header("Location: index.php");
            exit;
        }

        if ($_SESSION['user']['role'] === 'user') {
            header("Location: user.php");
            exit;
        }

        $pesan = "Role akun tidak dikenali!";

    } else {

        $pesan = "Username atau password salah!";

    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Fashion Store</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #fce7f3, #fbcfe8);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: white;
            width: 380px;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(190, 24, 93, 0.15);
        }

        .logo {
            text-align: center;
            font-size: 35px;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            color: #be185d;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #831843;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #f9a8d4;
            border-radius: 10px;
            margin-bottom: 18px;
            outline: none;
        }

        input:focus {
            border-color: #db2777;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #db2777;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #be185d;
        }

        .error {
            background: #ffe4e6;
            color: #be123c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            text-align: center;
        }

        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 25px;
        }

    </style>

</head>

<body>

    <div class="login-container">

        <div class="logo">♡</div>

        <h2>FASHION STORE</h2>

        <p class="subtitle">Silakan login untuk melanjutkan</p>

        <?php if ($pesan != "") : ?>

            <div class="error">
                <?= htmlspecialchars($pesan) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Masukkan username"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">Login</button>

        </form>

        <div class="footer">
            &copy; 2026 Fashion Store
        </div>

    </div>

</body>

</html>