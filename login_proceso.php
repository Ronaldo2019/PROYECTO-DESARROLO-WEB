<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['username']; 
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT Id_usuario, username, password, rol FROM usuarios WHERE username = ?");
        $stmt->execute([$usuario]);
        $usuario_datos = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario_datos) {
            if (password_verify($password, $usuario_datos['password'])) {
                
                $_SESSION['ids'] = $usuario_datos['Id_usuario'];
                $_SESSION['usuario'] = $usuario_datos['username'];
                $_SESSION['rol'] = $usuario_datos['rol'];

                header("Location: index.php");
                exit();
            } else {
                echo "Contraseña incorrecta.";
            }
        } else {
            echo "El usuario no existe.";
        }
    } catch (PDOException $e) {
        echo "Error en la consulta: " . $e->getMessage();
    }
}
?>