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
    <title>Registrar Cliente</title>
</head>
<body>
    <div>
        <h1>Registro de Cliente</h1>
        <hr>
        <form action="" method="post">

            <label>Nombre:</label>
            <input type="text" name="nombre" required><br>
            <label>Correo:</label>
            <input type="email" name="correo" required><br>
            <label>Teléfono:</label>
            <input type="text" name="telefono"><br>
            <label>Empresa:</label>
            <input type="text" name="empresa"><br>
            <button type="submit">Guardar Cliente</button>
        </form>

    </div>
</body>
</html>
<?php
require_once '../../datos/conexion.php';
require_once '../../entidades/Cliente.php';
require_once '../../interfaces/ICliente.php';
require_once '../../logica/LCliente.php';

if ($_POST) {
    $cli = new Cliente();
    $cli->setNombre($_POST['nombre']);
    $cli->setCorreo($_POST['correo']);
    $cli->setTelefono($_POST['telefono']);
    $cli->setEmpresa($_POST['empresa']);
    $log = new LCliente();
    $log->guardar($cli);
    header("Location: cargarcliente.php");
    exit;
}
?>