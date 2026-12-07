<?php require ('views/headerSesion.php');
//echo 'ID: '.$_SESSION['idper']. '----Nombre: '.$_SESSION['katari'].'-->'.$_SESSION['tipo'];
if($_SESSION['tipo']=='viewer'){
    header('location: ' . constant('URL') . 'main/');
}
?>
<link rel="stylesheet" href="<?php echo constant('URL') . 'public/css/planilla.css' ?>">
<div class="modal-overlay">
    <div class="modal">
        <div class="callout text-center">
            <h2 id="title-modal"></h2>
            <img src="" alt="modal-img" class="img-modal" id="img-modal">
            <p id="text-modal">Contenido de la ventana modal aquí</p>
            <a href="<?php echo constant('URL') . 'impresion/pdf/' . @$this->data['id']?>" class="pdf" id="pdf" target="_blank" style="display: none;">pdf</a>
            <button class="close-modal">Cerrar</button>
        </div>
    </div>
</div>

<div class="grid-container">
    <div class="grid-x">
        <div class="cell text-center titulo">
            <h4>Listado Previo del personal y Busqueda por fechas</h4>
            <p>Nombre del Trabajador</p>
            <p>tipo de Trabajador: </p>
        </div>
    </div>
    

    <script src="<?php echo constant('URL'); ?>public/js/planilla.js"></script>
</div>

<?php require ('views/footer.php'); ?>
