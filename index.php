<?php
include("config/conexion.php");
include("config/logs.php");
session_start();

/* ===========================
   REGISTRO DE VISITA
=========================== */

// Obtener IP real
function obtenerIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

$ip = obtenerIP();
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? "Desconocido";

// Detectar sistema operativo
function detectarSO($user_agent) {
    if (stripos($user_agent, 'Windows') !== false) return 'Windows';
    if (stripos($user_agent, 'Mac') !== false) return 'MacOS';
    if (stripos($user_agent, 'Linux') !== false) return 'Linux';
    if (stripos($user_agent, 'Android') !== false) return 'Android';
    if (stripos($user_agent, 'iPhone') !== false) return 'iOS';
    return 'Desconocido';
}

$sistema_operativo = detectarSO($user_agent);

// Obtener país
$ip_data = @file_get_contents("http://ip-api.com/json/$ip");
$ip_info = json_decode($ip_data);
$pais = $ip_info->country ?? "Desconocido";

// Insertar visita solo si no existe en sesión
if (!isset($_SESSION['visita_id'])) {

    $stmt = $conexion->prepare("INSERT INTO visitas (ip, navegador, sistema_operativo, pais, fecha_ingreso) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssss", $ip, $user_agent, $sistema_operativo, $pais);
    $stmt->execute();

    $_SESSION['visita_id'] = $stmt->insert_id;
    $_SESSION['inicio'] = time();
}
guardarLog("access.log", "IP: $ip | SO: $sistema_operativo | Pais: $pais");

/* ===========================
   CONTADOR DE CLICKS PRODUCTOS
=========================== */

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Obtener nombre del producto
    $producto = $conexion->query("SELECT nombre FROM productos WHERE id = $id")->fetch_assoc();
    $nombreProducto = $producto['nombre'] ?? 'Desconocido';

    $conexion->query("UPDATE productos SET clicks = clicks + 1 WHERE id = $id");

    guardarLog("clicks.log", "Producto: $nombreProducto | ID: $id | IP: $ip");
}

$resultado = $conexion->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tienda</title>

    <!-- 🔥 GOOGLE ANALYTICS -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-STYTXKBRMM"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-STYTXKBRMM');
    </script>

    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<h1>Nuestros Productos</h1>

<div class="contenedor">
<?php while($row = $resultado->fetch_assoc()) { ?>
    <div class="producto">
        <h3><?php echo $row['nombre']; ?></h3>
        <a href="index.php?id=<?php echo $row['id']; ?>">
            <img src="assets/img/<?php echo $row['imagen']; ?>" width="200">
        </a>
    </div>
<?php } ?>
</div>

<a href="login.php">Admin</a>

<!-- Script para guardar tiempo cuando salga -->
<script>
window.addEventListener("beforeunload", function () {
    navigator.sendBeacon("guardar_tiempo.php");
});
</script>

</body>
</html>