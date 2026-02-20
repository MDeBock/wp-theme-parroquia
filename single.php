<?php get_header('interno'); // Usamos el header blanco ?>

<style>
    /* Contenedor central limitado para lectura cómoda */
    .single-container { max-width: 800px; margin: 0 auto; }
    
    /* Fecha destacada de Evento */
    .fecha-evento-badge { 
        background-color: var(--color-verdeLima-100); 
        color: #fff; padding: 10px 25px; 
        border-radius: 50px; font-weight: bold; 
        display: inline-block; margin-bottom: 2rem;
    }

    /* Pie de foto */
    .pie-foto {
        font-size: 0.9rem; color: var(--color-verdeLima-80);
        text-align: center; margin-top: 0.5rem; font-style: italic;
    }

    /* Firma de fecha en noticias */
    .firma-noticia {
        text-align: right; margin-top: 3rem; 
        font-style: italic; color: var(--color-verdeLima-80);
        border-top: 1px solid var(--color-cremaCalido-60); padding-top: 1rem;
    }

    /* Lightbox (Pantalla completa) */
    .img-clickeable { cursor: zoom-in; transition: opacity 0.3s; }
    .img-clickeable:hover { opacity: 0.9; }
    
    #lightbox-modal {
        display: none; position: fixed; z-index: 10000; 
        left: 0; top: 0; width: 100%; height: 100%; 
        background-color: rgba(0,0,0,0.9);
        justify-content: center; align-items: center;
    }
    #lightbox-img { max-width: 90%; max-height: 90%; border-radius: 5px; }
    #close-lightbox {
        position: absolute; top: 20px; right: 40px; 
        color: #fff; font-size: 40px; cursor: pointer;
    }
</style>

<div class="container py-5" style="margin-top: 20px;">
    
    <div class="mb-4">
        <a href="<?php echo home_url(); ?>" class="text-decoration-none fw-bold" style="color: var(--color-terracota-100);">
            &larr; Volver al inicio
        </a>
    </div>

    <div class="single-container bg-white p-4 p-md-5 shadow-sm rounded-3">

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); 
        
        // 1. OBTENER VARIABLES DE ACF
        $tipo          = get_field('tipo_post'); // 'evento' o 'noticia'
        $subtitulo     = get_field('post_subtitulo');
        
        // Fecha Evento: Intentamos formatearla
        $fecha_raw     = get_field('post_fecha_evento'); // Ymd
        $fecha_evento  = '';
        if($fecha_raw) {
            $dateObj = DateTime::createFromFormat('Ymd', $fecha_raw);
            $fecha_evento = $dateObj ? $dateObj->format('d/m/Y') : $fecha_raw;
        }

        $imagen        = get_field('post_imagen'); // Array
        $pie_foto      = get_field('post_pie_foto');
        $cuerpo        = get_field('post_cuerpo');
        $galeria       = get_field('post_galeria'); 
        
        // Fecha actual de publicación (para noticias)
        $fecha_publicacion = get_the_date('l, j \d\e F \d\e Y'); 
    ?>

        <h1 class="display-4 fw-bold mb-3 text-center" style="color: var(--color-terracota-100); font-family: var(--fuente-titulos);">
            <?php the_title(); ?>
        </h1>

        <?php if($subtitulo): ?>
            <p class="lead text-center mb-4" style="color: var(--color-verdeLima-80);">
                <?php echo $subtitulo; ?>
            </p>
        <?php endif; ?>

        <?php if ($tipo === 'evento'): ?>
            
            <?php if($fecha_evento): ?>
                <div class="text-center mb-4">
                    <span class="fecha-evento-badge">
                        📅 <?php echo $fecha_evento; ?>
                    </span>
                </div>
            <?php endif; ?>

            <?php if($imagen): ?>
                <div class="mb-4 text-center">
                    <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="img-fluid rounded img-clickeable lightbox-trigger">
                    <?php if($pie_foto): ?>
                        <div class="pie-foto"><?php echo $pie_foto; ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <?php if($imagen): ?>
                <div class="mb-5 text-center">
                    <img src="<?php echo esc_url($imagen['url']); ?>" alt="<?php echo esc_attr($imagen['alt']); ?>" class="img-fluid rounded img-clickeable lightbox-trigger">
                    <?php if($pie_foto): ?>
                        <div class="pie-foto"><?php echo $pie_foto; ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php endif; ?>

        <div class="contenido-post mb-5" style="color: var(--color-verdeLima-100); line-height: 1.8;">
            <?php echo $cuerpo; ?>
        </div>

        <?php if( $galeria && is_array($galeria) ): ?>
            <div class="galeria-seccion mb-5 pt-4 border-top">
                <h3 class="h4 mb-4 fw-bold text-center" style="color: var(--color-terracota-100);">Galería de Fotos</h3>
                <div class="row g-3">
                    <?php 
                    foreach( $galeria as $item ): 
                        // Según tu debug, la URL está en 'full_image_url'
                        if ( !empty($item['full_image_url']) ):
                            $url_final = $item['full_image_url'];
                    ?>
                        <div class="col-6 col-md-4">
                            <img src="<?php echo esc_url($url_final); ?>" 
                                 class="img-fluid rounded shadow-sm img-clickeable lightbox-trigger" 
                                 style="height: 150px; width: 100%; object-fit: cover;"
                                 alt="Foto galería">
                        </div>
                    <?php 
                        endif; 
                    endforeach; 
                    ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($tipo !== 'evento'): ?>
            <div class="firma-noticia">
                <?php echo $fecha_publicacion; ?>
            </div>
        <?php endif; ?>

    <?php endwhile; endif; ?>

    </div>
</div>

<div id="lightbox-modal">
    <span id="close-lightbox">&times;</span>
    <img id="lightbox-img" src="">
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('lightbox-modal');
    const modalImg = document.getElementById('lightbox-img');
    const closeBtn = document.getElementById('close-lightbox');
    const images = document.querySelectorAll('.lightbox-trigger');

    images.forEach(img => {
        img.addEventListener('click', function() {
            modal.style.display = "flex";
            modalImg.src = this.src;
        });
    });

    closeBtn.onclick = () => modal.style.display = "none";
    modal.onclick = (e) => { if (e.target !== modalImg) modal.style.display = "none"; };
});
</script>

<?php get_footer(); ?>