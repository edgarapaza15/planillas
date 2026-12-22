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

    /* ================= FOOTER ================= */
    .app-footer {
      margin-top: auto;
      flex: 0 0 auto;
      width: 100%;
      padding-top: 1.5rem;
      background: transparent;
    }

    .footer-surface {
      background: #0075c0;
      color: rgba(255, 255, 255, 0.75);
      padding: 1.5rem 1.5rem 0.5rem;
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
 <!-- FOOTER INSTITUCIONAL -->
  <footer class="app-footer">
    <div class="footer-surface">
      <div class="footer-content">
        <div class="">
          <span>DRTC Puno - Sistema Planilla de Remuneraciones</span>
        </div>
        <div class="footer-copy">
          © 2025 Dirección Regional de Transportes y Comunicaciones de Puno. Todos los derechos reservados.
        </div>
        <div style="font-size: 0.85rem;">
          <i class="fa-solid fa-envelope"></i> soporte@drtcpuno.gob.pe &nbsp;|&nbsp;
          <i class="fa-solid fa-phone"></i> (051) 000-000
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts opcionales de Foundation -->
<script src="<?php echo constant('URL'); ?>public/js/buscar.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/foundation-sites@6.8.1/dist/js/foundation.min.js" crossorigin="anonymous"></script>
  <script>
    $(document).foundation();
  </script>
</body>
</html>