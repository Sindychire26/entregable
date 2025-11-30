<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../datos/conexion.php';
require_once '../../entidades/Asignacion.php';
require_once '../../logica/LAsignacion.php';
$id_asignacion = $_GET['id_asignacion'] ?? null;
if (!$id_asignacion) {
    die("ERROR: No se recibió el ID de la asignación.");
}
$db = new DB();
$cn = $db->conectar();
$sql = 'SELECT * FROM asignacion WHERE id_asignacion = :id';
$ps = $cn->prepare($sql);
$ps->bindParam(':id', $id_asignacion);
$ps->execute();
$fila = $ps->fetch(PDO::FETCH_ASSOC);

if (!$fila) {
    die("ERROR: Asignación no encontrada.");
}

if ($_POST) {
    $asig = new Asignacion();
    $asig->setId_Asignacion($_POST['id_asignacion']);
    $asig->setId_Cliente($_POST['id_cliente']);
    $asig->setId_Proyecto($_POST['id_proyecto']);
    $asig->setFecha_Asignacion($_POST['fecha_asignacion']); 

    $log = new LAsignacion();
    $log->modificar($asig); 

    header('Location: cargarasignacion.php');
    exit;
}

$clientes = $cn->query("SELECT id_cliente, nombre FROM cliente")->fetchAll(PDO::FETCH_ASSOC);
$proyectos = $cn->query("SELECT id_proyecto, nombre_proyecto FROM proyecto")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/presentacion/css/estilos.css">
    <title>Modificar Asignación</title>
</head>
<body>
    <div>
        <h1>Modificar Asignación</h1>
        <hr>
        <form action="" method="post">
            <input type="hidden" name="id_asignacion" value="<?= $fila['id_asignacion'] ?>">
            <label>Cliente:</label>
            <select name="id_cliente" required>
                <option value="">--Selecciona un cliente--</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?= $cliente['id_cliente'] ?>" <?= ($cliente['id_cliente'] == $fila['id_cliente']) ? 'selected' : '' ?>>
                        <?= $cliente['nombre'] ?>
                    </option>
                <?php endforeach; ?>
            </select><br>
            <label>Proyecto:</label>
            <select name="id_proyecto" required>
                <option value="">--Selecciona un proyecto--</option>
                <?php foreach ($proyectos as $proyecto): ?>
                    <option value="<?= $proyecto['id_proyecto'] ?>" <?= ($proyecto['id_proyecto'] == $fila['id_proyecto']) ? 'selected' : '' ?>>
                        <?= $proyecto['nombre_proyecto'] ?>
                    </option>
                <?php endforeach; ?>
            </select><br>
            <label>Fecha de Asignación:</label>
            <input type="datetime-local" name="fecha_asignacion" value="<?= date('Y-m-d\TH:i', strtotime($fila['fecha_asignacion'])) ?>" required><br>

            <input type="submit" value="Modificar">
        </form>
    </div>
</body>
</html>

