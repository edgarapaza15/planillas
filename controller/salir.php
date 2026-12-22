<?php

class Salir extends Controller
{

  function __construct()
  {
    parent::__construct();
  }

  function render()
  {
    if (!empty($_SESSION['idper'])) {
      $this->loadModel('login'); // la bitácora está en LoginModel
      $this->model->bitacoraSalir($_SESSION['idper'], date('H:i:s'), date('Y-m-d'));
    }
    $this->cerrarSesion();
    header('Location: ' . constant('URL'));
    exit;
  }

  function cerrarSesion() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $p = session_get_cookie_params();
      setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
  }
}
