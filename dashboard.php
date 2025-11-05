<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="header-left">Dashboard</div>
    <div class="header-right">Hi, <?= htmlspecialchars($username) ?></div>
</header>

<div class="main">
    <nav class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="makanan.php">Makanan Khas</a>
        <a href="logout.php">Keluar</a>
    </nav>

    <section class="content">
        <h3>Anda telah berhasil login</h3>
    </section>
</div>

<footer>FOOTER</footer>
</body>
</html>
