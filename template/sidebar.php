<?php
// Menandai menu aktif berdasarkan route yang sedang dibuka ($routeKey dari index.php)
$aktif = function ($key) use ($routeKey) {
    return $routeKey === $key ? ' class="active"' : "";
};
?>
<nav class="sidebar">
<?php if (Auth::check()): ?>
    <a href="<?= BASE_URL ?>/dashboard/index"<?= $aktif("dashboard/index") ?>>Dashboard</a>
    <a href="<?= BASE_URL ?>/profil/index"<?= $aktif("profil/index") ?>>Profil</a>
    <a href="<?= BASE_URL ?>/artikel/index"<?= $aktif("artikel/index") ?>>Daftar Artikel</a>
    <a href="<?= BASE_URL ?>/artikel/tambah"<?= $aktif("artikel/tambah") ?>>Tambah Artikel</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <a href="<?= BASE_URL ?>/admin/kelola"<?= $aktif("admin/kelola") ?>>Kelola Pengguna</a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/auth/logout">Logout</a>
<?php else: ?>
    <a href="<?= BASE_URL ?>/artikel/index"<?= $aktif("artikel/index") ?>>Daftar Artikel</a>
    <a href="<?= BASE_URL ?>/auth/login"<?= $aktif("auth/login") ?>>Login</a>
    <a href="<?= BASE_URL ?>/auth/register"<?= $aktif("auth/register") ?>>Registrasi</a>
<?php endif; ?>
</nav>
