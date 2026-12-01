<?php

class Authentication
{
    private $db;

    public function __construct($database)
    {
        $this->db = $database;
    }

    public function login($username, $password)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE username = ? LIMIT 1"
        );

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            return false;
        }

        // Mendukung password lama dan password yang sudah di-hash
        $validPassword = password_verify($password, $user['password'])
            || hash_equals($user['password'], $password);

        if (!$validPassword) {
            return false;
        }

        // Ubah password lama menjadi hash setelah login berhasil
        if (hash_equals($user['password'], $password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $update = $this->db->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $update->bind_param("si", $hash, $user['id']);
            $update->execute();
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'username' => $user['username'],
            'role' => $user['role']
        ];

        return true;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
    }

    public function getUser()
    {
        return $_SESSION['user'] ?? null;
    }
}