<?php
// Pengguna yang sudah login langsung diarahkan ke dashboard
if (Auth::check()) {
    header("Location: " . BASE_URL . "/dashboard/index");
    exit;
}

$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);
        if ($user && !empty($user["password_hash"])
            && password_verify($password, $user["password_hash"])) {
            // Buat ID session baru agar session lama tidak dapat dipakai ulang (session fixation)
            session_regenerate_id(true);
            // Simpan data seperlunya saja; jangan simpan password / password_hash
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"],
            ];
            header("Location: " . BASE_URL . "/dashboard/index");
            exit;
        } else {
            // Pesan umum: tidak membocorkan apakah email terdaftar atau tidak
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
    <p class="alert error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="post">
    <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit">Login</button>
</form>
<p><a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a></p>
