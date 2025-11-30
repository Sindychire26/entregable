<?php
session_start();
if (!isset($_SESSION['Rol']) || $_SESSION['Rol'] !== 'Administrador') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="/presentacion/css/estilos.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Panel de Administrador</h1>
        <p>Bienvenido, <?php echo $_SESSION['Nombre_Usuario']; ?> 👋</p>

        <div class="card-container">
            <a href="/presentacion/cliente/cargarcliente.php" class="card">Clientes</a>
            <a href="/presentacion/proyecto/cargarproyecto.php" class="card">Proyectos</a>
            <a href="/presentacion/asignar/cargarasignacion.php" class="card">Asignaciones</a>
        </div>
        <a class="btn" href="logout.php">Cerrar Sesión</a>
    </div>
</body>
</html>
