<?php
/**
 * Class Database - pembungkus koneksi MySQLi.
 * Semua query yang menerima input memakai prepared statement.
 */
class Database
{
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $conn;

    public function __construct()
    {
        $this->getConfig();

        // Lempar exception jika koneksi/query gagal (ditangkap oleh try/catch di modul)
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->db_name
        );
        $this->conn->set_charset("utf8mb4");
    }

    private function getConfig()
    {
        $config = require __DIR__ . "/../config.php";
        $this->host     = $config["db"]["host"];
        $this->user     = $config["db"]["username"];
        $this->password = $config["db"]["password"];
        $this->db_name  = $config["db"]["db_name"];
    }

    /* ------------------------------------------------------------------
     * CRUD artikel (Praktikum 10)
     * ---------------------------------------------------------------- */

    public function getArtikel()
    {
        $result = $this->conn->query(
            "SELECT id, judul, isi, created_at FROM artikel ORDER BY id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi, created_at FROM artikel WHERE id = ? LIMIT 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insertArtikel($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ------------------------------------------------------------------
     * Autentikasi (Praktikum 11)
     * ---------------------------------------------------------------- */

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    /**
     * Daftar pengguna untuk halaman admin (pengayaan role).
     * Sengaja tidak mengambil kolom password_hash.
     */
    public function getUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email, role FROM users ORDER BY id ASC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
