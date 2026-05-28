<?php
session_start();

// Si piden vaciar el carrito
if (isset($_GET['action']) && $_GET['action'] == 'empty') {
    unset($_SESSION['carrito']);
    header("Location: ver_carrito.php");
    exit;
}

$carrito = $_SESSION['carrito'] ?? [];
$total_pagar = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Carrito de Compras</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="estilo1.css">
    <style>
        .cart-container { max-width: 800px; margin: 40px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); font-family: sans-serif; }
        .cart-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .cart-table th, .cart-table td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        .cart-table th { background-color: #f8f9fa; color: #333; }
        .img-cart { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; }
        .total-box { text-align: right; margin-top: 20px; font-size: 18px; font-weight: bold; color: #333; }
        .btn-action { padding: 10px 15px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-empty { background-color: #dc3545; color: white; }
        .btn-keep { background-color: #6c757d; color: white; }
        .btn-checkout { background-color: #008f72; color: white; }
    </style>
</head>
<body>
    <header>
        <div class="header-superior"><h1>Resumen de tu Pedido</h1></div>
    </header>

    <main class="contenedor-principal">
        <div class="cart-container">
            <h2>Productos seleccionados</h2>
            
            <?php if (empty($carrito)): ?>
                <div style="text-align: center; padding: 30px; color: #666;">
                    <p style="font-size: 18px;">🛒 Tu carrito está vacío actualmente.</p>
                    <a href="servicios.php" class="btn-action btn-checkout" style="margin-top: 15px;">Ir a la tienda</a>
                </div>
            <?php else: ?>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Producto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($carrito as $id => $item): 
                            $subtotal = $item['precio'] * $item['cantidad'];
                            $total_pagar += $subtotal;
                        ?>
                            <tr>
                                <td><img src="img/<?php echo htmlspecialchars($item['imagen']); ?>" class="img-cart"></td>
                                <td><strong><?php echo htmlspecialchars($item['nombre']); ?></strong></td>
                                <td>$<?php echo number_format($item['precio'], 2); ?></td>
                                <td><?php echo $item['cantidad']; ?> unidades</td>
                                <td style="color: #008f72; font-weight: bold;">$<?php echo number_format($subtotal, 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="total-box">
                    Total a Pagar: <span style="color: #008f72; font-size: 24px;">$<?php echo number_format($total_pagar, 2); ?></span>
                </div>

                <div style="display: flex; justify-content: space-between; margin-top: 30px;">
                    <a href="servicios.php" class="btn-action btn-keep">← Seguir comprando</a>
                    <div>
                        <a href="ver_carrito.php?action=empty" class="btn-action btn-empty" onclick="return confirm('¿Seguro que quieres vaciar el carrito?');">Vaciar Carrito</a>
                        <a href="#" class="btn-action btn-checkout" style="margin-left: 10px;">Proceder al Pago</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>