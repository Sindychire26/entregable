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
    <title>Módulo Proyecto</title>
</head>
<body>
    <div>
        <h1>Módulo de Proyecto</h1>
        <hr>
        <a href="guardarproyecto.php">Crear Nuevo</a>

        <?php 
            require_once '../../datos/conexion.php';
            require_once '../../entidades/Proyecto.php';
            require_once '../../interfaces/IProyecto.php';
            require_once '../../logica/LProyecto.php';

            $log = new LProyecto();
            $proyectos = $log->cargar();
        ?>

        <table border='1'>
            <thead>
                <tr>
                    <th>ID Proyecto</th>
                    <th>Nombre del Proyecto</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th colspan="2">Opciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($proyectos as $pro){ ?> 
                <tr>
                    <td><?=$pro->getId_Proyecto()?></td>
                    <td><?=$pro->getNombre_Proyecto()?></td>
                    <td><?=$pro->getDescripcion()?></td>
                    <td><?=$pro->getEstado()?></td>
                    <td><?=$pro->getFecha_Inicio()?></td>
                    <td><?=$pro->getFecha_Fin()?></td>

                    <td><a href="modificarproyecto.php?id_proyecto=<?=$pro->getId_Proyecto()?>">Modificar</a></td>
                    <td><a href="borrarproyecto.php?id_proyecto=<?=$pro->getId_Proyecto()?>">Borrar</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
