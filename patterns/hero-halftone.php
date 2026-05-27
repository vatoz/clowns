<?php
/**
 * Title: Hero · halftone masthead
 * Slug:  phc/hero-halftone
 * Categories: phc, featured
 * Description: Big halftone-anchored masthead with chunky display title.
 * Keywords: hero, masthead, halftone
 * Block Types: core/post-content
 */
?>
<!-- wp:html -->
<section class="phc-hero" style="min-height:380px;text-align:center">
	<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-40px;left:50%;transform:translateX(-50%);width:520px;height:520px;opacity:1;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
	<p class="phc-label">— <?php esc_html_e( 'A COLLECTION OF STUPIDITY', 'phc' ); ?> —</p>
	<h1 style="margin:0.4em auto 0;max-width:900px"><?php esc_html_e( 'PRAGUE HAS CLOWNS.', 'phc' ); ?></h1>
	<p class="phc-hero__lead" style="margin-left:auto;margin-right:auto"><?php esc_html_e( 'Platform for contemporary clowning, physical comedy, and performative experiments.', 'phc' ); ?></p>
</section>
<!-- /wp:html -->
