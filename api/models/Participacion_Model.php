<?php
require_once('../config/conexion.php');

class Participacion_Model {

    // Todos
    public function todos(){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "SELECT * FROM participaciones";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    // Uno
    public function uno($id_participacion){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "SELECT * FROM participaciones WHERE id_participacion = $id_participacion";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    // Insertar
    public function insertar($id_empleado, $id_proyecto, $rol, $horas_asignadas){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "INSERT INTO participaciones(id_empleado, id_proyecto, rol, horas_asignadas)
                   VALUES('$id_empleado', '$id_proyecto', '$rol', '$horas_asignadas')";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    // Actualizar
    public function actualizar($id_participacion, $id_empleado, $id_proyecto, $rol, $horas_asignadas){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "UPDATE participaciones SET
                    id_empleado='$id_empleado',
                    id_proyecto='$id_proyecto',
                    rol='$rol',
                    horas_asignadas='$horas_asignadas'
                   WHERE id_participacion='$id_participacion'";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    // Eliminar
    public function eliminar($id_participacion){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "DELETE FROM participaciones WHERE id_participacion = $id_participacion";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }
}
?>