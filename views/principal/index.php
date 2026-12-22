<?php require ('views/headerSesion.php'); ?>

<style>
  * { box-sizing: border-box; }

  body {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    background: #f0f2f5;
    margin: 0;
  }

  .buscador-container {
    max-width: 420px;
    margin: 2.5rem auto 0;
    padding: 0 1.25rem;
  }

  .buscador-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #65676b;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .buscador-input {
    width: 100%;
    padding: 12px 16px;
    font-size: 15px;
    border: 1px solid #dddfe2;
    border-radius: 8px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    background: #fff;
    margin-bottom: 12px;
  }

  .buscador-input:focus {
    border-color: #1877f2;
    box-shadow: 0 0 0 3px rgba(24, 119, 242, 0.15);
  }

  /* ---------- LIST BOX ---------- */
  .listbox {
    max-height: 280px;
    overflow-y: auto;
    border: 1px solid #dddfe2;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    padding: 6px;
    scrollbar-width: thin;
    scrollbar-color: #ccc transparent;
  }

  .listbox::-webkit-scrollbar { width: 8px; }
  .listbox::-webkit-scrollbar-thumb {
    background: #c4c7cc;
    border-radius: 4px;
  }
  .listbox::-webkit-scrollbar-track { background: transparent; }

  .listbox:empty {
    display: none;
  }

  /* ---------- OPCIÓN ---------- */
  .listbox-item {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s, transform 0.1s;
    user-select: none;
  }

  .listbox-item + .listbox-item {
    margin-top: 2px;
  }

  .listbox-item:hover {
    background: #f0f2f5;
  }

  .listbox-item:active {
    transform: scale(0.99);
  }

  .listbox-item.seleccionado {
    background: #e7f3ff;
    box-shadow: inset 0 0 0 2px #1877f2;
  }

  .listbox-item.seleccionado .listbox-nombre {
    color: #1877f2;
  }

  /* Avatar circular con iniciales */
  .listbox-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1877f2, #3b82f6);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    margin-right: 12px;
    flex-shrink: 0;
    letter-spacing: 0.5px;
  }

  .listbox-item.seleccionado .listbox-avatar {
    background: linear-gradient(135deg, #1877f2, #0a52b8);
  }

  .listbox-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
  }

  .listbox-nombre {
    font-size: 14px;
    font-weight: 600;
    color: #1c1e21;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    transition: color 0.15s;
  }

  .listbox-id {
    font-size: 12px;
    color: #65676b;
    margin-top: 2px;
  }

  /* ---------- SIN RESULTADOS ---------- */
  .listbox-vacio {
    padding: 20px;
    text-align: center;
    color: #65676b;
    font-size: 14px;
    cursor: default;
    list-style: none;
  }

  .listbox-vacio:hover { background: #fff; }

  /* ---------- SELECCIÓN ---------- */
  .seleccion {
    margin-top: 14px;
    padding: 14px 16px;
    background: #e7f3ff;
    border-left: 4px solid #1877f2;
    border-radius: 8px;
    font-size: 14px;
    color: #1c1e21;
    opacity: 0;
    transform: translateY(-4px);
    transition: opacity 0.25s, transform 0.25s;
    pointer-events: none;
  }

  .seleccion.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .seleccion strong {
    color: #1877f2;
    font-size: 15px;
  }
</style>

	<div class="grid-container fluid">
    <form action="<?php echo constant('URL');?>principal/datos" method="get">
	    <div class="grid-x grid-margin-x">
          <div class="cell small-12 medium-4">
            <div class="card">
              <div class="card-divider">
                <h3>Instrucciones:</h3>
              </div>
              <div class="card-section">
                <p>1. En la caja de texto, escribir el nombre o apellido del trabajador que quieres ver.  Se mostrará un listado con las conincidencias que encuentre, y debe hacerle click al nombre deseado.</p>
                <p>Aparecerá el nombre de la persona selecionada para ver e imprimir planilla</p>
                <p>2. Es OBLIGATORIO ingresar la fecha de inicio y final del trajador buscar.  Este mostrará la planilla entre las fechas que elija y tambien los calculos de planilla solamente de las fechas especificadas.</p>

              </div>
            </div>
          </div>
          <div class="cell small-12 medium-4">
            <div class="card">
              <div class="card-divider">
                Buscar personal
              </div>
              <div class="card-section">
                <form method="get" action="<?php echo constant('URL')."principal/buscarp"; ?>">
                  <table>
                    <tr>
                      <td>
                        <input type="text" name="txtnombre" id="txtnombre" class="form" placeholder="Ingrese nombre / apellido" autocomplete="off"/>
                        
                        <br>
                         <!-- List Box -->
                        <div class="listbox" id="resultado" role="listbox" aria-label="Trabajadores"></div>

                        <!-- Selección -->
                        <div class="seleccion" id="seleccionado"></div>
                      </td>
                    </tr>
                  </table>
                </form>
              </div>
            </div>
            
          </div>
          <div class="cell small-12 medium-4">
            <div class="card">
              <div class="card-divider">
                Fechas
              </div>
              <div class="card-section">
                <table>
                  <tr>
                    <th>Fecha Inicio</th>
                    <td><input type="date" name="fecinicio" id="fecinicio"></td>
                  </tr>
                  <tr>
                    <th>Fecha Final</th>
                    <td><input type="date" name="fecfinal" id="fecfinal"></td>
                  </tr>
                  <tr>
                    <td></td>
                    <td><button type="submit" class="button">Buscar Planilla</button></td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
      </div>
    </form>
	</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const txtnombre    = document.getElementById('txtnombre');
    const divResultado = document.getElementById('resultado');
    const divSeleccion = document.getElementById('seleccionado');

    let temporizador   = null;
    let peticionActual = null;
    let idSeleccionado = null;

    // ---- Debounce al escribir ----
    txtnombre.addEventListener('keyup', () => {
      const valor = txtnombre.value.trim();
      clearTimeout(temporizador);

      if (valor === '') {
        divResultado.innerHTML = '';
        return;
      }

      temporizador = setTimeout(() => buscar(valor), 300);
    });

    // ---- Consulta AJAX ----
    function buscar(valor) {
      if (peticionActual) peticionActual.abort();

      peticionActual = $.ajax({
        url: 'http://localhost/planilla/principal/buscarTrabajador/' + encodeURIComponent(valor),
        type: 'GET',
        dataType: 'json',
        success: (respuesta) => {
          renderLista(respuesta);
        },
        error: (xhr, status) => {
          if (status === 'abort') return;
          console.error('Error:', xhr.responseText);
          divResultado.innerHTML = '<div class="listbox-vacio">Error en la consulta</div>';
        },
        complete: () => { peticionActual = null; }
      });
    }

    // ---- Renderizar list box ----
    function renderLista(lista) {
      divResultado.innerHTML = '';

      if (!lista || lista.length === 0) {
        divResultado.innerHTML = '<div class="listbox-vacio">Sin resultados</div>';
        return;
      }

      lista.forEach((item) => {
        const iniciales = item.nombre
          .split(' ')
          .filter(Boolean)
          .slice(0, 2)
          .map(p => p.charAt(0).toUpperCase())
          .join('');

        const option = document.createElement('div');
        option.className = 'listbox-item';
        option.setAttribute('role', 'option');
        option.setAttribute('tabindex', '0');
        option.setAttribute('data-id', item.id_trabajador);
        option.setAttribute('data-nombre', item.nombre);

        if (idSeleccionado === String(item.id_trabajador)) {
          option.classList.add('seleccionado');
        }

        option.innerHTML =
          '<div class="listbox-avatar">' + iniciales + '</div>' +
          '<div class="listbox-info">' +
            '<span class="listbox-nombre">' + escapeHtml(item.nombre) + '</span>' +
            '<span class="listbox-id">ID: ' + escapeHtml(item.id_trabajador) + '</span>' +
          '</div>';

        divResultado.appendChild(option);
      });
    }

    // ---- Selección (delegación de eventos) ----
    divResultado.addEventListener('click', (e) => {
      const option = e.target.closest('.listbox-item');
      if (!option) return;
      seleccionar(option);
    });

    // Accesibilidad: Enter o Space selecciona
    divResultado.addEventListener('keydown', (e) => {
      if (e.key !== 'Enter' && e.key !== ' ') return;
      const option = e.target.closest('.listbox-item');
      if (!option) return;
      e.preventDefault();
      seleccionar(option);
    });

    function seleccionar(option) {
      const id     = option.getAttribute('data-id');
      const nombre = option.getAttribute('data-nombre');

      idSeleccionado = id;

      // Marcar visualmente
      divResultado.querySelectorAll('.listbox-item')
        .forEach(el => el.classList.remove('seleccionado'));
      option.classList.add('seleccionado');

      // Mostrar en el div de selección
      divSeleccion.innerHTML =
        '<input type="text" name="idtrabajador" id="idtrabajador" value="' + escapeHtml(id) + '">'+
        '<input type="text" name="nombre" id="nombre" value="' + escapeHtml(nombre) + '">';
      divSeleccion.classList.add('visible');
    }

    // ---- Escapar HTML ----
    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const divSeleccion = document.getElementById("seleccionado");

    // Hacer clickeable visualmente
    divSeleccion.style.cursor = "pointer";

    divSeleccion.addEventListener("click", function () {
      // Obtener el ID
      // Opción 1: desde el atributo data-id (recomendado)
      let id = this.dataset.id;
      alert(id);
      // Opción 2 (fallback): extraer del texto "(ID: 315)"
      if (!id) {
        const texto = this.textContent;
        const match = texto.match(/ID:\s*(\d+)/);
        if (!match) {
          alert("No se pudo obtener el ID");
          return;
        }
        id = match[1];
      }

      // Enviar por AJAX con Fetch
      fetch("consulta_cargo.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + encodeURIComponent(id)
      })
        .then((respuesta) => {
          if (!respuesta.ok) throw new Error("Error en la petición");
          return respuesta.text();
        })
        .then((html) => {
          const contenedor = document.getElementById("resultadoCargo");
          contenedor.innerHTML = html;
          contenedor.style.display = "block";
        })
        .catch((error) => {
          console.error("Error:", error);
          document.getElementById("resultadoCargo").innerHTML =
            "<p style='color:red'>Error al cargar los datos</p>";
        });
    });
  });
</script>

<!-- jQuery (necesario para $.ajax) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<?php require ('views/footer.php');?>