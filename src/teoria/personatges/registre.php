<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $correu = trim($_POST['correu'] ?? '');
    $contrassenya = $_POST['contrassenya'] ?? '';

    if ($nom === '' || $correu === '' || $contrassenya === '') {
        echo 'Has d\'omplir tots els camps.';
    } else {
        $pdo = db();
        $sql = 'INSERT INTO usuaris (nom, email, contrasenya) VALUES (:nom, :correu, :contrasenya)';
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            'nom' => $nom,
            'correu' => $correu,
            'contrasenya' => password_hash($contrassenya, PASSWORD_DEFAULT)
        ]);
        
        echo 'Usuari registrat correctament';
    }
}
?>

<h1>REGISTRO DAW</h1>
<form method="post">
    Nom: <input type="text" name="nom" required><br>
    Email: <input type="email" name="correu" required><br>
    Contrassenya: <input type="password" name="contrassenya" required minlength="8"><br>
    <button type="submit">REGISTER</button>
</form>

<a href="login.php">JA TINC UN COMPTE CREAT</a>