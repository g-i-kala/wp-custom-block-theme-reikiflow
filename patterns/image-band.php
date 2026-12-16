<?php
/**
 * Title: Tekst na zdjęciu
 * Slug: reikiflow/image-band
 * Categories: reikiflow
 * Description: Sekcja ze zdjęciem w tle i jasną kartą z tekstem (jak „My Journey” w oryginale).
 * Viewport Width: 1400
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/pattern-background.jpg' ) ); ?>","dimRatio":10,"customOverlayColor":"#ffffff","isUserOverlayColor":true,"minHeight":60,"minHeightUnit":"vh","isDark":false,"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|160","bottom":"var:preset|spacing|160"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-light" style="padding-top:var(--wp--preset--spacing--160);padding-bottom:var(--wp--preset--spacing--160);min-height:60vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pattern-background.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-10 has-background-dim" style="background-color:#ffffff"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"rf-glass","layout":{"type":"constrained"}} -->
<div class="wp-block-group rf-glass"><!-- wp:heading -->
<h2 class="wp-block-heading">Nagłówek sekcji</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tekst sekcji. Kilka zdań na jasnym tle karty, czytelnych na zdjęciu.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
