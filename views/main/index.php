<?php require ('views/headerSesion.php'); ?>

<style>
  .nuevo{
   color: #ff0000; 
   font-size: 11px;
   padding-bottom: 10px;
   padding-right: 10px;
  }
  /* ===== Menú de opciones (views/main/index.php) ===== */

  .menu-opciones {
    width: 100%;
    padding-top: 2rem;
    padding-bottom: 2rem;
  }

  .menu-titulo {
    margin-bottom: 1.5rem;
    font-weight: 700;
    color: #003f67;
  }

  /* Todas las tarjetas de una fila con la misma altura */
  .menu-card {
    height: 100%;
    margin-bottom: 0;
    border: 1px solid #cbd5e1;
    border-top: 6px solid #1779ba;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
  }

  .menu-card .card-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1 0 auto;
    padding: 1.5rem;
  }

  /* Imágenes del mismo alto, sin deformarse */
  .menu-card img {
    height: 150px;
    width: auto;
    object-fit: contain;
    margin-bottom: 1.25rem;
  }

  .menu-card h2 {
    margin-bottom: 0.5rem;
    font-size: 1.3rem;
    font-weight: 700;
    line-height: 1.3;
    color: #0f172a;
  }

  .menu-card p {
    margin-bottom: 1.25rem;
    color: #334155;
  }

  /* margin-top: auto deja todos los botones a la misma altura */
  .menu-card .button {
    margin: auto 0 0;
    padding: 1rem;
    border-radius: 6px;
    font-size: 1.1rem;
    font-weight: 700;
  }

  /* Borde visible para quien navega con el teclado */
  .menu-card .button:focus-visible {
    outline: 4px solid #ffae00;
    outline-offset: 3px;
  }

  .menu-card .label {
    margin-bottom: 0.75rem;
    padding: 0.35rem 0.75rem;
    border-radius: 4px;
    font-size: 0.9rem;
    font-weight: 700;
  }

  /* Opción que todavía no está disponible */
  .menu-card.pendiente {
    border-top-color: #64748b;
    background: #f8fafc;
  }

  .menu-card.pendiente img {
    filter: grayscale(1);
    opacity: 0.6;
  }

  .menu-card .aviso {
    width: 100%;
    margin: auto 0 0;
    padding: 1rem;
    border: 2px dashed #64748b;
    border-radius: 6px;
    font-weight: 700;
    color: #334155;
  }
</style>

<div class="container">

  <main class="grid-container menu-opciones">
  <h1 class="h3 menu-titulo">Menú de opciones</h1>

  <div class="grid-x grid-margin-x grid-margin-y small-up-1 medium-up-2 large-up-3">

    <div class="cell">
      <div class="card menu-card text-center">
        <div class="card-section">
          <img src="<?php echo constant('URL'); ?>public/img/calendario.jpg" alt="">
          <span class="label success">Nuevo</span>
          <h2>Imprimir planillas por fecha</h2>
          <p>Busque a un trabajador y elija la fecha de inicio y la fecha final.</p>
          <a class="button expanded" href="<?php echo constant('URL'); ?>principal">Buscar por fecha</a>
        </div>
      </div>
    </div>

    <div class="cell">
      <div class="card menu-card text-center">
        <div class="card-section">
          <img src="<?php echo constant('URL'); ?>public/img/director.png" alt="">
          <h2>Constancia de pagos y remuneraciones</h2>
          <p>Vea el listado de personal e imprima su constancia.</p>
          <a class="button expanded" href="<?php echo constant('URL'); ?>main/inicio">Ver listado de personal</a>
        </div>
      </div>
    </div>

    <div class="cell">
      <div class="card menu-card pendiente text-center">
        <div class="card-section">
          <img src="<?php echo constant('URL'); ?>public/img/salario.png" alt="">
          <h2>Imprimir planillas por cargo</h2>
          <p>Esta opción todavía no se puede usar.</p>
          <div class="aviso">Disponible pronto</div>
        </div>
      </div>
    </div>

  </div>
  </main>

</div>

<?php require ('views/footer.php'); ?>