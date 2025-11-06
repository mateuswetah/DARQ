<?php

/**
 * Adiciona ações para inserir botões de compartilhar e voltar na header
 */
function darq_add_share_and_back_buttons() {
    $current_post_type = get_post_type();

    if ( $current_post_type === 'post' || $current_post_type === 'page' )
        return;

    ?>
    <div class="darq-header-elements">
        <button class="darq-header-button darq-header-button--back" onclick="event.preventDefault(); window && window.history && window.history ? window.history.back() : null">
            <span class="icon is-medium">
                <i class="dashicons dashicons-arrow-left-alt"></i>
            </span>
        </button>
        <button class="darq-header-button darq-header-button--share" onclick="event.preventDefault(); document.getElementsByClassName('darq-social-icons')[0].classList.toggle('is-list-open');">
            <span class="icon is-medium">
                <i class="dashicons dashicons-share"></i>
            </span>
            <div class="darq-social-icons">
                <?php echo blocksy_get_social_share_box(); ?>
            </div>
        </button>
    </div>
    <?php
}
add_action('blocksy:hero:before', 'darq_add_share_and_back_buttons');

/** 
 * Na página de um item, adiciona um link para a lista de itens
 */
function darq_add_link_to_items_list() {
    
    if ( is_singular() ) {
        $collections_post_types = \Tainacan\Repositories\Repository::get_collections_db_identifiers();
        $current_post_type = get_post_type();
            
        if (in_array($current_post_type, $collections_post_types)) {
            echo ('<div class="item-navigation-source-link wp-block-buttons is-layout-flex wp-block-buttons-is-layout-flex"><div class="wp-block-button is-style-solid-shadow"><a class="wp-block-button__link wp-element-button" href="' . darq_tainacan_get_source_item_list_url() . '">Voltar para a lista</a></div></div>');
        }
    }
}
add_action('blocksy:template:after', 'darq_add_link_to_items_list');

/**
 * Retrieves the current items list source link
 */
function darq_tainacan_get_source_item_list_url() {
	$args = $_GET;
	if (isset($args['ref'])) {
		$ref = $_GET['ref'];
		unset($args['pos']);
		unset($args['ref']);
		unset($args['source_list']);
		return $ref . '?' . http_build_query(array_merge($args));
	} else {
		unset($args['pos']);
		unset($args['ref']);
		unset($args['source_list']);
		return tainacan_get_the_collection_url() . '?' . http_build_query(array_merge($args));
	}
}

/**
 * Adiciona o banner de planeje sua visita na página de arquivo do post type Exposições
 */
function darq_add_visit_acervo_banner_to_expositions_list() {
    if ( is_post_type_archive('exposicoes') ) {
        // Get the pattern registry instance
        $registry = WP_Block_Patterns_Registry::get_instance();

        // Retrieve the pattern by slug
        $pattern = $registry->get_registered( 'darq/planeje-sua-visita' );

        // Check if the pattern exists and render its content
        if ( $pattern && ! empty( $pattern['content'] ) ) {
            echo '<div style="height:64px" aria-hidden="true" class="wp-block-spacer"></div>';
            echo do_blocks( $pattern['content'] );
        }
    }
}
add_action('blocksy:loop:after', 'darq_add_visit_acervo_banner_to_expositions_list');