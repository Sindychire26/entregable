<?php
    require_once '../../entidades/Proyecto.php';

    interface IProyecto {
        public function cargar();
        public function guardar(Proyecto $proyecto);
        public function modificar(Proyecto $proyecto);
        public function borrar(Proyecto $proyecto);
    }
?>

