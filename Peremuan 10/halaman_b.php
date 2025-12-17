<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['level'] != 1) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman User</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .user-box {
            background: #ffffff;
            width: 380px;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            text-align: center;
        }

        .user-box img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 4px solid #43cea2;
        }

        .user-box h2 {
            margin-bottom: 10px;
            color: #185a9d;
        }

        .user-box p {
            margin-bottom: 20px;
            font-size: 15px;
            color: #555;
        }

        .user-box span {
            font-weight: bold;
            color: #185a9d;
        }

        .logout-btn {
            display: inline-block;
            padding: 12px 20px;
            background: #e74c3c;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<div class="user-box">
    <!-- Avatar default -->
    <img src="https://media.istockphoto.com/id/1300845620/id/vektor/ikon-pengguna-datar-terisolasi-pada-latar-belakang-putih-simbol-pengguna-ilustrasi-vektor.jpg?s=612x612&w=0&k=20&c=QN0LOsRwA1dHZz9lsKavYdSqUUnis3__FQLtZTQ--Ro=" alt="User">

    <h2>Selamat Datang 👋</h2>
    <p>Halo, <span><?= $_SESSION['username']; ?></span></p>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
