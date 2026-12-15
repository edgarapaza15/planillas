<?php
class PrincipalModel extends Model
{
  function __construct()
  {
    parent::__construct();
  }
  public function search($valor){
    $sql = "SELECT id_trabajador, nombrec AS nombre FROM view_trabajadores_planilla WHERE nombrec LIKE '%$valor%' ORDER BY nombrec ASC LIMIT 15;";
    $res = $this->conn->ConsultaCon($sql);
    return $res;
  }

  public function buscarFechas($idtrabajador, $fecinicio, $fecfinal) {
    $sql = "SELECT * FROM planilla WHERE id_trabajador = $idtrabajador AND spdat1 >= '$fecinicio' and spdat2 <= '$fecfinal';";
    $res = $this->conn->ConsultaCon($sql);
    return $res;
  }
}
