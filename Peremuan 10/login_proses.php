<?php
require_once 'Auth.php';

$username = $_POST['username'];
$password = $_POST['password'];

$auth = new Auth();

if (!$auth->login($username, $password)) {
    echo "Login gagal!";
}
