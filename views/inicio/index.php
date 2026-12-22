<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Planilla de Remuneraciones | DRTC Puno</title>
  
  <!-- Foundation CSS 6 CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/foundation-sites@6.8.1/dist/css/foundation.min.css" crossorigin="anonymous">
  <!-- Iconos FontAwesome para darle un toque visual -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!-- Tipografía Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo constant('URL'); ?>public/css/fuentes.css">

  <style>
    :root {
      --primary: #1779ba;
      --primary-dark: #0f4c75;
      --accent: #0ea5e9;
      --text-dark: #1e293b;
      --text-muted: #64748b;
      --bg-light: #f8fafc;
      --white: #ffffff;
    }

    body {
      font-family: 'Inter', sans-serif;
      color: var(--text-dark);
      background-color: var(--bg-light);
      overflow-x: hidden;
      min-height: 100vh;
      margin: 0;
    }

    /* ================= HEADER ================= */
    .modern-header {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(15, 23, 42, 0.08);
      padding: 0.85rem 2.5rem;
    }

    .header-container {
      max-width: 1400px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1.5rem;
    }

    .nav-menu {
      display: flex;
      align-items: center;
      gap: 0.4rem;
      flex-wrap: wrap;
    }

    .nav-link {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.92rem;
      font-weight: 500;
      padding: 0.55rem 1rem;
      border-radius: 10px;
      transition: all 0.25s ease;
    }

    .nav-link:hover {
      color: var(--primary);
      background-color: rgba(23, 121, 186, 0.08);
      transform: translateY(-1px);
    }

    .divider {
      width: 1px;
      height: 28px;
      background: rgba(15, 23, 42, 0.08);
      margin: 0 0.5rem;
    }

    .user-section {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .user-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.65rem;
      background: #ffffff;
      border: 1px solid rgba(15, 23, 42, 0.08);
      padding: 0.35rem 1rem 0.35rem 0.4rem;
      border-radius: 999px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
      font-size: 0.85rem;
      font-weight: 600;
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
      font-size: 0.72rem;
      font-weight: 700;
    }

    .logout-btn {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 600;
      padding: 0.5rem 0.9rem;
      border-radius: 10px;
      transition: all 0.2s ease;
    }

    .logout-btn:hover {
      color: #e11d48;
      background-color: rgba(225, 29, 72, 0.08);
    }

    /* ================= HERO CON IMAGEN ANIMADA ================= */
    .hero-section {
      position: relative;
      min-height: 520px;
      display: flex;
      align-items: center;
      overflow: hidden;
      background: #0f172a;
    }

    /* Imagen de fondo con efecto Ken Burns (zoom lento) */
    .hero-bg {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=1920&q=80');
      background-size: cover;
      background-position: center;
      animation: kenburns 20s ease-in-out infinite alternate;
      z-index: 1;
    }

    /* Capa degradada para legibilidad */
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(120deg, rgba(15, 76, 117, 0.92) 0%, rgba(15, 23, 42, 0.75) 60%, rgba(14, 165, 233, 0.35) 100%);
      z-index: 2;
    }

    @keyframes kenburns {
      0% { transform: scale(1) translate(0, 0); }
      100% { transform: scale(1.15) translate(-1%, -1%); }
    }

    .hero-content {
      position: relative;
      z-index: 3;
      max-width: 1400px;
      margin: 0 auto;
      padding: 4rem 2.5rem;
      width: 100%;
      color: #ffffff;
      animation: fadeUp 1s ease-out;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .hero-badge {
      display: inline-block;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(6px);
      border: 1px solid rgba(255, 255, 255, 0.25);
      padding: 0.4rem 1rem;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      margin-bottom: 1rem;
    }

    .hero-title {
      font-size: clamp(2rem, 4vw, 3.2rem);
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 1rem;
      max-width: 750px;
    }

    .hero-title span {
      color: #38bdf8;
    }

    .hero-subtitle {
      font-size: 1.1rem;
      color: rgba(255, 255, 255, 0.88);
      max-width: 620px;
      margin-bottom: 2rem;
      line-height: 1.6;
    }

    .hero-actions {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .btn-primary-custom {
      background: #0ea5e9;
      color: #fff;
      padding: 0.85rem 1.8rem;
      border-radius: 12px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.25s ease;
      box-shadow: 0 4px 14px rgba(14, 165, 233, 0.4);
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-primary-custom:hover {
      background: #0284c7;
      transform: translateY(-2px);
      color: #fff;
    }

    .btn-outline-custom {
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.35);
      padding: 0.85rem 1.8rem;
      border-radius: 12px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.25s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .btn-outline-custom:hover {
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      transform: translateY(-2px);
    }

    /* ================= SECCIÓN DE MÓDULOS ================= */
    .section-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 4rem 2.5rem;
    }

    .section-title {
      text-align: center;
      margin-bottom: 3rem;
    }

    .section-title h2 {
      font-size: 2rem;
      font-weight: 800;
      color: var(--text-dark);
      margin-bottom: 0.5rem;
    }

    .section-title p {
      color: var(--text-muted);
      font-size: 1rem;
      max-width: 600px;
      margin: 0 auto;
    }

    /* Tarjetas con animación hover */
    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
    }

    .feature-card {
      background: #ffffff;
      border-radius: 18px;
      padding: 2rem 1.8rem;
      border: 1px solid rgba(15, 23, 42, 0.06);
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
      transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
      text-decoration: none;
      color: inherit;
      display: block;
      position: relative;
      overflow: hidden;
    }

    .feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, #1779ba, #0ea5e9);
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.35s ease;
    }

    .feature-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(15, 76, 117, 0.12);
      border-color: rgba(23, 121, 186, 0.2);
    }

    .feature-card:hover::before {
      transform: scaleX(1);
    }

    .card-icon {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: rgba(23, 121, 186, 0.1);
      color: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      margin-bottom: 1.25rem;
      transition: transform 0.3s ease;
    }

    .feature-card:hover .card-icon {
      transform: scale(1.1) rotate(-4deg);
      background: var(--primary);
      color: #fff;
    }

    .feature-card h3 {
      font-size: 1.15rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      color: var(--text-dark);
    }

    .feature-card p {
      font-size: 0.92rem;
      color: var(--text-muted);
      line-height: 1.55;
      margin-bottom: 1rem;
    }

    .card-link-text {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--primary);
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
    }

    /* ================= SECCIÓN DE IMAGEN + INFO ================= */
    .info-split {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: center;
      background: #ffffff;
      border-radius: 24px;
      padding: 2.5rem;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
      border: 1px solid rgba(15, 23, 42, 0.05);
    }

    /* Contenedor de imagen con movimiento flotante */
    .floating-image-wrapper {
      position: relative;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 15px 35px rgba(15, 76, 117, 0.15);
    }

    .floating-image-wrapper img {
      width: 100%;
      height: 340px;
      object-fit: cover;
      display: block;
      animation: float 6s ease-in-out infinite;
      transition: transform 0.5s ease;
    }

    .floating-image-wrapper:hover img {
      animation-play-state: paused;
      transform: scale(1.04);
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-8px); }
    }

    .info-text h2 {
      font-size: 1.8rem;
      font-weight: 800;
      color: var(--text-dark);
      margin-bottom: 1rem;
    }

    .info-text p {
      color: var(--text-muted);
      line-height: 1.7;
      margin-bottom: 1.5rem;
    }

    .stats-row {
      display: flex;
      gap: 2rem;
      flex-wrap: wrap;
    }

    .stat-item h4 {
      font-size: 1.6rem;
      font-weight: 800;
      color: var(--primary);
      margin-bottom: 0.2rem;
    }

    .stat-item span {
      font-size: 0.85rem;
      color: var(--text-muted);
      font-weight: 500;
    }

    /* ================= FOOTER ================= */
    .app-footer {
      margin-top: auto;
      flex: 0 0 auto;
      width: 100%;
      padding-top: 2.5rem;
      background: transparent;
    }

    .footer-surface {
      background: #0f172a;
      color: rgba(255, 255, 255, 0.75);
      padding: 2.5rem 2.5rem 1.5rem;
    }

    .footer-content {
      max-width: 1400px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 1.5rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 700;
      color: #ffffff;
      font-size: 1rem;
    }

    .footer-brand i {
      color: #38bdf8;
      font-size: 1.3rem;
    }

    .footer-copy {
      max-width: 1400px;
      margin: 1rem auto 0;
      font-size: 0.82rem;
      color: rgba(255, 255, 255, 0.5);
      text-align: center;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 900px) {
      .modern-header {
        padding: 0.75rem 1rem;
      }
      .header-container {
        flex-direction: column;
        align-items: stretch;
      }
      .nav-menu {
        justify-content: center;
      }
      .divider {
        display: none;
      }
      .user-section {
        justify-content: space-between;
        border-top: 1px solid rgba(15, 23, 42, 0.08);
        padding-top: 0.75rem;
      }
      .info-split {
        grid-template-columns: 1fr;
        padding: 1.5rem;
      }
      .hero-content {
        padding: 3rem 1.5rem;
      }
      .section-container {
        padding: 2.5rem 1.25rem;
      }
    }
  </style>
</head>
<body class="flex-container flex-dir-column">

  <!-- HEADER MODERNO (Mismos enlaces del menú original) -->
  <header class="modern-header">
    <div class="header-container">
      <nav class="nav-menu" aria-label="Navegación principal">
        <a href="#" class="nav-link">Ir al Inicio</a>
      </nav>

      <div class="divider" aria-hidden="true"></div>

      <div class="user-section">
        <div class="user-pill">
        </div>
        <a href="<?php echo constant('URL'); ?>inicio/login" class="button ingresar">Ingresar a planillas</a>
      </div>
    </div>
  </header>

  <!-- HERO SECTION CON IMAGEN EN MOVIMIENTO -->
  <section class="hero-section">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    
    <div class="hero-content">
      <span class="hero-badge">
        <i class="fa-solid fa-location-dot"></i> Dirección Regional de Transportes y Comunicaciones - Puno
      </span>
      <h1 class="hero-title">
        Sistema de <span>Planilla de Remuneraciones</span> Regional
      </h1>
      <p class="hero-subtitle">
        Plataforma oficial para la gestión eficiente, transparente y oportuna de los haberes del personal de la DRTC Puno.
      </p>
      <div class="hero-actions">
        <a href="#" class="btn-primary-custom">
          <i class="fa-solid fa-file-invoice-dollar"></i> Nueva Planilla
        </a>
        <a href="#" class="btn-outline-custom">
          <i class="fa-solid fa-users"></i> Ver Listado de Personal
        </a>
      </div>
    </div>
  </section>

  <!-- SECCIÓN DE MÓDULOS / ACCESOS RÁPIDOS -->
  <section class="section-container">
    <div class="section-title">
      <h2>Accesos Rápidos del Sistema</h2>
      <p>Gestione de manera ágil los procesos de planilla y consulta de personal.</p>
    </div>

    <div class="card-grid">
      <!-- Tarjeta 1 -->
      <a href="#" class="feature-card">
        <div class="card-icon">
          <i class="fa-solid fa-house"></i>
        </div>
        <h3>Ir al Inicio</h3>
        <p>Regrese al panel principal del sistema para visualizar el resumen general de planillas y novedades.</p>
        <span class="card-link-text">Ingresar <i class="fa-solid fa-arrow-right"></i></span>
      </a>

      <!-- Tarjeta 2 -->
      <a href="#" class="feature-card">
        <div class="card-icon">
          <i class="fa-solid fa-user-group"></i>
        </div>
        <h3>Ver Listado de Personal</h3>
        <p>Consulte el padrón actualizado de servidores, cargos, dependencias y estado de legajos de la DRTC Puno.</p>
        <span class="card-link-text">Consultar <i class="fa-solid fa-arrow-right"></i></span>
      </a>

      <!-- Tarjeta 3 -->
      <a href="#" class="feature-card">
        <div class="card-icon">
          <i class="fa-solid fa-user-plus"></i>
        </div>
        <h3>Nueva Planilla (Persona nueva)</h3>
        <p>Registre el alta de un nuevo trabajador y genere su incorporación automática en la planilla mensual.</p>
        <span class="card-link-text">Registrar <i class="fa-solid fa-arrow-right"></i></span>
      </a>
    </div>
  </section>

  <!-- SECCIÓN INFORMATIVA CON IMAGEN FLOTANTE -->
  <section class="section-container" style="padding-top: 0;">
    <div class="info-split">
      <div class="floating-image-wrapper">
        <!-- Imagen referencial de gestión pública / Puno -->
        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=900&q=80" alt="Gestión de Planillas DRTC Puno">
      </div>
      <div class="info-text">
        <h2>Transparencia y Eficiencia en la Gestión Pública</h2>
        <p>
          El sistema de planilla de la Dirección Regional de Transportes y Comunicaciones de Puno está diseñado para garantizar el cálculo preciso de remuneraciones, beneficios sociales y descuentos de ley, cumpliendo con las normativas vigentes del sector público.
        </p>
        <div class="stats-row">
          <div class="stat-item">
            <h4>100%</h4>
            <span>Digitalizado</span>
          </div>
          <div class="stat-item">
            <h4>24/7</h4>
            <span>Disponibilidad</span>
          </div>
          <div class="stat-item">
            <h4>Seguro</h4>
            <span>Acceso Controlado</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER INSTITUCIONAL -->
  <footer class="app-footer">
    <div class="footer-surface">
    <div class="footer-content">
      <div class="footer-brand">
        <i class="fa-solid fa-landmark"></i>
        <span>DRTC Puno - Planilla de Remuneraciones</span>
      </div>
      <div style="font-size: 0.85rem;">
        <i class="fa-solid fa-envelope"></i> soporte@drtcpuno.gob.pe &nbsp;|&nbsp;
        <i class="fa-solid fa-phone"></i> (051) 000-000
      </div>
    </div>
    <div class="footer-copy">
      © 2025 Dirección Regional de Transportes y Comunicaciones de Puno. Todos los derechos reservados.
    </div>
    </div>
  </footer>

  <!-- Scripts opcionales de Foundation -->
  <script src="https://cdn.jsdelivr.net/npm/foundation-sites@6.8.1/dist/js/foundation.min.js" crossorigin="anonymous"></script>
  <script>
    $(document).foundation();
  </script>
</body>
</html>