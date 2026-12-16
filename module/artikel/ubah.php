<?php
// Route ini dilindungi login di index.php ($protectedRoutes).
$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$db = new Database();
$artikel = $id ? $db->getArtikelById($id) : null;

if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    echo '<p><a href="' . BASE_URL . '/artikel/index">&larr; Kembali ke daftar</a></p>';
    return;
}

$pesan = "";
$judul = $artikel["judul"];
$isi = $artikel["isi"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } elseif (mb_strlen($judul, "UTF-8") > 150) {
        $pesan = "Judul maksimal 150 karakter.";
    } elseif ($db->updateArtikel($id, $judul, $isi)) {
        $_SESSION["flash"] = "Artikel berhasil diubah.";
        header("Location: " . BASE_URL . "/artikel/index");
        exit;
    } else {
        $pesan = "Artikel gagal diubah.";
    }
}
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan !== ""): ?>
    <p class="alert error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php
$form = new Form(BASE_URL . "/artikel/ubah?id=" . $id, "Simpan Perubahan");
$form->addField("judul", "Judul", "text", $judul, ["required" => true, "maxlength" => 150]);
$form->addField("isi", "Isi", "textarea", $isi, ["required" => true]);
$form->displayForm();
?>
<p><a href="<?= BASE_URL ?>/artikel/index">&larr; Kembali ke daftar</a></p>
