<?php
namespace Src\Repositories;

use PDO;
use Src\Config\Database;

class UserRepository {
    private PDO $db;

    public function __construct(array $cfg) {
        // Mode Error PDO yang bagus seharusnya sudah diset di Database::conn()
        $this->db = Database::conn($cfg);
    }

    public function paginate($page, $per, $search = null, $sort = 'id', $order = 'desc') {
        $offset = ($page - 1) * $per;

        // Validasi kolom sorting
        $allowedSort = ['id', 'name', 'email', 'role', 'created_at'];
        if (!in_array($sort, $allowedSort)) {
            $sort = 'id';
        }

        $order = strtolower($order) === 'asc' ? 'asc' : 'desc';

        // Query dasar
        $where = "";
        $params = [];

        // Jika ada search
        if ($search) {
            $where = "WHERE name LIKE :s OR email LIKE :s";
            $params[':s'] = "%$search%";
        }

        // Total data
        $totalStmt = $this->db->prepare("SELECT COUNT(*) FROM users $where");
        $totalStmt->execute($params);
        $total = (int) $totalStmt->fetchColumn();

        // Query data
        $sql = "SELECT id, name, email, role, created_at, updated_at
                FROM users
                $where
                ORDER BY $sort $order
                LIMIT :per OFFSET :off";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }

        $stmt->bindValue(':per', (int)$per, PDO::PARAM_INT);
        $stmt->bindValue(':off', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            // Menggunakan FETCH_ASSOC untuk konsistensi di semua query
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC), 
            'meta' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $per,
                'last_page' => max(1, (int)ceil($total / $per))
            ]
        ];
    }

    public function find($id) {
        // Menghapus try-catch sementara untuk melihat error PDO jika ada
        $stmt = $this->db->prepare(
            'SELECT id, name, email, role, created_at, updated_at FROM users WHERE id = :id'
        );
        
        // PENTING: Ganti bindParam dengan bindValue, yang lebih stabil untuk nilai.
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        
        $stmt->execute();
        
        // Tentukan mode fetch sebagai array asosiatif
        return $stmt->fetch(PDO::FETCH_ASSOC); 
    }

    public function create($name, $email, $hash, $role = 'user') {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$name, $email, $hash, $role]);
            $id = (int)$this->db->lastInsertId();
            $this->db->commit();
            return $this->find($id);
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update($id, array $data) {
        $fields = [];
        $values = [];

        foreach ($data as $col => $val) {
            // Pastikan tidak ada kolom sensitif yang diupdate tanpa validasi
            if ($col === 'password_hash') continue; 
            
            $fields[] = "$col = ?";
            $values[] = $val;
        }

        $values[] = $id;

        $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($values);

        return $this->find($id);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }
}