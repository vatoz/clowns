<?php get_header(); ?>

<main>
	<?php while ( have_posts() ) : the_post();
		$venue   = get_post_meta( get_the_ID(), '_phc_venue',      true );
		$time    = get_post_meta( get_the_ID(), '_phc_show_time',  true );
		$price   = get_post_meta( get_the_ID(), '_phc_price',      true );
		$partner = get_post_meta( get_the_ID(), '_phc_partner',    true );
		$ticket  = phc_show_ticket_url();
	?>

	<div style="padding:10px clamp(20px,4vw,44px);font-family:var(--phc-font-mono);font-size:0.85rem;color:var(--phc-ink-soft);letter-spacing:0.12em;text-transform:uppercase;border-bottom:1px solid rgba(26,24,20,0.2)">
		← <a href="<?php echo esc_url( get_post_type_archive_link( 'phc_show' ) ); ?>"><?php esc_html_e( 'shows', 'phc' ); ?></a> / <?php the_title(); ?>
	</div>

	<!-- HERO -->
	<section class="phc-hero" style="min-height:440px">
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-100px;left:-120px;width:620px;height:620px;opacity:1;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;bottom:-40px;right:-40px;width:280px;height:280px;opacity:0.7;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
		<div class="phc-row-flex" style="gap:8px;margin-bottom:12px">
			<?php if ( $venue ) : ?><span class="phc-tag"><?php echo esc_html( phc_show_date() ); ?></span><?php endif; ?>
			<?php if ( $time )  : ?><span class="phc-tag"><?php echo esc_html( $time ); ?></span><?php endif; ?>
			<?php if ( $venue ) : ?><span class="phc-tag"><?php echo esc_html( $venue ); ?></span><?php endif; ?>
			<?php if ( $price ) : ?><span class="phc-tag is-accent"><?php echo esc_html( $price ); ?></span><?php endif; ?>
		</div>
		<h1 style="margin:0"><?php the_title(); ?></h1>
		<div class="phc-hero__lead"><?php echo wp_kses_post( get_the_excerpt() ); ?></div>
	</section>

	<!-- CTA strip -->
	<?php if ( $ticket ) : ?>
	<div class="phc-ctastrip">
		<div>
			<div class="phc-ctastrip__label"><?php esc_html_e( 'tickets', 'phc' ); ?> · <?php echo esc_html( $partner ?: __( 'partner', 'phc' ) ); ?></div>
			<div class="phc-ctastrip__price"><?php echo esc_html( $price ?: '—' ); ?></div>
		</div>
		<a class="phc-btn is-accent" href="<?php echo esc_url( $ticket ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'buy tickets', 'phc' ); ?> →</a>
	</div>
	<?php endif; ?>

	<!-- Body content -->
	<section style="padding:32px clamp(20px,4vw,44px);max-width:980px;margin:0 auto">
		<?php the_content(); ?>
	</section>

	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
