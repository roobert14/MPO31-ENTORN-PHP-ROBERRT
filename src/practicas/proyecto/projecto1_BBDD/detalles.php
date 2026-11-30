<?php
require_once('config.php');

// Comprobar que llega un ID válido por la URL
$id = $_GET['id'] ?? '';

if ($id === '') {
    header('Location: index.php');
    exit;
}

try {
    $pdo = db();
} catch (PDOException $e) {
    die("Error de connexió a la base de dades: " . $e->getMessage());
}


$sql = '
    SELECT a.*, c.nombre AS nombre_categoria 
    FROM anuncios a 
    LEFT JOIN categorias c ON a.categoria_id = c.id 
    WHERE a.id = :id
';
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$anuncio = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$anuncio) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="estilos.css?v=3">
    <title>Resell - <?php echo htmlspecialchars($anuncio['titulo']); ?></title>
    <style>
        .detalle-contenedor {
            max-width: 900px;
            margin: 40px auto;
            padding: 28px;
            background-color: #131722;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            align-items: center;
        }

        .detalle-imagen img {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .detalle-info {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .detalle-categoria {
            display: inline-block;
            width: fit-content;
            padding: 6px 12px;
            border-radius: 999px;
            background-color: rgba(124, 92, 255, 0.14);
            color: #b7a6ff;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .detalle-titulo {
            font-size: 1.9rem;
            font-weight: 750;
            color: #f3f5f8;
            line-height: 1.2;
            margin: 0;
            text-align: left;
        }

        .detalle-precio {
            font-size: 1.75rem;
            font-weight: 700;
            color: #34d399;
        }

        .detalle-descripcion {
            color: #9aa3b2;
            font-size: 0.98rem;
            line-height: 1.6;
            white-space: pre-line;
        }

        .detalle-botones {
            display: flex;
            gap: 12px;
            margin-top: 12px;
        }

        .btn-volver, .btn-borrar {
            flex: 1;
            text-align: center;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-volver {
            background-color: #1b2130;
            color: #f3f5f8;
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .btn-volver:hover {
            border-color: rgba(124, 92, 255, 0.5);
            background-color: #191f2e;
        }

        .btn-borrar {
            background-color: rgba(248, 113, 113, 0.14);
            color: #fca5a5;
            border: 1px solid rgba(248, 113, 113, 0.4);
        }

        .btn-borrar:hover {
            background-color: rgba(248, 113, 113, 0.25);
        }

        @media (max-width: 700px) {
            .detalle-contenedor {
                grid-template-columns: 1fr;
                margin: 20px 16px;
                padding: 20px;
            }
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

    <div class="detalle-contenedor">
        <div class="detalle-imagen">
            <img src="<?php echo $anuncio['img'] ?? ''; ?>" 
                 alt="<?php echo $anuncio['titulo'] ?? ''; ?>">
        </div>

        <div class="detalle-info">
            <span class="detalle-categoria">
                <?php echo $anuncio['nombre_categoria'] ?? 'Sin categoría'; ?>
            </span>

            <h1 class="detalle-titulo">
                <?php echo $anuncio['titulo'] ?? ''; ?>
            </h1>

            <div class="detalle-precio">
                <?php echo $anuncio['precio'] ?? '0'; ?> €
            </div>

            <p class="detalle-descripcion">
                <?php echo $anuncio['descripcion'] ?? 'Sin descripción.'; ?>
            </p>

            <div class="detalle-botones">
                <a href="conn.php" class="btn-volver">Volver al catálogo</a>
                <a href="index.php?eliminar=<?php echo $anuncio['id']; ?>" 
                   class="btn-borrar"
                   onclick="return confirm('¿Seguro que quieres eliminar este anuncio?')">
                   Eliminar
                </a>
            </div>
        </div>
    </div>
</body>
</html>