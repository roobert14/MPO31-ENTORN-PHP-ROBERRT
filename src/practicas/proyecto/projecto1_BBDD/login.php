<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $contrasenya = $_POST['contrasenya'] ?? '';

    if ($email === "" || $contrasenya === "") {
        $error = "Tots els camps són obligatoris";
    } else {
        $pdo = db();
        $sql = 'SELECT id, nombre, correo, contrasenya, rol FROM usuarios WHERE correo = :email';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $usuari = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuari && password_verify($contrasenya, $usuari['contrasenya'])) {
            $_SESSION['usuari_id'] = $usuari['id'];
            $_SESSION['usuari_nom'] = $usuari['nombre'];
            $_SESSION['usuari_email'] = $usuari['correo'];
            $_SESSION['usuari_rol'] = $usuari['rol'];
            header('Location: conn.php');
            exit();
        } else {
            $error = "Email o contrasenya incorrectes";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resell - Inici de Sessió</title>
    <link rel="stylesheet" href="estils.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: #0f131d;
            color: #f3f5f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            background-color: #1b2130;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
        }

        .logo {
            display: block;
            text-align: center;
            font-size: 1.8rem;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
            margin-bottom: 8px;
        }

        .logo span {
            color: #7c5cff;
        }

        h1 {
            text-align: center;
            font-size: 1.15rem;
            font-weight: 600;
            color: #9aa3b2;
            margin-bottom: 28px;
            letter-spacing: 0.5px;
        }

        .error-msg {
            background-color: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            background-color: #111520;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 10px;
            color: #f3f5f8;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus {
            border-color: #7c5cff;
            box-shadow: 0 0 0 3px rgba(124, 92, 255, 0.25);
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            background-color: #7c5cff;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 14px rgba(124, 92, 255, 0.35);
        }

        button:hover {
            background-color: #6a48f5;
        }

        button:active {
            transform: scale(0.99);
        }

        .register-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #9aa3b2;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .register-link:hover {
            color: #7c5cff;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <a href="index.php" class="logo">Re<span>sell</span></a>
        <h1>INICI DE SESSIÓ DAW</h1>

        <?php if ($error !== ''): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="exemple@correu.com" required>
            </div>

            <div class="form-group">
                <label for="contrasenya">Contrasenya</label>
                <input type="password" id="contrasenya" name="contrasenya" placeholder="••••••••" required>
            </div>

            <button type="submit">LOGIN</button>
        </form>

        <a href="register.php" class="register-link">NO TINC COMPTE CREAT</a>
    </div>
</body>
</html>