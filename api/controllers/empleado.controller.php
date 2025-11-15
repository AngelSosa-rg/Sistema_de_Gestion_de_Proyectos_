<?php

error_reporting(0);
require_once('../models/empleado.models.php');

$empleado = new Empleado_Model();

switch($_GET["op"]){

    case "todos":
        $datos = $empleado->todos();
        $todos = [];
        while($fila = mysqli_fetch_assoc($datos)){
            $todos[] = $fila;
        }
        echo json_encode($todos);
    break;

    case "uno":
        $id_empleado = $_POST["EmpleadoId"];
        $datos = $empleado->uno($id_empleado);
        $uno = mysqli_fetch_assoc($datos);
        echo json_encode($uno);
    break;

    case "insertar":
        $nombres = $_POST["Nombres"];
        $apellidos = $_POST["Apellidos"];
        $cargo = $_POST["Cargo"];

        $datos = $empleado->insertar($nombres, $apellidos, $cargo);
        echo json_encode($datos);
    break;

    case "actualizar":
        $id_empleado = $_POST["EmpleadoId"];
        $nombres = $_POST["Nombres"];
        $apellidos = $_POST["Apellidos"];
        $cargo = $_POST["Cargo"];

        $datos = $empleado->actualizar($id_empleado, $nombres, $apellidos, $cargo);
        echo json_encode($datos);
    break;

    case "eliminar":
        $id_empleado = $_POST["EmpleadoId"];
        $datos = $empleado->eliminar($id_empleado);
        echo json_encode($datos);
    break;

}

?>
