<?php
/**
 * Prague has clowns — theme bootstrap.
 *
 * @package phc
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'PHC_VERSION', '0.1.0' );
define( 'PHC_THEME_DIR', get_template_directory() );
define( 'PHC_THEME_URI', get_template_directory_uri() );

// ── theme setup ────────────────────────────────────────────────────────────
add_action( 'after_setup_theme', function () {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );

	// Editor stylesheet so the block editor previews match the front-end.
	add_editor_style( 'assets/css/theme.css' );

	load_theme_textdomain( 'phc', PHC_THEME_DIR . '/languages' );
} );

// ── enqueue front-end assets ───────────────────────────────────────────────
add_action( 'wp_enqueue_scripts', function () {
	// Google Fonts — display, mono, body.
	wp_enqueue_style(
		'phc-fonts',
		'https://fonts.googleapis.com/css2?family=Bungee+Inline&family=Bungee&family=VT323&family=Patrick+Hand&family=Caveat:wght@500;700&display=swap',
		[],
		PHC_VERSION
	);

	// Main theme stylesheet.
	wp_enqueue_style(
		'phc-theme',
		PHC_THEME_URI . '/assets/css/theme.css',
		[ 'phc-fonts' ],
		PHC_VERSION
	);

	// style.css carries the theme header but is mostly empty — still good to load it.
	wp_enqueue_style( 'phc-style', get_stylesheet_uri(), [ 'phc-theme' ], PHC_VERSION );
} );

// ── editor assets (so block editor renders fonts too) ──────────────────────
add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_style(
		'phc-fonts-editor',
		'https://fonts.googleapis.com/css2?family=Bungee+Inline&family=Bungee&family=VT323&family=Patrick+Hand&family=Caveat:wght@500;700&display=swap',
		[],
		PHC_VERSION
	);
} );

// ── custom post types + block patterns ─────────────────────────────────────
require_once PHC_THEME_DIR . '/inc/cpt.php';
require_once PHC_THEME_DIR . '/inc/patterns.php';

// ── small utility for templates ────────────────────────────────────────────
/**
 * Date formatted in CZ short style ("14. 6. 2026").
 *
 * @param int|null $post_id  Post id; defaults to current post.
 * @return string
 */
function phc_show_date( $post_id = null ) {
	$post_id = $post_id ?: get_the_ID();
	$ts      = get_post_meta( $post_id, '_phc_show_date', true );
	if ( ! $ts ) return '';
	return wp_date( 'j. n. Y', strtotime( $ts ) );
}

/**
 * Get an external ticket URL stored on a Show post.
 *
 * @param int|null $post_id
 * @return string
 */
function phc_show_ticket_url( $post_id = null ) {
	$post_id = $post_id ?: get_the_ID();
	return (string) get_post_meta( $post_id, '_phc_ticket_url', true );
}

/**
 * Render the chartreuse halftone blob — used in heroes.
 * Position with inline style on the wrapping container.
 *
 * @param array $args  size, color, opacity, top, left, right, bottom, rotate
 */
function phc_halftone_blob( $args = [] ) {
	$args = wp_parse_args( $args, [
		'size'    => 320,
		'color'   => 'var(--wp--preset--color--green)',
		'opacity' => 0.85,
		'top'     => null,
		'left'    => null,
		'right'   => null,
		'bottom'  => null,
		'rotate'  => 0,
	] );

	$style = sprintf(
		'position:absolute;width:%1$dpx;height:%1$dpx;pointer-events:none;opacity:%2$s;z-index:0;transform:rotate(%3$ddeg);',
		(int) $args['size'],
		(float) $args['opacity'],
		(int) $args['rotate']
	);
	foreach ( [ 'top', 'left', 'right', 'bottom' ] as $k ) {
		if ( $args[ $k ] !== null ) {
			$style .= sprintf( '%s:%s;', $k, is_numeric( $args[ $k ] ) ? $args[ $k ] . 'px' : esc_attr( $args[ $k ] ) );
		}
	}

	printf(
		'<span class="phc-halftone" aria-hidden="true" style="%1$s"><span style="--phc-halftone-color:%2$s"></span></span>',
		esc_attr( $style ),
		esc_attr( $args['color'] )
	);
}


// Automatic theme updates from the GitHub repository
add_filter('pre_set_site_transient_update_themes', 'automatic_GitHub_updates', 100, 1);
function automatic_GitHub_updates($data) {
  // Theme information
  $theme   = get_stylesheet(); // Folder name of the current theme
  $current = wp_get_theme()->get('Version'); // Get the version of the current theme
  // GitHub information
  $user = 'vatoz'; // The GitHub username hosting the repository
  $repo = 'clowns'; // Repository name as it appears in the URL
  // Get the latest release tag from the repository. The User-Agent header must be sent, as per
  // GitHub's API documentation: https://developer.github.com/v3/#user-agent-required
  $file = @json_decode(@file_get_contents('https://api.github.com/repos/'.$user.'/'.$repo.'/releases/latest', false,
      stream_context_create(['http' => ['header' => "User-Agent: ".$user."\r\n"]])
  ));
  if($file) {
	$update = filter_var($file->tag_name, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    // Only return a response if the new version number is higher than the current version
    if($update > $current) {
  	  $data->response[$theme] = array(
	      'theme'       => $theme,
	      // Strip the version number of any non-alpha characters (excluding the period)
	      // This way you can still use tags like v1.1 or ver1.1 if desired
	      'new_version' => $update,
	      'url'         => 'https://github.com/'.$user.'/'.$repo,
	      'package'     => $file->assets[0]->browser_download_url,
      );
    }
  }
  return $data;
}