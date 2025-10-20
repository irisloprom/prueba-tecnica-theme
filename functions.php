<?php

function prueba_tecnica_setup() {
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'prueba_tecnica_setup' );

function prueba_tecnica_enqueue_styles() {
    wp_enqueue_style( 'main-css', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'prueba_tecnica_enqueue_styles' );

function crear_cpt_peliculas() {
    $labels = array(
        'name'                  => _x( 'Películas', 'Post Type General Name', 'text_domain' ),
        'singular_name'         => _x( 'Película', 'Post Type Singular Name', 'text_domain' ),
        'menu_name'             => __( 'Películas', 'text_domain' ),
        'all_items'             => __( 'Todas las Películas', 'text_domain' ),
        'add_new_item'          => __( 'Añadir Nueva Película', 'text_domain' ),
        'edit_item'             => __( 'Editar Película', 'text_domain' ),
        'view_item'             => __( 'Ver Película', 'text_domain' ),
    );
    $args = array(
        'label'                 => __( 'Película', 'text_domain' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail' ),
        'public'                => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-format-video',
        'has_archive'           => true,
        'publicly_queryable'    => true,
    );
    register_post_type( 'pelicula', $args );
}
add_action( 'init', 'crear_cpt_peliculas' );