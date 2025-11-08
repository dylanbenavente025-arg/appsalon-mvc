<?php

namespace Controllers;

use Model\AdminCita;
use MVC\Router;

class AdminController {
    public static function index( Router $router ){
        if(!isset($_SESSION)) {
            session_start();
        }

        isAdmin();

        $fecha = date('Y-m-d');
        if (isset($_GET['fecha'])){ // Comprobacion de que $_GET['fecha'] tiene datos
            $fechaSeleccionada = s($_GET['fecha']) ?? ''; // Asignacion sanitizada a $fechaSeleccionada, el placeholder es para evitar posibles errores pero creo que sobra
 
            // Comprobacion de que la fecha es valida
            $fechaCheck= explode('-', $fechaSeleccionada); 
            $fechaCheck = checkdate($fechaCheck[1],$fechaCheck[2],$fechaCheck[0]);
            
            if (isset($fechaSeleccionada) && $fechaCheck){
                $fecha = $fechaSeleccionada;
            } else {
                header('location: /404');
            }
        }

        // Consultar la BD
        $consulta = "SELECT citas.id, citas.hora, CONCAT( usuarios.nombre, ' ', usuarios.apellido) as cliente, ";
        $consulta .= " usuarios.email, usuarios.telefono, servicios.nombre as servicio, servicios.precio  ";
        $consulta .= " FROM citas  ";
        $consulta .= " LEFT OUTER JOIN usuarios ";
        $consulta .= " ON citas.usuarioId=usuarios.id  ";
        $consulta .= " LEFT OUTER JOIN citasservicios ";
        $consulta .= " ON citasservicios.citaId=citas.id ";
        $consulta .= " LEFT OUTER JOIN servicios ";
        $consulta .= " ON servicios.id=citasservicios.servicioId ";
        $consulta .= " WHERE fecha = '{$fecha}' ";

        $citas = AdminCita::SQL($consulta);

        $router->render('admin/index', [
            'nombre' => $_SESSION['nombre'],
            'citas' => $citas,
            'fecha' => $fecha
        ]);
    }
}

?>