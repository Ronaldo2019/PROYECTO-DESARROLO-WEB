<?php
// 1. CONFIGURACIÓN DE TU BASE DE DATOS REAL
$host    = 'localhost';
$db_name = 'dpweb'; 
$db_user = 'root';             
$db_pass = '';                 
$charset = 'utf8mb4';

$mensaje = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recibir y limpiar datos del formulario
    $nombre   = trim($_POST['nombreCliente']);
    $correo   = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validar que no haya campos vacíos
    if (empty($nombre) || empty($correo) || empty($telefono) || empty($username) || empty($password)) {
        $mensaje = "<div class='alert error'>Por favor, completa todos los campos obligatorios.</div>";
    } else {
        try {
            // Conexión PDO
            $dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, $db_user, $db_pass, $options);

            // 1. Verificar si el 'username' ya existe en la tabla usuarios
            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE username = ?");
            $stmtCheck->execute([$username]);
            
            if ($stmtCheck->fetchColumn() > 0) {
                $mensaje = "<div class='alert error'>El nombre de usuario ya está en uso. Elige otro.</div>";
            } else {
                
                // Iniciar una TRANSACCIÓN para asegurar que se guarde en ambas tablas o en ninguna
                $pdo->beginTransaction();

                // 2. Encriptar contraseña de manera segura
                $password_cifrada = password_hash($password, PASSWORD_BCRYPT);

                // 3. Insertar en la tabla 'usuarios' (Asignamos rol 'user' por defecto)
                $stmtUser = $pdo->prepare("INSERT INTO usuarios (username, password, rol) VALUES (?, ?, 'user')");
                $stmtUser->execute([$username, $password_cifrada]);

                // 4. Insertar en la tabla 'clientes'
                $stmtCliente = $pdo->prepare("INSERT INTO clientes (nombreCliente, correo, telefono) VALUES (?, ?, ?)");
                $stmtCliente->execute([$nombre, $correo, $telefono]);

                $pdo->commit();

                $mensaje = "<div class='alert exito'>¡Registro exitoso! Ya puedes <a href='login.html'>Iniciar Sesión</a>.</div>";
            }

        } catch (PDOException $e) {
            // Si algo falla, revertimos los cambios para no dejar datos incompletos
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $mensaje = "<div class='alert error'>Error en el registro: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Clientes - Proyecto Web</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <div id="reloj"></div>

    <div class="login-container">
        <h2>Crear Cuenta de Cliente</h2>
        
        <?php echo $mensaje; ?>

        <form id="registroForm" action="registro.php" method="POST">
            <div class="input-group">
                <label for="nombreCliente">Nombre Completo:</label>
                <input type="text" id="nombreCliente" name="nombreCliente" placeholder="Ej: Juan Pérez" required>
            </div>
            <div class="input-group">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
            </div>
            <div class="input-group">
                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono" placeholder="Ej: 7777-9999" required>
            </div>

            <hr style="border: 0; height: 1px; background: #ddd; margin: 20px 0;">

            <div class="input-group">
                <label for="usuario">Nombre de Usuario:</label>
                <input type="text" id="usuario" name="username" placeholder="Crea tu usuario (ej: juan.perez)" required>
            </div>
            <div class="input-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" placeholder="Ingresa una contraseña segura" required>
            </div>

            <button type="submit" class="btn-ingresar">Registrarse</button>
        </form>
        
        <div class="register-link">
            <p>¿Ya tienes cuenta? <a href="login.html">Inicia sesión aquí</a></p>
        </div>
        
        <button id="btnTema" class="btn-tema">Cambiar a Modo Oscuro</button>
    </div>

    <script src="script.js"></script>
</body>
</html>