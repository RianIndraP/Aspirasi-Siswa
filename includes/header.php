<?php
require_once __DIR__ . '/../config/database.php';

session_start();
// Redirect jika sudah login
$is_admin = isset($_SESSION['status_login']) && $_SESSION['status_login'] == true;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspirasi Mu</title>
    <link rel="stylesheet" href="/assets/css/style2.css">
</head>

<body>
    <header>
        <h1>Aspirasi Mu</h1>
        <nav>
            <a href="/index.php">Dashboard</a>
            <a href="/views/ip_asp.php">Input Aspirasi</a>
            <a href="/views/asp.php">Aspirasi</a>

            <?php if ($is_admin): ?>
                <a href="/views/admin/kategori.php">Kategori</a>
                <a href="/views/admin/logout.php">Logout</a>
            <?php else: ?>
                <a href="/views/login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>