<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mobil - Sewacar</title>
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
            max-width: 800px;
            margin: 0 auto;
        }

        .detail-card {
            background: var(--white);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .detail-header {
            background: linear-gradient(135deg, var(--carolina-blue), var(--slate-blue));
            color: var(--white);
            padding: 30px 20px;
            text-align: center;
        }

        .detail-header h1 {
            margin: 0 0 10px 0;
            font-size: 32px;
        }

        .detail-header p {
            margin: 5px 0;
            opacity: 0.9;
        }

        .detail-body {
            padding: 30px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-item {
            padding: 15px;
            background: var(--alice-blue-2);
            border-radius: 8px;
        }

        .info-label {
            font-size: 12px;
            color: var(--independence);
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 18px;
            color: var(--eerie-black);
            font-weight: bold;
        }

        .price-section {
            background: var(--honey-dew);
            border-left: 4px solid var(--medium-sea-green);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .price-label {
            color: var(--medium-sea-green);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .price-value {
            font-size: 32px;
            color: var(--medium-sea-green);
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: var(--carolina-blue);
            color: var(--white);
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
            border: none;
            font-weight: 600;
        }

        .btn:hover {
            background: var(--sapphire);
        }

        .btn-back {
            background: var(--alice-blue-2);
            color: var(--carolina-blue);
        }

        .btn-back:hover {
            background: var(--columbia-blue);
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: space-between;
            margin-top: 30px;
        }
    </style>
</head>

<body>
    <div class="user-header">
        <h1>Sewacar - Detail Mobil</h1>
        <div class="user-nav">
            <a href="/sewacar/public/index.php?route=user/dashboard">Dashboard</a>
            <a href="/sewacar/public/index.php?route=user/cars">Jelajahi Mobil</a>
            <a href="/sewacar/public/index.php?route=logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="detail-card">
            <div class="detail-header">
                <h1><?php echo htmlspecialchars($data['car']['brand'] . ' ' . $data['car']['model']); ?></h1>
                <p><?php echo $data['car']['year']; ?> - <?php echo $data['car']['type']; ?></p>
            </div>

            <div class="detail-body">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Tahun</div>
                        <div class="info-value"><?php echo $data['car']['year']; ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Tipe</div>
                        <div class="info-value"><?php echo htmlspecialchars($data['car']['type']); ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Kursi</div>
                        <div class="info-value"><?php echo $data['car']['seats']; ?> Kursi</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Transmisi</div>
                        <div class="info-value"><?php echo htmlspecialchars($data['car']['transmission']); ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Bahan Bakar</div>
                        <div class="info-value"><?php echo htmlspecialchars($data['car']['fuel']); ?></div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div class="info-value" style="color: var(--medium-sea-green);">Tersedia</div>
                    </div>
                </div>

                <div class="price-section">
                    <div class="price-label">Harga Sewa Per Hari</div>
                    <div class="price-value">Rp <?php echo number_format($data['car']['price_per_day'], 0, ',', '.'); ?></div>
                </div>

                <div class="action-buttons">
                    <a href="/sewacar/public/index.php?route=user/cars" class="btn btn-back">« Kembali</a>
                    <button class="btn" onclick="alert('Fitur pemesanan akan segera tersedia')">Pesan Sekarang</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>