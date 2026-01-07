<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mobil - Sewacar Admin</title>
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

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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
                <a href="/sewacar/public/index.php?route=admin/cars" style="background: var(--carolina-blue); color: var(--white);">Manajemen Mobil</a>
            </nav>
        </div>

        <div class="admin-content">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="section">
                <h2>Tambah Mobil Baru</h2>

                <form method="POST" action="/sewacar/public/index.php?route=admin/cars">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="brand">Brand</label>
                            <input type="text" id="brand" name="brand" required>
                        </div>

                        <div class="form-group">
                            <label for="model">Model</label>
                            <input type="text" id="model" name="model" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="year">Tahun</label>
                            <input type="number" id="year" name="year" min="2000" max="2099" required>
                        </div>

                        <div class="form-group">
                            <label for="type">Tipe</label>
                            <select id="type" name="type" required>
                                <option value="">Pilih Tipe</option>
                                <option value="SUV">SUV</option>
                                <option value="Sedan">Sedan</option>
                                <option value="MPV">MPV</option>
                                <option value="Hatchback">Hatchback</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price_per_day">Harga Per Hari (Rp)</label>
                            <input type="number" id="price_per_day" name="price_per_day" step="1000" required>
                        </div>

                        <div class="form-group">
                            <label for="seats">Kursi</label>
                            <input type="number" id="seats" name="seats" min="2" max="8" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="transmission">Transmisi</label>
                            <select id="transmission" name="transmission" required>
                                <option value="">Pilih Transmisi</option>
                                <option value="Manual">Manual</option>
                                <option value="Automatic">Automatic</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="fuel">Bahan Bakar</label>
                            <select id="fuel" name="fuel" required>
                                <option value="">Pilih Bahan Bakar</option>
                                <option value="Bensin">Bensin</option>
                                <option value="Diesel">Diesel</option>
                                <option value="Hybrid">Hybrid</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="available">Tersedia</option>
                            <option value="rented">Disewa</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Tambah Mobil</button>
                        <a href="/sewacar/public/index.php?route=admin/cars" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>