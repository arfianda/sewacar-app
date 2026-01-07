<?php
// Update password hash untuk user demo
require_once dirname(__DIR__) . '/app/config/Database.php';

try {
    $database = new \App\Config\Database();
    $pdo = $database->getPDO();

    // Update password admin: admin123
    $adminHash = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@sewacar.com'");
    $stmt->execute([$adminHash]);

    // Update password user: usersewacar
    $userHash = password_hash('usersewacar', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'user@sewacar.com'");
    $stmt->execute([$userHash]);

    echo "✅ Password updated successfully!<br><br>";
    echo "<strong>Login Credentials:</strong><br>";
    echo "Admin: admin@sewacar.com / admin123<br>";
    echo "User: user@sewacar.com / usersewacar<br><br>";

    // Verify
    $stmt = $pdo->query("SELECT id, name, email, role FROM users");
    $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    echo "All users:<br>";
    foreach ($users as $user) {
        echo "- " . $user['name'] . " (" . $user['email'] . ") - Role: " . $user['role'] . "<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
