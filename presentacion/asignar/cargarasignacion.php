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
    <title>Módulo Asignación</title>
</head>
<body>
    <div>
        <h1>Módulo de Asignación</h1>
        <hr>
        <a href="guardarasignacion.php">Crear Nuevo</a>
        
        <?php 
            require_once '../../datos/conexion.php';
            require_once '../../entidades/Asignacion.php';
            require_once '../../interfaces/IAsignacion.php';
            require_once '../../logica/LAsignacion.php';

            $log = new LAsignacion();
            $asignaciones = $log->cargar();
        ?>

        <table border='1'>
            <thead>
                <tr>
                    <th>ID Asignación</th>
                    <th>Cliente</th>
                    <th>Proyecto</th>
                    <th>Fecha Asignación</th>
                    <th colspan="2">Opciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($asignaciones as $asig){ ?> 
                <tr>
                    <td><?= $asig->getId_Asignacion() ?></td>
                    <td><?= $asig->getId_Cliente() ?></td>
                    <td><?= $asig->getId_Proyecto() ?></td>
                    <td><?= $asig->getFecha_Asignacion() ?></td>

                    <td><a href="modificarasignacion.php?id_asignacion=<?= $asig->getId_Asignacion() ?>">Modificar</a></td>
                    <td><a href="borrarasignacion.php?id_asignacion=<?= $asig->getId_Asignacion() ?>">Borrar</a></td>
                </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>
</body>
</html>