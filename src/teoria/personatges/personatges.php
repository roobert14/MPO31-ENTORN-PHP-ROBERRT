<?php
require_once('config.php');


if (!isset($_SESSION['usuari_id'])) {
    header('Location: login.php');
    exit();
}


if (($_SESSION['usuari_rol'] ?? '') === "admin") {
    header('Location: personatges.php');
    exit();
}


$usuari_id = $_SESSION['usuari_id'];


try {
    $pdo = db();
} catch (PDOException $e) {
    die("Error de connexió a la base de dades: " . $e->getMessage());
}


if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];


    try {
        $sql_delete = 'DELETE FROM personatges WHERE id = :id AND usuari_id = :usuari_id';
        $stmt_delete = $pdo->prepare($sql_delete);
        $stmt_delete->execute([
            ':id' => $id_eliminar,
            ':usuari_id' => $usuari_id
        ]);


        header("Location: conf.php");
        exit();
    } catch (PDOException $e) {
        die("Error al eliminar: " . $e->getMessage());
    }
}


$sql = 'SELECT id, nom, descripcio FROM personatges WHERE usuari_id = :usuari_id ORDER BY id';
$stmt = $pdo->prepare($sql);
$stmt->execute([':usuari_id' => $usuari_id]);
$personatges = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Els meus Personatges</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>


    <div class="contenedor">
        <h1>Els meus Personatges</h1>
        <div class="lista-juegos">
            <?php foreach ($personatges as $personatge): 
                $nom = $personatge['nom'];
                $descripcio = $personatge['descripcio'];
                $id = $personatge['id'];
            ?>
                <div class="tarjeta-juego">
                    <div class="info-juego">
                        <span class="nombre"><?php echo $nom; ?></span>
                        <span class="genero"><?php echo $descripcio; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>