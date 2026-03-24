<?php
session_start();
include("config/conexion.php");
include("config/logs.php");

$error = "";

if ($_POST) {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $ip = $_SERVER['REMOTE_ADDR'];

    $query = $conexion->query("SELECT * FROM admin 
                               WHERE usuario='$usuario' 
                               AND password='$password'");

    if ($query->num_rows > 0) {
       
        guardarLog("login.log", "LOGIN EXITOSO | Usuario: $usuario | IP: $ip");

        $_SESSION['admin'] = $usuario;
        header("Location: dashboard.php");
        exit();
    } else {
        
        guardarLog("login.log", "LOGIN FALLIDO | Usuario: $usuario | IP: $ip");

        $error = "Credenciales incorrectas";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Administrador</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="login-container">
    <h2>Panel Administrador</h2>

    <?php if($error != "") { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
    </form>

    <a href="index.php" class="volver">Volver a la tienda</a>
</div>

</body>
</html>