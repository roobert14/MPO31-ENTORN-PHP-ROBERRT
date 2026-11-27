<?php
require_once('config.php');


try {
    $pdo = db();
} catch (PDOException $e) {
    die("Error de connexió: " . $e->getMessage());
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nom = ($_POST['nom'] ?? '');
    $genere = ($_POST['genere'] ?? '');


    if ($nom !== '' && $genere !== '') {
        $sql = 'UPDATE videojocs SET nom = :nom, genere = :genere WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':genere' => $genere,
            ':id' => $id
        ]);


        header("Location: conf.php");
        exit();
    } else {
        $error = "Tots els camps són obligatoris.";
    }
}




$id = $_GET['id'];
$sql = 'SELECT * FROM videojocs WHERE id = :id';
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$joc = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$joc) {
    die("No s'ha trobat el registre.");
}
?>


<h1>Editar registre</h1>


<form method="POST" action="editar_personaje.php?id=<?= $id ?>">
    <input type="hidden" name="id" value="<?= $id ?>">
    <p>
        <label>Nom:</label><br>
        <input type="text" name="nom" value="<?= $joc['nom'] ?>" required>
    </p>
    <p>
        <label>Gènere:</label><br>
        <input type="text" name="genere" value="<?= $joc['genere'] ?>" required>
    </p>
    <a href="conn.php"><button type="submit">Actualitzar</button></a>
    <a href="conf.php"><button type="button">Cancel·lar</button></a>
</form>