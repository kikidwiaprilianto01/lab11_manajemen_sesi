<?php
$db = new Database();
$daftar = $db->getArtikel();
$login = Auth::check();
?>
<h2>Daftar Artikel</h2>
<?php if ($login): ?>
    <p><a class="button" href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a></p>
<?php else: ?>
    <p class="note">Login untuk menambah, mengubah, atau menghapus artikel.</p>
<?php endif; ?>

<?php if (count($daftar) === 0): ?>
    <p>Belum ada artikel.</p>
<?php else: ?>
    <table class="data list">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Isi</th>
                <th>Dibuat</th>
                <?php if ($login): ?><th>Aksi</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($daftar as $i => $a): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($a["judul"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars(mb_strimwidth($a["isi"], 0, 120, "...", "UTF-8"), ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($a["created_at"], ENT_QUOTES, "UTF-8") ?></td>
                <?php if ($login): ?>
                <td class="actions">
                    <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int) $a["id"] ?>">Ubah</a>
                    <form method="post" action="<?= BASE_URL ?>/artikel/hapus"
                          onsubmit="return confirm('Hapus artikel ini?');">
                        <input type="hidden" name="id" value="<?= (int) $a["id"] ?>">
                        <button type="submit" class="link danger">Hapus</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
