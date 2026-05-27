<?php get_header(); ?>

<main>
	<section class="phc-hero" style="min-height:280px">
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-100px;left:-60px;width:480px;height:480px;opacity:0.95;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
		<p class="phc-label is-accent">▸ <?php esc_html_e( 'shows', 'phc' ); ?> · <?php echo wp_kses_post( __( 'upcoming &amp; recent', 'phc' ) ); ?></p>
		<h1 style="margin-top:0.3em"><?php esc_html_e( 'Shows.', 'phc' ); ?></h1>
		<p class="phc-hero__lead"><?php esc_html_e( 'Curated evenings, guest solo performances, open mic nights, and member performances.', 'phc' ); ?></p>
	</section>

	<section style="padding:24px clamp(20px,4vw,44px)">
		<?php if ( have_posts() ) : $i = 0; ?>
			<?php while ( have_posts() ) : the_post(); $i++;
				$venue   = get_post_meta( get_the_ID(), '_phc_venue',     true );
				$time    = get_post_meta( get_the_ID(), '_phc_show_time', true );
				$ticket  = phc_show_ticket_url();
			?>
				<div class="phc-row">
					<span class="phc-row__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
					<div>
						<div class="phc-row__meta"><?php echo esc_html( phc_show_date() ); ?> · <?php echo esc_html( $venue ?: '' ); ?></div>
						<h3 class="phc-row__title" style="font-size:1.5rem"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<div class="phc-row__sub"><?php echo esc_html( $time ? $time . ' · ' : '' ); echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></div>
					</div>
					<div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end">
						<?php if ( $i === 1 ) : ?><span class="phc-tag is-accent">● <?php esc_html_e( 'next', 'phc' ); ?></span><?php endif; ?>
						<?php if ( $ticket ) : ?><a class="phc-row__cta" href="<?php echo esc_url( $ticket ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'tickets', 'phc' ); ?> →</a><?php endif; ?>
					</div>
				</div>
			<?php endwhile; ?>
			<div style="padding:24px 0;text-align:center"><?php the_posts_navigation(); ?></div>
		<?php else : ?>
			<p style="font-family:var(--phc-font-mono);color:var(--phc-ink-soft);padding:20px 0"><?php esc_html_e( 'No scheduled shows', 'phc' ); ?></p>
		<?php endif; ?>
	</section>
</main>

<?php get_footer(); ?>
