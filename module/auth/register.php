<?php
// Pengguna yang sudah login tidak perlu registrasi lagi
if (Auth::check()) {
    header("Location: " . BASE_URL . "/dashboard/index");
    exit;
}

$pesan = "";
$sukses = false;
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (mb_strlen($nama, "UTF-8") > 100 || strlen($email) > 100) {
        $pesan = "Nama dan email maksimal 100 karakter.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif (strlen($password) > 72) {
        // bcrypt hanya memakai 72 byte pertama; tolak agar tidak terpotong diam-diam
        $pesan = "Password maksimal 72 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $sukses = true;
                    $nama = "";
                    $email = "";
                } else {
                    $pesan = "Registrasi gagal.";
                }
            }
        } catch (mysqli_sql_exception $e) {
            // 1062 = duplicate entry (dua registrasi email sama di waktu bersamaan)
            if ((int) $e->getCode() === 1062) {
                $pesan = "Email sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $pesan = "Terjadi kesalahan pada proses registrasi.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?>
    <p class="alert <?= $sukses ? "success" : "error" ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="post">
    <div class="field">
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" maxlength="100"
               value="<?= htmlspecialchars($nama, ENT_QUOTES, "UTF-8") ?>" required>
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100"
               value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>" required>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" minlength="8" maxlength="72" required>
        <small>Minimal 8 karakter.</small>
    </div>
    <div class="field">
        <label for="konfirmasi">Konfirmasi Password</label>
        <input type="password" id="konfirmasi" name="konfirmasi" minlength="8" maxlength="72" required>
    </div>
    <button type="submit">Daftar</button>
</form>
<p><a href="<?= BASE_URL ?>/auth/login">Sudah punya akun? Login</a></p>
