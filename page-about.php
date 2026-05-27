<?php
/**
 * Template Name: About · soubor · hosti
 *
 * @package phc
 */
?>
<?php get_header(); ?>

<main>
	<?php while ( have_posts() ) : the_post(); ?>

	<section class="phc-hero" style="min-height:380px">
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-120px;right:-140px;width:620px;height:620px;opacity:0.9;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;bottom:-50px;left:-50px;width:260px;height:260px;opacity:0.5;z-index:0"><span style="--phc-halftone-color:var(--phc-purple)"></span></span>
		<p class="phc-label">▸  <?php esc_html_e( 'prague', 'phc' ); ?></p>
		<h1 style="margin:0.3em 0 0"><?php esc_html_e( 'Prague', 'phc' ); ?> <span style="color:var(--phc-ink)"><?php esc_html_e( 'has', 'phc' ); ?></span><br /><?php esc_html_e( 'clowns', 'phc' ); ?>.</h1>
		<p class="phc-hero__lead"><?php esc_html_e( 'Platform for modern clownery and alternative comedy. An open space for experimentation, humor, and failure—which here becomes a creative principle.', 'phc' ); ?></p>
	</section>

	<section class="phc-manifesto">
		<div>
			<div class="phc-manifesto__num">01</div>
			<div class="phc-manifesto__title"><?php esc_html_e( 'Failure as a method', 'phc' ); ?></div>
			<div class="phc-manifesto__body"><?php esc_html_e( 'Inspired by the scene around Philippe Gaulier’s school. Stamptown, Idiots LA, Lost Cabaret. Humor that takes risks and sometimes falls flat on its face.', 'phc' ); ?></div>
		</div>
		<div>
			<div class="phc-manifesto__num">02</div>
			<div class="phc-manifesto__title"><?php esc_html_e( 'Open space', 'phc' ); ?></div>
			<div class="phc-manifesto__body"><?php esc_html_e( 'A regular platform for original work. Local and international. Experiments welcome, polished products not.', 'phc' ); ?></div>
		</div>
		<div>
			<div class="phc-manifesto__num">03</div>
			<div class="phc-manifesto__title"><?php esc_html_e( 'Non-profit', 'phc' ); ?></div>
			<div class="phc-manifesto__body"><?php esc_html_e( 'Revenue from shows and courses goes primarily into promotion and creation. Registered association, transparent account, annual report available, everything WIP.', 'phc' ); ?></div>
		</div>
	</section>

	<!-- SOUBOR -->
	<section style="padding:32px clamp(20px,4vw,44px);position:relative">
		<div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:18px">
			<div>
				<p class="phc-label" style="margin:0">▸ <?php esc_html_e( 'gang of directors', 'phc' ); ?>  </p>
				<h2 style="margin:0.2em 0 0"><?php esc_html_e( 'The idiots.', 'phc' ); ?></h2>
			</div>
			<a class="phc-label is-accent" href="mailto:booking@phc.cz"><?php esc_html_e( 'contact', 'phc' ); ?> → info@clowns.cz</a>
		</div>

		<?php
		$team = new WP_Query( [
			'post_type'      => 'phc_guest',
			'posts_per_page' => 8,
			'meta_query'     => [ [ 'key' => '_phc_guest_role', 'compare' => 'EXISTS' ] ],
		] );
		if ( $team->have_posts() ) : ?>
			<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:18px">
				<?php $idx = 0; while ( $team->have_posts() ) : $team->the_post(); $idx++;
					$country = get_post_meta( get_the_ID(), '_phc_guest_country', true );
					$role    = get_post_meta( get_the_ID(), '_phc_guest_role',    true );
				?>
					<article>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="phc-duotone" style="aspect-ratio:1/1.1;--phc-duotone-color:<?php echo ( $idx % 2 ) ? 'var(--phc-purple)' : 'var(--phc-green)'; ?>"><?php the_post_thumbnail( 'medium', [ 'style' => 'width:100%;height:100%;object-fit:cover' ] ); ?></div>
						<?php else : ?>
							<div class="phc-duotone" style="aspect-ratio:1/1.1;--phc-duotone-color:<?php echo ( $idx % 2 ) ? 'var(--phc-purple)' : 'var(--phc-green)'; ?>;background:var(--phc-paper)"></div>
						<?php endif; ?>
						<h4 style="margin:8px 0 4px"><?php the_title(); ?></h4>
						<div style="display:flex;justify-content:space-between;align-items:baseline">
							<span style="font-family:var(--phc-font-body);font-size:0.9rem;color:var(--phc-ink-soft)"><?php echo esc_html( $role ); ?></span>
							<span style="font-family:var(--phc-font-mono);font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--phc-ink-soft)"><?php echo esc_html( $country ); ?></span>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p style="font-family:var(--phc-font-mono);color:var(--phc-ink-soft)">Add team members in admin → Guests.</p>
		<?php endif; ?>
	</section>

	<!-- HOSTI -->
	<section style="padding:32px clamp(20px,4vw,44px);background:rgba(120,65,184,0.08);border-top:3px solid var(--phc-ink);border-bottom:3px solid var(--phc-ink);position:relative;overflow:hidden">
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-40px;right:-40px;width:260px;height:260px;opacity:0.45;z-index:0"><span style="--phc-halftone-color:var(--phc-purple)"></span></span>
		<div style="position:relative;z-index:1">
			<div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:18px">
				<div>
					<p class="phc-label" style="color:var(--phc-purple);margin:0">▸ <?php echo wp_kses_post( __( 'guests','phc').' · '
					. __( 'current &amp; past','phc')
					); ?></p>
					<h2 style="margin:0.2em 0 0;color:var(--phc-purple)"><?php esc_html_e( 'International', 'phc' ); ?><br /><?php esc_html_e( 'idiots.', 'phc' ); ?></h2>
				</div>
				<div style="max-width:280px;text-align:right;font-family:var(--phc-font-body);font-size:1rem;color:var(--phc-ink);line-height:1.35">
					<?php esc_html_e( 'Thanks to our connections in Gaulier’s circle, we bring both established artists and emerging performers to Prague.', 'phc' ); ?>
				</div>
			</div>

			<?php
			$guests = new WP_Query( [
				'post_type'      => 'phc_guest',
				'posts_per_page' => 12,
			] );
			if ( $guests->have_posts() ) : ?>
				<div style="display:grid;grid-template-columns:repeat(2,1fr)">
					<?php $i = 0; while ( $guests->have_posts() ) : $guests->the_post(); $i++;
						$country = get_post_meta( get_the_ID(), '_phc_guest_country', true );
						$role    = get_post_meta( get_the_ID(), '_phc_guest_role',    true );
					?>
						<div style="display:grid;grid-template-columns:60px 1fr auto auto;gap:14px;align-items:center;padding:12px 8px;border-top:1.4px solid rgba(120,65,184,0.35);<?php echo ( $i % 2 === 1 ) ? 'border-right:1.4px solid rgba(120,65,184,0.35);' : ''; ?>">
							<div style="font-family:var(--phc-font-display);font-size:1.4rem;text-transform:uppercase;color:var(--phc-purple);line-height:0.9"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></div>
							<div>
								<h4 style="margin:0;font-size:1.15rem"><?php the_title(); ?></h4>
								<div style="font-family:var(--phc-font-body);font-size:0.85rem;color:var(--phc-ink-soft)"><?php echo esc_html( $role ); ?></div>
							</div>
							<span style="font-family:var(--phc-font-mono);font-size:0.75rem;color:var(--phc-ink-soft);letter-spacing:0.1em;text-transform:uppercase"><?php echo esc_html( $country ); ?></span>
							<span style="font-family:var(--phc-font-mono);font-size:0.75rem;color:var(--phc-purple);letter-spacing:0.1em;text-transform:uppercase">→</span>
						</div>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php endif; ?>
		</div>
	</section>

	<!-- BODY -->
	<section style="padding:32px clamp(20px,4vw,44px);max-width:880px;margin:0 auto">
		<?php the_content(); ?>
	</section>

	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
