<?php

/**
 * Filtro para modificar a saída do documento do item. Caso seja um shortcode
 * de visualizador 3D, processa o shortcode para exibir o visualizador.
 */
add_filter( 'tainacan-item-get-document-as-html', function ( $html, $img_size, $item) {
    $type = $item->get_document_type();

    if ( 'text' != $type ) {
        return wp_kses_tainacan($html);
    }
    
    $document = $item->get_document();

    if ( strpos( $document, '[3d_viewer' ) === 0 ) {
        return do_shortcode( $document );
    }

    return wp_kses_tainacan($html);

}, 10, 3 );