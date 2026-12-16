<?php
// Akses dibatasi role "admin" oleh router (lihat $roleRoutes di index.php).
$db = new Database();
$users = $db->getUsers();
?>
<h2>Kelola Pengguna</h2>
<p>Daftar akun terdaftar. Halaman ini hanya dapat dibuka oleh role <strong>admin</strong>.</p>
<table class="data list">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int) $u["id"] ?></td>
            <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
            <td><span class="badge"><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
