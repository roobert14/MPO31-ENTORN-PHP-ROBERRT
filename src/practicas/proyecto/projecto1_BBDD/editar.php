<?php
require_once('config.php');

if (!isset($_SESSION['usuari_rol']) || $_SESSION['usuari_rol'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $img = $_POST['img'] ?? '';
    $categoria_id = $_POST['categoria_id'] ?? null;

    $sql = 'UPDATE anuncios SET titulo = :titulo, descripcion = :descripcion, precio = :precio, img = :img, categoria_id = :cat WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titulo' => $titulo,
        ':descripcion' => $descripcion,
        ':precio' => $precio,
        ':img' => $img,
        ':cat' => $categoria_id !== '' ? $categoria_id : null,
        ':id' => $id
    ]);

    header('Location: conn.php');
    exit;
}

$id = $_GET['id'] ?? $_GET['editar'] ?? null;
if (!$id) {
    header('Location: conn.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM anuncios WHERE id = :id');
$stmt->execute([':id' => $id]);
$anuncio = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$anuncio) {
    header('Location: conn.php');
    exit;
}

$categorias = $pdo->query('SELECT id, nombre FROM categorias')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Anuncio</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="estilos.css?v=3">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: #0f131d;
            color: #f3f5f8;
            min-height: 100vh;
            padding-bottom: 40px;
        }

        .header {
            background-color: #161b28;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 16px 24px;
            margin-bottom: 36px;
        }

        .header-contenido {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.6rem;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
        }

        .logo span {
            color: #7c5cff;
        }

        .btn-volver {
            padding: 9px 16px;
            background-color: #1b2130;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-volver:hover {
            border-color: #7c5cff;
            color: #ffffff;
            background-color: #22293b;
        }

        .contenedor-formulario {
            max-width: 540px;
            margin: 0 auto;
            background-color: #1b2130;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 34px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
        }

        .contenedor-formulario h1 {
            text-align: center;
            font-size: 1.4rem;
            font-weight: 700;
            color: #f3f5f8;
            margin-bottom: 24px;
        }

        .contenedor-formulario form {
            display: flex;
            flex-direction: column;
        }

        .contenedor-formulario label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 7px;
        }

        .contenedor-formulario input[type="text"],
        .contenedor-formulario input[type="number"],
        .contenedor-formulario textarea,
        .contenedor-formulario select {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 18px;
            background-color: #111520;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 10px;
            color: #f3f5f8;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .contenedor-formulario textarea {
            min-height: 100px;
            resize: vertical;
        }

        .contenedor-formulario input:focus,
        .contenedor-formulario textarea:focus,
        .contenedor-formulario select:focus {
            border-color: #7c5cff;
            box-shadow: 0 0 0 3px rgba(124, 92, 255, 0.25);
        }

        .btn-anadir {
            width: 100%;
            padding: 13px;
            margin-top: 6px;
            background-color: #7c5cff;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
            box-shadow: 0 4px 14px rgba(124, 92, 255, 0.35);
        }

        .btn-anadir:hover {
            background-color: #6a48f5;
        }

        .btn-anadir:active {
            transform: scale(0.99);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-contenido">
            <a href="conn.php" class="logo">Re<span>sell</span></a>
            <nav class="nav">
                <a href="conn.php" class="btn-volver">← Volver al catálogo</a>
            </nav>
        </div>
    </header>

    <div class="contenedor-formulario">
        <h1>Editar Anuncio</h1>

        <form action="editar.php?id=<?= $anuncio['id'] ?>" method="POST">
            <input type="hidden" name="id" value="<?= $anuncio['id'] ?>">

            <label>Título:</label>
            <input type="text" name="titulo" value="<?= $anuncio['titulo'] ?? '' ?>" required>

            <label>Descripción:</label>
            <textarea name="descripcion"><?= $anuncio['descripcion'] ?? '' ?></textarea>

            <label>Precio (€):</label>
            <input type="number"  name="precio" value="<?= $anuncio['precio'] ?? '' ?>" required>

            <label>URL de la Foto:</label>
            <input type="text" name="img" value="<?= $anuncio['img'] ?? '' ?>" required>

            <label>Categoría:</label>
            <select name="categoria_id">
                <option value="">Sin categoría</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $anuncio['categoria_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= $cat['nombre'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn-anadir">Guardar cambios</button>
        </form>
    </div>
</body>
</html>