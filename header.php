<?php $img = get_template_directory_uri() . '/assets/img'; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="sticky-top bg-white shadow-sm">
  <nav class="navbar navbar-expand-xl py-2">
    <div class="container custom-container3">

      <!-- Logo -->
      <a class="navbar-brand" href="<?php echo home_url('/'); ?>">
        <img src="<?php echo $img; ?>/logo/cacep_logo.png" alt="CACEP" style="max-height:60px;width:auto;">
      </a>

      <!-- Botón hamburguesa (móvil) -->
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuCacep" aria-controls="menuCacep" aria-expanded="false" aria-label="Menú">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menú -->
      <div class="collapse navbar-collapse" id="menuCacep">
        <ul class="navbar-nav mx-auto align-items-xl-center gap-xl-1">

          <li class="nav-item">
            <a class="nav-link" href="<?php echo home_url('/'); ?>">
              <i class="fas fa-home me-1" style="color:var(--tg-theme-primary);"></i> Inicio
            </a>
          </li>

          <!-- Nuestra Institución -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-landmark me-1" style="color:var(--tg-theme-primary);"></i> Nuestra Institución
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?php echo home_url('/historia/'); ?>"><i class="fas fa-book-open me-2" style="color:var(--tg-heading-color);"></i> Historia</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/mision-vision/'); ?>"><i class="fas fa-bullseye me-2" style="color:var(--tg-heading-color);"></i> Misión y Visión</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/directorio/'); ?>"><i class="fas fa-users me-2" style="color:var(--tg-heading-color);"></i> Directorio</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/contacto/'); ?>"><i class="fas fa-envelope me-2" style="color:var(--tg-heading-color);"></i> Contacto</a></li>
            </ul>
          </li>

          <!-- Ahorros e Inversiones -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-piggy-bank me-1" style="color:var(--tg-theme-primary);"></i> Ahorros e Inversiones
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?php echo home_url('/ahorros/'); ?>"><i class="fas fa-wallet me-2" style="color:var(--tg-heading-color);"></i> Ahorros A la Vista</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/fondos-reserva/'); ?>"><i class="fas fa-shield-alt me-2" style="color:var(--tg-heading-color);"></i> Fondos de Reserva</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/decimo-tercero/'); ?>"><i class="fas fa-calendar-day me-2" style="color:var(--tg-heading-color);"></i> Décimo Tercero</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/decimo-cuarto/'); ?>"><i class="fas fa-calendar-check me-2" style="color:var(--tg-heading-color);"></i> Décimo Cuarto</a></li>
            </ul>
          </li>

          <!-- Créditos -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-money-bill-wave me-1" style="color:var(--tg-theme-primary);"></i> Créditos
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?php echo home_url('/credito-emergente/'); ?>"><i class="fas fa-bolt me-2" style="color:var(--tg-heading-color);"></i> Crédito Emergente</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/credito-consumo/'); ?>"><i class="fas fa-shopping-cart me-2" style="color:var(--tg-heading-color);"></i> Crédito de Consumo</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/credito-medico/'); ?>"><i class="fas fa-notes-medical me-2" style="color:var(--tg-heading-color);"></i> Crédito Médico</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/credito-educativo/'); ?>"><i class="fas fa-graduation-cap me-2" style="color:var(--tg-heading-color);"></i> Crédito Educativo</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/microcredito/'); ?>"><i class="fas fa-seedling me-2" style="color:var(--tg-heading-color);"></i> Microcrédito</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/credito-almacen/'); ?>"><i class="fas fa-store me-2" style="color:var(--tg-heading-color);"></i> Almacén / Comisariato</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/anticipo-sueldo/'); ?>"><i class="fas fa-money-bill me-2" style="color:var(--tg-heading-color);"></i> Anticipo Sueldo</a></li>
            </ul>
          </li>

          <!-- Servicios en Línea -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fas fa-laptop me-1" style="color:var(--tg-theme-primary);"></i> Servicios en Línea
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?php echo home_url('/banca-web/'); ?>"><i class="fas fa-globe me-2" style="color:var(--tg-heading-color);"></i> Banca Web</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/simulador-credito/'); ?>"><i class="fas fa-calculator me-2" style="color:var(--tg-heading-color);"></i> Simulador de Crédito</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/simulador-inversiones/'); ?>"><i class="fas fa-chart-line me-2" style="color:var(--tg-heading-color);"></i> Simulador de Inversiones</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/reclamos/'); ?>"><i class="fas fa-comment-dots me-2" style="color:var(--tg-heading-color);"></i> Reclamos</a></li>
              <li><a class="dropdown-item" href="<?php echo home_url('/seguridades/'); ?>"><i class="fas fa-lock me-2" style="color:var(--tg-heading-color);"></i> Seguridades</a></li>
            </ul>
          </li>
        </ul>

        <!-- Botón CACEP Virtual -->
        <a href="https://coopenlinea.cacep1.fin.ec/" target="_blank" rel="noopener noreferrer"
           class="btn btn-cacep-virtual fw-bold rounded-3 px-3 py-2 d-inline-flex align-items-center gap-2 ms-xl-3 mt-3 mt-xl-0">
          <i class="fas fa-desktop"></i> CACEP Virtual
        </a>
      </div>
    </div>
  </nav>
</header>