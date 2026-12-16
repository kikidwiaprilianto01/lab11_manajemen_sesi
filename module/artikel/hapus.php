<?php
// Route ini dilindungi login di index.php ($protectedRoutes).
// Penghapusan hanya diterima lewat POST (bukan tautan GET).
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
    if ($id) {
        $db = new Database();
        $_SESSION["flash"] = $db->deleteArtikel($id)
            ? "Artikel berhasil dihapus."
            : "Artikel gagal dihapus.";
    }
}
header("Location: " . BASE_URL . "/artikel/index");
exit;
