<?php
/**
 * Title: Planeje sua visita
 * Slug: darq/planeje-sua-visita
 * Categories: darq, banners, call-to-action
 * Viewport Width: 1280
 */

 $fundo_areia_img = esc_url( get_stylesheet_directory_uri() ) . '/assets/images/fundoAreia.jpg';
?>

<!-- wp:cover {"lock":{"move":false,"remove":false}, "url":"<?php echo $fundo_areia_img; ?>","isUserOverlayColor":true,"minHeight":200,"minHeightUnit":"px","customGradient":"linear-gradient(237deg,rgba(69,5,12,0) 0%,rgb(115,14,7) 100%)","sizeSlug":"large","align":"wide","style":{"spacing":{"padding":{"right":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1054px"}} -->
<div class="wp-block-cover alignwide" style="padding-right:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50);min-height:200px">
<img class="wp-block-cover__image-background size-large" alt="" src="<?php echo $fundo_areia_img; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(237deg,rgba(69,5,12,0) 0%,rgb(115,14,7) 100%)"></span><div class="wp-block-cover__inner-container">

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","alignItems": "center"}} -->
<div class="wp-block-group is-content-justification-center">

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|palette-color-10"}}}},"textColor":"palette-color-10","fontSize":"large"} -->
<p class="has-palette-color-10-color has-text-color has-link-color has-large-font-size" style="font-style:normal;font-weight:700">Planeje a sua visita!</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button is-style-solid-shadow">
<a class="wp-block-button__link wp-element-button">Quero visitar!</a>
</div>
<!-- /wp:button -->
</div>

<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>

</div>
<!-- /wp:cover -->