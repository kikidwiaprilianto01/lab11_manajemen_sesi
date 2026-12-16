<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab10Web - PHP OOP &amp; Autentikasi</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<div class="container">
    <header class="topbar">
        <div>
            <h1>Lab10Web</h1>
            <p class="subtitle">PHP OOP, Framework Modular dan Autentikasi</p>
        </div>
        <?php if (Auth::check()): ?>
            <p class="who">
                <?= htmlspecialchars(Auth::user()["nama"], ENT_QUOTES, "UTF-8") ?>
                <span class="badge"><?= htmlspecialchars(Auth::user()["role"], ENT_QUOTES, "UTF-8") ?></span>
            </p>
        <?php endif; ?>
    </header>

    <div class="layout">
        <?php include __DIR__ . "/sidebar.php"; ?>

        <main>
            <?php if (!empty($_SESSION["flash"])): ?>
                <p class="alert success"><?= htmlspecialchars($_SESSION["flash"], ENT_QUOTES, "UTF-8") ?></p>
                <?php unset($_SESSION["flash"]); ?>
            <?php endif; ?>
