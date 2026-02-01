<?php 

namespace Controllers;

use MVC\Router;

class CitaController {

    public static function index(Router $router){
        isAuth();
        $alertas = [];
        $router->render('cita/index', [
            'nombre' => $_SESSION['nombre'],
            'id' => $_SESSION['id'],
            'alertas' => $alertas         
        ]);

        
    }
}