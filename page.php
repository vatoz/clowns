<?php get_header(); ?>
<main>
	<?php while ( have_posts() ) : the_post(); ?>
	<section class="phc-hero" style="min-height:240px">
		<span class="phc-halftone" aria-hidden="true" style="position:absolute;top:-60px;right:-60px;width:380px;height:380px;opacity:0.7;z-index:0"><span style="--phc-halftone-color:var(--phc-green)"></span></span>
		<h1 style="margin:0"><?php the_title(); ?></h1>
	</section>
	<section style="padding:32px clamp(20px,4vw,44px);max-width:880px;margin:0 auto">
		<?php the_content(); ?>
	</section>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>