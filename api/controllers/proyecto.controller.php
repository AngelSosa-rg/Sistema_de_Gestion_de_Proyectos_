<?php

error_reporting(0);
require_once('../models/proyecto.models.php');

$proyecto = new Proyecto_Model();

switch($_GET["op"]){

    case "todos":
        $datos = $proyecto->todos();
        while($fila = mysqli_fetch_assoc($datos)){
            $todos[] = $fila;
        }
        echo json_encode($todos);
    break;

    case "uno":
        $id_proyecto = $_POST["id_proyecto"];
        $datos = $proyecto->uno($id_proyecto);
        $uno = mysqli_fetch_assoc($datos);
        echo json_encode($uno);
    break;

    case "insertar":
        $nombre_proyecto = $_POST["nombre_proyecto"];
        $descripcion = $_POST["descripcion"];
        $fecha_inicio = $_POST["fecha_inicio"];
        $fecha_fin = $_POST["fecha_fin"];

        $datos = $proyecto->insertar($nombre_proyecto, $descripcion, $fecha_inicio, $fecha_fin);
        echo json_encode($datos);
    break;

    case "actualizar":
        $id_proyecto = $_POST["id_proyecto"];
        $nombre_proyecto = $_POST["nombre_proyecto"];
        $descripcion = $_POST["descripcion"];
        $fecha_inicio = $_POST["fecha_inicio"];
        $fecha_fin = $_POST["fecha_fin"];

        $datos = $proyecto->actualizar($id_proyecto, $nombre_proyecto, $descripcion, $fecha_inicio, $fecha_fin);
        echo json_encode($datos);
    break;

    case "eliminar":
        $id_proyecto = $_POST["id_proyecto"];
        $datos = $proyecto->eliminar($id_proyecto);
        echo json_encode($datos);
    break;

    default:
        break;
}

?>