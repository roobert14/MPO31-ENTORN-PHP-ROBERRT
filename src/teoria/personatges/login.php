<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $contrasenya = $_POST['contrasenya'] ?? '';

    if ($email === '' || $contrasenya === '') {
        echo 'Tots els camps són obligatoris';
    } else {
        $pdo = db();
        $sql = 'SELECT id, nom, email, contrasenya, rol FROM usuaris WHERE email = :email';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $usuari = $stmt->fetch();

        if ($usuari && password_verify($contrasenya, $usuari['contrasenya'])) {
            $_SESSION['usuari_id'] = $usuari['id'];
            $_SESSION['usuari_nom'] = $usuari['nom'];
            $_SESSION['usuari_email'] = $usuari['email'];
            $_SESSION['usuari_rol'] = $usuari['rol'];
            header('Location: personatges.php');

            echo 'Inici de sessió correcte. Benvingut ' . $usuari['nom'];
        } else {
            echo 'Email o contrasenya incorrectes';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
</head>
<body>
    <h1>INICI DE SESSIÓ DAW</h1>
    <form action="" method="POST">
        Email: <input type="email" name="email" required><br>
        Contrasenya: <input type="password" name="contrasenya" required><br>
        <button type="submit">LOGIN</button>
    </form>
    <a href="register.php">NO TINC COMPTE CREAT</a>
</body>
</html>