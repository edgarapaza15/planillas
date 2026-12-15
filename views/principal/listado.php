<?php require ('views/headerSesion.php');
$datos = $this->data;
$info = $this->info;
extract($info);


?>

<div class="grid-container fluid">
  <div class="grid-x">
    <div class="cell small-12 medium-8">
      <div class="card">
        <div class="card-section">
            <h5 class="text-center" style="margin-bottom: 1rem; color: #1779ba;">
                Datos del Trabajador
            </h5>

            <dl class="grid-x grid-margin-x">
                <dt class="cell small-4 medium-3 text-right" style="font-weight: 600; color: #555;">
                    ID Trabajador:
                </dt>
                <dd class="cell small-8 medium-9" style="margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($idtrabajador ?? ''); ?>
                </dd>

                <dt class="cell small-4 medium-3 text-right" style="font-weight: 600; color: #555;">
                    Nombre:
                </dt>
                <dd class="cell small-8 medium-9" style="margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($nombre ?? ''); ?>
                </dd>

                <dt class="cell small-4 medium-3 text-right" style="font-weight: 600; color: #555;">
                    Cargo:
                </dt>
                <dd class="cell small-8 medium-9" style="margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($cargo ?? ''); ?>
                </dd>

                <dt class="cell small-4 medium-3 text-right" style="font-weight: 600; color: #555;">
                    Fecha Inicio:
                </dt>
                <dd class="cell small-8 medium-9" style="margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($fecinicio ?? ''); ?>
                </dd>

                <dt class="cell small-4 medium-3 text-right" style="font-weight: 600; color: #555;">
                    Fecha Final:
                </dt>
                <dd class="cell small-8 medium-9" style="margin-bottom: 0.5rem;">
                    <?php echo htmlspecialchars($fecfinal ?? ''); ?>
                </dd>
            </dl>
        </div>
      </div>   
    </div>
    <div class="cell small-12 medium-4">
         <a href="<?php echo constant('URL')."impresion2/pdf/".$idtrabajador."/".$fecinicio."/".$fecfinal;?>" class="button warning" target="_blank">Imprimir</a>

         <a href="<?php echo constant('URL');?>principal" class="button">Regresar a principal</a>
    </div>
  </div>
  <div class="grid-x grid-margin-x">
    <div class="cell small-12 medium-12">
      <table class="hover stack">
        <thead>
            <tr>
                <th class="section-title" colspan="5">Datos Personales</th>
                <th class="section-title" colspan="4">Datos Laborales</th>
                <th class="section-title" colspan="4">Remuneraciones</th>
                <th class="section-title" colspan="3">Aportes</th>
                <th class="section-title" colspan="5">Otros Datos</th>
            </tr>
            <tr>
                <!-- Datos Personales -->
                <th>Nombres</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <!-- Datos Laborales -->
                <th>SPDAT1</th>
                <th>SPDAT2</th>
                <th>Cargo</th>
                <th>ID Cargo</th>
                <!-- Remuneraciones -->
                <th>Rem. Básica</th>
                <th>Rem. Unificada</th>
                <th>DS 276</th>
                <th>Rem. Otros</th>
                <!-- Aportes -->
                <th>Ley 19990</th>
                <th>Ley 20530</th>
                <th>AFP</th>
                <!-- Otros -->
                <th>IPSS</th>
                <th>FONAVI</th>
                <th>Moneda</th>
                <th>Trabajador</th>
                <th>MUC</th>
                <th>VET</th>
            </tr>
        </thead>
        <tbody>
          <?php
          while ($row = $datos->fetch_array(MYSQLI_ASSOC)) {
          ?>
            <tr>
                <td><?php echo $row['nombres']; ?></td>
                <td><?php echo $row['ap']; ?></td>
                <td><?php echo $row['am']; ?></td>
                <td><?php echo $row['spdat1']; ?></td>
                <td><?php echo $row['spdat2']; ?></td>
                <td><?php echo $row['cargo']; ?></td>
                <td><?php echo $row['id_cargo']; ?></td>
                <td><?php echo $row['rembasica']; ?></td>
                <td><?php echo $row['remunifi']; ?></td>
                <td><?php echo $row['ds276']; ?></td>
                <td><?php echo $row['remotros']; ?></td>
                <td><?php echo $row['ley19990']; ?></td>
                <td><?php echo $row['ley20530']; ?></td>
                <td><?php echo $row['afp']; ?></td>
                <td><?php echo $row['ipss']; ?></td>
                <td><?php echo $row['fonavi']; ?></td>
                <td><?php echo $row['moneda']; ?></td>
                <td><?php echo $row['trabajador']; ?></td>
                <td><?php echo $row['muc']; ?></td>
                <td><?php echo $row['vet']; ?></td>
            </tr>
          <?php }?>
        </tbody>
    </table>

    </div>    
  </div>
</div>

<?php require ('views/footer.php');?>