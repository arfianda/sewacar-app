<?php
// Test koneksi database
require_once dirname(__DIR__) . '/app/config/Database.php';

try {
    $database = new \App\Config\Database();
    $pdo = $database->getPDO();
    echo "✅ Koneksi database berhasil!<br>";

    // Test query users
    $stmt = $pdo->query("SELECT id, name, email, role FROM users");
    $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    echo "📊 Data Users di Database:<br>";
    foreach ($users as $user) {
        echo "- ID: {$user['id']}, Name: {$user['name']}, Email: {$user['email']}, Role: {$user['role']}<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
