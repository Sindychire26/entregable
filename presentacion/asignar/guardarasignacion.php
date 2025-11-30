<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../../datos/conexion.php';
require_once '../../entidades/Asignacion.php';
require_once '../../interfaces/IAsignacion.php';
require_once '../../logica/LAsignacion.php';

$db = new DB();
$cn = $db->conectar();

if ($_POST) {
    $id_cliente = $_POST['id_cliente'];
    $id_proyecto = $_POST['id_proyecto'];

    $stmt_cliente = $cn->prepare("SELECT * FROM cliente WHERE id_cliente = :id_cliente");
    $stmt_cliente->execute([':id_cliente' => $id_cliente]);
    if (!$stmt_cliente->fetch()) {
        die("ERROR: Cliente seleccionado no existe.");
    }

    $stmt_proyecto = $cn->prepare("SELECT * FROM proyecto WHERE id_proyecto = :id_proyecto");
    $stmt_proyecto->execute([':id_proyecto' => $id_proyecto]);
    if (!$stmt_proyecto->fetch()) {
        die("ERROR: Proyecto seleccionado no existe.");
    }

    $asig = new Asignacion();
    $asig->setId_Cliente($id_cliente);   
    $asig->setId_Proyecto($id_proyecto);
    $log = new LAsignacion();
    $log->guardar($asig);
    header("Location: cargarasignacion.php");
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
    <title>Registrar Asignación</title>
</head>
<body>
    <div>
        <h1>Registro de Asignación</h1>
        <hr>
        <form action="" method="post">
            <label>Cliente:</label>
            <select name="id_cliente" required>
                <option value="">--Selecciona un cliente--</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?= $cliente['id_cliente'] ?>"><?= $cliente['nombre'] ?></option>
                <?php endforeach; ?>
            </select><br>

            <label>Proyecto:</label>
            <select name="id_proyecto" required>
                <option value="">--Selecciona un proyecto--</option>
                <?php foreach ($proyectos as $proyecto): ?>
                    <option value="<?= $proyecto['id_proyecto'] ?>"><?= $proyecto['nombre_proyecto'] ?></option>
                <?php endforeach; ?>
            </select><br>
            <button type="submit">Guardar Asignación</button>
        </form>
    </div>
</body>
</html>
