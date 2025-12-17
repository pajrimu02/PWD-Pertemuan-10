<?php
require_once 'Connection.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$level = $_POST['level'];

$db = new Connection();

$stmt = $db->conn->prepare(
    "INSERT INTO users (username, password, level) VALUES (?, ?, ?)"
);
$stmt->bind_param("ssi", $username, $password, $level);

if ($stmt->execute()) {
    header("Location: login.php");
} else {
    echo "Register gagal";
}
