<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mobil - Sewacar Admin</title>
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
            max-width: 600px;
        }

        .section {
            background: var(--white);
            padding: 20px;
            border-radius: 8px;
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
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
            <div class="section">
                <h2>Edit Mobil</h2>

                <form method="POST" action="/sewacar/public/index.php?route=admin/cars/<?php echo $data['car']['id']; ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="brand">Brand</label>
                            <input type="text" id="brand" name="brand" value="<?php echo htmlspecialchars($data['car']['brand']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="model">Model</label>
                            <input type="text" id="model" name="model" value="<?php echo htmlspecialchars($data['car']['model']); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="year">Tahun</label>
                            <input type="number" id="year" name="year" value="<?php echo $data['car']['year']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="type">Tipe</label>
                            <select id="type" name="type" required>
                                <option value="SUV" <?php echo $data['car']['type'] === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                                <option value="Sedan" <?php echo $data['car']['type'] === 'Sedan' ? 'selected' : ''; ?>>Sedan</option>
                                <option value="MPV" <?php echo $data['car']['type'] === 'MPV' ? 'selected' : ''; ?>>MPV</option>
                                <option value="Hatchback" <?php echo $data['car']['type'] === 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price_per_day">Harga Per Hari (Rp)</label>
                            <input type="number" id="price_per_day" name="price_per_day" value="<?php echo $data['car']['price_per_day']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="seats">Kursi</label>
                            <input type="number" id="seats" name="seats" value="<?php echo $data['car']['seats']; ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="transmission">Transmisi</label>
                            <select id="transmission" name="transmission" required>
                                <option value="Manual" <?php echo $data['car']['transmission'] === 'Manual' ? 'selected' : ''; ?>>Manual</option>
                                <option value="Automatic" <?php echo $data['car']['transmission'] === 'Automatic' ? 'selected' : ''; ?>>Automatic</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="fuel">Bahan Bakar</label>
                            <select id="fuel" name="fuel" required>
                                <option value="Bensin" <?php echo $data['car']['fuel'] === 'Bensin' ? 'selected' : ''; ?>>Bensin</option>
                                <option value="Diesel" <?php echo $data['car']['fuel'] === 'Diesel' ? 'selected' : ''; ?>>Diesel</option>
                                <option value="Hybrid" <?php echo $data['car']['fuel'] === 'Hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="available" <?php echo $data['car']['status'] === 'available' ? 'selected' : ''; ?>>Tersedia</option>
                            <option value="rented" <?php echo $data['car']['status'] === 'rented' ? 'selected' : ''; ?>>Disewa</option>
                            <option value="maintenance" <?php echo $data['car']['status'] === 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="/sewacar/public/index.php?route=admin/cars" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>