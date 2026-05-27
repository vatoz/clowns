<?php get_header(); ?>

<main>
	<section class="phc-hero" style="min-height:320px">
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-80px;right:-100px;width:580px;height:580px;opacity:0.55;z-index:0"><span style="--phc-halftone-color:var(--phc-purple)"></span></span>
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;bottom:-60px;left:-60px;width:300px;height:300px;opacity:0.7;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
		<p class="phc-label is-purple">▸ <?php esc_html_e( 'workshops', 'phc' ).' · '. esc_html_e( 'regular courses', 'phc' ); ?> </p>
		<h1 style="margin-top:0.3em;color:var(--phc-purple)"><?php esc_html_e( 'Learn the clownery', 'phc' ); ?></h1>
		<p class="phc-hero__lead"><?php esc_html_e( 'Clownery in the spirit of Philippe Gaulier. Failure as a creative principle.', 'phc' ); ?></p>
	</section>

	<section style="padding:28px clamp(20px,4vw,44px);display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px">
		<?php if ( have_posts() ) : $i = 0; ?>
			<?php while ( have_posts() ) : the_post(); $i++;
				$start    = get_post_meta( get_the_ID(), '_phc_course_start',    true );
				$duration = get_post_meta( get_the_ID(), '_phc_course_duration', true );
				$level    = get_post_meta( get_the_ID(), '_phc_course_level',    true );
				$capacity = (int) get_post_meta( get_the_ID(), '_phc_course_capacity', true );
				$signed   = (int) get_post_meta( get_the_ID(), '_phc_course_signed', true );
				$apply    = get_post_meta( get_the_ID(), '_phc_course_apply_url', true );
				$is_full  = ( $capacity && $signed >= $capacity );
			?>
				<article class="phc-card <?php echo $is_full ? 'is-faded' : 'is-purple'; ?>">
					<div>
						<div class="phc-card__head">
							<span class="phc-card__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
							<?php if ( $capacity ) : ?>
								<span class="phc-tag <?php echo $is_full ? '' : 'is-purple'; ?>"><?php echo esc_html( $is_full ?
								
								
								__( 'full', 'phc' ).' · '.	__( 'waitlist', 'phc' )
								
								
								: sprintf( '%d / %d', $signed, $capacity ) ); ?></span>
							<?php endif; ?>
						</div>
						<h3 class="phc-card__title"><a href="<?php the_permalink(); ?>" style="color:inherit"><?php the_title(); ?></a></h3>
						<div class="phc-row-flex" style="margin-top:10px">
							<?php if ( $level )    : ?><span class="phc-tag"><?php echo esc_html( $level ); ?></span><?php endif; ?>
							<?php if ( $duration ) : ?><span class="phc-tag"><?php echo esc_html( $duration ); ?></span><?php endif; ?>
						</div>
						<p class="phc-card__sub"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
					</div>
					<div class="phc-card__foot">
						<span><?php esc_html_e( 'start', 'phc' ); ?> · <?php echo esc_html( $start ?: __( 'TBA', 'phc' ) ); ?></span>
						<?php if ( $apply ) : ?>
							<a href="<?php echo esc_url( $apply ); ?>" style="color:<?php echo $is_full ? 'var(--phc-ink-soft)' : 'var(--phc-purple)'; ?>" target="_blank" rel="noopener"><?php echo esc_html( $is_full ? __( 'waiting list', 'phc' ) : __( 'apply now', 'phc' ) ); ?> →</a>
						<?php else : ?>
							<a href="<?php the_permalink(); ?>" style="color:var(--phc-purple)"><?php esc_html_e( 'detail', 'phc' ); ?> →</a>
						<?php endif; ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p style="font-family:var(--phc-font-mono);color:var(--phc-ink-soft)"><?php esc_html_e( 'No active courses.', 'phc' ); ?></p>
		<?php endif; ?>
	</section>
</main>

<?php get_footer(); ?>
