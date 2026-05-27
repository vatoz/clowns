<?php
/**
 * Block pattern category — patterns are auto-registered from /patterns folder
 * by Gutenberg as long as they have the right PHP header. We just register
 * the custom category here.
 *
 * @package phc
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function () {
	if ( ! function_exists( 'register_block_pattern_category' ) ) return;

	register_block_pattern_category( 'phc', [
		'label' => __( 'Prague has clowns', 'phc' ),
	] );
} );
