<?php
/**
 * Title: Dwie kolumny
 * Slug: reikiflow/two-columns
 * Categories: reikiflow
 * Description: Dwie kolumny z nagłówkiem i tekstem lub listą.
 * Viewport Width: 1400
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|160","bottom":"var:preset|spacing|160"}}},"templateLock":"contentOnly","layout":{"type":"constrained"},"className":"rf-section-soft"} -->
<div class="wp-block-group alignfull rf-section-soft" style="padding-top:var(--wp--preset--spacing--160);padding-bottom:var(--wp--preset--spacing--160)"><!-- wp:group {"className":"rf-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group rf-card"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Lewa kolumna</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tekst lewej kolumny.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Prawa kolumna</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Pierwszy punkt</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Drugi punkt</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Trzeci punkt</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
