<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajahi Mobil - Sewacar</title>
    <link rel="stylesheet" href="/sewacar/assets/css/style.css">
    <style>
        body {
            background: var(--alice-blue-2);
        }

        .user-header {
            background: var(--white);
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-header h1 {
            color: var(--eerie-black);
            margin: 0;
        }

        .user-nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .user-nav a {
            color: var(--carolina-blue);
            text-decoration: none;
            font-weight: 600;
        }

        .user-nav a:hover {
            text-decoration: underline;
        }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .search-filter-section {
            background: var(--white);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .search-filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: flex-end;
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
            font-weight: 600;
        }

        .search-filter button:hover {
            background: var(--sapphire);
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

        .cars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .car-card {
            background: var(--alice-blue-2);
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .car-card-body {
            padding: 15px;
        }

        .car-card h3 {
            margin: 0 0 10px 0;
            color: var(--eerie-black);
        }

        .car-info {
            font-size: 14px;
            color: var(--independence);
            margin: 5px 0;
        }

        .car-price {
            font-size: 18px;
            font-weight: bold;
            color: var(--carolina-blue);
            margin: 10px 0;
        }

        .car-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            margin: 10px 0;
        }

        .status-available {
            background: var(--honey-dew);
            color: var(--medium-sea-green);
        }

        .car-card-footer {
            padding: 15px;
            background: var(--white);
            border-top: 1px solid var(--columbia-blue);
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: var(--carolina-blue);
            color: var(--white);
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
            transition: background 0.3s;
            border: none;
        }

        .btn:hover {
            background: var(--sapphire);
        }

        .pagination {
            display: flex;
            gap: 5px;
            justify-content: center;
            margin-top: 30px;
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

        .empty-message {
            text-align: center;
            padding: 40px;
            color: var(--independence);
        }
    </style>
</head>

<body>
    <div class="user-header">
        <h1>Sewacar - Jelajahi Mobil</h1>
        <div class="user-nav">
            <a href="/sewacar/public/index.php?route=user/dashboard">Dashboard</a>
            <a href="/sewacar/public/index.php?route=user/profile">Profil</a>
            <a href="/sewacar/public/index.php?route=logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="search-filter-section">
            <h3 style="margin-top: 0; color: var(--eerie-black);">Cari dan Filter Mobil</h3>
            <div class="search-filter">
                <form method="GET" action="/sewacar/public/index.php?route=user/cars" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; width: 100%;">
                    <div>
                        <label style="display: block; font-size: 12px; color: var(--independence); margin-bottom: 5px;">Pencarian</label>
                        <input type="text" name="search" placeholder="Brand, model, atau tipe..." value="<?php echo htmlspecialchars($data['search']); ?>" style="width: 200px;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; color: var(--independence); margin-bottom: 5px;">Tipe</label>
                        <select name="type" style="width: 150px;">
                            <option value="">Semua Tipe</option>
                            <option value="SUV" <?php echo $data['filters']['type'] === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                            <option value="Sedan" <?php echo $data['filters']['type'] === 'Sedan' ? 'selected' : ''; ?>>Sedan</option>
                            <option value="MPV" <?php echo $data['filters']['type'] === 'MPV' ? 'selected' : ''; ?>>MPV</option>
                            <option value="Hatchback" <?php echo $data['filters']['type'] === 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; color: var(--independence); margin-bottom: 5px;">Min Harga (Rp)</label>
                        <input type="number" name="min_price" placeholder="Min" value="<?php echo $data['filters']['min_price']; ?>" style="width: 120px;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; color: var(--independence); margin-bottom: 5px;">Max Harga (Rp)</label>
                        <input type="number" name="max_price" placeholder="Max" value="<?php echo $data['filters']['max_price']; ?>" style="width: 120px;">
                    </div>

                    <button type="submit" class="btn">Cari</button>
                </form>
            </div>
        </div>

        <div class="section">
            <h2>Hasil (Total: <?php echo $data['totalCars']; ?> mobil)</h2>

            <?php if (empty($data['cars'])): ?>
                <div class="empty-message">
                    <p>Tidak ada mobil yang sesuai dengan kriteria pencarian Anda.</p>
                </div>
            <?php else: ?>
                <div class="cars-grid">
                    <?php foreach ($data['cars'] as $car): ?>
                        <div class="car-card">
                            <div class="car-card-body">
                                <h3><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h3>

                                <div class="car-info">
                                    <strong>Tahun:</strong> <?php echo $car['year']; ?>
                                </div>
                                <div class="car-info">
                                    <strong>Tipe:</strong> <?php echo $car['type']; ?>
                                </div>
                                <div class="car-info">
                                    <strong>Kursi:</strong> <?php echo $car['seats']; ?>
                                </div>
                                <div class="car-info">
                                    <strong>Transmisi:</strong> <?php echo $car['transmission']; ?>
                                </div>
                                <div class="car-info">
                                    <strong>Bahan Bakar:</strong> <?php echo $car['fuel']; ?>
                                </div>

                                <div class="car-price">Rp <?php echo number_format($car['price_per_day'], 0, ',', '.'); ?> /Hari</div>

                                <div class="car-status status-available">Tersedia</div>
                            </div>

                            <div class="car-card-footer">
                                <a href="/sewacar/public/index.php?route=user/cars/<?php echo $car['id']; ?>" class="btn">Detail</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="pagination">
                    <?php if ($data['currentPage'] > 1): ?>
                        <a href="/sewacar/public/index.php?route=user/cars&page=1&search=<?php echo urlencode($data['search']); ?>">« Awal</a>
                        <a href="/sewacar/public/index.php?route=user/cars&page=<?php echo $data['currentPage'] - 1; ?>&search=<?php echo urlencode($data['search']); ?>">‹ Sebelumnya</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                        <?php if ($i == $data['currentPage']): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="/sewacar/public/index.php?route=user/cars&page=<?php echo $i; ?>&search=<?php echo urlencode($data['search']); ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($data['currentPage'] < $data['totalPages']): ?>
                        <a href="/sewacar/public/index.php?route=user/cars&page=<?php echo $data['currentPage'] + 1; ?>&search=<?php echo urlencode($data['search']); ?>">Selanjutnya ›</a>
                        <a href="/sewacar/public/index.php?route=user/cars&page=<?php echo $data['totalPages']; ?>&search=<?php echo urlencode($data['search']); ?>">Akhir »</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>