<?php

namespace App\Models;

use App\Config\Database;

class Car
{
    private $db;
    private $table = 'cars';

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getPDO();
    }

    public function create($data)
    {
        $query = "INSERT INTO {$this->table} 
                  (brand, model, year, type, price_per_day, seats, transmission, fuel, status, created_at) 
                  VALUES (:brand, :model, :year, :type, :price_per_day, :seats, :transmission, :fuel, :status, NOW())";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':brand' => $data['brand'] ?? null,
            ':model' => $data['model'] ?? null,
            ':year' => $data['year'] ?? null,
            ':type' => $data['type'] ?? null,
            ':price_per_day' => $data['price_per_day'] ?? null,
            ':seats' => $data['seats'] ?? null,
            ':transmission' => $data['transmission'] ?? null,
            ':fuel' => $data['fuel'] ?? null,
            ':status' => $data['status'] ?? 'available'
        ]);
    }

    public function read($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getAll($page = 1, $perPage = 10, $filters = [])
    {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        // Filter berdasarkan brand
        if (!empty($filters['brand'])) {
            $query .= " AND brand LIKE :brand";
            $params[':brand'] = '%' . $filters['brand'] . '%';
        }

        // Filter berdasarkan tipe
        if (!empty($filters['type'])) {
            $query .= " AND type = :type";
            $params[':type'] = $filters['type'];
        }

        // Filter berdasarkan status
        if (!empty($filters['status'])) {
            $query .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }

        // Filter berdasarkan harga
        if (!empty($filters['min_price'])) {
            $query .= " AND price_per_day >= :min_price";
            $params[':min_price'] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $query .= " AND price_per_day <= :max_price";
            $params[':max_price'] = $filters['max_price'];
        }

        // Filter berdasarkan tahun
        if (!empty($filters['year'])) {
            $query .= " AND year = :year";
            $params[':year'] = $filters['year'];
        }

        $query .= " ORDER BY created_at DESC LIMIT :offset, :perPage";

        $stmt = $this->db->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->bindValue(':perPage', $perPage, \PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function countAll($filters = [])
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['brand'])) {
            $query .= " AND brand LIKE :brand";
            $params[':brand'] = '%' . $filters['brand'] . '%';
        }

        if (!empty($filters['type'])) {
            $query .= " AND type = :type";
            $params[':type'] = $filters['type'];
        }

        if (!empty($filters['status'])) {
            $query .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['min_price'])) {
            $query .= " AND price_per_day >= :min_price";
            $params[':min_price'] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $query .= " AND price_per_day <= :max_price";
            $params[':max_price'] = $filters['max_price'];
        }

        if (!empty($filters['year'])) {
            $query .= " AND year = :year";
            $params[':year'] = $filters['year'];
        }

        $stmt = $this->db->prepare($query);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->execute();
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function update($id, $data)
    {
        $allowedFields = ['brand', 'model', 'year', 'type', 'price_per_day', 'seats', 'transmission', 'fuel', 'status'];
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

    public function search($keyword, $page = 1, $perPage = 10)
    {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT * FROM {$this->table} 
                  WHERE brand LIKE :keyword OR model LIKE :keyword OR type LIKE :keyword
                  ORDER BY created_at DESC LIMIT :offset, :perPage";

        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':keyword', '%' . $keyword . '%');
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->bindValue(':perPage', $perPage, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function countSearch($keyword)
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table} 
                  WHERE brand LIKE :keyword OR model LIKE :keyword OR type LIKE :keyword";

        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':keyword', '%' . $keyword . '%');
        $stmt->execute();

        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function getAvailable()
    {
        $query = "SELECT * FROM {$this->table} WHERE status = 'available' ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
