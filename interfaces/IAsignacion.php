<?php
    require_once '../../entidades/Asignacion.php';
    interface IAsignacion{

        public function cargar();
        public function guardar(Asignacion $asignacion);
        public function modificar(Asignacion $asignacion);
        public function borrar(Asignacion $asignacion);
    }
?>