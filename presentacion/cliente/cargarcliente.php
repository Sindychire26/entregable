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
    <title>Módulo Cliente</title>
</head>
<body>
    <div>
        <h1>Módulo de Cliente</h1>
        <hr>
        <a href="guardarcliente.php">Crear Nuevo</a>
        <?php 
            require_once '../../datos/conexion.php';
            require_once '../../entidades/Cliente.php';
            require_once '../../interfaces/ICliente.php';
            require_once '../../logica/LCliente.php';

            $log = new LCliente();
            $clientes = $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>ID Cliente</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Telefono</th>
                    <th>Empresa</th>
                    <th>Fecha Registro</th>
                    <th colspan="2">Opciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($clientes as $cli){ ?> 
                <tr>
                    <td><?=$cli->getId_Cliente()?></td>
                    <td><?=$cli->getNombre()?></td>
                    <td><?=$cli->getCorreo()?></td>
                    <td><?=$cli->getTelefono()?></td>
                    <td><?=$cli->getEmpresa()?></td>
                    <td><?=$cli->getFecha_Registro()?></td>

                    <td><a href="modificarcliente.php?id_cliente=<?=$cli->getId_Cliente()?>">Modificar</a></td>
                    <td><a href="borrarcliente.php?id_cliente=<?=$cli->getId_Cliente()?>">Borrar</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>