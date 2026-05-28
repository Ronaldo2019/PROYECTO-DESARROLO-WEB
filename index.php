<?php include 'acciones.php';

$stmtList = $pdo->query("SELECT * FROM categoria");
$listaCategorias = $stmtList->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - Tienda de Moda y Más</title>
    <link rel="icon" href="img/1162456.png" type="image/png">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="estilo1.css">
</head>
<body>
    <header>
        <div class="header-superior">
            <h1>Catálogo de Productos</h1>
            <div id="reloj"></div> 
        </div>

    <nav class="navbar">
    <div class="logo">

    <nav class="menu-navegacion" id="nav-menu">
        <ul>
            <li><a href="index.php" class="activo">Inicio</a></li>
                <li><a href="servicios.php">Servicios</a></li>
                <li><a href="contacto.html">Contacto</a></li>
                <li><a href="quienes-somos.html">Quiénes Somos</a></li>
                <li><a href="categoria.html">Categoría</a></li>
                <li><a href="login.html" >Cerrar Sesión</a></li>
        </ul>
    </nav>
</nav>
        <button id="btnTema" class="btn-tema">Cambiar a Modo Oscuro</button>
    </header>


    <main style="padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #f1f1f1;">
    <h2 style="margin: 0; font-family: sans-serif; color: #333;">Listado de Categorías</h2>
    
    <a href="agregar_categoria.php" style="background-color: #008f72; color: white; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-family: sans-serif; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: background 0.2s;">
        <span style="font-size: 18px; font-weight: bold;">+</span> Añadir nueva categoría
    </a>
</div>
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr style="background-color: #4a1515; color: white; text-align: left;">
            <th style="padding: 12px; border: 1px solid #ddd;">ID</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Nombre de Categoría</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Descripción</th>
            <th style="padding: 12px; border: 1px solid #ddd;">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($listaCategorias as $cat): ?>
            <tr>
                <td style="padding: 12px; border: 1px solid #ddd; color: #007bff; font-weight: bold;">
                    <?php echo $cat['IdCategoria']; ?>
                </td>
                <td style="padding: 12px; border: 1px solid #ddd;">
                    <?php echo htmlspecialchars($cat['nombreCategoria']); ?>
                </td>
                <td style="padding: 12px; border: 1px solid #ddd;">
                    <?php echo htmlspecialchars($cat['descripcion']); ?>
                </td>
                <td style="padding: 12px; border: 1px solid #ddd;">
                    <a href="#" style="color: #e68a00; text-decoration: none;">Editar</a> | 
                    <a href="#" style="color: #dc3545; text-decoration: none;">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</main>
<footer class="main-footer">
    <div class="footer-container">
        <p>&copy; 2026 Todos los derechos reservados.</p>
    </div>
</footer>
    <script src="script.js"></script>
</body>
</html>