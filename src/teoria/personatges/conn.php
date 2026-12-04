<?php
require_once('config.php');


try {
    $pdo = db();
} catch (PDOException $e) {
    die("Error de connexió a la base de dades: " . $e->getMessage());
}



if (isset($_GET['eliminar'])) {
    $id_eliminar = (int)$_GET['eliminar'];


    try {
        $sql_delete = 'DELETE FROM videojocs WHERE id = :id';$stmt_delete = $pdo->prepare($sql_delete);
        $stmt_delete->execute([':id' =>$id_eliminar]);


        header("Location: conf.php");
        exit();
    } catch (PDOException $e) {
        die("Error al eliminar: " . $e->getMessage());
    }
}



$sql = 'SELECT id, nom, genere FROM videojocs ORDER BY id';$stmt = $pdo->query($sql);
$videojocs =$stmt->fetchAll(PDO::FETCH_ASSOC);

if (!isset($_SESSION['usuari_email'])) {
    header('Location: login.php');
    exit();
}


if (($_SESSION['usuari_rol'] ?? '') === "admin") {
    header('Location: personatges.php');
    exit();
}

echo '<link rel="stylesheet" href="estilos.css">';


echo '<h1>Videojocs de MySQL</h1>';
echo '<p><a href="crear_personaje.php"><button type="button">+ Afegir nou</button></a></p>';


foreach ($videojocs as$joc) {
    $nom = $joc['nom'];
    $genere = $joc['genere'];
    $id = $joc['id'];


    echo '<p>';
    echo $nom . ' (' .$genere . ') ';
    echo '<a href="detalles_personaje.php?id=' . $id . '"><button type="button">Detalles</button></a> ';
    echo '<a href="editar_personaje.php?id=' . $id . '"><button type="button">Editar</button></a> ';
    echo '<a href="conn.php?eliminar=' . $id . '" onclick="return confirm(\'¿Seguro que quieres eliminarlo?\');"><button type="button">Eliminar</button></a>';
    echo '</p>';
}
?>