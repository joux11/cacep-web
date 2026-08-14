<?php
function cacep_assets() {
    $css = get_template_directory_uri() . '/assets/css/';   // 👈 assets/css
    $js  = get_template_directory_uri() . '/assets/js/';    // 👈 assets/js

    // === CSS (mismo orden que tu base.html) ===
    wp_enqueue_style('cacep-bootstrap',   $css . 'bootstrap.min.css');
    wp_enqueue_style('cacep-aos',         $css . 'aos.css');
    
    
    wp_enqueue_style('cacep-fontawesome', $css . 'fontawesome-all.min.css');
    wp_enqueue_style('cacep-datetime',    $css . 'jquery.datetimepicker.min.css');
    wp_enqueue_style('cacep-magnific',    $css . 'magnific-popup.css');
    wp_enqueue_style('cacep-style',       $css . 'style.css');    
    wp_enqueue_style('cacep-swiper',      $css . 'swiper-bundle.min.css');

    wp_enqueue_style('cacep-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

    wp_enqueue_style('cacep-theme', get_stylesheet_uri());

    // === JS (mismo orden que tu base.html de Django) ===
    wp_enqueue_script('cacep-jquery',      $js . 'vendor/jquery-3.7.1.min.js', array(), null, true);
    wp_enqueue_script('cacep-bootstrap',   $js . 'bootstrap.bundle.min.js', array('cacep-jquery'), null, true);
    wp_enqueue_script('cacep-magnific',    $js . 'jquery.magnific-popup.min.js', array('cacep-jquery'), null, true);
    wp_enqueue_script('cacep-swiper',      $js . 'swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('cacep-ajaxform',    $js . 'ajax-form.js', array('cacep-jquery'), null, true);
    wp_enqueue_script('cacep-aos',         $js . 'aos.js', array(), null, true);
    wp_enqueue_script('cacep-datetime',    $js . 'jquery.datetimepicker.min.js', array('cacep-jquery'), null, true);
    wp_enqueue_script('cacep-counterup',   $js . 'jquery.counterup.min.js', array('cacep-jquery'), null, true);
    wp_enqueue_script('cacep-jqueryui',    $js . 'jquery-ui.min.js', array('cacep-jquery'), null, true);
    wp_enqueue_script('cacep-main',        $js . 'main.js', array('cacep-jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'cacep_assets');

function cacep_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array('principal' => 'Menú Principal'));
}
add_action('after_setup_theme', 'cacep_setup');


/* Tipo de contenido: Slides del banner */
function cacep_registrar_slides() {
    register_post_type('slides', array(
        'labels' => array(
            'name' => 'Slides',
            'singular_name' => 'Slide',
            'add_new' => 'Añadir slide',
            'add_new_item' => 'Añadir nuevo slide',
            'edit_item' => 'Editar slide',
        ),
        'public' => true,
        'has_archive' => false,
        'menu_icon' => 'dashicons-images-alt2',
        'supports' => array('title', 'thumbnail'),  // título + imagen destacada
        'show_in_rest' => true,
    ));
}
add_action('init', 'cacep_registrar_slides');