<?php get_header(); ?>

<main>

<!-- HERO -->
<section class="phc-hero" style="text-align:center;min-height:380px">
	<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-40px;left:50%;transform:translateX(-50%);width:520px;height:520px;opacity:1;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
	<p class="phc-label">— <?php esc_html_e( 'A COLLECTION OF STUPIDITY', 'phc' ); ?> —</p>
	<h1 style="margin:0.4em auto 0;max-width:900px"><?php echo esc_html( get_bloginfo( 'name' ) ); ?>.</h1>
	<p class="phc-hero__lead" style="margin-left:auto;margin-right:auto;text-align:center">
		<?php echo esc_html( get_bloginfo( 'description' ) ?: __( 'Platform for contemporary clowning, physical comedy, and performative experiments. Performances & regular classes.', 'phc' ) ); ?>
	</p>
</section>

<!-- TWIN COLUMNS -->
<section class="phc-twin">

	<!-- SHOWS column -->
	<div class="phc-twin__shows">
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;bottom:-80px;right:-50px;width:300px;height:300px;opacity:0.85;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
		<div class="phc-twin__head">
			<h2 class="phc-twin__title"><?php esc_html_e( 'Shows', 'phc' ); ?></h2>
			<a class="phc-label is-accent"  style="z-index:100;"  href="<?php echo esc_url( get_post_type_archive_link( 'phc_show' ) ); ?>">↗ <?php esc_html_e( 'all shows', 'phc' ); ?></a>
		</div>

		<?php
		$shows = new WP_Query( [
			'post_type'      => 'phc_show',
			'posts_per_page' => 5,
			'meta_key'       => '_phc_show_date',
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => [ [ 'key' => '_phc_show_date', 'value' => current_time('Y-m-d'), 'compare' => '>=', 'type' => 'DATE' ] ],
		] );
		$idx = 0;
		if ( $shows->have_posts() ) :
			while ( $shows->have_posts() ) : $shows->the_post(); $idx++;
				$is_next = ( $idx === 1 );
				$venue   = get_post_meta( get_the_ID(), '_phc_venue', true );
				$time    = get_post_meta( get_the_ID(), '_phc_show_time', true );
				$ticket  = phc_show_ticket_url();
				?>
				<div class="phc-row">
					<span class="phc-row__num"><?php echo esc_html( sprintf( '%02d', $idx ) ); ?></span>
					<div>
						<div class="phc-row__meta"><?php echo esc_html( phc_show_date() ); ?> · <?php echo esc_html( $venue ?: '' ); ?></div>
						<h3 class="phc-row__title" style="font-size:1.3rem"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<div class="phc-row__sub"><?php echo esc_html( ( $time ? $time . ' · ' : '' ) . wp_trim_words( get_the_excerpt(), 14, '…' ) ); ?></div>
					</div>
					<div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end">
						<?php if ( $is_next ) : ?><span class="phc-tag is-accent">● <?php esc_html_e( 'next', 'phc' ); ?></span><?php endif; ?>
						<?php if ( $ticket ) : ?>
							<a class="phc-row__cta" href="<?php echo esc_url( $ticket ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'tickets', 'phc' ); ?> →</a>
						<?php endif; ?>
					</div>
				</div>
				<?php
			endwhile; wp_reset_postdata();
		else : ?>
			<p style="font-family:var(--phc-font-mono);color:var(--phc-ink-soft);padding:20px 0"><?php esc_html_e( 'No scheduled shows', 'phc' ); ?></p>
		<?php endif; ?>
	</div>

	<!-- KURZY column -->
	<div class="phc-twin__kurzy">
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-60px;left:-40px;width:280px;height:280px;opacity:0.45;z-index:0"><span style="--phc-halftone-color:var(--phc-purple)"></span></span>
		<div class="phc-twin__head">
			<h2 class="phc-twin__title"><?php echo wp_kses_post( __( 'Courses &amp; workshops', 'phc' ) ); ?></h2>
			<a class="phc-label" style="color:var(--phc-purple)" href="<?php echo esc_url( get_post_type_archive_link( 'phc_course' ) ); ?>">↗ <?php esc_html_e( 'everything', 'phc' ); ?></a>
		</div>

		<?php
		$courses = new WP_Query( [
			'post_type'      => 'phc_course',
			'posts_per_page' => 5,
		] );
		$idx = 0;
		if ( $courses->have_posts() ) :
			while ( $courses->have_posts() ) : $courses->the_post(); $idx++;
				$start    = get_post_meta( get_the_ID(), '_phc_course_start', true );
				$duration = get_post_meta( get_the_ID(), '_phc_course_duration', true );
				$level    = get_post_meta( get_the_ID(), '_phc_course_level', true );
				$capacity = (int) get_post_meta( get_the_ID(), '_phc_course_capacity', true );
				$signed   = (int) get_post_meta( get_the_ID(), '_phc_course_signed', true );
				$apply    = get_post_meta( get_the_ID(), '_phc_course_apply_url', true );
				$is_full  = ( $capacity && $signed >= $capacity );
				$spots    = $capacity ? sprintf( '%d/%d', $signed, $capacity ) : ( $start ?: __( 'open', 'phc' ) );
				?>
				<div class="phc-row">
					<span class="phc-row__num"><?php echo esc_html( sprintf( '%02d', $idx ) ); ?></span>
					<div>
						<div class="phc-row__meta"><?php echo esc_html( $start ?: __( 'TBA', 'phc' ) ); ?> · <?php echo esc_html( $spots ); ?></div>
						<h3 class="phc-row__title" style="font-size:1.3rem"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<div class="phc-row__sub"><?php echo esc_html( $duration . ( $level ? ' · ' . $level : '' ) ); ?></div>
					</div>
					<div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end">
						<?php if ( $is_full ) : ?>
							<span class="phc-tag"><?php esc_html_e( 'full', 'phc' ); ?></span>
						<?php endif; ?>
						<?php if ( $apply ) : ?>
							<a class="phc-row__cta" href="<?php echo esc_url( $apply ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $is_full ? __( 'waiting list', 'phc' ) : __( 'sign up', 'phc' ) ); ?> →</a>
						<?php else : ?>
							<a class="phc-row__cta" href="<?php the_permalink(); ?>"><?php esc_html_e( 'detail', 'phc' ); ?> →</a>
						<?php endif; ?>
					</div>
				</div>
				<?php
			endwhile; wp_reset_postdata();
		else : ?>
			<p style="font-family:var(--phc-font-mono);color:var(--phc-ink-soft);padding:20px 0"><?php esc_html_e( 'No active courses. Add them in admin → Courses.', 'phc' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<!-- ABOUT TEASER -->
<section style="padding:24px clamp(20px,4vw,44px);display:grid;grid-template-columns:180px 1fr 1fr;gap:28px;border-bottom:2px solid var(--phc-ink)">
	<span class="phc-label" style="grid-column:1"><?php esc_html_e( 'who we are', 'phc' ); ?></span>
	<h3 style="grid-column:2;font-family:var(--phc-font-display);font-size:clamp(1.4rem,2vw,1.9rem);text-transform:uppercase;line-height:1.05;color:var(--phc-ink);margin:0">
		<?php
		printf(
			/* translators: %s: name of Philippe Gaulier's school, wrapped in a colored span. */
			esc_html__( 'Inspired by the scene around the %s school.', 'phc' ),
			'<span style="color:var(--phc-purple)">' . esc_html__( 'Philippe Gaulier', 'phc' ) . '</span>'
		);
		?>
	</h3>
	<div style="grid-column:3;font-family:var(--phc-font-body);font-size:1rem;color:var(--phc-ink-soft);line-height:1.35">
		<?php esc_html_e( 'Stamptown · Lost Cabaret · Dr. Brown · Trygve Wakenshaw · Red Bastard · Spymonkey.', 'phc' ); ?>
		
		<?php esc_html_e( 'An open space for experimentation, humor, and failure.', 'phc' ); ?>
		<div style="margin-top:10px"><a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="phc-label is-accent"><?php esc_html_e( 'the whole story', 'phc' ); ?> →</a></div>
	</div>
</section>

<!-- NEWSLETTER / DONATE PLACEHOLDER -->
<section style="display:grid;grid-template-columns:1.4fr 1fr 1fr;gap:20px;padding:24px clamp(20px,4vw,44px)">
	<div>
		<span class="phc-label"><?php esc_html_e( 'from past nights', 'phc' ); ?></span>
		<div style="display:grid;grid-template-columns:2fr 1fr;gap:8px;margin-top:8px">
			<div class="phc-duotone" style="height:170px;--phc-duotone-color:var(--phc-purple)"></div>
			<div style="display:flex;flex-direction:column;gap:8px">
				<div class="phc-duotone is-circle" style="height:80px;width:80px;--phc-duotone-color:var(--phc-purple)"></div>
				<div class="phc-duotone" style="height:82px;--phc-duotone-color:var(--phc-green)"></div>
			</div>
		</div>
	</div>
	<div class="phc-card" style="min-height:auto;padding:16px">
		<h4 style="margin:0"><?php esc_html_e( 'Newsletter', 'phc' ); ?></h4>
		<p style="font-family:var(--phc-font-body);color:var(--phc-ink-soft);margin:6px 0 12px"><?php esc_html_e( 'Top 5 things monthly. No spam.', 'phc' ); ?></p>
		<form action="#" method="post" style="display:flex;justify-content:space-between;align-items:center;border-bottom:1.4px solid var(--phc-ink);padding-bottom:4px">
			<input type="email" name="email" placeholder="your@email" style="border:none;background:transparent;font-family:var(--phc-font-mono);font-size:0.9rem;color:var(--phc-ink-soft);flex:1" />
			<button type="submit" style="background:none;border:none;font-family:var(--phc-font-mono);font-size:0.85rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--phc-accent);cursor:pointer"><?php esc_html_e( 'join', 'phc' ); ?> →</button>
		</form>
	</div>
	<!-- phc-donate-start
	<div class="phc-card phc-donate-disabled" style="min-height:auto;padding:16px;border-color:var(--phc-accent);background:rgba(232,69,30,0.07)">
		<h4 style="margin:0;color:var(--phc-accent)"><?php esc_html_e( 'Support us', 'phc' ); ?></h4>
		<p style="font-family:var(--phc-font-body);color:var(--phc-ink-soft);margin:6px 0 12px"><?php esc_html_e( 'Non-profit. Money goes into promotion and creation.', 'phc' ); ?></p>
		<div class="phc-row-flex">
			<a href="#" class="phc-btn is-accent" style="flex:1;padding:8px 0;justify-content:center">200</a>
			<a href="#" class="phc-btn is-accent" style="flex:1;padding:8px 0;justify-content:center">500</a>
			<a href="#" class="phc-btn is-accent" style="flex:1;padding:8px 0;justify-content:center">1k</a>
			<a href="#" class="phc-btn is-accent" style="flex:1;padding:8px 0;justify-content:center">∞</a>
		</div>
	</div>
	phc-donate-end -->
</section>

</main>

<?php get_footer(); ?>
