<?php $img = get_template_directory_uri() . '/assets/img'; ?>

<footer class="cacep-footer">
  <div class="container">
    <div class="cacep-footer__grid">

      <!-- Institución -->
      <div class="cacep-footer__col cacep-footer__about">
        <div class="cacep-footer__logo">
          <img src="<?php echo $img; ?>/logo/cacep_logo.png" alt="CACEP">
        </div>
        <p>Cooperativa de Ahorro y Crédito Educadores de Pastaza Ltda. Servicio financiero cercano, transparente y responsable para nuestros socios.</p>
        <a href="https://api.whatsapp.com/send/?phone=593989242376&text=Saludos+cordiales.&type=phone_number&app_absent=0"
           class="cacep-footer__wa" target="_blank" rel="noopener">
          <i class="fab fa-whatsapp"></i> WhatsApp institucional
        </a>
        <div class="cacep-footer__social">
          <a href="[URL_FACEBOOK]" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
          <a href="[URL_INSTAGRAM]" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
          <a href="[URL_YOUTUBE]" target="_blank" rel="noopener"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Ahorros -->
      <div class="cacep-footer__col">
        <h4>Ahorros e Inversiones</h4>
        <ul>
          <li><a href="<?php echo home_url('/ahorros/'); ?>">Ahorros A la Vista</a></li>
          <li><a href="#">Inversiones a Plazo Fijo</a></li>
          <li><a href="#">Fondos de Reserva</a></li>
          <li><a href="#">Décimo Tercero / Cuarto</a></li>
        </ul>
      </div>

      <!-- Créditos -->
      <div class="cacep-footer__col">
        <h4>Créditos</h4>
        <ul>
          <li><a href="#">Crédito Emergente</a></li>
          <li><a href="#">Crédito de Consumo</a></li>
          <li><a href="#">Microcrédito</a></li>
          <li><a href="#">Crédito Educativo</a></li>
          <li><a href="#">Almacén / Comisariato</a></li>
        </ul>
      </div>

      <!-- Servicios -->
      <div class="cacep-footer__col">
        <h4>Servicios en Línea</h4>
        <ul>
          <li><a href="https://online.cacep1.fin.ec/" target="_blank" rel="noopener">Banca Web</a></li>
          <li><a href="#">Simulador de Crédito</a></li>
          <li><a href="#">Simulador de Inversiones</a></li>
          <li><a href="#">Reclamos</a></li>
          <li><a href="#">Contacto</a></li>
        </ul>
      </div>

      <!-- Transparencia -->
      <div class="cacep-footer__col">
        <h4>Transparencia</h4>
        <div class="cacep-footer__docs">

          <div class="cacep-dropdown">
            <button type="button" class="cacep-doc-btn">
              <span><i class="fas fa-file-alt doc-ico"></i><span class="label">Indicadores de Género</span></span>
              <i class="fas fa-chevron-down arrow"></i>
            </button>
            <div class="cacep-dropdown__menu">
              <a href="#">Igualdad de Género</a>
              <a href="#">Brechas Salariales</a>
              <a href="#">Participación Directiva</a>
            </div>
          </div>

          <div class="cacep-dropdown">
            <button type="button" class="cacep-doc-btn">
              <span><i class="fas fa-file-alt doc-ico"></i><span class="label">Memorias</span></span>
              <i class="fas fa-chevron-down arrow"></i>
            </button>
            <div class="cacep-dropdown__menu">
              <a href="#">Memoria 2025</a>
              <a href="#">Memoria 2024</a>
              <a href="#">Memoria 2023</a>
            </div>
          </div>

          <div class="cacep-dropdown">
            <button type="button" class="cacep-doc-btn">
              <span><i class="fas fa-file-alt doc-ico"></i><span class="label">Políticas</span></span>
              <i class="fas fa-chevron-down arrow"></i>
            </button>
            <div class="cacep-dropdown__menu">
              <a href="#">Igualdad de Género</a>
              <a href="#">Políticas de Seguridad</a>
              <a href="#">Protección de Datos</a>
            </div>
          </div>

          <div class="cacep-dropdown">
            <button type="button" class="cacep-doc-btn">
              <span><i class="fas fa-file-alt doc-ico"></i><span class="label">Transparencia</span></span>
              <i class="fas fa-chevron-down arrow"></i>
            </button>
            <div class="cacep-dropdown__menu">
              <a href="#">Rendición de Cuentas</a>
              <a href="#">Balances y Estados</a>
              <a href="#">Tasas de Interés</a>
              <a href="#">Estatutos</a>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <div class="cacep-footer__bottom">
    <div class="container cacep-footer__bottom-inner">
      <span>© <?php echo date('Y'); ?> CACEP Ltda. — Todos los derechos reservados.</span>
      <span class="cacep-footer__seps">
        <a href="#">Términos y Condiciones</a>
        &nbsp;·&nbsp; Regulada por la Superintendencia de Economía Popular y Solidaria (SEPS)
      </span>
    </div>
  </div>
</footer>

<!-- JS de los desplegables de Transparencia -->
<script>
  document.querySelectorAll('.cacep-dropdown .cacep-doc-btn').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var parent = btn.closest('.cacep-dropdown');
      document.querySelectorAll('.cacep-dropdown.open').forEach(function (d) {
        if (d !== parent) d.classList.remove('open');
      });
      parent.classList.toggle('open');
    });
  });
  document.addEventListener('click', function () {
    document.querySelectorAll('.cacep-dropdown.open').forEach(function (d) {
      d.classList.remove('open');
    });
  });

  if (window.AOS) { AOS.init({ duration: 600, once: true, offset: 60 }); }
</script>

<?php wp_footer(); ?>
</body>
</html>