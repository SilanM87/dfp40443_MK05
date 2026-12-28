<?php
/*
 * CourtBook - DFP40443 Practical Work 1
 * File: views/header.php
 * Description: Page header and flash messages.
 */

use CourtBook\Security;

$flashes = takeFlashes();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Security::escape($title ?? 'CourtBook') ?> | CourtBook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">CourtBook</a>
        <div class="d-flex gap-3 align-items-center flex-wrap">
            <a class="nav-link text-white" href="index.php">Gelanggang</a>
            <a class="nav-link text-white" href="cart.php">Troli (<?= $cart->count() ?>)</a>
            <?php if ($currentUser !== null): ?>
                <span class="navbar-text text-white-50"><?= Security::escape($currentUser['name']) ?></span>
                <form method="post" action="logout.php" class="d-inline">
                    <input type="hidden" name="token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <button class="btn btn-outline-light btn-sm">Log keluar</button>
                </form>
            <?php else: ?>
                <a class="nav-link text-white" href="login.php">Log masuk</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container pb-5">
<?php foreach ($flashes as $item): ?>
    <div class="alert alert-<?= Security::escape($item['type']) ?>"><?= Security::escape($item['message']) ?></div>
<?php endforeach; ?>
