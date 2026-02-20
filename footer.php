<?php
// 1. OBTENER DATOS GLOBALES (ACF desde la Home)
$home_id = get_option('page_on_front');

// Redes Sociales
$fb = get_field('url_facebook', $home_id);
$ig = get_field('url_instagram', $home_id);
$tt = get_field('url_tiktok', $home_id);
$wa = get_field('url_whatsapp', $home_id);

// Datos de Contacto (Los que creamos recién)
$tel_lat = get_field('contacto_telefono', $home_id); 
$dir_lat = get_field('contacto_direccion', $home_id);
$mail_lat = get_field('contacto_email', $home_id);
?>

<div id="sidebar-oculto" class="sidebar-container">
    
    <div class="sidebar-trigger">
        <i class="bi bi-chevron-right fs-4 text-white"></i>
    </div>

    <div class="sidebar-content d-flex flex-column h-100 p-4">
        
        <div class="mb-4 pb-3 border-bottom border-light border-opacity-25">
            <span class="h5 fw-bold text-white text-uppercase">
                 
            </span>
        </div>

        <div class="mb-auto text-white">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'menu-principal',
                'container'      => false,
                'menu_class'     => 'list-unstyled d-flex flex-column gap-3 mb-0',
                'link_class'     => 'text-white text-decoration-none fs-6 text-uppercase sidebar-link', // Clase especial CSS
            ));
            ?>
        </div>

        <div class="sidebar-info mt-4 pt-4 border-top border-light border-opacity-25 text-white opacity-100 small">
            <?php if($tel_lat): ?>
                <p class="mb-2"><i class="bi bi-telephone me-2"></i> <?php echo $tel_lat; ?></p>
            <?php endif; ?>
            
            <?php if($mail_lat): ?>
                <p class="mb-2"><i class="bi bi-envelope me-2"></i> <?php echo $mail_lat; ?></p>
            <?php endif; ?>

            <?php if($dir_lat): ?>
                <p class="mb-0"><i class="bi bi-geo-alt me-2"></i> <?php echo $dir_lat; ?></p>
            <?php endif; ?>
        </div>

        <div class="sidebar-socials mt-3 d-flex gap-3">
            <?php if($fb): ?> <a href="<?php echo esc_url($fb); ?>" target="_blank" class="text-white"><i class="bi bi-facebook fs-5"></i></a> <?php endif; ?>
            <?php if($ig): ?> <a href="<?php echo esc_url($ig); ?>" target="_blank" class="text-white"><i class="bi bi-instagram fs-5"></i></a> <?php endif; ?>
            <?php if($tt): ?> <a href="<?php echo esc_url($tt); ?>" target="_blank" class="text-white"><i class="bi bi-tiktok fs-5"></i></a> <?php endif; ?>
            <?php if($wa): ?> <a href="<?php echo esc_url($wa); ?>" target="_blank" class="text-white"><i class="bi bi-whatsapp fs-5"></i></a> <?php endif; ?>
        </div>

    </div>
</div>

<footer class="footer-bar">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">
                        &copy; <?php echo date('Y'); ?> Parroquia San José de los Cerrillos.
                        
                        <span class="d-none d-md-inline mx-2">|</span>
                        <br class="d-md-none"> 

                        <span style="font-weight: 600;">Design by DSDB Studio</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>