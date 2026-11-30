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
    <style>
        .filtro-pills {
            max-width: 1200px;
            margin: 0 auto 28px auto;
            padding: 0 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .pill {
            padding: 9px 18px;
            border-radius: 999px;
            background-color: #1b2130;
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #9aa3b2;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .pill:hover {
            color: #f3f5f8;
            border-color: rgba(124, 92, 255, 0.5);
            background-color: #191f2e;
        }

        .pill.activa {
            background-color: #7c5cff;
            border-color: #7c5cff;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(124, 92, 255, 0.35);
        }
    </style>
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

    <div class="filtro-pills">
        <a href="?" class="pill <?php echo ($categoriaId === '') ? 'activa' : ''; ?>">Todas</a>
        <?php foreach ($categorias as $cat): ?>
            <a href="?categoria=<?php echo $cat['id']; ?>" class="pill <?php echo ($categoriaId == $cat['id']) ? 'activa' : ''; ?>"><?php echo $cat['nombre']; ?>
            </a><?php endforeach; ?>
    </div>
    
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
                    
                    <div class="acciones">
                        <a href="detalles.php?id=<?php echo $anuncio['id']; ?>" class="btn-detalle">Ver detalle</a>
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