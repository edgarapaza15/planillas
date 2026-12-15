<?php
class Principal extends Controller {

  public function __construct() {
    parent::__construct();
  }

  public function buscarTrabajador($param = null){
    $q = $param[0];
    header('Content-Type: application/json; charset=utf-8');

    if (mb_strlen($q) < 2) {
        echo json_encode([]);
        exit;
    }
    
    $data = $this->model->search($q);
    $resultado = [];

    while ($row = $data->fetch_array(MYSQLI_ASSOC)) {
      $resultado[] = [
        'id_trabajador' => $row['id_trabajador'],
        'nombre'        => $row['nombre']
      ];
    }

    echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
    exit;
  }

  public function datos() {
    $idtrabajador = $_REQUEST['idtrabajador'];
    $nombre       = $_REQUEST['nombre'];
    $cargo        = $_REQUEST['cargo'];
    $fecinicio    = $_REQUEST['fecinicio'];
    $fecfinal     = $_REQUEST['fecfinal'];

    $informacion = array(
      'idtrabajador' => $idtrabajador,
      'nombre' => $nombre,
      'cargo' => $cargo,
      'fecinicio' => $fecinicio,
      'fecfinal' => $fecfinal,
    );

    $datos = $this->model->buscarFechas($idtrabajador, $fecinicio, $fecfinal);
    $this->view->data = $datos;
    $this->view->info = $informacion;
    $this->view->Render('principal/listado');
  }

  public function render() {
    $this->view->Render('principal/index');
  }
}
