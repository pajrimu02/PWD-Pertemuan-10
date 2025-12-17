<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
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

        .register-box {
            background: #ffffff;
            width: 360px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            text-align: center;
        }

        .register-box h2 {
            margin-bottom: 25px;
            color: #185a9d;
        }

        .register-box input,
        .register-box select {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .register-box button {
            width: 100%;
            padding: 12px;
            background: #43cea2;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }

        .register-box button:hover {
            background: #2fb38f;
        }

        .register-box a {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #185a9d;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Register</h2>

    <form method="POST" action="register_proses.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="level" required>
            <option value="">Pilih Level</option>
            <option value="0">Admin</option>
            <option value="1">User</option>
        </select>

        <button type="submit">Daftar</button>
    </form>

    <a href="login.php">Kembali ke Login</a>
</div>

</body>
</html>
