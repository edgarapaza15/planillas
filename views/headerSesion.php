<!doctype html>
<html class="no-js" lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title><?php echo constant('COMPANY'); ?></title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
            integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- FOUNDATION CSS-PRINCIPAL Y NECESARIO -->
        <link rel="stylesheet" href="<?php echo constant('URL') . 'public/css/foundation.css' ?>">
        <!-- FOUNDATION FLOAT -->
        <link rel="stylesheet" href="<?php echo constant('URL') . 'public/css/foundation-float.css' ?>">
        <!-- Foundation prototipe-algunas interesantes opciones a utilizar-->
        <link rel="stylesheet" href="<?php echo constant('URL') . 'public/css/foundation-prototype.css' ?>">
        <!-- ICONOS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
        <link rel="stylesheet" href="<?php echo constant('URL'); ?>public/css/fuentes.css">

        <script src="<?php echo constant('URL'); ?>public/js/jquery.js"></script>


        <style>
          @font-face {
            font-family: "Atkinson Hyperlegible";
            src: url("../fonts/legibles/atkinson-hyperlegible-400.woff2") format("woff2");
            font-weight: 400;
            font-style: normal;
            font-display: swap;
          }
        :root {
          --letra: "Atkinson Hyperlegible", Verdana, Arial, sans-serif;
          /* --letra: "Noto Sans", Verdana, Arial, sans-serif; */
          /* --letra: "Andika", Verdana, Arial, sans-serif; */
          --header-bg: rgba(255, 255, 255, 0.85);
          --text-main: #1e293b;
          --text-muted: #64748b;
          --primary: #1779ba;
          --primary-soft: rgba(23, 121, 186, 0.1);
          --danger: #e11d48;
          --danger-soft: rgba(225, 29, 72, 0.1);
          --border-color: rgba(15, 23, 42, 0.08);
        }

        html{
          font-size: 112.5%;
        }

        /* !important hace falta porque las vistas ya definen otra letra */
        body,
        h1, h2, h3, h4, h5, h6,
        input, select, textarea, button, .button {
          font-family: var(--letra) !important;
        }

        body {
          background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
          min-height: 100vh;
          font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
          margin: 0;
          line-height: 1.6;
        }

        /* Cajas de texto y botones del mismo tamaño que el resto */
        input, select, textarea, button {
          font-size: 1rem;
        }

        /* Números de las tablas con el mismo ancho */
        table {
          font-variant-numeric: tabular-nums;
        }

        /* Header Sticky con Glassmorphism */
        .modern-header {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: #003f67;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border-color);
        padding: 0.85rem 2.5rem;
        transition: all 0.3s ease;
        }

        .header-container {
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
        }

        /* Menú de Navegación */
        .nav-menu {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        }

        .nav-link {
        color: #e1e5e7;
        text-decoration: none;
        font-size: 0.92rem;
        font-weight: 500;
        padding: 0.55rem 1rem;
        border-radius: 10px;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        }

        .nav-link:hover {
        color: #e1e5e7;
        background-color: #950e22;
        transform: translateY(-1px);
        }

        /* Separador vertical sutil */
        .divider {
        width: 1px;
        height: 28px;
        background-color: var(--border-color);
        margin: 0 0.5rem;
        }

        /* Zona de usuario */
        .user-section {
        display: flex;
        align-items: center;
        gap: 1rem;
        }

        /* Badge moderno con avatar de iniciales */
        .user-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        background: #ffffff;
        border: 1px solid var(--border-color);
        padding: 0.35rem 1rem 0.35rem 0.4rem;
        border-radius: 999px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-main);
        }

        .avatar {
        width: 28px;
        height: 28px;
        background: linear-gradient(135deg, #1779ba, #0ea5e9);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        }

        /* Botón Salir */
        .logout-btn {
        color: white;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 600;
        padding: 0.5rem 0.9rem;
        border-radius: 10px;
        border: 1px solid transparent;
        transition: all 0.2s ease;
        }

        .logout-btn:hover {
        color: var(--danger);
        background-color: #e0ff6f;
        border-color: rgba(225, 29, 72, 0.2);
        }

        /* Responsive */
        @media screen and (max-width: 900px) {
        .modern-header {
        padding: 0.75rem 1rem;
        }
        .header-container {
        flex-direction: column;
        align-items: stretch;
        gap: 0.75rem;
        }
        .nav-menu {
        justify-content: center;
        }
        .divider {
        display: none;
        }
        .user-section {
        justify-content: space-between;
        border-top: 1px solid var(--border-color);
        padding-top: 0.75rem;
        }
        }

        /* Modo oscuro automático */
        @media (prefers-color-scheme: dark) {
        :root {
        --header-bg: rgba(15, 23, 42, 0.85);
        --text-main: #f1f5f9;
        --text-muted: #94a3b8;
        --primary: #38bdf8;
        --primary-soft: rgba(56, 189, 248, 0.12);
        --border-color: rgba(255, 255, 255, 0.08);
        }
        body {
        background: #4682B4;
        }
        .user-pill {
        background: rgba(30, 41, 59, 0.9);
        }
        }
        </style>

        <style>
        * { box-sizing: border-box; }

        body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        background: #f0f2f5;
        min-height: 100vh;
        margin: 0;
        padding: 0;
        }

        .buscador-container {
        max-width: 420px;
        margin: 0 auto;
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

    </head>

    <body class="flex-container flex-dir-column">

        <header class="modern-header">
            <div class="header-container">
                <img src="<?php echo constant('URL');?>public/img/logo2.png" alt="Logo DRTC-P" width="15%">
                <!-- Menú (mismos enlaces) -->
                <nav class="nav-menu" aria-label="Navegación principal">
                    <a href="<?php echo constant('URL')?>main/render" class="nav-link">Ir al Inicio</a>
                    <a href="<?php echo constant('URL')?>main/inicio" class="nav-link">Ver listado de personal</a>
                    <a href="<?php echo constant('URL');?>planilla" class="nav-link">Nueva planilla (Persona nueva)</a>
                </nav>

                <div class="divider" aria-hidden="true"></div>

                <!-- Área de Usuario y Salir -->
                <div class="user-section">
                    <div class="user-pill">
                        <span class="avatar" aria-hidden="true">EA</span>
                        <span>Bienvenido: <?php echo $_SESSION['katari']; ?></span>
                    </div>
                    <a href="<?php echo constant('URL'); ?>login/salir" class="logout-btn">Salir</a>
                </div>

            </div>
        </header>
