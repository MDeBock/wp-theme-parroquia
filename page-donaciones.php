<?php
/*
Template Name: Página Donaciones
*/

get_header('interno'); // Usamos el header blanco/interno
?>

<div class="container py-5 mb-5">
    
    <?php 
    // 1. OBTENER DATOS ACF
    // Usamos get_the_ID() para sacar los datos de la página actual
    $id = get_the_ID();

    $titulo_seccion = get_field('donaciones_titulo_seccion', $id);

    // Grupos de datos (Arrays para recorrerlos más fácil o variables directas)
    // Opción directa para control total:
    $tit_1 = get_field('donaciones_titulo_1', $id);
    $txt_1 = get_field('donaciones_texto_1', $id);

    $tit_2 = get_field('donaciones_titulo_2', $id);
    $txt_2 = get_field('donaciones_texto_2', $id);

    $tit_3 = get_field('donaciones_titulo_3', $id);
    $txt_3 = get_field('donaciones_texto_3', $id);
    ?>

    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="display-4 fw-bold" style="color: var(--color-terracota-100); text-transform: uppercase;">
                <?php echo $titulo_seccion ? $titulo_seccion : 'Donaciones'; ?>
            </h2>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">

            <?php if ( !empty($tit_1) ) : ?>
                <div class="mb-5">
                    <h4 class="fw-bold text-decoration-underline mb-3" style="color: var(--color-verdeLima-100); text-align: left;">
                        <?php echo ucfirst(strtolower($tit_1)); ?>
                    </h4>
                    <div class="fs-5" style="color: var(--color-verdeLima-80); text-align: justify; line-height: 1.8;">
                        <?php echo nl2br($txt_1); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( !empty($tit_2) ) : ?>
                <div class="mb-5">
                    <h4 class="fw-bold text-decoration-underline mb-3" style="color: var(--color-verdeLima-100); text-align: left;">
                        <?php echo ucfirst(strtolower($tit_2)); ?>
                    </h4>
                    <div class="fs-5" style="color: var(--color-verdeLima-80); text-align: justify; line-height: 1.8;">
                        <?php echo nl2br($txt_2); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( !empty($tit_3) ) : ?>
                <div class="mb-5">
                    <h4 class="fw-bold text-decoration-underline mb-3" style="color: var(--color-verdeLima-100); text-align: left;">
                        <?php echo ucfirst(strtolower($tit_3)); ?>
                    </h4>
                    <div class="fs-5" style="color: var(--color-verdeLima-80); text-align: justify; line-height: 1.8;">
                        <?php echo nl2br($txt_3); ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mt-5 text-center">
                <a href="<?php echo home_url(); ?>" class="btn btn-outline-dark rounded-pill px-4 py-2" style="border-color: var(--color-verdeLima-100); color: var(--color-verdeLima-100);">
                    <i class="bi bi-arrow-left me-2"></i> Regresar al Inicio
                </a>
            </div>

        </div>
    </div>

</div>

<?php get_footer(); ?>