<?php
    require_once '../../datos/conexion.php';
    require_once '../../entidades/Proyecto.php';
    require_once '../../interfaces/IProyecto.php';

    class LProyecto implements IProyecto {
        public function cargar(){
            $db = new DB();
            $cn = $db->conectar();
            $sql = "SELECT * FROM proyecto";
            $ps = $cn->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();
            $proyectos = array();
            foreach($filas as $f){
                $pro = new Proyecto();
                $pro->setId_Proyecto($f[0]);
                $pro->setNombre_Proyecto($f[1]);
                $pro->setDescripcion($f[2]);
                $pro->setEstado($f[3]);
                $pro->setFecha_Inicio($f[4]);
                $pro->setFecha_Fin($f[5]);
                array_push($proyectos, $pro);
            }
            return $proyectos;
        }
        public function guardar(Proyecto $proyecto){
            $db = new DB();
            $cn = $db->conectar();
            $sql = "INSERT INTO proyecto (nombre_proyecto, descripcion, estado, fecha_inicio, fecha_fin) VALUES (:nom, :desc, :est, :inicio, :fin)";
            $ps = $cn->prepare($sql);
            $ps->bindValue(':nom', $proyecto->getNombre_Proyecto());
            $ps->bindValue(':desc', $proyecto->getDescripcion());
            $ps->bindValue(':est', $proyecto->getEstado());
            $ps->bindValue(':inicio', $proyecto->getFecha_Inicio());
            $ps->bindValue(':fin', $proyecto->getFecha_Fin());
            $ps->execute();
        }
        public function modificar(Proyecto $proyecto){
            $db = new DB();
            $cn = $db->conectar();
            $sql = "UPDATE proyecto SET nombre_proyecto = :nom, descripcion = :descr , estado = :est, fecha_inicio = :inicio,fecha_fin = :fin WHERE id_proyecto = :id";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':nom', $proyecto->getNombre_Proyecto());
            $ps->bindParam(':descr', $proyecto->getDescripcion());
            $ps->bindParam(':est', $proyecto->getEstado());
            $ps->bindParam(':inicio', $proyecto->getFecha_Inicio());
            $ps->bindParam(':fin', $proyecto->getFecha_Fin());
            $ps->bindParam(':id', $proyecto->getId_Proyecto());
            $ps->execute();
        }

        public function borrar(Proyecto $proyecto){
            $db = new DB();
            $cn = $db->conectar();
            $sql = "DELETE FROM proyecto WHERE id_proyecto=:id";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':id', $proyecto->getId_Proyecto());
            $ps->execute();
        }
    }
?>
