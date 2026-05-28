<?php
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombreCategoria']);
    $desc   = trim($_POST['descripcion']);

    if (!empty($nombre) && !empty($desc)) {
        try {
            $sql = "INSERT INTO categoria (nombreCategoria, descripcion) VALUES (:nombre, :descripcion)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $desc
            ]);
            
            header("Location: agregar_categoria.php?msg=success");
            exit;
        } catch (PDOException $e) {
            die("Error al guardar: " . $e->getMessage());
        }
    }
}
header("Location: agregar_categoria.php");
exit;