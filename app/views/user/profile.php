<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil User - Sewacar</title>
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
            max-width: 600px;
            margin: 0 auto;
        }

        .profile-card {
            background: var(--white);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            background: linear-gradient(135deg, var(--carolina-blue), var(--slate-blue));
            color: var(--white);
            padding: 40px 20px;
            text-align: center;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 40px;
        }

        .profile-header h1 {
            margin: 0;
            font-size: 24px;
        }

        .profile-header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }

        .profile-body {
            padding: 30px;
        }

        .info-section {
            margin-bottom: 30px;
        }

        .info-section h2 {
            margin: 0 0 15px 0;
            color: var(--eerie-black);
            font-size: 16px;
            border-bottom: 2px solid var(--columbia-blue);
            padding-bottom: 10px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid var(--columbia-blue);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--independence);
            font-weight: 600;
        }

        .info-value {
            color: var(--eerie-black);
            font-weight: 500;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            background: var(--alice-blue-2);
            color: var(--carolina-blue);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: var(--carolina-blue);
            color: var(--white);
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
            border: none;
            font-weight: 600;
            margin-right: 10px;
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
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid var(--columbia-blue);
        }
    </style>
</head>

<body>
    <div class="user-header">
        <h1>Sewacar - Profil User</h1>
        <div class="user-nav">
            <a href="/sewacar/public/index.php?route=user/dashboard">Dashboard</a>
            <a href="/sewacar/public/index.php?route=user/cars">Jelajahi Mobil</a>
            <a href="/sewacar/public/index.php?route=logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">👤</div>
                <h1><?php echo htmlspecialchars($data['user']['name']); ?></h1>
                <p><?php echo htmlspecialchars($data['user']['email']); ?></p>
            </div>

            <div class="profile-body">
                <div class="info-section">
                    <h2>Informasi Akun</h2>

                    <div class="info-item">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value"><?php echo htmlspecialchars($data['user']['name']); ?></span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value"><?php echo htmlspecialchars($data['user']['email']); ?></span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Role</span>
                        <span class="badge"><?php echo ucfirst($data['user']['role']); ?></span>
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="/sewacar/public/index.php?route=user/dashboard" class="btn btn-back">« Kembali</a>
                    <a href="/sewacar/public/index.php?route=logout" class="btn btn-back">Logout</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>