<?php
// 1. INICIAR SESIÓN: Es obligatorio al inicio de todo archivo que use el carrito
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$items_carrito = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $items_carrito += $item['cantidad'];
    }
}
$host    = 'localhost';
$db_name = 'dpweb';
$db_user = 'root';             
$db_pass = '';                 
$charset = 'utf8mb4';

try {
    $dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // CORRECCIÓN: Agregamos el campo "imagen" a la consulta SQL
    $stmt = $pdo->query("SELECT Id_Producto, nombreProducto, precio, Id_Categoria, imagen FROM producto");
    $productos = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Error al conectar con la base de datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Productos Disponibles</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="estilo2.css">
    <link rel="icon" href="img/1162456.png" type="image/png">
    
    <link rel="icon" href="img/1162456.png" type="image/png">
</head>
<body>
    <li>
    <a href="ver_carrito.php" style="position: relative; display: inline-block;">
        🛒 Carrito 
        <span id="cart-counter" style="background-color: #dc3545; color: white; border-radius: 50%; padding: 2px 7px; font-size: 12px; position: absolute; top: -10px; right: -15px; font-weight: bold;">
            <?php echo $items_carrito; ?>
        </span>
    </a>
</li>
    <header>
        <div class="header-superior">
            <h1>Productos Disponibles</h1>
            <div id="reloj"></div> 
        </div>
        
        <nav class="menu-navegacion">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="servicios.php" class="activo">Servicios</a></li>
                <li><a href="contacto.html">Contacto</a></li>
                <li><a href="quienes-somos.html">Quiénes Somos</a></li>
                <li><a href="categoria.html">Categoría</a></li>
                <li><a href="login.html">Cerrar Sesión</a></li>
            </ul>
        </nav>
        <button id="btnTema" class="btn-tema">Cambiar a Modo Oscuro</button>
    </header>

    <main class="contenedor-principal">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 12px; border-bottom: 2px solid #f1f1f1; font-family: sans-serif;">
    <h2 style="margin: 0; color: #333; font-weight: bold;">Nuestros Productos / Servicios</h2>
    
    <a href="agregar_producto.php" style="background-color: #008f72; color: white; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: background 0.2s; border: none; cursor: pointer;">
        <span style="font-size: 18px; font-weight: bold;">+</span> Añadir nuevo producto
    </a>
</div>

        <div class="carrusel-wrapper">
            <button class="carrusel-control prev" id="prevBtn">&#10094;</button>
            
            <div class="contenedor-carrusel-track" id="carruselTrack">
                <?php if (count($productos) > 0): ?>
                    <?php foreach ($productos as $prod): 
                        // Validación: si está vacío en la BD, pone una imagen por defecto, si no, usa la real
                        $nombreFoto = !empty($prod['imagen']) ? $prod['imagen'] : 'camisacasual.webp';
                    ?>
                        <article class="tarjeta-producto">
                            <img src="img/<?php echo htmlspecialchars($nombreFoto); ?>" alt="<?php echo htmlspecialchars($prod['nombreProducto']); ?>" class="img-producto">
                            <div class="info-producto">
                                <h3><?php echo htmlspecialchars($prod['nombreProducto']); ?></h3>
                                <p class="categoria">Categoría: <?php echo $prod['Id_Categoria']; ?></p>
                                <p class="precio">$<?php echo number_format($prod['precio'], 2); ?></p>
                                <button class="btn-add-cart" 
        data-id="<?php echo $prod['Id_Producto']; ?>" 
        data-nombre="<?php echo htmlspecialchars($prod['nombreProducto']); ?>" 
        data-precio="<?php echo $prod['precio']; ?>" 
        data-imagen="<?php echo htmlspecialchars($prod['imagen']); ?>"
        style="width: 100%; padding: 10px; background-color: #008f72; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 10px;">
    Agregar al Carrito
</button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center">No hay productos disponibles por el momento.</p>
                <?php endif; ?>
            </div>

            <button class="carrusel-control next" id="nextBtn">&#10095;</button>
        </div>

    </main>

    <script src="script.js"></script>
    <script>
document.querySelectorAll('.btn-add-cart').forEach(button => {
    button.addEventListener('click', function() {
        // Capturamos los datos del producto desde los atributos data-
        const formData = new FormData();
        formData.append('id_producto', this.getAttribute('data-id'));
        formData.append('nombre', this.getAttribute('data-nombre'));
        formData.append('precio', this.getAttribute('data-precio'));
        formData.append('imagen', this.getAttribute('data-imagen'));

        // Enviamos los datos por detrás a PHP usando Fetch
        fetch('agregar_al_carrito.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                // Actualizamos el número del icono al instante con animación
                const counter = document.getElementById('cart-counter');
                counter.innerText = data.contador;
                
                // Efecto visual rápido de parpadeo
                counter.style.transform = 'scale(1.3)';
                setTimeout(() => counter.style.transform = 'scale(1)', 200);
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>
</body>
</html>