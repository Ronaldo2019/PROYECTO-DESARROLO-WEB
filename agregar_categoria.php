<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Agregar Nueva Categoría</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="estilo1.css">
</head>
<body>
    <header>
        <div class="header-superior">
            <h1>Panel de Administración</h1>
        </div>
        <nav class="menu-navegacion">
            <ul>
                <li><a href="index.php">Ver Categorías</a></li>
                <li><a href="agregar_producto.php">Agregar Producto</a></li>
                <li><a href="agregar_categoria.php" class="activo">Agregar Categoría</a></li>
            </ul>
        </nav>
    </header>

    <main class="contenedor-principal">
        <div class="form-admin" style="max-width: 500px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h2>Registrar Nueva Categoría</h2>
            
            <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; text-align: center; margin-bottom: 15px;">¡Categoría guardada con éxito!</div>
            <?php endif; ?>

            <form action="guardar_categoria.php" method="POST">
                <div style="margin-bottom: 20px;">
                    <label for="nombreCategoria" style="display: block; font-weight: bold; margin-bottom: 8px;">Nombre de Categoría:</label>
                    <input type="text" name="nombreCategoria" id="nombreCategoria" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="descripcion" style="display: block; font-weight: bold; margin-bottom: 8px;">Descripción:</label>
                    <textarea name="descripcion" id="descripcion" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required></textarea>
                </div>

                <button type="submit" style="width: 100%; padding: 12px; background-color: #008f72; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">Guardar Categoría</button>
            </form>
        </div>
    </main>
</body>
</html>