<?php
    require_once '../../datos/conexion.php';
    require_once '../../entidades/Asignacion.php';
    require_once '../../interfaces/IAsignacion.php';
    require_once '../../logica/LAsignacion.php';

    $asig = new Asignacion();
    $asig->setId_Asignacion($_GET['id_asignacion']);
    $log = new LAsignacion();
    $log->borrar($asig);
    header('Location: cargarasignacion.php');
    exit;
?>
