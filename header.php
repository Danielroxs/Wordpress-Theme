<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <script defer src=" <?php echo get_theme_file_uri('./main.js') ?>"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/normalize.css') ?>" />
    <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/estilos.css') ?>" />
    <?php if(is_single() || is_page()) { ?>
        <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/single.css') ?>" />
    <?php } ?>
    <title>

      <?php if(is_home()){
        echo get_bloginfo('name');
      } else if(is_single()) {
        echo the_title();
      } else {
        echo get_bloginfo('name');
      }
      ?>

    </title>
    <?php wp_head() ?>
  </head>
  <body>
    <header class="header">
      <div class="logo">
        <a href="<?php bloginfo('url') ?>">
          <img  src="<?php echo get_theme_file_uri('./assets/logo.svg') ?>" alt="vision logo" />
        </a>
        <button class="btn-menu" id="btn-menu">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="16"
            height="16"
            fill="currentColor"
            viewBox="0 0 16 16"
            class="icono"
          >
            <path
              fill-rule="evenodd"
              d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"
            />
          </svg>
          <span>Categorias</span>
        </button>
      </div>

      <div class="contenedor-navbar" id="contenedor-navbar">
        <?php wp_nav_menu(array(
            'container' => false,
            'menu_class' => 'navbar',
            'theme_location' => 'menu-header'
        )) ?>
      </div>
    </header>