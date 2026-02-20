<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title(); ?></title>
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/img/favicon.png?v=2" type="image/png">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php 
// OBTENER DATOS DE ACF
$fondo = get_field('imagen_fondo'); 
$fb = get_field('url_facebook');
$ig = get_field('url_instagram');
$tt = get_field('url_tiktok');
$wa = get_field('url_whatsapp');
?>

<header id="main-header" class="vh-100 position-relative bg-cover" style="background-image: url('<?php echo $fondo; ?>');">

    <div class="d-lg-none" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 0;"></div>

    <nav class="navbar navbar-expand-lg position-absolute w-100 d-none d-lg-block" style="z-index: 10;">
        <div class="container justify-content-center">
            
            <div class="collapse navbar-collapse flex-grow-0" id="menuPrincipal">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'menu-principal',
                    'container'      => false,             
                    'menu_class'     => 'navbar-nav text-uppercase fw-bold gap-4', 
                    'add_li_class'   => 'nav-item', 
                ));
                ?>
            </div>
        </div>
    </nav>

    <div class="container h-100 position-relative" style="z-index: 5;">
        <div class="row h-100 align-items-center">
            
            <div class="col-lg-6 d-flex flex-column justify-content-center gap-3 align-items-center align-items-lg-start text-center text-lg-start">
                
                <div class="logo-area" style="max-width: 250px;">
                    <?php 
                    if ( has_custom_logo() ) {
                        the_custom_logo();
                    } else {
                        // position-relative para asegurar que quede sobre el overlay en móvil
                        echo '<h2 class="h4 fw-bold mb-0 texto-verde position-relative">' . get_bloginfo( 'name' ) . '</h2>';
                    }
                    ?>
                </div>

                <div>
                    <h1 class="titulo-hero fw-bold texto-verde m-0" style="max-width: 450px;">
                        <?php bloginfo('name'); ?>
                    </h1>
                    <p class="lead texto-verde opacity-75"><?php bloginfo('description'); ?></p>
                </div>

                <div class="redes-sociales d-flex gap-4 mt-2 justify-content-center justify-content-lg-start w-100" style="max-width: 450px;">
                    
                    <?php if($fb): ?>
                        <a href="<?php echo $fb; ?>" target="_blank" class="social-icon">
                            <i class="bi bi-facebook"></i>
                        </a>
                    <?php endif; ?>

                    <?php if($ig): ?>
                        <a href="<?php echo $ig; ?>" target="_blank" class="social-icon">
                            <i class="bi bi-instagram"></i>
                        </a>
                    <?php endif; ?>

                    <?php if($tt): ?>
                        <a href="<?php echo $tt; ?>" target="_blank" class="social-icon">
                            <i class="bi bi-tiktok"></i>
                        </a>
                    <?php endif; ?>

                    <?php if($wa): ?>
                        <a href="<?php echo $wa; ?>" target="_blank" class="social-icon">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    <?php endif; ?>

                </div>

            </div>

            <div class="col-lg-6"></div>

        </div>
    </div>

</header>