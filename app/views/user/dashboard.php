<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Sewacar</title>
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

        .welcome {
            background: var(--white);
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .welcome h2 {
            color: var(--eerie-black);
            margin: 0 0 10px 0;
        }

        .welcome p {
            color: var(--independence);
            margin: 5px 0;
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

        .status-rented {
            background: #fde4e4;
            color: var(--red-salsa);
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

        .empty-message {
            text-align: center;
            padding: 40px;
            color: var(--independence);
        }
    </style>
</head>

<body>
    <div class="user-header">
        <h1>Sewacar - User Dashboard</h1>
        <div class="user-nav">
            <span><?php echo $_SESSION['name']; ?></span>
            <a href="/sewacar/public/index.php?route=user/cars">Jelajahi Mobil</a>
            <a href="/sewacar/public/index.php?route=user/profile">Profil</a>
            <a href="/sewacar/public/index.php?route=logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome">
            <h2>Selamat datang, <?php echo htmlspecialchars($data['userInfo']['name']); ?>!</h2>
            <p>Email: <?php echo htmlspecialchars($data['userInfo']['email']); ?></p>
            <p>Jelajahi dan sewa mobil favorit Anda dari katalog kami yang lengkap.</p>
        </div>

        <div class="section">
            <h2>Mobil Tersedia</h2>

            <?php if (empty($data['availableCars'])): ?>
                <div class="empty-message">
                    <p>Tidak ada mobil yang tersedia saat ini.</p>
                </div>
            <?php else: ?>
                <div class="cars-grid">
                    <?php foreach ($data['availableCars'] as $car): ?>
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
            <?php endif; ?>
        </div>
    </div>
</body>

</html>