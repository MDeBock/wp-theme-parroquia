<?php
// 1. CONFIGURACIÓN DEL TEMA (SOPORTE)
function mi_tema_setup() {
    // Activar soporte para Logotipo Personalizado
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Activar soporte para Título de la página (recomendado)
    add_theme_support( 'title-tag' );
    
    // Activar soporte para imágenes destacadas (lo usaremos luego)
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'mi_tema_setup' );


// 2. REGISTRAR MENÚS
function registrar_menu_principal() {
    register_nav_menus( array(
        'menu-principal' => __( 'Menú Principal', 'mi-tema' ),
    ) );
}
add_action( 'after_setup_theme', 'registrar_menu_principal' );


// 3. CARGAR ESTILOS Y SCRIPTS
function cargar_estilos_scripts() {
    // CSS de Bootstrap
    wp_enqueue_style( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' );
    
    // Iconos de Bootstrap
    wp_enqueue_style( 'bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css' );

    // Tu style.css principal
    wp_enqueue_style( 'mi-estilo', get_stylesheet_uri() );

    // JS de Bootstrap
    wp_enqueue_script( 'bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', array(), '5.3.0', true );
}
add_action( 'wp_enqueue_scripts', 'cargar_estilos_scripts' );


// 4. CLASES DE BOOTSTRAP PARA EL MENÚ (NAV-LINK)
function add_bootstrap_nav_link_class($atts, $item, $args) {
    if($args->theme_location == 'menu-principal') {
        $atts['class'] = 'nav-link';
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'add_bootstrap_nav_link_class', 1, 3);


// 5. CLASES DE BOOTSTRAP PARA EL MENÚ (NAV-ITEM)
function add_bootstrap_nav_item_class($classes, $item, $args) {
    if($args->theme_location == 'menu-principal') {
        $classes[] = 'nav-item';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'add_bootstrap_nav_item_class', 1, 3);

/* FIN DEL ARCHIVO - NO AGREGAR NADA DEBAJO DE ESTO, NI SIQUIERA ESPACIOS */


/**
 * AUTO-ASIGNAR CATEGORÍA SEGÚN CAMPO ACF
 * Al guardar un post, lee el campo 'tipo_post' y asigna la categoría WordPress correspondiente.
 */
function asignar_categoria_automatica( $post_id ) {
    
    // 1. Evitamos bucles infinitos o que se ejecute en autoguardados
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
        return;
    }

    // 2. Obtenemos el valor del campo ACF 'tipo_post' (evento o noticia)
    // Nota: Asegúrate de que el nombre del campo en ACF sea 'tipo_post'
    $tipo_seleccionado = get_field('tipo_post', $post_id);

    // 3. Lógica de asignación
    if ( $tipo_seleccionado === 'evento' ) {
        
        // Asignamos la categoría por su SLUG (ej: 'eventos')
        // El tercer parámetro 'false' significa que REEMPLAZA las categorías anteriores (evita mezclas)
        wp_set_object_terms( $post_id, 'eventos', 'category', false );

    } elseif ( $tipo_seleccionado === 'noticia' ) {
        
        // Asignamos la categoría 'noticias'
        // Asegúrate de crear la categoría 'Noticias' en WordPress y que su slug sea 'noticias'
        wp_set_object_terms( $post_id, 'noticias', 'category', false );
    }
}

// Ejecutamos esta función después de que ACF haya guardado sus datos (prioridad 20)
add_action('acf/save_post', 'asignar_categoria_automatica', 20);