<?php
require_once('config.php');


try {
    $pdo = db();
} catch (PDOException $e) {
    die("Error de connexió a la base de dades: " . $e->getMessage());
}


$stmtCat = $pdo->query('SELECT id, nombre FROM categorias');
$categorias = $stmtCat->fetchAll();


$categoriaId = $_GET['categoria'] ?? '';


if ($categoriaId !== '') {
    $sql = 'SELECT a.*, c.nombre AS nombre_categoria FROM anuncios a LEFT JOIN categorias c ON a.categoria_id = c.id WHERE a.categoria_id = :categoria_id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['categoria_id' => $categoriaId]);
} else {
    $sql = 'SELECT a.*, c.nombre AS nombre_categoria FROM anuncios a LEFT JOIN categorias c ON a.categoria_id = c.id';
    $stmt = $pdo->query($sql);
}


$anuncios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Resell - Catálogo de Anuncios</title>
    <link rel="stylesheet" href="estilos.css?v=3">
</head>
<body>
    <header class="header">
        <div class="header-contenido">
            <a href="index.php" class="logo">Re<span>sell</span></a>
            <nav class="nav">
                <a href="añadir.php" class="btn-anadir">Publicar anuncio</a>
            </nav>
        </div>
    </header>

    <h1>Catálogo de Anuncios</h1>
    
    <div class="catalogo">
        <?php if (count($anuncios) > 0): ?>
            <?php foreach ($anuncios as $anuncio): ?>
                <div class="tarjeta">
                    <img src="<?php echo $anuncio['img'] ?? ''; ?>" alt="<?php echo $anuncio['titulo'] ?? ''; ?>">
                    <p class="marca"><?php echo $anuncio['nombre_categoria'] ?? 'Sin categoría'; ?></p>
                    <h2 class="modelo"><?php echo $anuncio['titulo'] ?? ''; ?></h2>
                    <div class="detalles">
                        <span class="precio"><?php echo $anuncio['precio'] ?? '0'; ?> €</span>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div class="acciones">
                        <a href="detalle.php?id=<?php echo $anuncio['id']; ?>" class="btn-detalle">Ver detalle</a>
                        <a href="eliminar.php?id=<?php echo $anuncio['id']; ?>" class="btn-eliminar">Eliminar</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No hay anuncios registrados en esta categoría.</p>
        <?php endif; ?>
    </div>
</body>
</html>