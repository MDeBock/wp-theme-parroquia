<?php get_header('interno'); // Usamos el header blanco ?>

<div class="container py-5">
    
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h1 class="display-4 fw-bold text-uppercase" style="color: var(--color-terracota-100);">
                <?php single_cat_title(); ?>
            </h1>
            <p class="lead text-muted">
                <?php echo category_description(); ?>
            </p>
        </div>
    </div>

    <div class="d-flex flex-column gap-4">
        
        <?php 
        // 1. OBTENER CATEGORÍA ACTUAL Y CONFIGURAR CONSULTA
        $categoria = get_queried_object();
        $slug      = $categoria->slug; // 'eventos' o 'noticias'

        // Argumentos base
        $args = array(
            'cat'            => $categoria->term_id,
            'posts_per_page' => 10, // Máximo 10 por página
            'paged'          => get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1 // Para que funcione la paginación si hay muchos
        );

        // LÓGICA DE ORDENAMIENTO
        if ( $slug === 'eventos' ) {
            // EVENTOS: Ordenar por la fecha del campo ACF
            $args['meta_key'] = 'post_fecha_evento';
            $args['orderby']  = 'meta_value_num';
            
            // ATENCIÓN: 'DESC' pone el año 4000 ARRIBA y el 3000 ABAJO (lo más lejano primero)
            // Si quisieras lo más próximo primero (mañana antes que el año que viene), cambia a 'ASC'.
            $args['order']    = 'DESC'; 
        } else {
            // NOTICIAS: Ordenar por fecha de publicación (lo más nuevo arriba)
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
        }

        // Creamos la consulta personalizada
        $query = new WP_Query($args);

        if ( $query->have_posts() ) : while ( $query->have_posts() ) : $query->the_post(); 
            
            // --- OBTENER DATOS ACF ---
            $img_acf   = get_field('post_imagen');
            $resumen   = get_field('post_subtitulo');
            
            // PREPARAR FECHA Y BADGE SEGÚN TIPO
            if ( $slug === 'eventos' ) {
                // Es Evento: Usamos fecha del evento
                $fecha_raw = get_field('post_fecha_evento'); // Viene como Ymd
                if($fecha_raw) {
                    $dateObj = DateTime::createFromFormat('Ymd', $fecha_raw);
                    // Si falla el formato, intenta mostrarlo tal cual
                    $fecha_txt = $dateObj ? $dateObj->format('d/m/Y') : $fecha_raw;
                    $badge_html = '📅 Fecha: ' . $fecha_txt;
                } else {
                    $badge_html = '';
                }
            } else {
                // Es Noticia: Usamos fecha de publicación
                $badge_html = '📰 ' . get_the_date('d/m/Y');
            }

            // IMAGEN DEFAULT (Tu archivo local)
            if( $img_acf ) {
                $url_img = $img_acf['url'];
            } else {
                // Ruta a tu imagen por defecto local
                $url_img = get_template_directory_uri() . '/img/evento-default.jpg'; 
            }
        ?>
            
            <article class="card border-0 shadow-sm overflow-hidden" style="background-color: var(--color-marfil-100); border-radius: 20px;">
                <div class="row g-0">
                    
                    <div class="col-md-8 d-flex flex-column justify-content-center p-4 order-2 order-md-1">
                        
                        <?php if($badge_html): ?>
                            <div class="mb-2">
                                <span class="badge rounded-pill px-3 py-2" style="background-color: var(--color-terracota-100); font-size: 0.85rem;">
                                    <?php echo $badge_html; ?>
                                </span>
                            </div>
                        <?php endif; ?>

                        <h2 class="card-title fw-bold mb-3" style="font-family: var(--fuente-titulos);">
                            <a href="<?php the_permalink(); ?>" class="text-decoration-none" style="color: var(--color-verdeLima-100);">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <div class="card-text mb-4 text-muted" style="font-size: 1rem; line-height: 1.6;">
                            <?php 
                            if($resumen) {
                                echo $resumen;
                            } else {
                                echo wp_trim_words( get_the_excerpt(), 35, '...' ); 
                            }
                            ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="fw-bold text-uppercase text-decoration-none" style="color: var(--color-terracota-100); letter-spacing: 1px; font-size: 0.9rem;">
                            Leer más &rarr;
                        </a>
                    </div>

                    <div class="col-md-4 order-1 order-md-2">
                        <a href="<?php the_permalink(); ?>" class="h-100 d-block">
                            <div class="w-100 h-100" style="min-height: 250px; background-image: url('<?php echo esc_url($url_img); ?>'); background-size: cover; background-position: center;">
                            </div>
                        </a>
                    </div>

                </div>
            </article>

        <?php endwhile; wp_reset_postdata(); else : ?>
            
            <div class="alert alert-light text-center py-5 border">
                No hay publicaciones en esta sección por el momento.
            </div>

        <?php endif; ?>
    </div>

</div>

<?php get_footer(); ?>