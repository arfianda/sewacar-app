<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sewacar</title>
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .stat-card h3 {
            color: var(--independence);
            margin: 0 0 10px 0;
            font-size: 14px;
        }

        .stat-card .value {
            font-size: 32px;
            font-weight: bold;
            color: var(--carolina-blue);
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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: var(--alice-blue-2);
        }

        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid var(--columbia-blue);
        }

        table th {
            color: var(--independence);
            font-weight: 600;
        }

        table a {
            color: var(--carolina-blue);
            text-decoration: none;
        }

        table a:hover {
            text-decoration: underline;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            background: var(--carolina-blue);
            color: var(--white);
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn:hover {
            background: var(--sapphire);
        }

        .btn-danger {
            background: var(--red-salsa);
        }

        .btn-danger:hover {
            background: #e84343;
        }

        .btn-success {
            background: var(--medium-sea-green);
        }

        .btn-success:hover {
            background: #389e39;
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
                <a href="/sewacar/public/index.php?route=admin/users">Manajemen User</a>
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

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Users</h3>
                    <div class="value"><?php echo $data['totalUsers']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Mobil</h3>
                    <div class="value"><?php echo $data['totalCars']; ?></div>
                </div>
            </div>

            <div class="section">
                <h2>User Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['latestUsers'] as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo ucfirst($user['role']); ?></td>
                                <td><a href="/sewacar/public/index.php?route=admin/users/<?php echo $user['id']; ?>">Detail</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="section">
                <h2>Mobil Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Tahun</th>
                            <th>Harga/Hari</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['latestCars'] as $car): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($car['brand']); ?></td>
                                <td><?php echo htmlspecialchars($car['model']); ?></td>
                                <td><?php echo $car['year']; ?></td>
                                <td>Rp <?php echo number_format($car['price_per_day'], 0, ',', '.'); ?></td>
                                <td><?php echo ucfirst($car['status']); ?></td>
                                <td><a href="/sewacar/public/index.php?route=admin/cars/<?php echo $car['id']; ?>">Detail</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>