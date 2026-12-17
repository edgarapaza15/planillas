<?php require ('views/headerSesion.php'); ?>

<style>
  .nuevo{
   color: #ff0000; 
   font-size: 11px;
   padding-bottom: 10px;
   padding-right: 10px;
  }
</style>

<div class="container">

  <div class="row">
    <h4>Menu de opciones:</h4>
  </div>
    <div class="row">
      <div class="columns small-6 large-6">
        <div class="card text-center">
          <div class="card-divider">
            <span class="nuevo">Nuevo</span>
            Imprimir Planillas por Fecha
          </div>
          <div class="card-section">
            <img src="<?php echo constant('URL');?>public/img/calendario.jpg" alt="Imagen de Fechas" width="40%">
            <br>
            <a href="<?php echo constant('URL');?>principal" class="button"> Ingresar >> </a>
          </div>
        </div>
      </div>
      <div class="columns small-6 large-6">
        <div class="card text-center">
          <div class="card-divider">
            <span class="nuevo">Nuevo</span>
            Imprimir Planillas por Cargo
          </div>
          <div class="card-section">
            pronto
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="columns medium-6 large-6">
        <div class="card text-center">
          <div class="card-divider">
            Constancia de pagos y Remuneraciones
          </div>
          <div class="card-section">
            <img src="<?php echo constant('URL') ?>public/img/director.png" alt="" width="300px">
            <br>
            <a class="button" href="<?php echo constant('URL') ?>main/inicio"> Ingresar >> </a>
          </div>
        </div>
      </div>
      <div class="columns medium-6 large-6">
        <div class="card text-center">
          <div class="card-divider">
            Constancia de FONAVI
          </div>
          <div class="card-section">
            <img src="<?php echo constant('URL') ?>public/img/casa.png" alt="" width="300px">
            <br>
            <a class="button" href="<?php echo constant('URL') ?>main/inicio"> Ingresar >> </a>
          </div>
        </div>
      </div>
    </div>

        
        <div class="cell grid-x align-spaced">
            <div class="cards">
                <div class="grid-x">
                    <div class="cell imagenes-z">
                        
                            
                        </a>
                    </div>
                    <div class="cell texto-z text-1 text-center">
                        <p>CONSTANCIA CERTIFICADA DE PAGOS DE REMUNERACIONES Y DESCUENTOS DE ACUERDO A LAS PLANILLAS UNICAS DE PAGO DE REMUNERACIONES CONSTA LOS SERVICIOS PRESTADOS</p>
                    </div>
                </div>
            </div>
            <div class="cards">
                <div class="grid-x">
                    <div class="cell imagenes-z">
                        
                            
                        </a>
                    </div>
                    <div class="cell texto-z text-2 text-center">
                        <p>CONSTANCIA CERTIFICADA DE PAGOS DE APORTACIONES AL FONAVI</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
