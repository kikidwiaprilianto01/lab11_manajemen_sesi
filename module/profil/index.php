<?php $user = Auth::user(); ?>
<h2>Profil Saya</h2>
<table class="data">
    <tr>
        <th>Nama</th>
        <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Role</th>
        <td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
</table>
<p class="note">Data diambil dari session saat login. Jika role diubah di database,
login ulang agar perubahan berlaku.</p>
