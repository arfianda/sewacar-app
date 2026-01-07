<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail User - Sewacar Admin</title>
    <link rel="stylesheet" href="/sewacar/assets/css/style.css">
    <style>
        body {
            background: var(--alice-blue-2);
        }

        .admin-header {
            background: var(--white);
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            color: var(--eerie-black);
            margin: 0;
        }

        .user-menu {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .user-menu a {
            color: var(--carolina-blue);
            text-decoration: none;
            font-weight: 600;
        }

        .admin-container {
            display: flex;
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .admin-sidebar {
            width: 250px;
            background: var(--white);
            padding: 20px;
            border-radius: 8px;
            height: fit-content;
        }

        .admin-sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .admin-sidebar a {
            display: block;
            padding: 12px;
            background: var(--alice-blue-2);
            color: var(--carolina-blue);
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .admin-sidebar a:hover {
            background: var(--columbia-blue);
        }

        .admin-content {
            flex: 1;
        }

        .section {
            background: var(--white);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .section h2 {
            margin-top: 0;
            color: var(--eerie-black);
            border-bottom: 2px solid var(--columbia-blue);
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--independence);
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--columbia-blue);
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--carolina-blue);
            box-shadow: 0 0 0 3px rgba(60, 90, 207, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-primary {
            background: var(--carolina-blue);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--sapphire);
        }

        .btn-secondary {
            background: var(--alice-blue-2);
            color: var(--carolina-blue);
        }

        .btn-secondary:hover {
            background: var(--columbia-blue);
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: var(--honey-dew);
            color: var(--medium-sea-green);
            border: 1px solid var(--medium-sea-green);
        }

        .alert-error {
            background: #fde4e4;
            color: var(--red-salsa);
            border: 1px solid var(--red-salsa);
        }
    </style>
</head>

<body>
    <div class="admin-header">
        <h1>Sewacar Admin Panel</h1>
        <div class="user-menu">
            <span>Halo, <?php echo $_SESSION['name']; ?></span>
            <a href="/sewacar/public/index.php?route=logout">Logout</a>
        </div>
    </div>

    <div class="admin-container">
        <div class="admin-sidebar">
            <nav>
                <a href="/sewacar/public/index.php?route=admin/dashboard">Dashboard</a>
                <a href="/sewacar/public/index.php?route=admin/users" style="background: var(--carolina-blue); color: var(--white);">Manajemen User</a>
                <a href="/sewacar/public/index.php?route=admin/cars">Manajemen Mobil</a>
            </nav>
        </div>

        <div class="admin-content">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="section">
                <h2>Edit User</h2>

                <form method="POST" action="/sewacar/public/index.php?route=admin/users/<?php echo $data['user']['id']; ?>">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($data['user']['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($data['user']['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="user" <?php echo $data['user']['role'] === 'user' ? 'selected' : ''; ?>>User</option>
                            <option value="admin" <?php echo $data['user']['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="/sewacar/public/index.php?route=admin/users" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>