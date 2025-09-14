<?php

/**
 * Registers the exposicoes post type.
 */
function darq_exposicao_post_type_init() {

    $args = array(
        'labels'             => array(
            'name'                  => _x( 'Exposições', 'Post type general name', 'darq' ),
            'singular_name'         => _x( 'Exposição', 'Post type singular name', 'darq' ),
            'menu_name'             => _x( 'Exposições', 'Admin Menu text', 'darq' ),
            'name_admin_bar'        => _x( 'Exposição', 'Add New on Toolbar', 'darq' ),
            'add_new'               => __( 'Adicionar Nova', 'darq' ),
            'add_new_item'          => __( 'Adicionar Nova Exposição', 'darq' ),
            'new_item'              => __( 'Nova Exposição', 'darq' ),
            'edit_item'             => __( 'Editar Exposição', 'darq' ),
            'view_item'             => __( 'Ver Exposição', 'darq' ),
            'all_items'             => __( 'Todos as Exposições', 'darq' ),
            'search_items'          => __( 'Pesquisar Exposições', 'darq' ),
            'parent_item_colon'     => __( 'Exposições raiz:', 'darq' ),
            'not_found'             => __( 'Nenhuma Exposição encontrada.', 'darq' ),
            'not_found_in_trash'    => __( 'Nenhuma Exposição encontrada na lixeira.', 'darq' ),
            'featured_image'        => _x( 'Imagem de capa do Exposição', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'darq' ),
            'set_featured_image'    => _x( 'Configurar imagem de capa', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'darq' ),
            'remove_featured_image' => _x( 'Remover imagem de capa', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'darq' ),
            'use_featured_image'    => _x( 'Usar como imagem de capa', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'darq' ),
            'archives'              => _x( 'Lista de Exposições', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'darq' ),
            'insert_into_item'      => _x( 'Inserir na Exposição', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'darq' ),
            'uploaded_to_this_item' => _x( 'Enviado para esta Exposição', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'darq' ),
            'filter_items_list'     => _x( 'Filtrar lista de Exposições', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'darq' ),
            'items_list_navigation' => _x( 'Navegação na lista de Exposições', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'darq' ),
            'items_list'            => _x( 'Lista de Exposições', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'darq' ),
        ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'exposicoes' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'show_in_rest'       => true,
        'menu_position'      => null,
        'menu_icon'          => 'dashicons-format-gallery',
        'supports'           => array( 'title', 'editor', 'author', 'thumbnail' ),
        'template'           => array(

            // Padrão com o banner da exposição
            array(
                'core/pattern',
                array(
                    'slug' => 'darq/banner-de-exposicao'
                )
            ),
            
            // Paragraph com linha em branco
            array(
                'core/paragraph',
                array(
                    'placeholder' => 'Insira aqui conteúdo textual sobre a exposição...',
                    'content' => ''
                )
            ),
            
            // Tainacan Dynamic Items List
            array(
                'tainacan/dynamic-items-list',
                array(
                    'showName' => false,
                    'align' => 'wide',
                    'showImage' => true,
                    'showSearchBar' => false,
                    'showCollectionHeader' => false,
                    'showCollectionLabel' => false,
                    'imageSize' => 'tainacan-medium',
                    'layout' => 'grid',
                    'loadStrategy' => 'search',
                    'maxColumnsCount' => 3,
                    'maxItemsNumber' => 12
                )
            ),
            
            // Primeiro paragraph final
            array(
                'core/paragraph',
                array(
                    'placeholder' => 'Insira aqui mais conteúdo textual sobre a exposição...',
                    'content' => ''
                )
                ),

            // Padrão com a chamada para planejar visita
            array(
                'core/pattern',
                array(
                    'slug' => 'darq/planeje-sua-visita'
                )
            )
        )     
    );

    register_post_type( 'exposicoes', $args );
}
add_action( 'init', 'darq_exposicao_post_type_init' );