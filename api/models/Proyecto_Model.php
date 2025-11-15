<?php
require_once('../config/conexion.php');

class Proyecto_Model {

    public function todos(){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "SELECT * FROM proyectos";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function uno($id_proyecto){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "SELECT * FROM proyectos WHERE id_proyecto = $id_proyecto";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function insertar($nombre_proyecto, $descripcion, $fecha_inicio, $fecha_fin){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "INSERT INTO proyectos(nombre_proyecto, descripcion, fecha_inicio, fecha_fin)
                   VALUES('$nombre_proyecto', '$descripcion', '$fecha_inicio', '$fecha_fin')";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function actualizar($id_proyecto, $nombre_proyecto, $descripcion, $fecha_inicio, $fecha_fin){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "UPDATE proyectos SET
                    nombre_proyecto='$nombre_proyecto',
                    descripcion='$descripcion',
                    fecha_inicio='$fecha_inicio',
                    fecha_fin='$fecha_fin'
                   WHERE id_proyecto='$id_proyecto'";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function eliminar($id_proyecto){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "DELETE FROM proyectos WHERE id_proyecto = $id_proyecto";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }
}
?>