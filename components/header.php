<?php
$currentPage = $_GET['page'] ?? 'home';
function activeLink(string $page, string $currentPage): string
{
    return $page === $currentPage ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Správa hier') ?></title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
<header class="topbar">
    <div class="nav-wrap">
        <a class="brand" href="index.php?page=home">GameMVC</a>
        <nav class="nav">
            <a class="<?= activeLink('home', $currentPage) ?>" href="index.php?page=home">Domov</a>
            <a class="<?= activeLink('search', $currentPage) ?>" href="index.php?page=search">Hľadať hru</a>
            <a class="<?= activeLink('generate', $currentPage) ?>" href="index.php?page=generate">Generátor hier</a>
            <a class="<?= activeLink('add', $currentPage) ?>" href="index.php?page=add">Pridať hru</a>
            <a class="<?= activeLink('stats', $currentPage) ?>" href="index.php?page=stats">Štatistiky</a>
        </nav>
    </div>
</header>
<main class="container">
