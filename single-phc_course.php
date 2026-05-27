<?php get_header(); ?>

<main>
	<?php while ( have_posts() ) : the_post();
		$start    = get_post_meta( get_the_ID(), '_phc_course_start',     true );
		$duration = get_post_meta( get_the_ID(), '_phc_course_duration',  true );
		$level    = get_post_meta( get_the_ID(), '_phc_course_level',     true );
		$capacity = (int) get_post_meta( get_the_ID(), '_phc_course_capacity', true );
		$signed   = (int) get_post_meta( get_the_ID(), '_phc_course_signed', true );
		$apply    = get_post_meta( get_the_ID(), '_phc_course_apply_url', true );
		$price    = get_post_meta( get_the_ID(), '_phc_course_price',     true );
		$is_full  = ( $capacity && $signed >= $capacity );
	?>

	<div style="padding:10px clamp(20px,4vw,44px);font-family:var(--phc-font-mono);font-size:0.85rem;color:var(--phc-ink-soft);letter-spacing:0.12em;text-transform:uppercase;border-bottom:1px solid rgba(26,24,20,0.2)">
		← <a href="<?php echo esc_url( get_post_type_archive_link( 'phc_course' ) ); ?>"><?php esc_html_e( 'courses', 'phc' ); ?></a> / <?php the_title(); ?>
	</div>

	<section class="phc-hero" style="min-height:360px">
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-80px;right:-100px;width:520px;height:520px;opacity:0.6;z-index:0"><span style="--phc-halftone-color:var(--phc-purple)"></span></span>
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;bottom:-60px;left:-60px;width:300px;height:300px;opacity:0.7;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
		<p class="phc-label is-purple">▸ <?php esc_html_e( 'workshop · regular course', 'phc' ); ?></p>
		<h1 style="margin:0.3em 0 0;color:var(--phc-purple)"><?php the_title(); ?></h1>
		<div class="phc-row-flex" style="margin-top:14px">
			<?php if ( $start )    : ?><span class="phc-tag is-purple"><?php echo esc_html( $start ); ?></span><?php endif; ?>
			<?php if ( $duration ) : ?><span class="phc-tag"><?php echo esc_html( $duration ); ?></span><?php endif; ?>
			<?php if ( $level )    : ?><span class="phc-tag"><?php echo esc_html( $level ); ?></span><?php endif; ?>
			<?php if ( $capacity ) : ?><span class="phc-tag <?php echo $is_full ? '' : 'is-purple'; ?>"><?php 
			/* translators: %1 : signed, %1 capacity  */
				echo esc_html( $is_full ? __( 'full · waitlist', 'phc' ) : sprintf( __( '%1$d / %2$d seats', 'phc' ), $signed, $capacity ) ); ?></span><?php endif; ?>
			<?php if ( $price )    : ?><span class="phc-tag is-accent"><?php echo esc_html( $price ); ?></span><?php endif; ?>
		</div>
		<div class="phc-hero__lead"><?php echo wp_kses_post( get_the_excerpt() ); ?></div>
	</section>

	<?php if ( $apply ) : ?>
	<div class="phc-ctastrip is-purple">
		<div>
			<div class="phc-ctastrip__label" style="color:rgba(255,255,255,0.7)"><?php esc_html_e( 'application form', 'phc' ); ?> · <?php echo esc_html( $start ); ?></div>
			<div class="phc-ctastrip__price"><?php echo esc_html( $is_full ? __( 'waiting list', 'phc' ) : __( 'apply now', 'phc' ) ); ?></div>
		</div>
		<a class="phc-btn is-ghost" href="<?php echo esc_url( $apply ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $is_full ? __( 'waiting list', 'phc' ) : __( 'application form', 'phc' ) ); ?> →</a>
	</div>
	<?php endif; ?>

	<section style="padding:32px clamp(20px,4vw,44px);max-width:980px;margin:0 auto">
		<?php the_content(); ?>
	</section>

	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
