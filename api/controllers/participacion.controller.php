<?php

error_reporting(0);
require_once('../models/participacion.models.php');

$participacion = new Participacion_Model();

switch($_GET["op"]){

    case "todos":
        $datos = $participacion->todos();
        while($fila = mysqli_fetch_assoc($datos)){
            $todos[] = $fila;
        }
        echo json_encode($todos);
    break;

    case "uno":
        $id_participacion = $_POST["id_participacion"];
        $datos = $participacion->uno($id_participacion);
        $uno = mysqli_fetch_assoc($datos);
        echo json_encode($uno);
    break;

    case "insertar":
        $id_empleado = $_POST["id_empleado"];
        $id_proyecto = $_POST["id_proyecto"];
        $rol = $_POST["rol"];
        $horas_asignadas = $_POST["horas_asignadas"];

        $datos = $participacion->insertar($id_empleado, $id_proyecto, $rol, $horas_asignadas);
        echo json_encode($datos);
    break;

    case "actualizar":
        $id_participacion = $_POST["id_participacion"];
        $id_empleado = $_POST["id_empleado"];
        $id_proyecto = $_POST["id_proyecto"];
        $rol = $_POST["rol"];
        $horas_asignadas = $_POST["horas_asignadas"];

        $datos = $participacion->actualizar($id_participacion, $id_empleado, $id_proyecto, $rol, $horas_asignadas);
        echo json_encode($datos);
    break;

    case "eliminar":
        $id_participacion = $_POST["id_participacion"];
        $datos = $participacion->eliminar($id_participacion);
        echo json_encode($datos);
    break;

    default:
        break;
}

?>