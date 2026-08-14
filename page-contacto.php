<?php get_header(); ?>

<div class="container py-5">
  <!-- ENCABEZADO -->
  <div class="text-center mb-5" data-aos="fade-down">
    <span class="badge rounded-pill px-3 py-2 mb-3" style="background:#fff3e6;color:#fb8704;letter-spacing:0.1em;">
      DÓNDE ENCONTRARNOS
    </span>
    <h1 class="fw-bold" style="color:#1e3a2f;">Nuestra Matriz</h1>
    <p class="text-secondary mx-auto" style="max-width:620px;">
      Te esperamos en nuestras oficinas en Puyo, Pastaza. Acércate y forma parte de la gran familia CACEP.
    </p>
  </div>

  <div class="row g-4 align-items-stretch">
    <!-- DATOS DE CONTACTO -->
    <div class="col-lg-5" data-aos="fade-right">
      <div class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4 p-lg-5">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:54px;height:54px;background:#fb8704;color:#fff;font-size:1.4rem;">
              <i class="fas fa-building"></i>
            </div>
            <div>
              <h4 class="fw-bold mb-0" style="color:#1e3a2f;">Matriz CACEP</h4>
              <span class="text-secondary">Puyo · Pastaza</span>
            </div>
          </div>

          <!-- Dirección -->
          <div class="d-flex gap-3 mb-3">
            <i class="fas fa-map-marker-alt mt-1" style="color:#88c354;font-size:1.1rem;width:20px;"></i>
            <div>
              <div class="fw-semibold" style="color:#1e3a2f;">Dirección</div>
              <span class="text-secondary">Jacinto Dávila y 24 de Mayo, Puyo – Pastaza – Ecuador</span>
            </div>
          </div>

          <!-- Teléfono -->
          <div class="d-flex gap-3 mb-3">
            <i class="fas fa-phone-alt mt-1" style="color:#88c354;font-size:1.1rem;width:20px;"></i>
            <div>
              <div class="fw-semibold" style="color:#1e3a2f;">Línea de atención</div>
              <a href="tel:032994230" class="text-decoration-none text-secondary">032 994 230 / 032 994 231</a>
            </div>
          </div>

          <!-- Correo -->
          <div class="d-flex gap-3 mb-3">
            <i class="fas fa-envelope mt-1" style="color:#88c354;font-size:1.1rem;width:20px;"></i>
            <div>
              <div class="fw-semibold" style="color:#1e3a2f;">Correo electrónico</div>
              <a href="mailto:info@cacep1.fin.ec" class="text-decoration-none text-secondary">info@cacep1.fin.ec</a>
            </div>
          </div>

          <!-- Horario -->
          <div class="d-flex gap-3 mb-4">
            <i class="fas fa-clock mt-1" style="color:#88c354;font-size:1.1rem;width:20px;"></i>
            <div>
              <div class="fw-semibold" style="color:#1e3a2f;">Horario de atención</div>
              <span class="text-secondary">Lunes a Viernes: 08h30 – 17h00</span>
            </div>
          </div>

          <a href="https://maps.google.com/?q=Cooperativa+CACEP+Puyo+Jacinto+Davila+24+de+Mayo"
             target="_blank" rel="noopener"
             class="btn w-100 fw-bold text-white rounded-3 py-2" style="background:#fb8704;">
            <i class="fas fa-map me-2"></i> Cómo llegar
          </a>
        </div>
      </div>
    </div>

    <!-- MAPA -->
    <div class="col-lg-7" data-aos="fade-left" data-aos-delay="100">
      <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
        <iframe
          src="https://www.google.com/maps?q=Jacinto+Davila+y+24+de+Mayo+Puyo+Pastaza&output=embed"
          width="100%" height="100%" style="border:0;min-height:460px;"
          allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </div>
</div>

<?php get_footer(); ?>