<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; margin: 0; }
        header, footer { background: #eee; padding: 10px; }
        nav a { margin-right: 15px; text-decoration: none; }
        .hi { float: right; }
        .container { padding: 20px; }
    </style>
</head>
<body>
<header>
    <b>Dashboard</b>
    <span class="hi">Hi, <?= $_SESSION['user'] ?></span>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="makanan.php">Makanan Khas</a>
        <a href="logout.php">Keluar</a>
    </nav>
</header>

<div class="container">
    <h3>Anda telah berhasil login</h3>
    <p>Selamat datang di halaman dashboard!</p>
</div>

<footer><p>FOOTER</p></footer>
</body>
</html>
