<?php
/**
 * class/Database.php
 *
 * Class library untuk koneksi dan operasi database (MySQLi).
 *
 * Catatan keamanan:
 * - Semua nilai input memakai prepared statement (bind_param), bukan digabung ke string SQL,
 *   agar terhindar dari SQL injection.
 * - Nama tabel/kolom tidak bisa di-bind. Karena itu nama tabel dibatasi lewat whitelist
 *   ($allowedTables) dan nama kolom dibatasi oleh pola karakter yang aman.
 * - Konfigurasi koneksi tidak ditulis di sini, tetapi dibaca dari config.php.
 */
class Database
{
    protected $conn;

    /** Tabel yang boleh diakses lewat method generik get/find/insert/update/delete. */
    private $allowedTables = ["users", "kategori", "artikel"];

    public function __construct()
    {
        // require (bukan require_once) agar variabel $config selalu terdefinisi di dalam method ini.
        require __DIR__ . "/../config.php";

        // Samakan perilaku semua versi PHP: error MySQLi dilempar sebagai exception.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $port = isset($config["port"]) ? (int) $config["port"] : 3306;

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $config["db_name"],
                $port
            );
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException(
                "Koneksi database gagal ke " . $config["host"] . ":" . $port . " (" . $config["db_name"] . "). " . $e->getMessage()
            );
        }

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    /**
     * Menjalankan SQL statis. HANYA untuk query tanpa input pengguna.
     * Untuk query dengan input, gunakan get/insert/update/delete (prepared statement).
     */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ------------------------------------------------------------------
     * Method pembantu (private)
     * ------------------------------------------------------------------ */

    private function table($name)
    {
        if (!in_array($name, $this->allowedTables, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        return "`" . $name . "`";
    }

    private function column($name)
    {
        if (!is_string($name) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama kolom tidak valid.");
        }
        return "`" . $name . "`";
    }

    private function bindTypes(array $values)
    {
        $types = "";
        foreach ($values as $v) {
            if (is_int($v)) {
                $types .= "i";
            } elseif (is_float($v)) {
                $types .= "d";
            } else {
                $types .= "s";
            }
        }
        return $types;
    }

    /** Menyiapkan dan menjalankan prepared statement, mengembalikan objek statement. */
    private function run($sql, array $values = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            throw new RuntimeException("Query gagal disiapkan.");
        }

        if (!empty($values)) {
            $values = array_values($values);
            $stmt->bind_param($this->bindTypes($values), ...$values);
        }

        if (!$stmt->execute()) {
            $error = $stmt->error;
            $stmt->close();
            throw new RuntimeException("Query gagal dijalankan: " . $error);
        }
        return $stmt;
    }

    /** Membangun " WHERE kolom = ? AND ..." dan menambahkan nilainya ke $values. */
    private function buildWhere(array $where, array &$values)
    {
        if (empty($where)) {
            return "";
        }
        $parts = [];
        foreach ($where as $col => $val) {
            $parts[] = $this->column($col) . " = ?";
            $values[] = $val;
        }
        return " WHERE " . implode(" AND ", $parts);
    }

    /* ------------------------------------------------------------------
     * Method generik (dipakai oleh module artikel dan kategori)
     * ------------------------------------------------------------------ */

    /** Membaca banyak baris. $where berbentuk ["kolom" => nilai] (digabung dengan AND). */
    public function get($table, array $where = [], $orderBy = null, $direction = "ASC")
    {
        $values = [];
        $sql = "SELECT * FROM " . $this->table($table) . $this->buildWhere($where, $values);

        if ($orderBy !== null) {
            $arah = strtoupper($direction) === "DESC" ? "DESC" : "ASC";
            $sql .= " ORDER BY " . $this->column($orderBy) . " " . $arah;
        }

        $stmt = $this->run($sql, $values);
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** Membaca satu baris berdasarkan id. Mengembalikan null jika tidak ada. */
    public function find($table, $id)
    {
        $rows = $this->get($table, ["id" => (int) $id]);
        return $rows ? $rows[0] : null;
    }

    public function insert($table, array $data)
    {
        if (empty($data)) {
            throw new InvalidArgumentException("Data insert kosong.");
        }

        $kolom = [];
        $tanda = [];
        foreach (array_keys($data) as $col) {
            $kolom[] = $this->column($col);
            $tanda[] = "?";
        }

        $sql = "INSERT INTO " . $this->table($table)
             . " (" . implode(", ", $kolom) . ") VALUES (" . implode(", ", $tanda) . ")";

        $stmt = $this->run($sql, array_values($data));
        $berhasil = $stmt->affected_rows > 0;
        $stmt->close();
        return $berhasil;
    }

    public function update($table, array $data, array $where)
    {
        if (empty($data) || empty($where)) {
            throw new InvalidArgumentException("Data dan kondisi update wajib diisi.");
        }

        $set = [];
        $values = [];
        foreach ($data as $col => $val) {
            $set[] = $this->column($col) . " = ?";
            $values[] = $val;
        }

        $sql = "UPDATE " . $this->table($table) . " SET " . implode(", ", $set)
             . $this->buildWhere($where, $values);

        $stmt = $this->run($sql, $values);
        $stmt->close();
        return true; // execute() berhasil (affected_rows bisa 0 bila data tidak berubah)
    }

    public function delete($table, array $where)
    {
        if (empty($where)) {
            throw new InvalidArgumentException("Kondisi delete wajib diisi.");
        }

        $values = [];
        $sql = "DELETE FROM " . $this->table($table) . $this->buildWhere($where, $values);

        $stmt = $this->run($sql, $values);
        $berhasil = $stmt->affected_rows > 0;
        $stmt->close();
        return $berhasil;
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    /* ------------------------------------------------------------------
     * Method khusus tabel users (Latihan 3 dan bagian 6 modul)
     * ------------------------------------------------------------------ */

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        $berhasil = $stmt->execute();
        $stmt->close();
        return $berhasil;
    }

    public function updateUser($id, $nama, $email)
    {
        $stmt = $this->conn->prepare(
            "UPDATE users SET nama = ?, email = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $nama, $email, $id);
        $berhasil = $stmt->execute();
        $stmt->close();
        return $berhasil;
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $berhasil = $stmt->execute();
        $stmt->close();
        return $berhasil;
    }

    /* ------------------------------------------------------------------
     * Query khusus artikel (JOIN dengan kategori, tanpa input pengguna)
     * ------------------------------------------------------------------ */

    public function getAllArtikel()
    {
        $sql = "SELECT a.id, a.judul, a.status, a.tag, a.isi, a.created_at,
                       k.nama AS kategori
                FROM artikel a
                LEFT JOIN kategori k ON k.id = a.kategori_id
                ORDER BY a.id DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function close()
    {
        $this->conn->close();
    }
}
