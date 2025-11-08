<?php

namespace Controllers;
use MVC\Router;

class CitaController {

    public static function index( Router $router ) {

        if(!isset($_SESSION['login'])) {
            header('Location: /'); // Redirige al login si no ha iniciado sesión
            exit(); // Es importante detener la ejecución del código después de redirigir
        }

        $router->render('cita/index', [
            // 3. Pasa el nombre y el id a la vista.
            'nombre' => $_SESSION['nombre'] ?? '', // Usar el operador de fusión de null por seguridad
            'id' => $_SESSION['id'] ?? ''
        ]);

    }

}

?>