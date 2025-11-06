<?php

if (! defined('WP_DEBUG')) {
	die( 'Direct access forbidden.' );
}


/**
 * Enfileira scripts e estilos necessários.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'darq-style', get_stylesheet_uri() );
	wp_enqueue_style( 'dashicons' ); // Para os ícone de voltar e compartilhar
});

// Tipos de post personalizados.
require get_stylesheet_directory() . '/inc/block-patterns.php';
require get_stylesheet_directory() . '/inc/post-types.php';
require get_stylesheet_directory() . '/inc/elements.php';
require get_stylesheet_directory() . '/inc/3d-viewer-integration.php';