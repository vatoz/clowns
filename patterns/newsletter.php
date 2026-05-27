<?php
/**
 * Title: Newsletter signup
 * Slug:  phc/newsletter
 * Categories: phc, call-to-action
 * Description: Simple newsletter signup card.
 */
?>
<!-- wp:html -->
<div class="phc-card" style="min-height:auto;padding:16px;max-width:420px">
	<h4 style="margin:0"><?php esc_html_e( 'Newsletter', 'phc' ); ?></h4>
	<p style="font-family:var(--phc-font-body);color:var(--phc-ink-soft);margin:6px 0 12px"><?php esc_html_e( 'max 2 mails per month | no funny busines', 'phc' ); ?></p>
	<form action="#" method="post" style="display:flex;justify-content:space-between;align-items:center;border-bottom:1.4px solid var(--phc-ink);padding-bottom:4px">
		<input type="email" name="email" placeholder="your@email" style="border:none;background:transparent;font-family:var(--phc-font-mono);font-size:0.9rem;color:var(--phc-ink-soft);flex:1" />
		<button type="submit" style="background:none;border:none;font-family:var(--phc-font-mono);font-size:0.85rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--phc-accent);cursor:pointer"><?php esc_html_e( 'join', 'phc' ); ?> →</button>
	</form>
</div>
<!-- /wp:html -->