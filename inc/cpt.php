<?php
/**
 * Custom post types for Prague has clowns.
 *
 * @package phc
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Show — single events with a date, venue, and (external) ticket URL.
 */
function phc_register_show() {
	register_post_type( 'phc_show', [
		'labels' => [
			'name'               => __( 'Shows',         'phc' ),
			'singular_name'      => __( 'Show',          'phc' ),
			'add_new_item'       => __( 'New show',      'phc' ),
			'edit_item'          => __( 'Edit show',     'phc' ),
			'all_items'          => __( 'All shows',     'phc' ),
			'menu_name'          => __( 'Shows',         'phc' ),
		],
		'public'              => true,
		'has_archive'         => 'shows',
		'rewrite'             => [ 'slug' => 'shows', 'with_front' => false ],
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-megaphone',
		'menu_position'       => 5,
		'supports'            => [ 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ],
		'template'            => [
			[ 'core/paragraph', [ 'placeholder' => 'Stručný popis pro hero…' ] ],
			[ 'core/heading',   [ 'level' => 3, 'content' => 'Dramaturgie' ] ],
			[ 'core/paragraph', [ 'placeholder' => 'Failure as method…' ] ],
			[ 'core/heading',   [ 'level' => 3, 'content' => 'Program' ] ],
			[ 'core/list',      [] ],
		],
	] );
}
add_action( 'init', 'phc_register_show' );

/**
 * Course — workshops & regular courses with start date, level, capacity.
 */
function phc_register_course() {
	register_post_type( 'phc_course', [
		'labels' => [
			'name'               => __( 'Courses',        'phc' ),
			'singular_name'      => __( 'Course',         'phc' ),
			'add_new_item'       => __( 'New course',     'phc' ),
			'edit_item'          => __( 'Edit course',    'phc' ),
			'all_items'          => __( 'All courses',    'phc' ),
			'menu_name'          => __( 'Courses',        'phc' ),
		],
		'public'              => true,
		'has_archive'         => 'courses',
		'rewrite'             => [ 'slug' => 'courses', 'with_front' => false ],
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-welcome-learn-more',
		'menu_position'       => 6,
		'supports'            => [ 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ],
	] );
}
add_action( 'init', 'phc_register_course' );

/**
 * Guest / Artist — for the About / soubor / hosti page lineup.
 */
function phc_register_guest() {
	register_post_type( 'phc_guest', [
		'labels' => [
			'name'               => __( 'Guests',         'phc' ),
			'singular_name'      => __( 'Guest',          'phc' ),
			'add_new_item'       => __( 'New guest',      'phc' ),
			'edit_item'          => __( 'Edit guest',     'phc' ),
			'all_items'          => __( 'All guests',     'phc' ),
			'menu_name'          => __( 'Guests',         'phc' ),
		],
		'public'              => true,
		'has_archive'         => false,
		'rewrite'             => [ 'slug' => 'guests', 'with_front' => false ],
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-groups',
		'menu_position'       => 7,
		'supports'            => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
	] );
}
add_action( 'init', 'phc_register_guest' );

// ── meta fields ────────────────────────────────────────────────────────────
function phc_register_meta() {
	$shared = [
		'show_in_rest'  => true,
		'single'        => true,
		'auth_callback' => function () { return current_user_can( 'edit_posts' ); },
	];

	// Show
	register_post_meta( 'phc_show', '_phc_show_date',  array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_show', '_phc_show_time',  array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_show', '_phc_venue',      array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_show', '_phc_price',      array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_show', '_phc_ticket_url', array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_show', '_phc_partner',    array_merge( $shared, [ 'type' => 'string' ] ) );

	// Course
	register_post_meta( 'phc_course', '_phc_course_start',    array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_course', '_phc_course_duration', array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_course', '_phc_course_level',    array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_course', '_phc_course_capacity', array_merge( $shared, [ 'type' => 'integer' ] ) );
	register_post_meta( 'phc_course', '_phc_course_signed',   array_merge( $shared, [ 'type' => 'integer' ] ) );
	register_post_meta( 'phc_course', '_phc_course_apply_url',array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_course', '_phc_course_price',    array_merge( $shared, [ 'type' => 'string' ] ) );

	// Guest
	register_post_meta( 'phc_guest', '_phc_guest_country', array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_guest', '_phc_guest_role',    array_merge( $shared, [ 'type' => 'string' ] ) );
	register_post_meta( 'phc_guest', '_phc_guest_link',    array_merge( $shared, [ 'type' => 'string' ] ) );
}
add_action( 'init', 'phc_register_meta' );

// ── meta boxes — simple, classic-metabox UI so it works without ACF ────────
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'phc_show_meta',   __( 'Show details',    'phc' ), 'phc_render_show_meta',   'phc_show',   'side',   'high' );
	add_meta_box( 'phc_course_meta', __( 'Course details',  'phc' ), 'phc_render_course_meta', 'phc_course', 'side',   'high' );
	add_meta_box( 'phc_guest_meta',  __( 'Guest details',   'phc' ), 'phc_render_guest_meta',  'phc_guest',  'normal', 'high' );
} );

function phc_render_show_meta( $post ) {
	wp_nonce_field( 'phc_save_meta', 'phc_meta_nonce' );
	$fields = [
		'_phc_show_date'  => [ 'Date',          'date' ],
		'_phc_show_time'  => [ 'Time',          'time' ],
		'_phc_venue'      => [ 'Venue',         'text' ],
		'_phc_price'      => [ 'Price (e.g. "250 Kč")', 'text' ],
		'_phc_partner'    => [ 'Ticket partner (e.g. "GoOut")', 'text' ],
		'_phc_ticket_url' => [ 'External ticket URL', 'url' ],
	];
	echo '<p style="font-family:monospace;font-size:11px;color:#666;text-transform:uppercase;letter-spacing:1px">Show metadata</p>';
	foreach ( $fields as $key => [ $label, $type ] ) {
		$val = esc_attr( get_post_meta( $post->ID, $key, true ) );
		printf(
			'<p><label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#666;margin-bottom:2px">%1$s</label><input type="%2$s" name="%3$s" value="%4$s" class="widefat" /></p>',
			esc_html( $label ), esc_attr( $type ), esc_attr( $key ), $val
		);
	}
}

function phc_render_course_meta( $post ) {
	wp_nonce_field( 'phc_save_meta', 'phc_meta_nonce' );
	$fields = [
		'_phc_course_start'     => [ 'Start (e.g. "září 2026")', 'text' ],
		'_phc_course_duration'  => [ 'Duration (e.g. "6 týdnů")', 'text' ],
		'_phc_course_level'     => [ 'Level (e.g. "začátečníci")', 'text' ],
		'_phc_course_price'     => [ 'Price (e.g. "3 200 Kč")', 'text' ],
		'_phc_course_capacity'  => [ 'Capacity (total seats)', 'number' ],
		'_phc_course_signed'    => [ 'Signed up so far', 'number' ],
		'_phc_course_apply_url' => [ 'Apply URL (or mailto:)', 'url' ],
	];
	foreach ( $fields as $key => [ $label, $type ] ) {
		$val = esc_attr( get_post_meta( $post->ID, $key, true ) );
		printf(
			'<p><label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#666;margin-bottom:2px">%1$s</label><input type="%2$s" name="%3$s" value="%4$s" class="widefat" /></p>',
			esc_html( $label ), esc_attr( $type ), esc_attr( $key ), $val
		);
	}
}

function phc_render_guest_meta( $post ) {
	wp_nonce_field( 'phc_save_meta', 'phc_meta_nonce' );
	$fields = [
		'_phc_guest_country' => [ 'Country (e.g. "NZ")', 'text' ],
		'_phc_guest_role'    => [ 'Role (e.g. "umělecký garant")', 'text' ],
		'_phc_guest_link'    => [ 'External link', 'url' ],
	];
	foreach ( $fields as $key => [ $label, $type ] ) {
		$val = esc_attr( get_post_meta( $post->ID, $key, true ) );
		printf(
			'<p><label style="display:block;font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#666;margin-bottom:2px">%1$s</label><input type="%2$s" name="%3$s" value="%4$s" class="widefat" /></p>',
			esc_html( $label ), esc_attr( $type ), esc_attr( $key ), $val
		);
	}
}

add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['phc_meta_nonce'] ) || ! wp_verify_nonce( $_POST['phc_meta_nonce'], 'phc_save_meta' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	$all_keys = [
		'_phc_show_date','_phc_show_time','_phc_venue','_phc_price','_phc_ticket_url','_phc_partner',
		'_phc_course_start','_phc_course_duration','_phc_course_level','_phc_course_capacity','_phc_course_signed','_phc_course_apply_url','_phc_course_price',
		'_phc_guest_country','_phc_guest_role','_phc_guest_link',
	];
	foreach ( $all_keys as $key ) {
		if ( array_key_exists( $key, $_POST ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
} );

// ── sort shows by date in the admin & on archives ──────────────────────────
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) return;
	if ( $q->is_post_type_archive( 'phc_show' ) ) {
		$q->set( 'meta_key', '_phc_show_date' );
		$q->set( 'orderby',  'meta_value' );
		$q->set( 'order',    'ASC' );
		//$q->set( 'meta_query', [ [ 'key' => '_phc_show_date', 'value' => current_time( 'Y-m-d' ), 'compare' => '>=', 'type' => 'DATE' ] ] );
	}
} );
