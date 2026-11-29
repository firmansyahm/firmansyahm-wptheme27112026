<?php
/**
 * Portfolio post type and editable starter blocks.
 *
 * @package HaoHaoMandarin
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'hh_portfolio', array(
		'labels' => array(
			'name'          => __( 'Portfolio', 'haohaomandarin' ),
			'singular_name' => __( 'Project', 'haohaomandarin' ),
			'add_new_item'  => __( 'Add New Project', 'haohaomandarin' ),
			'edit_item'     => __( 'Edit Project', 'haohaomandarin' ),
			'new_item'      => __( 'New Project', 'haohaomandarin' ),
			'view_item'     => __( 'View Project', 'haohaomandarin' ),
			'all_items'     => __( 'All Projects', 'haohaomandarin' ),
			'search_items'  => __( 'Search Projects', 'haohaomandarin' ),
			'not_found'     => __( 'No projects found.', 'haohaomandarin' ),
		),
		'public'       => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-portfolio',
		'has_archive'  => false,
		'taxonomies'   => array( 'post_tag' ),
		'rewrite'      => array( 'slug' => 'portfolio', 'with_front' => false ),
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
	) );
} );

add_action( 'after_switch_theme', function () {
	flush_rewrite_rules( false );
} );

/**
 * Returns editable Query Loop blocks for the home section or the listing page.
 */
function haohaomandarin_portfolio_grid( $listing = false ) {
	$attributes = array(
		'queryId'   => $listing ? 1 : 0,
		'className' => 'hh-portfolio',
		'query'     => array(
			'postType' => 'hh_portfolio',
			'perPage'  => $listing ? 9 : 10,
			'pages'    => 0,
			'offset'   => 0,
			'order'    => $listing ? 'desc' : 'asc',
			'orderBy'  => $listing ? 'date' : 'menu_order',
			'inherit'  => false,
		),
	);

	ob_start();
	?>
<!-- wp:query <?php echo serialize_block_attributes( $attributes ); ?> -->
<div class="wp-block-query hh-portfolio">
<!-- wp:post-template {"className":"hh-project-grid"} -->
<!-- wp:post-featured-image {"isLink":true,"sizeSlug":"large"} /-->
<?php if ( ! $listing ) : ?>
<!-- wp:post-terms {"term":"post_tag"} /-->
<?php endif; ?>
<!-- wp:post-title <?php echo serialize_block_attributes( array( 'level' => $listing ? 2 : 3, 'isLink' => true ) ); ?> /-->
<?php if ( $listing ) : ?>
<!-- wp:post-excerpt {"excerptLength":27} /-->
<?php else : ?>
<!-- wp:post-excerpt {"excerptLength":14} /-->
<?php endif; ?>
<!-- /wp:post-template -->
<?php if ( $listing ) : ?>
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<?php endif; ?>
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'No projects have been published yet.', 'haohaomandarin' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
	<?php
	return trim( ob_get_clean() );
}

/**
 * The listing is a WordPress Page so editors can update the introduction and grid.
 */
function haohaomandarin_get_portfolio_page() {
	$page_id = (int) get_option( 'haohaomandarin_portfolio_page' );
	$page    = $page_id ? get_post( $page_id ) : null;

	return $page && 'page' === $page->post_type && 'publish' === $page->post_status ? $page : null;
}

function haohaomandarin_setup_portfolio_page() {
	$page = haohaomandarin_get_portfolio_page();
	if ( $page ) {
		return $page->ID;
	}

	$content = '<!-- wp:paragraph --><p>' .
		esc_html__( 'Browse our portfolio of websites, online stores and web applications.', 'haohaomandarin' ) .
		'</p><!-- /wp:paragraph -->' . "\n\n" . haohaomandarin_portfolio_grid( true );
	$page_id = wp_insert_post( array(
		'post_title'   => __( 'Portfolio', 'haohaomandarin' ),
		'post_name'    => 'portfolio',
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_content' => wp_slash( $content ),
	), true );

	if ( ! is_wp_error( $page_id ) ) {
		update_option( 'haohaomandarin_portfolio_page', $page_id );
		flush_rewrite_rules( false );
	}
	return $page_id;
}

function haohaomandarin_portfolio_url() {
	$page = haohaomandarin_get_portfolio_page();
	return $page ? get_permalink( $page ) : home_url( '/#portfolio' );
}

add_filter( 'page_template', function ( $template ) {
	$page_id = (int) get_option( 'haohaomandarin_portfolio_page' );
	if ( $page_id && is_page( $page_id ) && ! get_page_template_slug( $page_id ) ) {
		return get_theme_file_path( 'template-listing.php' );
	}
	return $template;
} );

function haohaomandarin_render_portfolio_link( $attributes ) {
	$attributes = shortcode_atts( array( 'label' => __( 'View all projects', 'haohaomandarin' ) ), $attributes );
	return sprintf(
		'<p class="hh-portfolio-all"><a class="wp-element-button" href="%s">%s</a></p>',
		esc_url( haohaomandarin_portfolio_url() ),
		esc_html( $attributes['label'] )
	);
}

add_shortcode( 'haohaomandarin_portfolio_link', 'haohaomandarin_render_portfolio_link' );

add_action( 'admin_post_haohaomandarin_setup_portfolio', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You cannot configure this theme.', 'haohaomandarin' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'haohaomandarin_setup_portfolio' );
	$result = haohaomandarin_setup_portfolio_page();
	$redirect = is_wp_error( $result )
		? admin_url( 'themes.php?page=haohaomandarin&portfolio_error=1' )
		: get_edit_post_link( $result, 'raw' );
	wp_safe_redirect( $redirect );
	exit;
} );
