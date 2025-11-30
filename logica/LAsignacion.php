<?php
require_once '../../datos/conexion.php';
require_once '../../entidades/Asignacion.php';
require_once '../../interfaces/IAsignacion.php';

class LAsignacion implements IAsignacion {
    public function cargar(){
        $db = new DB();
        $cn = $db->conectar();
        $sql = "SELECT * FROM asignacion";
        $ps = $cn->prepare($sql);
        $ps->execute();
        $filas = $ps->fetchAll();
        $asignaciones = array();
        foreach($filas as $f){
            $asg = new Asignacion();
            $asg->setId_Asignacion($f[0]);
            $asg->setId_Cliente($f[1]);
            $asg->setId_Proyecto($f[2]);
            $asg->setFecha_Asignacion($f[3]);
            array_push($asignaciones, $asg);
        }
        return $asignaciones;
    }

    public function guardar(Asignacion $asignacion){
        $db = new DB();
        $cn = $db->conectar();
        $sql = "INSERT INTO asignacion (id_cliente, id_proyecto) VALUES (:cliente, :proyecto)";
        $ps = $cn->prepare($sql);
        $ps->bindValue(':cliente', $asignacion->getId_Cliente());
        $ps->bindValue(':proyecto', $asignacion->getId_Proyecto());
        $ps->execute();
    }

    public function modificar(Asignacion $asignacion){
        $db = new DB();
        $cn = $db->conectar();
        $sql = "UPDATE asignacion SET id_cliente = :cliente, id_proyecto = :proyecto WHERE id_asignacion = :id";
        $ps = $cn->prepare($sql);
        $ps->bindParam(':cliente', $asignacion->getId_Cliente());
        $ps->bindParam(':proyecto', $asignacion->getId_Proyecto());
        $ps->bindParam(':id', $asignacion->getId_Asignacion());
        $ps->execute();
    }

    public function borrar(Asignacion $asignacion){
        $db = new DB();
        $cn = $db->conectar();
        $sql = "DELETE FROM asignacion WHERE id_asignacion = :id";
        $ps = $cn->prepare($sql);
        $ps->bindParam(':id', $asignacion->getId_Asignacion());
        $ps->execute();
    }
}
?>
