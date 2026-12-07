<?php
class Opciones extends Controller
{
    function __construct()
    {
        parent::__construct();
    }

    function opt($num) {
      echo "Llegado: ".$num;
      
      $this->view->Render('opciones/index');
    }

    function render()
    {
      $this->view->Render('opciones/index');
    }
}
