<?php
session_start();
include("config/conexion.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

/* PRODUCTOS */
$productos = $conexion->query("SELECT * FROM productos");

/* TOTAL VISITAS */
$totalVisitas = $conexion->query("SELECT COUNT(*) as total FROM visitas");
$totalVisitas = $totalVisitas->fetch_assoc()['total'];

/* TIEMPO TOTAL */
$tiempoTotal = $conexion->query("SELECT SUM(tiempo_segundos) as total FROM visitas");
$tiempoTotal = $tiempoTotal->fetch_assoc()['total'];
if(!$tiempoTotal) $tiempoTotal = 0;

/* ÚLTIMAS VISITAS */
$ultimasVisitas = $conexion->query("SELECT * FROM visitas ORDER BY fecha_ingreso DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="assets/css/dashboard.css?v=<?= time(); ?>">
</head>

<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="index.php">Ver Tienda</a>
    <a href="logout.php">Cerrar Sesión</a>
</div>

<div class="main-content">

<h1>📊 Dashboard General</h1>

<!-- MÉTRICAS GENERALES -->
<div class="cards">

    <div class="card">
        <h3>Total Visitas</h3>
        <p><?= $totalVisitas ?></p>
    </div>

    <div class="card">
        <h3>Tiempo Total en Página</h3>
        <p><?= $tiempoTotal ?> seg</p>
    </div>

</div>

<h1>🛒 Clicks por Producto</h1>

<div class="cards">
<?php while($row = $productos->fetch_assoc()) { ?>
    <div class="card">
        <h3><?= $row['nombre'] ?></h3>
        <p><?= $row['clicks'] ?> Clicks</p>
    </div>
<?php } ?>
</div>

<h1>🕵️ Últimas 10 Visitas</h1>

<table>
    <tr>
        <th>IP</th>
        <th>Sistema</th>
        <th>País</th>
        <th>Tiempo</th>
        <th>Fecha</th>
    </tr>

    <?php while($v = $ultimasVisitas->fetch_assoc()) { ?>
    <tr>
        <td><?= $v['ip'] ?></td>
        <td><?= $v['sistema_operativo'] ?></td>
        <td><?= $v['pais'] ?></td>
        <td><?= $v['tiempo_segundos'] ?> seg</td>
        <td><?= $v['fecha_ingreso'] ?></td>
    </tr>
    <?php } ?>
</table>

</div>

</body>
</html>