<?php
class Proyecto {
    private $id_proyecto;
    private $nombre_proyecto;
    private $descripcion;
    private $estado;
    private $fecha_inicio;
    private $fecha_fin;

    public function getId_Proyecto(){
        return $this->id_proyecto;
    }
    public function setId_Proyecto($id_proyecto){
        $this->id_proyecto = $id_proyecto;
    }

    public function getNombre_Proyecto(){
        return $this->nombre_proyecto;
    }
    public function setNombre_Proyecto($nombre_proyecto){
        $this->nombre_proyecto = $nombre_proyecto;
    }

    public function getDescripcion(){
        return $this->descripcion;
    }
    public function setDescripcion($descripcion){
        $this->descripcion = $descripcion;
    }

    public function getEstado(){
        return $this->estado;
    }
    public function setEstado($estado){
        $this->estado = $estado;
    }

    public function getFecha_Inicio(){
        return $this->fecha_inicio;
    }
    public function setFecha_Inicio($fecha_inicio){
        $this->fecha_inicio = $fecha_inicio;
    }

    public function getFecha_Fin(){
        return $this->fecha_fin;
    }
    public function setFecha_Fin($fecha_fin){
        $this->fecha_fin = $fecha_fin;
    }
}
?>
