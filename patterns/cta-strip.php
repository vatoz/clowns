<?php
/**
 * Title: CTA strip · ticket / apply
 * Slug:  phc/cta-strip
 * Categories: phc, call-to-action
 * Description: Inverted dark strip with price + button. Used under hero on show / course pages.
 * Keywords: cta, ticket, button
 */
?>
<!-- wp:html -->
<div class="phc-ctastrip">
	<div>
		<div class="phc-ctastrip__label"><?php esc_html_e( 'tickets', 'phc' ); ?> · GoOut</div>
		<div class="phc-ctastrip__price">250 Kč</div>
	</div>
	<a class="phc-btn is-accent" href="#" target="_blank" rel="noopener"><?php esc_html_e( 'buy tickets', 'phc' ); ?> →</a>
</div>
<!-- /wp:html -->
