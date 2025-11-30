<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/presentacion/css/estilos.css">
    <title>Modificar Proyecto</title>
</head>
<body>
    <?php
        require_once '../../datos/conexion.php';
        $id_proyecto = $_GET['id_proyecto'] ?? null;
        if (!$id_proyecto) {
            die("ERROR: No se recibió el ID del proyecto.");
        }
        $db = new DB();
        $cn = $db->conectar();
        $sql = 'SELECT * FROM proyecto WHERE id_proyecto = :id';
        $ps = $cn->prepare($sql);
        $ps->bindParam(':id', $id_proyecto);
        $ps->execute();
        $fila = $ps->fetch(PDO::FETCH_ASSOC);
        if (!$fila) {
            die("ERROR: Proyecto no encontrado.");
        }
    ?>
    <div>
        <h1>Modificación de Proyecto</h1>
        <hr>
        <form action="" method="post">
            <input type="hidden" name="id_proyecto" value="<?=$fila['id_proyecto']?>">
            <label>Nombre del Proyecto:</label>
            <input type="text" name="nombre_proyecto" value="<?=$fila['nombre_proyecto']?>" required><br>
            <label>Descripción:</label>
            <textarea name="descripcion"><?=$fila['descripcion']?></textarea><br>
            <label>Estado:</label>
            <select name="estado" required>
                <option value="Pendiente" <?=$fila['estado']=='Pendiente' ? 'selected':''?>>Pendiente</option>
                <option value="En Proceso"<?=$fila['estado']=='En Proceso' ? 'selected':''?>>En Proceso</option>
                <option value="Finalizado" <?=$fila['estado']=='Finalizado' ? 'selected':''?>>Finalizado</option>
            </select><br>
            <label>Fecha Inicio:</label>
            <input type="date" name="fecha_inicio" value="<?=$fila['fecha_inicio']?>"><br>
            <label>Fecha Fin:</label>
            <input type="date" name="fecha_fin" value="<?=$fila['fecha_fin']?>"><br>
            <input type="submit" value="Modificar">
        </form>
    </div>
</body>
</html>

<?php
    if ($_POST) {

        require_once '../../entidades/Proyecto.php';
        require_once '../../interfaces/IProyecto.php';
        require_once '../../logica/LProyecto.php';

        $proyecto = new Proyecto();
        $proyecto->setId_Proyecto($_POST['id_proyecto']);
        $proyecto->setNombre_Proyecto($_POST['nombre_proyecto']);
        $proyecto->setDescripcion($_POST['descripcion']);
        $proyecto->setEstado($_POST['estado']);
        $proyecto->setFecha_Inicio($_POST['fecha_inicio']);
        $proyecto->setFecha_Fin($_POST['fecha_fin']);
        $log = new LProyecto();
        $log->modificar($proyecto);
        header('Location: cargarproyecto.php');
        exit;
    }
?>
