<?php
require_once 'config.php';

$error = '';
$exit = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contrasenya = $_POST['passwd'] ?? '';

    if ($nom === '' || $apellidos === '' || $email === '' || $contrasenya === '') {
        $error = "Tots els camps són obligatoris";
    } elseif (strlen($contrasenya) < 8) {
        $error = "La contrasenya ha de tenir almenys 8 caràcters";
    } else {
        try {
            $pdo = db();
            $sql = 'INSERT INTO usuarios (nombre, apellidos, correo, contrasenya) VALUES (:nom, :apellidos, :email, :contrasenya)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':apellidos' => $apellidos,
                ':email' => $email,
                ':contrasenya' => password_hash($contrasenya, PASSWORD_DEFAULT)
            ]);
            $exit = "Usuari registrat correctament. Ja pots iniciar sessió.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "Aquest email ja està registrat";
            } else {
                $error = "Error al registrar l'usuari";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resell - Registre</title>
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

        .register-container {
            width: 100%;
            max-width: 440px;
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

        .success-msg {
            background-color: rgba(34, 197, 94, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.4);
            color: #86efac;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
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

        .login-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #9aa3b2;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .login-link:hover {
            color: #7c5cff;
        }

        @media (max-width: 480px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <a href="index.php" class="logo">Re<span>sell</span></a>
        <h1>REGISTRE D'USUARI</h1>

        <?php if ($error !== ''): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($exit !== ''): ?>
            <div class="success-msg"><?php echo htmlspecialchars($exit); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" placeholder="Joan" required>
                </div>

                <div class="form-group">
                    <label for="apellidos">Cognoms</label>
                    <input type="text" id="apellidos" name="apellidos" placeholder="Garcia" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="exemple@correu.com" required>
            </div>

            <div class="form-group">
                <label for="passwd">Contrasenya (mín. 8 caràcters)</label>
                <input type="password" id="passwd" name="passwd" placeholder="••••••••" required minlength="8">
            </div>

            <button type="submit">REGISTER</button>
        </form>

        <a href="login.php" class="login-link">JA TINC UN COMPTE CREAT</a>
    </div>
</body>
</html>