<?php
include 'conexion.php';

// INSERTAR
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $sql = "INSERT INTO categoria (nombreCategoria) VALUES (?)";
    $pdo->prepare($sql)->execute([$nombre]);
    header("Location: index.php");
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM categoria WHERE IdCategoria = ?";
    $pdo->prepare($sql)->execute([$id]);
    header("Location: index.php");
}

// MODIFICAR (Lógica simplificada)
if (isset($_POST['editar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $sql = "UPDATE categorias SET nombreCategoria = ? WHERE IdCategoria = ?";
    $pdo->prepare($sql)->execute([$nombre, $id]);
    header("Location: index.php");
}
?>