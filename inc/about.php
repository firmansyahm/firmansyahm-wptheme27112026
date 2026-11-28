<?php
/**
 * Editable About page.
 *
 * @package HaoHaoMandarin
 */

defined( 'ABSPATH' ) || exit;

function haohaomandarin_get_about_page() {
	$page_id = (int) get_option( 'haohaomandarin_about_page' );
	$page    = $page_id ? get_post( $page_id ) : get_page_by_path( 'about' );

	return $page && 'page' === $page->post_type && 'publish' === $page->post_status ? $page : null;
}

function haohaomandarin_setup_about_page() {
	$page = haohaomandarin_get_about_page();
	if ( $page ) {
		update_option( 'haohaomandarin_about_page', $page->ID );
		return $page->ID;
	}

	ob_start();
	require get_theme_file_path( 'patterns/about.php' );
	$content = ob_get_clean();

	$page_id = wp_insert_post( array(
		'post_title'   => __( 'About', 'haohaomandarin' ),
		'post_name'    => 'about',
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_content' => wp_slash( $content ),
	), true );

	if ( ! is_wp_error( $page_id ) ) {
		update_option( 'haohaomandarin_about_page', $page_id );
	}

	return $page_id;
}

add_filter( 'page_template', function ( $template ) {
	if ( ! is_page() || get_page_template_slug() ) {
		return $template;
	}

	$page = haohaomandarin_get_about_page();
	return $page && is_page( $page->ID ) ? get_theme_file_path( 'template-listing.php' ) : $template;
} );
