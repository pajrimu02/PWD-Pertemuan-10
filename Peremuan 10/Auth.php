<?php
require_once 'Connection.php';

class Auth {
    private $db;

    public function __construct()
    {
        $this->db = new Connection();
    }

    public function login($username, $password)
    {
        $stmt = $this->db->conn->prepare(
            "SELECT * FROM users WHERE username=?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['login'] = true;
                $_SESSION['username'] = $user['username'];
                $_SESSION['level'] = $user['level'];

                if ($user['level'] == 0) {
                    header("Location: halaman_a.php");
                } else {
                    header("Location: halaman_b.php");
                }
                exit;
            }
        }
        return false;
    }
}
