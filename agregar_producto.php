<?php
// Conexión rápida para validar el entorno
$host    = 'localhost';
$db_name = 'dpweb';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
$stmtCat = $pdo->query("SELECT IdCategoria, nombreCategoria FROM categoria");
$categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Agregar Nuevo Producto</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="estilo1.css">
    <style>
        /* Estilos específicos para el panel de administración */
        .form-admin {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        .btn-guardar {
            width: 100%;
            padding: 12px;
            background-color: #008f72;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-guardar:hover {
            background-color: #006b54;
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            text-align: center;
        }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-danger { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <header>
        <div class="header-superior">
            <h1>Panel de Administración</h1>
        </div>
        <nav class="menu-navegacion">
            <ul>
                <li><a href="servicios.php">Ver Catálogo</a></li>
                <li><a href="agregar_producto.php" class="activo">Agregar Producto</a></li>
                <li><a href="login.html">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main class="contenedor-principal">
        <div class="form-admin">
            <h2>Ingresar Nuevo Artículo</h2>
            <p style="color: #666; margin-bottom: 20px;">Completa los campos para publicar un producto en el catálogo.</p>

            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <div class="alert alert-success">¡Producto registrado e imagen guardada con éxito!</div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <form action="guardar_producto.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nombreProducto">Nombre del Producto:</label>
                    <input type="text" name="nombreProducto" id="nombreProducto" class="form-control" placeholder="Ej. Camisa Deportiva Águila" required>
                </div>

                <div class="form-group">
                    <label for="precio">Precio ($):</label>
                    <input type="number" name="precio" id="precio" step="0.01" class="form-control" placeholder="Ej. 37.00" required>
                </div>

                <div class="form-group">
    <label for="Id_Categoria">Categoría:</label>
    <select name="Id_Categoria" id="Id_Categoria" class="form-control" required>
        <option value="">-- Seleccione una categoría --</option>
        
        <?php foreach ($categorias as $cat): ?>
            <option value="<?php echo $cat['IdCategoria']; ?>">
                <?php echo htmlspecialchars($cat['IdCategoria'] . ' - ' . $cat['nombreCategoria']); ?>
            </option>
        <?php endforeach; ?>
        
    </select>
</div>

                <div class="form-group">
                    <label for="imagen">Seleccionar Imagen del Producto:</label>
                    <input type="file" name="imagen" id="imagen" class="form-control" accept="image/*" required>
                </div>

                <button type="submit" class="btn-guardar">Ingresar Producto</button>
            </form>
        </div>
    </main>
</body>
</html>