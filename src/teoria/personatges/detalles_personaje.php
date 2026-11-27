<?php
require_once('config.php');


$id = $_GET['id'];


try {
    $pdo = db();
} catch (PDOException $e) {
    die("Error de connexió a la base de dades: " . $e->getMessage());
}



$sql = 'SELECT * FROM videojocs WHERE id = :id';
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);



$joc = $stmt->fetch(PDO::FETCH_ASSOC);



$nom = $joc['nom'];
$genere = $joc['genere'];


echo '<h1>' . $nom . '</h1>';
echo '<p><strong>Gènere:</strong> ' . $genere . '</p>';
?>