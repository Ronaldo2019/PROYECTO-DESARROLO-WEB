<?php
session_start(); // Fundamental para usar variables de sesión

// Inicializar el carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Verificar que venga el ID del producto por POST
if (isset($_POST['id_producto'])) {
    $id = intval($_POST['id_producto']);
    $nombre = $_POST['nombre'] ?? 'Producto';
    $precio = floatval($_POST['precio'] ?? 0);
    $imagen = $_POST['imagen'] ?? '';

    // Si el producto ya está en el carrito, aumentamos la cantidad
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad'] += 1;
    } else {
        // Si es nuevo, lo registramos con cantidad 1
        $_SESSION['carrito'][$id] = [
            'nombre'   => $nombre,
            'precio'   => $precio,
            'imagen'   => $imagen,
            'cantidad' => 1
        ];
    }

    // Calcular el número total de artículos en el carrito
    $total_articulos = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total_articulos += $item['cantidad'];
    }

    // Devolvemos la respuesta en formato JSON para que JavaScript la lea
    echo json_encode([
        'status' => 'success',
        'contador' => $total_articulos
    ]);
    exit;
}

echo json_encode(['status' => 'error']);