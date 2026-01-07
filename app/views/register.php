<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sewacar</title>
    <link rel="stylesheet" href="/sewacar/assets/css/style.css">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--carolina-blue), var(--slate-blue));
            padding: 20px;
        }

        .auth-card {
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }

        .auth-card h2 {
            text-align: center;
            color: var(--eerie-black);
            margin-bottom: 30px;
            font-size: 24px;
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

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--columbia-blue);
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--carolina-blue);
            box-shadow: 0 0 0 3px rgba(60, 90, 207, 0.1);
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            background: var(--carolina-blue);
            color: var(--white);
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-register:hover {
            background: var(--sapphire);
        }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            color: var(--independence);
        }

        .auth-footer a {
            color: var(--carolina-blue);
            text-decoration: none;
            font-weight: 600;
        }

        .alert {
            padding: 12px;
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
    <div class="auth-container">
        <div class="auth-card">
            <h2>Register</h2>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/sewacar/public/index.php?route=register">
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn-register">Daftar</button>
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="/sewacar/public/index.php?route=login">Login sekarang</a>
            </div>
        </div>
    </div>
</body>

</html>