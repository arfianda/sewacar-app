<?php

namespace App\Models;

use App\Config\Database;

class User
{
    private $db;
    private $table = 'users';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getPDO();
    }

    public function register($name, $email, $password, $role = 'user')
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO {$this->table} (name, email, password, role, created_at) 
                  VALUES (:name, :email, :password, :role, NOW())";
        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':role' => $role
        ]);
    }

    public function login($email, $password)
    {
        $query = "SELECT * FROM {$this->table} WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            return true;
        }

        return false;
    }

    public function logout()
    {
        session_destroy();
        return true;
    }

    public function getById($id)
    {
        $query = "SELECT id, name, email, role, created_at FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getAll($page = 1, $perPage = 10, $search = '', $role = '')
    {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT id, name, email, role, created_at FROM {$this->table} WHERE 1=1";

        if (!empty($search)) {
            $query .= " AND (name LIKE :search OR email LIKE :search)";
        }

        if (!empty($role)) {
            $query .= " AND role = :role";
        }

        $query .= " ORDER BY created_at DESC LIMIT :offset, :perPage";

        $stmt = $this->db->prepare($query);

        if (!empty($search)) {
            $stmt->bindValue(':search', '%' . $search . '%');
        }

        if (!empty($role)) {
            $stmt->bindValue(':role', $role);
        }

        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->bindValue(':perPage', $perPage, \PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function countAll($search = '', $role = '')
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";

        if (!empty($search)) {
            $query .= " AND (name LIKE :search OR email LIKE :search)";
        }

        if (!empty($role)) {
            $query .= " AND role = :role";
        }

        $stmt = $this->db->prepare($query);

        if (!empty($search)) {
            $stmt->bindValue(':search', '%' . $search . '%');
        }

        if (!empty($role)) {
            $stmt->bindValue(':role', $role);
        }

        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function update($id, $data)
    {
        $allowedFields = ['name', 'email', 'role'];
        $setClause = [];
        $params = [':id' => $id];

        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $setClause[] = "$key = :$key";
                $params[":$key"] = $value;
            }
        }

        if (empty($setClause)) {
            return false;
        }

        $query = "UPDATE {$this->table} SET " . implode(', ', $setClause) . " WHERE id = :id";
        $stmt = $this->db->prepare($query);

        return $stmt->execute($params);
    }

    public function delete($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    public function emailExists($email, $excludeId = null)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = :email";

        if ($excludeId) {
            $query .= " AND id != :id";
        }

        $stmt = $this->db->prepare($query);
        $params = [':email' => $email];

        if ($excludeId) {
            $params[':id'] = $excludeId;
        }

        $stmt->execute($params);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['count'] > 0;
    }
}
