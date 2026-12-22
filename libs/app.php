<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,                 // la cookie dura mientras el navegador esté abierto
        'path'     => '/planilla/',
        'httponly' => true,              // JavaScript no puede leer la cookie
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']), // true cuando uses https
    ]);
    session_start();
}

class App
{
    function __construct()
    {
        #echo "<p>Nueva APP</p>";
        $url = $_GET['url'] ?? '';          // si no viene "url", queda vacío
        $url = rtrim($url, '/');
        $url = explode('/', $url);

        if (!empty($_SESSION['katari'])) {
            #echo "Inicio de session";

            if (empty($url[0])) {

                $archivoController = "controller/login.php";
                require_once $archivoController;
                $controller = new Login;
                $controller->loadModel('login');
                $controller->render();
                return false;
            }

            #echo "con parametros";
            $archivoController = "controller/" . $url[0] . ".php";

            if (file_exists($archivoController)) {
                #echo "Si existe";
                require_once $archivoController;
                $controller = new $url[0];
                $controller->loadModel($url[0]);

                # numero de elementos del arreglo
                $nparam = sizeof($url);

                if ($nparam > 1) {
                  if (!method_exists($controller, $url[1])) {
                    require_once "controller/error.php";
                    (new ErrorGeneral())->render();
                    return;
                  }
                    if ($nparam > 2) {
                        $param = [];
                        for ($i = 2; $i < $nparam; $i++) {
                            array_push($param, $url[$i]);
                        }
                        $controller->{$url[1]}($param);
                    } else {
                        $controller->{$url[1]}();
                    }
                } else {
                    $controller->render();
                }
            } else {
                #echo "no existe";
                require "controller/error.php";
                $controller = new ErrorGeneral();
                $controller->render();
            }
        } else {
            #echo "No se ha logueado";
            if (empty($url[0])) {
                #echo "URL vacia";
                $archivoController = "controller/inicio.php";
                require_once $archivoController;
                $controller = new Inicio;
                $controller->loadModel('main');
                $controller->render();
                return false;
            }

            // Rutas permitidas sin sesión: inicio/login (formulario) y login/user (validación)
            $ruta = $url[0] . '/' . ($url[1] ?? '');

            if ($ruta === 'inicio/login' || $ruta === 'login/user') {
                require_once "controller/login.php";
                $controller = new Login;
                $controller->loadModel('login');

                if ($ruta === 'login/user') {
                    $controller->user();
                } else {
                    $controller->render();
                }
            } else {
                header("location: " . constant('URL'));
                exit;
            }
        }
    }

}
