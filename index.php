<?php get_header(); ?>

<?php
// --- 1. OBTENER DATOS DE ACF ---
// Asegúrate de haber creado el grupo de campos "Sección Nosotros" en ACF
// con los nombres: nosotros_titulo, nosotros_foto, nosotros_nombre, nosotros_texto, nosotros_texto_extra
$titulo      = get_field('nosotros_titulo');
$foto        = get_field('nosotros_foto');
$nombre      = get_field('nosotros_nombre');
$texto       = get_field('nosotros_texto');
$texto_extra = get_field('nosotros_texto_extra');
?>

<section id="nosotros" class="min-vh-100 d-flex align-items-center py-5 position-relative" style="background-color: var(--color-terracota-100); color: var(--color-marfil-100);">
    
    <div class="container">
        
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="text-uppercase fw-bold display-6">
                    <?php echo $titulo ? $titulo : 'Título Sección'; ?>
                </h2>
            </div>
        </div>

        <div class="row align-items-center gx-lg-5">
            
            <div class="col-lg-5 text-center mb-5 mb-lg-0">
                
                <div class="marco-foto shadow-sm mb-3">
                    <?php if($foto): ?>
                        <img src="<?php echo $foto; ?>" alt="<?php echo $nombre; ?>" class="foto-cura img-fluid">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/400x400/cc8888/ffffff?text=Foto" alt="Foto" class="foto-cura img-fluid">
                    <?php endif; ?>
                </div>
                
                <h3 class="h4 fw-bold mt-2"><?php echo $nombre ? $nombre : 'Nombre del Cura'; ?></h3>
            </div>

            <div class="col-lg-7 d-flex flex-column gap-4">
                
                <div class="texto-presentacion text-justify fs-6 lh-lg">
                    <?php echo $texto ? $texto : 'Aquí irá el texto de presentación que cargues desde el administrador...'; ?>
                </div>

                <?php if($texto_extra): ?>
                    <div class="text-center mt-3">
                        <span class="pastilla-texto">
                            <?php echo $texto_extra; ?>
                        </span>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </div>

</section>

<section id="horarios" class="min-vh-100 py-5 position-relative" style="background-color: var(--color-cremaCalido-100);">
    <div class="container">
        
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="text-uppercase fw-bold display-6 texto-verde-100">
                    <?php 
                    $horarios_title = get_field('horarios_titulo_main');
                    echo $horarios_title ? $horarios_title : 'Horarios'; 
                    ?>
                </h2>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            
            <?php 
            // Definimos qué campos leer para cada una de las 3 tarjetas
            // Estructura: [Titulo, Bloque1, Bloque2, Bloque3]
            $tarjetas_config = [
                1 => ['h1_titulo', 'h1_bloque_1', 'h1_bloque_2', 'h1_bloque_3'],
                2 => ['h2_titulo', 'h2_bloque_1', 'h2_bloque_2', 'h2_bloque_3'],
                3 => ['h3_titulo', 'h3_bloque_1', 'h3_bloque_2', 'h3_bloque_3'],
            ];

            foreach($tarjetas_config as $i => $campos):
                // Obtenemos los valores de ACF
                $titulo_card = get_field($campos[0]);
                $b1          = get_field($campos[1]);
                $b2          = get_field($campos[2]);
                $b3          = get_field($campos[3]);
            ?>
            
            <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                <div class="tarjeta-horario w-100 shadow-sm d-flex flex-column">
                    
                    <h3 class="titulo-tarjeta">
                        <?php echo $titulo_card ? $titulo_card : 'Título'; ?>
                    </h3>
                    
                    <div class="contenido-wysiwyg flex-grow-1 d-flex flex-column justify-content-center">
                        
                        <?php if($b1): ?>
                            <div class="bloque-horario">
                                <?php echo $b1; ?>
                            </div>
                        <?php endif; ?>

                        <?php if($b2): ?>
                            <hr class="separador-horario">
                            <div class="bloque-horario">
                                <?php echo $b2; ?>
                            </div>
                        <?php endif; ?>

                        <?php if($b3): ?>
                            <hr class="separador-horario">
                            <div class="bloque-horario">
                                <?php echo $b3; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>

<section id="servicios" class="min-vh-100 d-flex align-items-center py-5 position-relative" style="background-color: var(--color-terracota-100); color: var(--color-marfil-100);">
    <div class="container">
        
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="text-uppercase fw-bold display-6" style="color: var(--color-marfil-100);">
                    <?php 
                    $serv_title = get_field('servicios_titulo_main');
                    echo $serv_title ? $serv_title : 'Servicios'; 
                    ?>
                </h2>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            
            <?php 
            // Loop simple para las 3 tarjetas
            $servicios_config = [
                1 => ['serv_1_titulo', 'serv_1_contenido'],
                2 => ['serv_2_titulo', 'serv_2_contenido'],
                3 => ['serv_3_titulo', 'serv_3_contenido'],
            ];

            foreach($servicios_config as $i => $campos):
                $titulo = get_field($campos[0]);
                $contenido = get_field($campos[1]);
            ?>
            
            <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                <div class="tarjeta-servicio w-100 shadow-sm d-flex flex-column">
                    
                    <h3 class="titulo-tarjeta">
                        <?php echo $titulo ? $titulo : 'Servicio ' . $i; ?>
                    </h3>
                    
                    <div class="contenido-servicio flex-grow-1">
                        <?php echo $contenido ? $contenido : '<p style="text-align:center">REQUISITOS</p><ul><li>Cargar datos...</li></ul>'; ?>
                    </div>

                </div>
            </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>

<section id="eventos" class="position-relative" style="background-color: var(--color-cremaCalido-100);">
    <div class="container py-lg-5">
        
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-2" style="font-family: var(--fuente-titulos); color: var(--color-verdeLima-100);">
                    Eventos
                </h2>
                <p class="fs-4" style="font-family: var(--fuente-subtitulos); color: var(--color-verdeLima-80);">
                    Próximos eventos y actividades
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            
            <?php 
            // 1. CONSULTA: Traer post de categoría 'eventos'
            $args_eventos = array(
                'category_name'  => 'eventos', // Slug de la categoría
                'posts_per_page' => 6,         // Máximo 6
                'post_status'    => 'publish',
                // Opcional: Ordenar por fecha del evento (campo ACF) en lugar de fecha de publicación
                // 'meta_key' => 'post_fecha_evento', 'orderby' => 'meta_value', 'order' => 'ASC'
            );
            
            $query_eventos = new WP_Query($args_eventos);

            if ( $query_eventos->have_posts() ) :
                while ( $query_eventos->have_posts() ) : $query_eventos->the_post();
                    
                    // --- OBTENER DATOS ACF ---
                    $img_acf   = get_field('post_imagen'); // Array
                    $subtitulo = get_field('post_subtitulo');
                    $fecha_evt = get_field('post_fecha_evento');

                    // Lógica Imagen Default
                    if( $img_acf ) {
                        $url_img = $img_acf['url'];
                        $alt_img = $img_acf['alt'];
                    } else {
                        // RUTA A TU IMAGEN DEFAULT (Asegurate de tenerla o usa placeholder)
                        $url_img = get_template_directory_uri() . '/img/evento-default.jpg'; 
                        $alt_img = 'Evento Parroquial';
                    }
            ?>

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                <a href="<?php the_permalink(); ?>" class="text-decoration-none w-100">
                    <article class="tarjeta-evento h-100 d-flex flex-column">
                        
                        <div class="img-evento-contenedor">
                            <img src="<?php echo esc_url($url_img); ?>" alt="<?php echo esc_attr($alt_img); ?>" class="img-evento">
                            
                            <?php if($fecha_evt): ?>
                                <div class="badge-fecha">
                                    <?php echo $fecha_evt; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <h3 class="titulo-evento-home">
                            <?php the_title(); ?>
                        </h3>
                        
                        <div class="resumen-evento-home">
                            <?php 
                            // Si hay subtítulo ACF úsalo, si no, usa el extracto automático
                            if($subtitulo) {
                                echo wp_trim_words($subtitulo, 20, '...');
                            } else {
                                echo wp_trim_words( get_the_excerpt(), 20, '...' ); 
                            }
                            ?>
                        </div>

                    </article>
                </a>
            </div>

            <?php 
                endwhile;
                wp_reset_postdata(); // Limpiar consulta
            else : 
            ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No hay eventos próximos cargados.</p>
                </div>
            <?php endif; ?>

        </div>
        
        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="<?php echo site_url('/eventos/'); ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2" style="border-color: var(--color-verdeLima-100); color: var(--color-verdeLima-100);">
                    Ver todos los eventos
                </a>
            </div>
        </div>

    </div>
</section>

<section id="prensa" class="position-relative" style="background-color: var(--color-terracota-100);">
    <div class="container py-lg-5">
        
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-2" style="font-family: var(--fuente-titulos); color: var(--color-marfil-100);">
                    Prensa
                </h2>
                <p class="fs-4" style="font-family: var(--fuente-subtitulos); color: var(--color-marfil-100); opacity: 0.9;">
                    Fomentar la comunidad y la fe juntos.
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            
            <?php 
            // 1. CONSULTA: Categoría 'noticias'
            $args_noticias = array(
                'category_name'  => 'noticias', // Slug exacto de la categoría
                'posts_per_page' => 6,
                'post_status'    => 'publish',
                'orderby'        => 'date',    // Ordenar por fecha de publicación
                'order'          => 'DESC'     // Lo más nuevo primero
            );
            
            $query_noticias = new WP_Query($args_noticias);

            if ( $query_noticias->have_posts() ) :
                while ( $query_noticias->have_posts() ) : $query_noticias->the_post();
                    
                    // --- OBTENER DATOS ---
                    $img_acf   = get_field('post_imagen');
                    $subtitulo = get_field('post_subtitulo');
                    
                    // FECHA: Usamos la fecha de publicación automática de WP
                    $fecha_pub = get_the_date('d/m/Y'); 

                    // IMAGEN (Lógica de Default)
                    if( $img_acf && isset($img_acf['url']) ) {
                        $url_img = $img_acf['url'];
                        $alt_img = $img_acf['alt'];
                    } else {
                        // Usamos una imagen por defecto (asegúrate que la ruta sea correcta)
                        // Si quieres una distinta para noticias, cambia el nombre del archivo aquí
                        $url_img = get_template_directory_uri() . '/img/evento-default.jpg'; 
                        $alt_img = 'Noticia Parroquial';
                    }
            ?>

            <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                <a href="<?php the_permalink(); ?>" class="text-decoration-none w-100">
                    <article class="tarjeta-evento h-100 d-flex flex-column"> 
                        <div class="img-evento-contenedor">
                            <img src="<?php echo esc_url($url_img); ?>" alt="<?php echo esc_attr($alt_img); ?>" class="img-evento">
                            
                            <div class="badge-fecha-noticia">
                                <?php echo $fecha_pub; ?>
                            </div>
                        </div>

                        <h3 class="titulo-noticia-home">
                            <?php the_title(); ?>
                        </h3>
                        
                        <div class="resumen-noticia-home">
                            <?php 
                            if($subtitulo) {
                                echo wp_trim_words($subtitulo, 20, '...');
                            } else {
                                echo wp_trim_words( get_the_excerpt(), 20, '...' ); 
                            }
                            ?>
                        </div>

                    </article>
                </a>
            </div>

            <?php 
                endwhile;
                wp_reset_postdata(); // Limpiamos la consulta para no afectar lo que siga
            else : 
            ?>
                <div class="col-12 text-center py-5">
                    <p class="fs-5" style="color: var(--color-marfil-100); opacity: 0.8;">
                        No hay noticias recientes para mostrar.
                    </p>
                </div>
            <?php endif; ?>

        </div>
        
        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="<?php echo site_url('/noticias/'); ?>" class="btn btn-outline-noticias rounded-pill px-4 py-2">
                    Ver todas las noticias
                </a>
            </div>
        </div>

    </div>
</section>

<?php 
// OBTENER DATOS ACF
$home_id = get_option('page_on_front');

// Campos ACF (Grupo "Home - Contacto")
$titulo_cont = get_field('contacto_titulo_seccion', $home_id);
$img_cont    = get_field('contacto_imagen', $home_id);

// Campos de Texto y Teléfono Principal
$txt_gral    = get_field('contacto_texto', $home_id); 
$telefono    = get_field('contacto_telefono', $home_id); // CORREGIDO

// Datos de la derecha
$email_cont  = get_field('contacto_email', $home_id);
$dir_cont    = get_field('contacto_direccion', $home_id);
$wa_cont     = get_field('contacto_whatsapp', $home_id);
?>

<section id="contacto" class="seccion-contacto">
    <div class="container py-lg-5">
        
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="titulo-contacto">
                    <?php echo $titulo_cont ? $titulo_cont : 'Contacto'; ?>
                </h2>
            </div>
        </div>

        <div class="row g-5 align-items-center">
            
            <div class="col-lg-6">
                <h3 class="h4 fw-bold mb-4">Formulario de contacto</h3>
                
                <form action="" method="post">
                    
                    <div class="mb-3">
                        <label class="label-contacto">Nombre y Apellido</label>
                        <input type="text" class="form-control-custom w-100" placeholder="">
                    </div>

                    <div class="mb-3">
                        <label class="label-contacto">Celular</label>
                        <input type="tel" class="form-control-custom w-100" placeholder="">
                    </div>

                    <div class="mb-3">
                        <label class="label-contacto">Mensaje</label>
                        <textarea class="form-control-custom w-100" rows="5" placeholder=""></textarea>
                    </div>

                    <button type="submit" class="btn text-white rounded-pill px-5 py-2 fw-bold" style="background-color: var(--color-terracota-100);">
                        Enviar Mensaje
                    </button>

                </form>
            </div>

            <div class="col-lg-6 ps-lg-5">
                
                <?php if($img_cont): ?>
                    <div class="mb-4">
                        <img src="<?php echo esc_url($img_cont['url']); ?>" 
                             alt="Contacto Parroquia" 
                             class="img-fluid rounded shadow-sm w-100"
                             style="max-height: 300px; object-fit: cover; border-radius: 20px;">
                    </div>
                <?php endif; ?>

                <?php if($txt_gral): ?>
                    <div class="text-center mb-4">
                        <p class="mb-0 fs-6">
                            <?php echo $txt_gral; ?>
                            
                            <?php if($telefono): ?>
                                <br>
                                <span class="fw-bold" style="color: var(--color-terracota-100); font-size: 1.1rem;">
                                    <?php echo $telefono; ?>
                                </span>
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>

                <div class="d-flex flex-column gap-3 mt-2">
                    
                    <?php if($email_cont): ?>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-envelope-fill icono-contacto flex-shrink-0"></i> <div class="lh-1 ms-2"> <strong class="d-block text-uppercase small opacity-75">Email</strong>
                            <span class="small text-break"><?php echo $email_cont; ?></span> </div>
                    </div>
                    <?php endif; ?>

                    <?php if($dir_cont): ?>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-geo-alt-fill icono-contacto flex-shrink-0"></i>
                        <div class="lh-1 ms-2">
                            <strong class="d-block text-uppercase small opacity-75">Ubicación</strong>
                            <span class="small"><?php echo $dir_cont; ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($wa_cont): ?>
                    <div class="d-flex align-items-center mt-2"> <a href="https://wa.me/<?php echo str_replace([' ','+','-'], '', $wa_cont); ?>" target="_blank" class="text-decoration-none d-flex align-items-center" style="color: var(--color-verdeLima-100);">
                            <i class="bi bi-whatsapp icono-contacto flex-shrink-0" style="color: #25D366;"></i>
                            <div class="lh-1 ms-2 text-start">
                                <strong class="d-block text-uppercase small opacity-75">WhatsApp</strong>
                                <span class="fw-bold small"><?php echo $wa_cont; ?></span>
                            </div>
                        </a>
                    </div>
                    <?php endif; ?>

                </div>

            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
</body>
</html>