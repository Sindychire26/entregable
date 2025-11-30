<?php
    require_once '../../datos/conexion.php';
    require_once '../../entidades/Proyecto.php';
    require_once '../../interfaces/IProyecto.php';
    require_once '../../logica/LProyecto.php';

    $pro = new Proyecto();
    $pro->setId_Proyecto($_GET['id_proyecto']); 
    $log = new LProyecto();
    $log->borrar($pro);
    header('Location: cargarproyecto.php');
?>