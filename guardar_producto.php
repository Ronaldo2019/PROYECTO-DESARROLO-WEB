<?php
// Conexión a la base de datos dpweb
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

// Procesar únicamente si los datos vienen por método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombreProducto = trim($_POST['nombreProducto']);
    $precio         = floatval($_POST['precio']);
    $id_categoria   = intval($_POST['Id_Categoria']);
    
    // Validación básica de campos vacíos
    if (empty($nombreProducto) || empty($precio) || $_POST['Id_Categoria'] === '') {
        header("Location: agregar_producto.php?error=" . urlencode("Por favor, completa todos los campos obligatorios."));
        exit;
    }

    // Procesar la subida del archivo de imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $file_name = $_FILES['imagen']['name'];
        $file_tmp  = $_FILES['imagen']['tmp_name'];
        
        // Limpiamos el nombre para evitar fallos por espacios en blanco en la URL
        $nombre_limpio = basename($file_name);
        $nombre_limpio = str_replace(' ', '-', $nombre_limpio); 
        
        // Definimos la ruta física donde se guardará el archivo
        $ruta_destino = "img/" . $nombre_limpio;

        // Movemos el archivo temporal subido hacia nuestra carpeta física 'img/'
        if (move_uploaded_file($file_tmp, $ruta_destino)) {
            
            // Si el archivo físico se movió con éxito, insertamos el registro en la BD
            try {
                $sql = "INSERT INTO producto (nombreProducto, precio, Id_Categoria, imagen) VALUES (:nombre, :precio, :cat, :img)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nombre' => $nombreProducto,
                    ':precio' => $precio,
                    ':cat'    => $id_categoria,
                    ':img'    => $nombre_limpio // Guardamos el nombre exacto del archivo físico
                ]);

                // Redirección exitosa
                header("Location: agregar_producto.php?msg=success");
                exit;

            } catch (PDOException $e) {
                header("Location: agregar_producto.php?error=" . urlencode("Error al registrar en la base de datos: " . $e->getMessage()));
                exit;
            }

        } else {
            header("Location: agregar_producto.php?error=" . urlencode("Error crítico: No se pudo copiar la imagen a la carpeta img/."));
            exit;
        }
    } else {
        header("Location: agregar_producto.php?error=" . urlencode("Por favor, selecciona un archivo de imagen válido."));
        exit;
    }
} else {
    header("Location: agregar_producto.php");
    exit;
}