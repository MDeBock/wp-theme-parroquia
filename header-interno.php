<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    
    <style>
        /* --- ESTILOS ESPECÍFICOS HEADER INTERNO --- */
        
        /* 1. Logo restringido a 100px */
        .navbar-interno .custom-logo {
            max-width: 100px !important; 
            height: auto;
        }        
        
        /* 2. Fondo blanco y borde sutil */
        .navbar-interno {
            background-color: #ffffff;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        /* 3. Enlaces del menú (Limpios y en Verde) */
        .navbar-interno .nav-link {
            color: var(--color-terracota-100) !important; /* Verde base */
            text-shadow: none !important; /* Quitamos cualquier sombra heredada */
            font-weight: bold;
            font-size: 0.95rem; /* Ajuste fino de tamaño */
        }

        /* 4. Efecto Hover (Terracota) */
        .navbar-interno .nav-link:hover {
            color: var(--color-verdeLima-100) !important;
        }

        /* 5. Título del sitio (si no hay logo) */
        .navbar-interno .navbar-brand {
            color: var(--color-verdeLima-100) !important;
        }
    </style>
</head>
<body <?php body_class(); ?>>

<nav class="navbar navbar-expand-lg navbar-interno shadow-sm d-none d-lg-block sticky-top">
    <div class="container">
        
        <a class="navbar-brand fw-bold" href="<?php echo home_url(); ?>">
            <?php 
            if ( has_custom_logo() ) {
                the_custom_logo();
            } else {
                echo get_bloginfo( 'name' );
            }
            ?>
        </a>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'menu-principal',
                'container'      => false,
                'menu_class'     => 'navbar-nav gap-3 text-uppercase',
                'add_li_class'   => 'nav-item',
                'link_class'     => 'nav-link', // El estilo lo controla el CSS de arriba
            ) );
            ?>
        </div>
    </div>
</nav>