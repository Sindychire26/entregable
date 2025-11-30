<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/presentacion/css/estilos.css">
    <title>Registrar Proyecto</title>
</head>
<body>
    <div>
        <h1>Registro de Proyecto</h1>
        <hr>
        <form action="" method="post">
            <label>Nombre del Proyecto:</label>
            <input type="text" name="nombre_proyecto" required><br>
            <label>Descripción:</label>
            <textarea name="descripcion"></textarea><br>
            <label>Estado:</label>
            <select name="estado" required>
                <option value="Pendiente">Pendiente</option>
                <option value="En Proceso">En Proceso</option>
                <option value="Finalizado">Finalizado</option>
            </select><br>
            <label>Fecha Inicio:</label>
            <input type="date" name="fecha_inicio"><br>
            <label>Fecha Fin:</label>
            <input type="date" name="fecha_fin"><br>
            <button type="submit">Guardar Proyecto</button>
        </form>

    </div>
</body>
</html>

<?php
require_once '../../datos/conexion.php';
require_once '../../entidades/Proyecto.php';
require_once '../../interfaces/IProyecto.php';
require_once '../../logica/LProyecto.php';

if ($_POST) {
    $pro = new Proyecto();
    $pro->setNombre_Proyecto($_POST['nombre_proyecto']);
    $pro->setDescripcion($_POST['descripcion']);
    $pro->setEstado($_POST['estado']);
    $pro->setFecha_Inicio($_POST['fecha_inicio']);
    $pro->setFecha_Fin($_POST['fecha_fin']);
    $log = new LProyecto();
    $log->guardar($pro);
    header("Location: cargarproyecto.php");
    exit;
}
?>
