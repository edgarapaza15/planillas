<?php
class Login extends Controller
{

    function __construct()
    {
        parent::__construct();
    }

    function user()
    {
        $user = trim($_POST['usuario'] ?? '');
        $pass = $_POST['passwd'] ?? '';

        $data = $this->model->ValidarUsuario($user);

        // Usuario inexistente o contraseña incorrecta: se comprueba ANTES de crear la sesión
        if (!$data || !password_verify($pass, $data['passwd'])) {
            $this->view->mensaje = "Usuario o contraseña incorrecta";
            $this->view->Render('login/index');
            return;
        }

        // Usuario deshabilitado
        if ($data['chkusu'] != 1) {
            $this->view->mensaje = "Usuario deshabilitado";
            $this->view->Render('login/index');
            return;
        }

        $roles = [0 => 'personal', 1 => 'admin', 2 => 'viewer'];
        if (!isset($roles[$data['nivusu']])) {
            $this->view->mensaje = "Nivel de usuario no válido";
            $this->view->Render('login/index');
            return;
        }

        // La sesión ya está abierta (app.php): solo se cambia su ID
        session_regenerate_id(true);

        $_SESSION['tipo']   = $roles[$data['nivusu']];
        $_SESSION['katari'] = $data['personal'];
        $_SESSION['idper']  = $data['idpersonal'];

        $this->model->bitacora($data['idpersonal'], date('Y-m-d'), date('H:i:s'), 'Ingreso', $_SERVER['REMOTE_ADDR']);

        header('Location: ' . constant('URL') . 'main/');
        exit; // sin exit, PHP sigue ejecutando después de la redirección
    }

    function salir()
    {
        $hora = date('H:i:s');
        $fecha = date('Y-m-d');
        if($this->model->bitacoraSalir($_SESSION['idper'], $hora, $fecha)){
            $this->view->mensaje = "no pudo actualizar la bitacora de salida";
        }
        
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();

        header('Location: ' . constant('URL'));
        exit;
    }
    function render()
    {
        $this->view->Render('login/index');
    }
    public function getIp()
    {
        echo $_SERVER['REMOTE_ADDR'] . '<br>';
        //echo var_dump($_SERVER).'<br>';
        foreach ($_SERVER as $clave => $valor) {
            echo "$clave => $valor<br>";
        }
        $this->model->bitacora($_SESSION['idper'], date('Y-m-d'), date('H:i:s'), 'Ingreso al sistema', $_SERVER['REMOTE_ADDR']);

    }

}
