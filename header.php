<?php
/**
 * Header
 *
 * @package phc
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="phc-header">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="phc-header__brand">PRAGUE HAS CLOWNS</a>
	<nav class="phc-nav" aria-label="Primary">
		<a href="<?php echo esc_url( get_post_type_archive_link( 'phc_show' ) ); ?>" class="<?php echo is_post_type_archive('phc_show') || is_singular('phc_show') ? 'is-current' : ''; ?>"><?php esc_html_e( 'Shows', 'phc' ); ?></a>
		<a href="<?php echo esc_url( get_post_type_archive_link( 'phc_course' ) ); ?>" class="<?php echo is_post_type_archive('phc_course') || is_singular('phc_course') ? 'is-current' : ''; ?>"><?php esc_html_e( 'Courses', 'phc' ); ?></a>

		<a href="<?php 
		echo  get_locale()=='cs_CZ'? esc_url( home_url( '/about' ) ):esc_url( home_url( '/about-us' ) )  ; ?>"><?php esc_html_e( 'About', 'phc' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php esc_html_e( 'Blog', 'phc' ); ?></a>
		<!-- phc-donate-start
		<a href="<?php echo esc_url( home_url( '/support' ) ); ?>"><?php esc_html_e( 'Support', 'phc' ); ?></a>
		phc-donate-end -->
		<?php if ( function_exists( 'pll_the_languages' ) ) : ?>
			<span class="phc-langs"><?php pll_the_languages( [ 'show_flags' => 0, 'show_names' => 1, 'display_names_as' => 'slug' ] ); ?></span>
		<?php else : ?>
			<span class="phc-langs">CZ · EN</span>
		<?php endif; ?>
		
	</nav>
	<button class="phc-header__menu-toggle" aria-label="Menu"><span></span><span></span><span></span></button>
</header>
