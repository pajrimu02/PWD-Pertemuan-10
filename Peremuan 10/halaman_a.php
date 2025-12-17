<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['level'] != 0) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #ff512f, #dd2476);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .admin-box {
            background: #ffffff;
            width: 420px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            text-align: center;
        }

        .admin-box img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 4px solid #dd2476;
        }

        .admin-box h2 {
            margin-bottom: 10px;
            color: #dd2476;
            letter-spacing: 1px;
        }

        .admin-box p {
            margin-bottom: 25px;
            font-size: 15px;
            color: #555;
        }

        .admin-box span {
            font-weight: bold;
            color: #dd2476;
        }

        .admin-actions {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .admin-actions a {
            flex: 1;
            margin: 0 5px;
            padding: 12px;
            background: #ff512f;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .admin-actions a:hover {
            background: #dd2476;
        }

        .logout-btn {
            display: inline-block;
            padding: 12px 25px;
            background: #333;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: #111;
        }
    </style>
</head>
<body>

<div class="admin-box">
    <!-- Avatar Admin -->
    <img src="https://media.istockphoto.com/id/1300845620/id/vektor/ikon-pengguna-datar-terisolasi-pada-latar-belakang-putih-simbol-pengguna-ilustrasi-vektor.jpg?s=612x612&w=0&k=20&c=QN0LOsRwA1dHZz9lsKavYdSqUUnis3__FQLtZTQ--Ro=" alt="Admin">

    <h2>Dashboard Admin 👑</h2>
    <p>Selamat datang, <span><?= $_SESSION['username']; ?></span></p>

    <div class="admin-actions">
        <a href="#">Kelola User</a>
        <a href="#">Laporan</a>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
