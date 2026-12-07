<?php
session_start();

class App
{
  function __construct()
  {
    //echo "<p>Nueva APP</p>";
    $url = isset($_GET['url']) ? $_GET['url'] : '';
    $url = rtrim($url, '/');
    $url = explode('/', $url);
    
    // Verificar si el usuario está autenticado (sesión activa)
    $isAuthenticated = isset($_SESSION['katari']) && !empty($_SESSION['katari']);

    if ($isAuthenticated) {
      //echo "Session iniciada";
      if (empty($url[0])) {
        $archivoController = "controller/main.php";
        require_once $archivoController;
        $controller = new Main();
        $controller->loadModel('main');
        $controller->render();
        return false;
      }

      #echo "con parametros";
      $archivoController = "controller/" . $url[0] . ".php";
      if (file_exists($archivoController)) {
        //echo "Si existe";
        require_once $archivoController;
        $controller = new $url[0];
        $controller->loadModel($url[0]);

        if (!empty($url[1])) {
                //echo "Metodo:".$url[1];
                $nparam = count($url);

                if ($nparam > 2) {
                    $param = array();
                    for ($i = 2; $i < $nparam; $i++) {
                        array_push($param, $url[$i]);
                    }
                    //var_dump($param);
                    $controller->{$url[1]}($param[0]);
                } else {
                    //echo "no hay parametros";
                    $controller->{$url[1]}();   
                }
        } else {
          //echo "Sin Metodo";
          $controller->render();
        }
      } else {
        //echo "no existe";
        require "controller/error.php";
        $controller = new ErrorGeneral();
        $controller->render();
      }
    }else{
      //echo "NO AUTENTICADO";
      #echo "Session NO iniciada";
      if (empty($url[0])) {
        #echo "URL vacia";
        $archivoController = "controller/login.php";
        require_once $archivoController;
        $controller = new Login();
        $controller->loadModel('login');
        $controller->render();
        return false;
      }
      
      #echo "Segundo: ".$url[1];
      if (isset($url[1]) && $url[1] == "user") {
        $archivoController = "controller/login.php";
        require_once $archivoController;
        $controller = new Login;
        $controller->loadModel('login');
        $controller->user();
        //$controller->render();
      } else {
        #echo "nada";
        header("location: " . constant('URL'));
      }
      
    }
  }
}
