<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - Barbershop R4</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: white;
}

.login-box {
    background: rgba(255,255,255,0.05);
    padding: 40px;
    border-radius: 15px;
    width: 320px;
    backdrop-filter: blur(10px);
    text-align: center;
}

.login-box h2 {
    margin-bottom: 20px;
}

.login-box input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 8px;
}

.login-box button {
    width: 100%;
    padding: 12px;
    background: #ff6b35;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.login-box button:hover {
    background: #e85a2a;
}

.login-box a {
    color: #ff6b35;
    text-decoration: none;
}

.login-box p {
    margin-top: 15px;
    font-size: 14px;
}
</style>
</head>
<body>

<div class="login-box">
    <h2>🔐 Login</h2>

    <form action="proses_login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</div>

</body>
</html>
