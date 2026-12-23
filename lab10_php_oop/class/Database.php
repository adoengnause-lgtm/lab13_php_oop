
<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['db_name']
        );

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->query("SELECT * FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUserById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function updateUser($id, $nama, $email)
    {
        $stmt = $this->conn->prepare(
            "UPDATE users SET nama = ?, email = ? WHERE id = ?"
        );

        $stmt->bind_param("ssi", $nama, $email, $id);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Method baru Praktikum 11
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


    // Praktikum 12: operasi artikel menggunakan prepared statement.
    public function getAllArticles()
    {
        $result = $this->query("SELECT id, judul, isi, created_at FROM artikel ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Praktikum 13: pencarian dan pagination artikel di sisi server.
    public function getArticlesPaginated($keyword, $page, $perPage)
    {
        $keyword = trim((string) $keyword);
        $page = max(1, (int) $page);
        $perPage = max(1, min(50, (int) $perPage));
        $offset = ($page - 1) * $perPage;
        $like = "%" . $keyword . "%";

        $countStmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?"
        );
        $countStmt->bind_param("s", $like);
        $countStmt->execute();
        $total = (int) $countStmt->get_result()->fetch_assoc()['total'];
        $countStmt->close();

        $dataStmt = $this->conn->prepare(
            "SELECT id, judul, isi, created_at
             FROM artikel
             WHERE judul LIKE ?
             ORDER BY id DESC
             LIMIT ? OFFSET ?"
        );
        $dataStmt->bind_param("sii", $like, $perPage, $offset);
        $dataStmt->execute();
        $items = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $dataStmt->close();

        $totalPages = (int) ceil($total / $perPage);
        return [
            'data' => $items,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages
            ]
        ];
    }

    public function getArticleById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, isi, created_at FROM artikel WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $isi);
        $ok = $stmt->execute();
        return $ok ? (int) $stmt->insert_id : false;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function patchArticle($id, $fields)
    {
        $allowed = [];
        $values = [];
        $types = "";
        foreach (["judul" => "s", "isi" => "s"] as $field => $type) {
            if (array_key_exists($field, $fields)) {
                $allowed[] = "$field = ?";
                $values[] = trim((string) $fields[$field]);
                $types .= $type;
            }
        }
        if (!$allowed) return false;
        $sql = "UPDATE artikel SET " . implode(", ", $allowed) . " WHERE id = ?";
        $values[] = $id;
        $types .= "i";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$values);
        return $stmt->execute();
    }

    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>