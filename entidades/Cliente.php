<?php
class Cliente {
    private $id_cliente;
    private $nombre;
    private $correo;
    private $telefono;
    private $empresa;
    private $fecha_registro;

    public function getId_Cliente(){
        return $this->id_cliente;
    }
    public function setId_Cliente($id_cliente){
        $this->id_cliente = $id_cliente;
    }
    public function getNombre(){
        return $this->nombre;
    }
    public function setNombre($nombre){
        $this->nombre = $nombre;
    }
    
    public function getCorreo(){
        return $this->correo;
    }
    public function setCorreo($correo){
        $this->correo = $correo;
    }
    
    public function getTelefono(){
        return $this->telefono;
    }
    public function setTelefono($telefono){
        $this->telefono = $telefono;
    }

    public function getEmpresa(){
        return $this->empresa;
    }
    public function setEmpresa($empresa){
        $this->empresa = $empresa;
    }

    public function getFecha_Registro(){
        return $this->fecha_registro;
    }
    public function setFecha_Registro($fecha_registro){
        $this->fecha_registro = $fecha_registro;
    }

}
