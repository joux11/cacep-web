<?php get_header(); ?>
<?php $img = get_template_directory_uri() . '/assets/img'; ?>

<!--==============================
    Hero Area (Swiper)
==============================-->
<?php
$slides = new WP_Query(array(
  'post_type'      => 'slides',
  'posts_per_page' => -1,
  'orderby'        => 'date',
  'order'          => 'ASC',
));
?>

<?php if ( $slides->have_posts() ) : ?>
<section class="hero-wrapper">
  <div id="bannerCacep" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php $i = 0; while ( $slides->have_posts() ) : $slides->the_post();
        $texto_boton  = get_field('texto_boton');
        $enlace_boton = get_field('enlace_boton');
      ?>
        <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>" data-bs-interval="6000">
          <?php if ( has_post_thumbnail() ) : ?>
            <img src="<?php the_post_thumbnail_url('full'); ?>" class="d-block w-100 hero-img" alt="<?php the_title_attribute(); ?>">
          <?php endif; ?>

          <?php if ( $texto_boton && $enlace_boton ) : ?>
          <div class="carousel-caption hero-caption">
            <a href="<?php echo esc_url($enlace_boton); ?>" class="btn fw-bold text-white px-4 py-2 rounded-3" style="background:#fb8704;">
              <?php echo esc_html($texto_boton); ?>
            </a>
          </div>
          <?php endif; ?>
        </div>
      <?php $i++; endwhile; ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#bannerCacep" data-bs-slide="prev">
      <span class="hero-arrow"><i class="fas fa-arrow-left"></i></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerCacep" data-bs-slide="next">
      <span class="hero-arrow"><i class="fas fa-arrow-right"></i></span>
    </button>
  </div>
</section>
<?php endif; wp_reset_postdata(); ?>

<!-- Accesos rápidos (círculos) -->
<section class="hero-items">
  <div class="container" style="margin-top: -85px;">
    <div class="row gx-3 gy-3 justify-content-center">
      <div class="col-auto" data-aos="zoom-in" data-aos-delay="0">
        <a href="<?php echo home_url('/simulador-inversiones/'); ?>" class="item-circle">
          <div class="circle-bg"><img src="<?php echo $img; ?>/items/item-inversiones.png" alt="Inversiones"></div>
        </a>
      </div>
      <div class="col-auto" data-aos="zoom-in" data-aos-delay="60">
        <a href="<?php echo home_url('/simulador-credito/'); ?>" class="item-circle">
          <div class="circle-bg"><img src="<?php echo $img; ?>/items/item-simulador.png" alt="Simulador"></div>
        </a>
      </div>
      <div class="col-auto" data-aos="zoom-in" data-aos-delay="120">
        <a href="#" class="item-circle">
          <div class="circle-bg"><img src="<?php echo $img; ?>/items/item-convenios.png" alt="Convenios"></div>
        </a>
      </div>
      <div class="col-auto" data-aos="zoom-in" data-aos-delay="180">
        <a href="#" class="item-circle">
          <div class="circle-bg"><img src="<?php echo $img; ?>/items/item-almacen.png" alt="Almacén"></div>
        </a>
      </div>
      <div class="col-auto" data-aos="zoom-in" data-aos-delay="240">
        <a href="#" class="item-circle">
          <div class="circle-bg"><img src="<?php echo $img; ?>/items/item-comisariato.png" alt="Comisariato"></div>
        </a>
      </div>
      <div class="col-auto" data-aos="zoom-in" data-aos-delay="300">
        <a href="#" class="item-circle">
          <div class="circle-bg"><img src="<?php echo $img; ?>/items/item-ultimas-noticias.png" alt="Últimas noticias"></div>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Canales de atención -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="badge rounded-pill px-3 py-2 mb-2" style="background:#eef7e6;color:#5e9a34;letter-spacing:.1em;">CANALES DE ATENCIÓN</span>
      <h2 class="fw-bold" style="color:#1e3a2f;">¿Cómo podemos ayudarte?</h2>
      <p class="text-secondary">Accede directamente a nuestros canales de atención y servicios en línea.</p>
    </div>
    <div class="row g-3 justify-content-center">
      <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="0">
        <a href="<?php echo home_url('/reclamos/'); ?>" class="card h-100 border-0 shadow-sm rounded-4 text-center text-decoration-none p-4">
          <div class="d-inline-flex align-items-center justify-content-center rounded-3 mx-auto mb-3" style="width:60px;height:60px;background:#e8eefb;color:#1e2a5a;font-size:1.5rem;"><i class="fas fa-comment-dots"></i></div>
          <h3 class="h5 fw-bold" style="color:#1e2a3a;">Quejas y Reclamos</h3>
          <p class="text-secondary mb-0 small">Presenta tu reclamo de forma oficial</p>
        </a>
      </div>
      <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100">
        <a href="<?php echo home_url('/proteccion-datos/'); ?>" class="card h-100 border-0 shadow-sm rounded-4 text-center text-decoration-none p-4">
          <div class="d-inline-flex align-items-center justify-content-center rounded-3 mx-auto mb-3" style="width:60px;height:60px;background:#eaf6e6;color:#5a9a3a;font-size:1.5rem;"><i class="fas fa-user-shield"></i></div>
          <h3 class="h5 fw-bold" style="color:#1e2a3a;">Protección de Datos</h3>
          <p class="text-secondary mb-0 small">Ejerce tus derechos ARCO · LOPDP</p>
        </a>
      </div>
      <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="200">
        <a href="<?php echo home_url('/contacto/'); ?>" class="card h-100 border-0 shadow-sm rounded-4 text-center text-decoration-none p-4">
          <div class="d-inline-flex align-items-center justify-content-center rounded-3 mx-auto mb-3" style="width:60px;height:60px;background:#fdf0e0;color:#fb8704;font-size:1.5rem;"><i class="fas fa-headset"></i></div>
          <h3 class="h5 fw-bold" style="color:#1e2a3a;">Contáctanos</h3>
          <p class="text-secondary mb-0 small">Atención personalizada en agencia o digital</p>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Simuladores -->
<section class="py-5" style="background: #f3f9f3;">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="fw-bold text-uppercase" style="color:#fb8704;letter-spacing:.1em;font-size:.85rem;"><i class="fas fa-calculator me-1"></i> Herramientas para ti</span>
      <h2 class="fw-bold mt-2" style="color:#1e3a2f;">Simula antes de decidir</h2>
      <p class="text-secondary">Calcula tu crédito o proyecta tus inversiones en segundos, sin compromiso.</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
        <a href="<?php echo home_url('/simulador-credito/'); ?>" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none overflow-hidden">
          <div class="card-body d-flex align-items-center gap-3 p-4" style="border-top:4px solid #fb8704;">
            <div class="flex-fill">
              <span class="text-secondary small">Simulador de</span>
              <h3 class="fw-bold mb-2" style="color:#1e3a2f;">Crédito</h3>
              <p class="text-secondary small mb-3">Descubre tu cuota y el plan de pagos ideal para tu próximo crédito.</p>
              <span class="d-inline-flex align-items-center fw-bold rounded-3 px-3 py-2" style="background:#fb8704;color:#fff;font-size:.9rem;">Acceder <i class="fas fa-arrow-right ms-1"></i></span>
            </div>
            <img src="<?php echo $img; ?>/simuladores/credito.png" alt="Simulador de crédito" style="width:120px;height:auto;">
          </div>
        </a>
      </div>
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="120">
        <a href="<?php echo home_url('/simulador-inversiones/'); ?>" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none overflow-hidden">
          <div class="card-body d-flex align-items-center gap-3 p-4" style="border-top:4px solid #88c354;">
            <div class="flex-fill">
              <span class="text-secondary small">Simulador de</span>
              <h3 class="fw-bold mb-2" style="color:#1e3a2f;">Inversiones</h3>
              <p class="text-secondary small mb-3">Proyecta cuánto ganan tus ahorros a plazo fijo según tu monto y tiempo.</p>
              <span class="d-inline-flex align-items-center fw-bold rounded-3 px-3 py-2" style="background:#88c354;color:#fff;font-size:.9rem;">Acceder <i class="fas fa-arrow-right ms-1"></i></span>
            </div>
            <img src="<?php echo $img; ?>/simuladores/inversiones.png" alt="Simulador de inversiones" style="width:120px;height:auto;">
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Banners COSEDE -->
<section class="py-5">
  <div class="container" style="max-width:1000px;">
    <div class="d-flex flex-column gap-3">
      <a href="https://www.cosede.gob.ec/conoce-tu-monto-de-cobertura/" target="_blank" rel="noopener" class="d-block rounded-4 overflow-hidden" data-aos="fade-up">
        <img src="<?php echo $img; ?>/banners/cobertura-cosede.png" alt="Conoce tu monto de cobertura - COSEDE" class="img-fluid w-100" loading="lazy">
      </a>
      <a href="https://educate.cosede.gob.ec/" target="_blank" rel="noopener" class="d-block rounded-4 overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="100">
        <img src="<?php echo $img; ?>/banners/educate-cosede.png" alt="Edúcate - COSEDE" class="img-fluid w-100" loading="lazy">
      </a>
    </div>
  </div>
</section>

<!-- Entidades reguladoras -->
<section class="py-5 border-top">
  <div class="container">
    <p class="text-center text-uppercase fw-bold mb-4" style="color:#8a9a94;letter-spacing:.1em;font-size:.85rem;" data-aos="fade-up">Regulados y respaldados por</p>
    <div class="d-flex flex-wrap align-items-center justify-content-center gap-4 gap-md-5">
      <a href="https://www.seps.gob.ec/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="0"><img src="<?php echo $img; ?>/entidades/seps.png" alt="SEPS" class="img-fluid" style="height:52px;width:auto;"></a>
      <a href="https://www.cosede.gob.ec/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="60"><img src="<?php echo $img; ?>/entidades/cosede.png" alt="COSEDE" class="img-fluid" style="height:52px;width:auto;"></a>
      <a href="https://www.uafe.gob.ec/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="120"><img src="<?php echo $img; ?>/entidades/uafe.png" alt="UAFE" class="img-fluid" style="height:52px;width:auto;"></a>
      <a href="https://www.bce.fin.ec/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="180"><img src="<?php echo $img; ?>/entidades/bce.png" alt="Banco Central del Ecuador" class="img-fluid" style="height:52px;width:auto;"></a>
      <a href="https://www.sri.gob.ec/" target="_blank" rel="noopener" data-aos="fade-up" data-aos-delay="240"><img src="<?php echo $img; ?>/entidades/sri.png" alt="SRI" class="img-fluid" style="height:52px;width:auto;"></a>
    </div>
  </div>
</section>

<?php get_footer(); ?>