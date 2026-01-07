<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Mobil - Sewacar Admin</title>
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

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-create {
            padding: 10px 20px;
            background: var(--medium-sea-green);
            color: var(--white);
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
        }

        .btn-create:hover {
            background: #389e39;
        }

        .search-filter {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-filter input,
        .search-filter select {
            padding: 10px;
            border: 1px solid var(--columbia-blue);
            border-radius: 5px;
            font-size: 14px;
        }

        .search-filter button {
            padding: 10px 20px;
            background: var(--carolina-blue);
            color: var(--white);
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .search-filter button:hover {
            background: var(--sapphire);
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
            margin-right: 10px;
        }

        table a:hover {
            text-decoration: underline;
        }

        .pagination {
            display: flex;
            gap: 5px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid var(--columbia-blue);
            border-radius: 5px;
            color: var(--carolina-blue);
            text-decoration: none;
        }

        .pagination a:hover {
            background: var(--columbia-blue);
        }

        .pagination .active {
            background: var(--carolina-blue);
            color: var(--white);
            border-color: var(--carolina-blue);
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

        .btn-danger {
            color: var(--red-salsa);
            text-decoration: none;
        }

        .btn-danger:hover {
            text-decoration: underline;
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
                <a href="/sewacar/public/index.php?route=admin/cars" style="background: var(--carolina-blue); color: var(--white);">Manajemen Mobil</a>
            </nav>
        </div>

        <div class="admin-content">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <div class="section">
                <div class="section-header">
                    <h2 style="margin: 0; border: none; padding: 0;">Manajemen Mobil (Total: <?php echo $data['totalCars']; ?>)</h2>
                    <a href="/sewacar/public/index.php?route=admin/cars/create" class="btn-create">+ Tambah Mobil</a>
                </div>

                <div class="search-filter">
                    <form method="GET" action="/sewacar/public/index.php?route=admin/cars" style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <input type="text" name="brand" placeholder="Filter Brand..." value="<?php echo htmlspecialchars($data['filters']['brand']); ?>">
                        <select name="type">
                            <option value="">Semua Tipe</option>
                            <option value="SUV" <?php echo $data['filters']['type'] === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                            <option value="Sedan" <?php echo $data['filters']['type'] === 'Sedan' ? 'selected' : ''; ?>>Sedan</option>
                            <option value="MPV" <?php echo $data['filters']['type'] === 'MPV' ? 'selected' : ''; ?>>MPV</option>
                            <option value="Hatchback" <?php echo $data['filters']['type'] === 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                        </select>
                        <select name="status">
                            <option value="">Semua Status</option>
                            <option value="available" <?php echo $data['filters']['status'] === 'available' ? 'selected' : ''; ?>>Tersedia</option>
                            <option value="rented" <?php echo $data['filters']['status'] === 'rented' ? 'selected' : ''; ?>>Disewa</option>
                            <option value="maintenance" <?php echo $data['filters']['status'] === 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        </select>
                        <button type="submit">Filter</button>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Tahun</th>
                            <th>Tipe</th>
                            <th>Harga/Hari</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['cars'] as $car): ?>
                            <tr>
                                <td><?php echo $car['id']; ?></td>
                                <td><?php echo htmlspecialchars($car['brand']); ?></td>
                                <td><?php echo htmlspecialchars($car['model']); ?></td>
                                <td><?php echo $car['year']; ?></td>
                                <td><?php echo $car['type']; ?></td>
                                <td>Rp <?php echo number_format($car['price_per_day'], 0, ',', '.'); ?></td>
                                <td><?php echo ucfirst($car['status']); ?></td>
                                <td>
                                    <a href="/sewacar/public/index.php?route=admin/cars/<?php echo $car['id']; ?>">Edit</a>
                                    <a href="/sewacar/public/index.php?route=admin/cars/<?php echo $car['id']; ?>/delete" class="btn-danger" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="pagination">
                    <?php if ($data['currentPage'] > 1): ?>
                        <a href="/sewacar/public/index.php?route=admin/cars&page=1&brand=<?php echo urlencode($data['filters']['brand']); ?>&type=<?php echo urlencode($data['filters']['type']); ?>&status=<?php echo urlencode($data['filters']['status']); ?>">« Awal</a>
                        <a href="/sewacar/public/index.php?route=admin/cars&page=<?php echo $data['currentPage'] - 1; ?>&brand=<?php echo urlencode($data['filters']['brand']); ?>&type=<?php echo urlencode($data['filters']['type']); ?>&status=<?php echo urlencode($data['filters']['status']); ?>">‹ Sebelumnya</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                        <?php if ($i == $data['currentPage']): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="/sewacar/public/index.php?route=admin/cars&page=<?php echo $i; ?>&brand=<?php echo urlencode($data['filters']['brand']); ?>&type=<?php echo urlencode($data['filters']['type']); ?>&status=<?php echo urlencode($data['filters']['status']); ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($data['currentPage'] < $data['totalPages']): ?>
                        <a href="/sewacar/public/index.php?route=admin/cars&page=<?php echo $data['currentPage'] + 1; ?>&brand=<?php echo urlencode($data['filters']['brand']); ?>&type=<?php echo urlencode($data['filters']['type']); ?>&status=<?php echo urlencode($data['filters']['status']); ?>">Selanjutnya ›</a>
                        <a href="/sewacar/public/index.php?route=admin/cars&page=<?php echo $data['totalPages']; ?>&brand=<?php echo urlencode($data['filters']['brand']); ?>&type=<?php echo urlencode($data['filters']['type']); ?>&status=<?php echo urlencode($data['filters']['status']); ?>">Akhir »</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>