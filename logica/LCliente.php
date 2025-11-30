<?php
    require_once '../../datos/conexion.php';
    require_once '../../entidades/Proyecto.php';
    require_once '../../interfaces/IProyecto.php';

class LCliente implements ICliente {
    public function cargar() {
        $db = new DB();
        $cn = $db->conectar();
        $sql = "SELECT * FROM cliente";
        $ps = $cn->prepare($sql);
        $ps->execute();
        $filas = $ps->fetchAll();
        $clientes = array();
        foreach ($filas as $f) {
            $cli = new Cliente();
            $cli->setId_Cliente($f['id_cliente']);
            $cli->setNombre($f['nombre']);
            $cli->setCorreo($f['correo']);
            $cli->setTelefono($f['telefono']);
            $cli->setEmpresa($f['empresa']);
            $cli->setFecha_Registro($f['fecha_registro']);
            array_push($clientes, $cli);
        }
        return $clientes;
    }

    public function guardar(Cliente $cliente) {
        $db = new DB();
        $cn = $db->conectar();
        $sql = "INSERT INTO cliente (nombre, correo, telefono, empresa) VALUES (:nom, :correo, :tel, :emp)";
        $ps = $cn->prepare($sql);
        $ps->bindValue(':nom', $cliente->getNombre());
        $ps->bindValue(':correo', $cliente->getCorreo());
        $ps->bindValue(':tel', $cliente->getTelefono());
        $ps->bindValue(':emp', $cliente->getEmpresa());
        $ps->execute();
    }

    public function modificar(Cliente $cliente) {
        $db = new DB();
        $cn = $db->conectar();
        $sql = "UPDATE cliente SET nombre = :nom, correo = :correo, telefono = :tel, empresa = :emp WHERE id_cliente = :id";
        $ps = $cn->prepare($sql);
        $ps->bindValue(':nom', $cliente->getNombre());
        $ps->bindValue(':correo', $cliente->getCorreo());
        $ps->bindValue(':tel', $cliente->getTelefono());
        $ps->bindValue(':emp', $cliente->getEmpresa());
        $ps->bindValue(':id', $cliente->getId_Cliente());
        $ps->execute();
    }

    public function borrar(Cliente $cliente) {
        $db = new DB();
        $cn = $db->conectar();
        $sql = "DELETE FROM cliente WHERE id_cliente = :id";
        $ps = $cn->prepare($sql);
        $ps->bindValue(':id', $cliente->getId_Cliente());
        $ps->execute();
    }
}
?>
