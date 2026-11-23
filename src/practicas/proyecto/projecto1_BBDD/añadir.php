<?php
require_once('config.php');
    $pdo = db();

// Cargar categorías desde la BD para el selector
$stmtCat = $pdo->query('SELECT id, nombre FROM categorias ORDER BY nombre ASC');
$categorias = $stmtCat->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $categoriaId = $_POST['categoria_id'] ?? '';
    $precio = trim($_POST['precio'] ?? '');
    $img = trim($_POST['img'] ?? '');
    $usuarioId = 1; 

            $sql = '
                INSERT INTO anuncios (titulo, descripcion, precio, categoria_id, usuario_id, img)
                VALUES (:titulo, :descripcion, :precio, :categoria_id, :usuario_id, :img)
            ';
            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'precio' => $precio,
                'categoria_id' => $categoriaId,
                'usuario_id' => $usuarioId,
                'img' => $img
            ]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="formulario.css">
    <title>Resell - Publicar anuncio</title>
    <style>
        :root {
            --bg-page: #0b0d12;
            --bg-surface: #131722;
            --bg-surface-hover: #191f2e;
            --bg-input: #1b2130;
            --text-main: #f3f5f8;
            --text-muted: #9aa3b2;
            --accent: #7c5cff;
            --accent-hover: #6846f5;
            --accent-soft: rgba(124, 92, 255, 0.14);
            --price-color: #34d399;
            --border: rgba(255, 255, 255, 0.08);
            --border-strong: rgba(255, 255, 255, 0.16);
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --shadow-card: 0 10px 30px rgba(0, 0, 0, 0.35);
            --transition: 0.22s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-page);
            background-image: radial-gradient(circle at 50% -10%, rgba(124, 92, 255, 0.14), transparent 55%);
            color: var(--text-main);
            line-height: 1.5;
            min-height: 100vh;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            -webkit-font-smoothing: antialiased;
        }

        h1 {
            font-size: clamp(1.65rem, 3vw, 2.2rem);
            font-weight: 750;
            letter-spacing: -0.03em;
            margin-bottom: 24px;
            text-align: center;
            color: var(--text-main);
        }

        h1 span {
            color: var(--accent);
        }

        .mensaje {
            width: 100%;
            max-width: 540px;
            padding: 14px 18px;
            border-radius: var(--radius-md);
            margin-bottom: 18px;
            font-weight: 600;
            font-size: 0.92rem;
            text-align: center;
        }

        .mensaje.exito {
            background-color: rgba(52, 211, 153, 0.12);
            border: 1px solid rgba(52, 211, 153, 0.45);
            color: var(--price-color);
        }

        .mensaje.error {
            background-color: rgba(248, 113, 113, 0.12);
            border: 1px solid rgba(248, 113, 113, 0.45);
            color: #fca5a5;
        }

        .formulario {
            width: 100%;
            max-width: 540px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-card);
        }

        .fila {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .campo {
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }

        .campo label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #b7a6ff;
            margin-bottom: 8px;
        }

        .campo input,
        .campo select,
        .campo textarea {
            background-color: var(--bg-input);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            padding: 12px 14px;
            font-size: 0.95rem;
            color: var(--text-main);
            outline: none;
            font-family: inherit;
            transition: border-color var(--transition), box-shadow var(--transition), background-color var(--transition);
        }

        .campo textarea {
            resize: vertical;
            min-height: 85px;
        }

        .campo select {
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            padding-right: 2.3rem;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%239aa3b2' viewBox='0 0 16 16'%3E%3Cpath d='M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
        }

        .campo input::placeholder,
        .campo textarea::placeholder {
            color: var(--text-muted);
        }

        .campo input:hover,
        .campo select:hover,
        .campo textarea:hover {
            border-color: rgba(124, 92, 255, 0.5);
            background-color: var(--bg-surface-hover);
        }

        .campo input:focus,
        .campo select:focus,
        .campo textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .botones {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }

        .btn {
            flex: 1;
            text-align: center;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: var(--radius-sm);
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform var(--transition), box-shadow var(--transition), background-color var(--transition), border-color var(--transition), filter var(--transition);
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-principal {
            background: linear-gradient(135deg, var(--accent), #5e3df0);
            color: #ffffff;
            border: none;
            box-shadow: 0 6px 18px rgba(124, 92, 255, 0.32);
        }

        .btn-principal:hover {
            filter: brightness(1.06);
            box-shadow: 0 10px 24px rgba(124, 92, 255, 0.45);
        }

        .btn-secundario {
            background-color: var(--bg-input);
            color: var(--text-main);
            border: 1px solid var(--border-strong);
        }

        .btn-secundario:hover {
            border-color: rgba(124, 92, 255, 0.5);
            background-color: var(--bg-surface-hover);
        }

        @media (max-width: 520px) {
            body {
                padding: 24px 16px;
                justify-content: flex-start;
            }

            .formulario {
                padding: 20px 16px;
                border-radius: var(--radius-md);
            }

            .fila {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .botones {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <h1>Publicar <span>anuncio</span></h1>


    <form class="formulario" action="" method="POST">
        <div class="campo">
            <label for="titulo">Título del anuncio</label>
            <input type="text" id="titulo" name="titulo" placeholder="PlayStation 5 Slim, iPhone 13..." required>
        </div>

        <div class="campo">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" placeholder="Estado del producto, accesorios incluidos..." required></textarea>
        </div>

        <div class="fila">
            <div class="campo">
                <label for="categoria_id">Categoría</label>
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Selecciona una categoría</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo $cat['nombre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label for="precio">Precio (€)</label>
                <input type="number" id="precio" name="precio" min="0" step="0.01" placeholder="120.00" required>
            </div>
        </div>

        <div class="campo">
            <label for="img">URL de la imagen</label>
            <input type="text" id="img" name="img" placeholder="https://... o img/producto.jpg" required>
        </div>

        <div class="botones">
            <button type="submit" class="btn btn-principal">Guardar</button>
            <a href="conn.php" class="btn btn-secundario">Volver al catálogo</a>
        </div>
    </form>
</body>
</html>