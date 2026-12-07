<?php require ('views/header.php'); ?>
<link rel="stylesheet" href="<?php echo constant('URL'); ?>public/css/login.css">
<div class="container full">
  <div class="grid-x large-up-2">
    <div class="cell formulario">
      <form method="POST" action="<?php echo constant('URL') ?>login/user" class="form-z">
        <div class="row">
          <h3 class="text-center">Bienvenido</h3>
          <div class="small-12 columns">
            <label>Usuario
              <input type="text" name="usuario" id="usuario" placeholder="" value="edgar">
            </label>
          </div>
          <div class="small-12 columns">
            <label>Contraseña
              <input type="password" name="passwd" id="passwd" placeholder="***" value="edgar">
            </label>
            <button type="submit" class="button">INGRESAR</button>
          </div>
        </div>
      </form>
      <small class="copyright">
        <span class=""> ©
          <script>
            document.write(new Date().getFullYear())

            //OBTENCION DE IP CON JAVASCRIPT PRUEBA
            // $.getJSON('https://api.ipify.org?format=json', function (data) {
            //   console.log(data.ip);
            // });
            // $.getJSON("http://ip-api.com/json/?callback=?", function (data) {
            //   console.log(data);
            //   $('#IP_Address').append("Your IP: " + data.query);
            //   $('#Country').append("Your Country: " + data.country);
            //   $('#City').append("Your City: " + data.city);
            // });
            // //OBTENCION DE IP CON JAVASCRIPT PRUEBA END
          </script>2024 KATARI SOFTWARE
        </span>
        Copyrigth Katari. Inc.
      </small>
    </div>
    <div class="cell imagen-z">
      <img src="https://www.tramites.transportespuno.gob.pe/img/mesadepartes.png" alt="">
    </div>
  </div>
</div>


<?php //require ('views/footer.php'); ?>