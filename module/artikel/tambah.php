<?php
// Route ini dilindungi login di index.php ($protectedRoutes).
$pesan = "";
$judul = "";
$isi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } elseif (mb_strlen($judul, "UTF-8") > 150) {
        $pesan = "Judul maksimal 150 karakter.";
    } else {
        $db = new Database();
        if ($db->insertArtikel($judul, $isi)) {
            $_SESSION["flash"] = "Artikel berhasil ditambahkan.";
            header("Location: " . BASE_URL . "/artikel/index");
            exit;
        }
        $pesan = "Artikel gagal disimpan.";
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan !== ""): ?>
    <p class="alert error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php
$form = new Form(BASE_URL . "/artikel/tambah", "Simpan");
$form->addField("judul", "Judul", "text", $judul, ["required" => true, "maxlength" => 150]);
$form->addField("isi", "Isi", "textarea", $isi, ["required" => true]);
$form->displayForm();
?>
<p><a href="<?= BASE_URL ?>/artikel/index">&larr; Kembali ke daftar</a></p>
