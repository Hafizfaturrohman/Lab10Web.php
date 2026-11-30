<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // error SQL menjadi exception
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /* ---------- helper umum (selalu prepared statement) ---------- */

    private function run($sql, $types = "", array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException("Query tidak valid: " . $this->conn->error);
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    private function fetchAll($sql, $types = "", array $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function fetchOne($sql, $types = "", array $params = [])
    {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows[0] ?? null;
    }

    // Untuk SQL statis tanpa input pengguna
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------- users ---------- */

    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email FROM users ORDER BY id");
    }

    public function insertUser($nama, $email)
    {
        $this->run("INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]);
        return true;
    }

    public function deleteUser($id)
    {
        $this->run("DELETE FROM users WHERE id = ?", "i", [$id]);
        return true;
    }

    /* ---------- kategori ---------- */

    public function getKategori()
    {
        return $this->fetchAll("SELECT id, nama FROM kategori ORDER BY nama");
    }

    public function getKategoriById($id)
    {
        return $this->fetchOne("SELECT id, nama FROM kategori WHERE id = ?", "i", [$id]);
    }

    public function insertKategori($nama)
    {
        $this->run("INSERT INTO kategori (nama) VALUES (?)", "s", [$nama]);
        return true;
    }

    public function updateKategori($id, $nama)
    {
        $this->run("UPDATE kategori SET nama = ? WHERE id = ?", "si", [$nama, $id]);
        return true;
    }

    public function deleteKategori($id)
    {
        $this->run("DELETE FROM kategori WHERE id = ?", "i", [$id]);
        return true;
    }

    /* ---------- artikel ---------- */

    public function getArtikel()
    {
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.status, a.tag, k.nama AS kategori
             FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
             ORDER BY a.id DESC"
        );
    }

    public function getArtikelById($id)
    {
        return $this->fetchOne(
            "SELECT id, judul, kategori_id, status, tag, isi FROM artikel WHERE id = ?",
            "i", [$id]
        );
    }

    public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        $this->run(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sisss", [$judul, $kategoriId, $status, $tag, $isi]
        );
        return true;
    }

    public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
    {
        $this->run(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            "sisssi", [$judul, $kategoriId, $status, $tag, $isi, $id]
        );
        return true;
    }

    public function deleteArtikel($id)
    {
        $this->run("DELETE FROM artikel WHERE id = ?", "i", [$id]);
        return true;
    }

    public function close()
    {
        $this->conn->close();
    }
}
