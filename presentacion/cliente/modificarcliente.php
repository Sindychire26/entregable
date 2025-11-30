<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/presentacion/css/estilos.css">
    <title>Modificar Cliente</title>
</head>
<body>
    <?php
        require_once '../../datos/conexion.php';
        $id_cliente = $_GET['id_cliente'] ?? null;
        if (!$id_cliente) {
            die("ERROR: No se recibió el ID del cliente.");
        }
        $db = new DB();
        $cn = $db->conectar();
        $sql = 'SELECT * FROM cliente WHERE id_cliente = :id';
        $ps = $cn->prepare($sql);
        $ps->bindParam(':id', $id_cliente);
        $ps->execute();
        $fila = $ps->fetch(PDO::FETCH_ASSOC);
        if (!$fila) {
            die("ERROR: Cliente no encontrado.");
        }
    ?>
    <div>
        <h1>Modificación de Cliente</h1>
        <hr>
        <form action="" method="post">
            <input type="hidden" name="id_cliente" value="<?=$fila['id_cliente']?>">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?=$fila['nombre']?>" required><br>
            <label>Correo:</label>
            <input type="email" name="correo" value="<?=$fila['correo']?>" required><br>
            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?=$fila['telefono']?>"><br>
            <label>Empresa:</label>
            <input type="text" name="empresa" value="<?=$fila['empresa']?>"><br>
            <input type="submit" value="Modificar">
        </form>
    </div>
</body>
</html>
<?php
    if($_POST){
        $clienteDAO = new ClienteDAO();
        $cliente = new Cliente();
        $cliente->setId_cliente($_POST['id_cliente']);
        $cliente->setNombre($_POST['nombre']);
        $cliente->setCorreo($_POST['correo']);
        $cliente->setTelefono($_POST['telefono']);
        $cliente->setEmpresa($_POST['empresa']);
        $clienteDAO->modificar($cliente);
        header('Location: cargarcliente.php');
        exit;
    }
?>