<?php
require_once('../config/conexion.php');

class Empleado_Model {

    // Seleccionar todos
    public function todos(){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "SELECT * FROM empleados";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    // Seleccionar uno
    public function uno($id_empleado){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "SELECT * FROM empleados WHERE id_empleado = $id_empleado";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    // Insertar
    public function insertar($nombres, $apellidos, $correo, $telefono, $fecha_ingreso){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "INSERT INTO empleados(nombres, apellidos, correo, telefono, fecha_ingreso)
                   VALUES('$nombres', '$apellidos', '$correo', '$telefono', '$fecha_ingreso')";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    // Actualizar
    public function actualizar($id_empleado, $nombres, $apellidos, $correo, $telefono, $fecha_ingreso){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "UPDATE empleados SET 
                    nombres = '$nombres',
                    apellidos = '$apellidos',
                    correo = '$correo',
                    telefono = '$telefono',
                    fecha_ingreso = '$fecha_ingreso'
                   WHERE id_empleado = '$id_empleado'";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    // Eliminar
    public function eliminar($id_empleado){
        $con = new Clase_Conectar();
        $con = $con->Procedimiento_Conectar();
        $cadena = "DELETE FROM empleados WHERE id_empleado = $id_empleado";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }
}
?>