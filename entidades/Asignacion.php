<?php
class Asignacion {
    private $id_asignacion;
    private $id_cliente;
    private $id_proyecto;
    private $fecha_asignacion;
    public function getId_Asignacion(){
        return $this->id_asignacion;
    }
    public function setId_Asignacion($id_asignacion){
        $this->id_asignacion = $id_asignacion;
    }

    public function getId_Cliente(){
        return $this->id_cliente;
    }
    public function setId_Cliente($id_cliente){
        $this->id_cliente = $id_cliente;
    }

    public function getId_Proyecto(){
        return $this->id_proyecto;
    }
    public function setId_Proyecto($id_proyecto){
        $this->id_proyecto = $id_proyecto;
    }

    public function getFecha_Asignacion(){
        return $this->fecha_asignacion;
    }
    public function setFecha_Asignacion($fecha_asignacion){
        $this->fecha_asignacion = $fecha_asignacion;
    }
}
?>
