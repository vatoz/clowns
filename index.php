<?php get_header(); ?>
<main>
	<section class="phc-hero">
		<h1 style="margin:0"><?php echo esc_html( wp_get_document_title() ); ?></h1>
	</section>
	<section style="padding:24px clamp(20px,4vw,44px)">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article style="padding:24px 0;border-bottom:1px solid rgba(26,24,20,0.2)">
					<h3 style="margin:0 0 8px"><a href="<?php the_permalink(); ?>" style="color:inherit"><?php the_title(); ?></a></h3>
					<div class="phc-row__meta"><?php echo esc_html( get_the_date( 'j. n. Y' ) ); ?></div>
					<p style="margin-top:10px"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
				</article>
			<?php endwhile; ?>
			<?php the_posts_navigation(); ?>
		<?php endif; ?>
	</section>
</main>
<?php get_footer(); ?>