<?php
require_once('config.php');

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $genere = trim($_POST['genere'] ?? '');

    if ($nom !== '' && $genere !== '') {

        $sql = '
            INSERT INTO videojocs
            (nom, genere)
            VALUES
            (:nom, :genere)
        ';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'nom' => $nom,
            'genere' => $genere
        ]);

        echo '<p>Videojoc creat correctament!</p>';

    } else {
        echo '<p>Cal omplir tots els camps.</p>';
    }
}
?>

<h1>Crear Videojoc</h1>

<form method="post">

    <label for="nom">Nom del videojoc:</label>
    <input type="text" id="nom" name="nom" required>

    <br><br>

    <label for="genere">Gènere:</label>
    <input type="text" id="genere" name="genere" placeholder="Ex: Acció, Sandbox, FPS tàctic..." required>

    <br><br>

    <button type="submit">
        Crear videojoc
    </button>

</form>