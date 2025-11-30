<?php
    require_once '../../datos/conexion.php';
    require_once '../../entidades/Cliente.php';
    require_once '../../interfaces/ICliente.php';
    require_once '../../logica/LCliente.php';

    $cli = new Cliente();
    $cli->setId_Cliente($_GET['id_cliente']); 
    $log = new LCliente();
    $log->borrar($cli);
    header('Location: cargarcliente.php');
?>
