<?php
/**
 * Services and their editable listing page.
 *
 * @package HaoHaoMandarin
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'hh_service', array(
		'labels' => array(
			'name'          => __( 'Services', 'haohaomandarin' ),
			'singular_name' => __( 'Service', 'haohaomandarin' ),
			'add_new_item'  => __( 'Add New Service', 'haohaomandarin' ),
			'edit_item'     => __( 'Edit Service', 'haohaomandarin' ),
			'all_items'     => __( 'All Services', 'haohaomandarin' ),
		),
		'public'       => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-admin-tools',
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'services', 'with_front' => false ),
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
	) );
} );

add_action( 'add_meta_boxes_hh_service', function () {
	add_meta_box( 'hh_service_icon', __( 'Service icon', 'haohaomandarin' ), function ( $post ) {
		wp_nonce_field( 'hh_service_icon', 'hh_service_icon_nonce' );
		?>
		<label for="hh-service-icon"><?php esc_html_e( 'Enter a short symbol, such as ◇, or leave it blank.', 'haohaomandarin' ); ?></label>
		<input id="hh-service-icon" name="hh_service_icon" type="text" maxlength="12" value="<?php echo esc_attr( get_post_meta( $post->ID, '_hh_service_icon', true ) ); ?>">
		<?php
	}, 'hh_service', 'side' );
} );

add_action( 'save_post_hh_service', function ( $post_id ) {
	$nonce = $_POST['hh_service_icon_nonce'] ?? '';
	$icon  = $_POST['hh_service_icon'] ?? null;
	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ||
		! current_user_can( 'edit_post', $post_id ) || ! is_string( $nonce ) ||
		! wp_verify_nonce( wp_unslash( $nonce ), 'hh_service_icon' ) || ! is_string( $icon ) ) {
		return;
	}
	update_post_meta( $post_id, '_hh_service_icon', wp_slash( sanitize_text_field( wp_unslash( $icon ) ) ) );
} );

function haohaomandarin_get_services_page() {
	$page_id = (int) get_option( 'haohaomandarin_services_page' );
	$page    = $page_id ? get_post( $page_id ) : null;

	return $page && 'page' === $page->post_type && 'publish' === $page->post_status ? $page : null;
}

function haohaomandarin_services_url() {
	$page = haohaomandarin_get_services_page();
	return $page ? get_permalink( $page ) : home_url( '/#services' );
}

function haohaomandarin_setup_services_page() {
	$page = haohaomandarin_get_services_page();
	if ( $page ) {
		return $page->ID;
	}

	$content = '<!-- wp:paragraph --><p>' .
		esc_html__( 'Explore our services for planning, building and launching websites and digital products.', 'haohaomandarin' ) .
		"</p><!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[haohaomandarin_services layout=\"listing\"]\n<!-- /wp:shortcode -->";

	$page_id = wp_insert_post( array(
		'post_title'   => __( 'Services', 'haohaomandarin' ),
		'post_name'    => 'services',
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_content' => wp_slash( $content ),
	), true );

	if ( ! is_wp_error( $page_id ) ) {
		update_option( 'haohaomandarin_services_page', $page_id );
		flush_rewrite_rules( false );
	}
	return $page_id;
}

add_filter( 'page_template', function ( $template ) {
	$page_id = (int) get_option( 'haohaomandarin_services_page' );
	return $page_id && is_page( $page_id ) && ! get_page_template_slug( $page_id )
		? get_theme_file_path( 'template-listing.php' )
		: $template;
} );

add_shortcode( 'haohaomandarin_services', function ( $attributes ) {
	$attributes = shortcode_atts( array( 'layout' => 'home' ), $attributes, 'haohaomandarin_services' );
	$listing    = 'listing' === $attributes['layout'];
	$query      = new WP_Query( array(
		'post_type'      => 'hh_service',
		'post_status'    => 'publish',
		'posts_per_page' => $listing ? -1 : 6,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC', 'ID' => 'ASC' ),
		'no_found_rows'  => true,
	) );

	if ( ! $query->posts ) {
		return '<p class="hh-services-empty">' . esc_html__( 'No services have been published yet.', 'haohaomandarin' ) . '</p>';
	}

	$heading = $listing ? 'h2' : 'h3';
	ob_start();
	?>
	<ul class="hh-service-grid hh-grid <?php echo $listing ? 'hh-grid-three' : 'hh-grid-six'; ?>">
		<?php foreach ( $query->posts as $service ) : ?>
			<li class="hh-card">
				<?php $icon = get_post_meta( $service->ID, '_hh_service_icon', true ); ?>
				<?php if ( '' !== $icon ) : ?>
					<p class="hh-symbol" aria-hidden="true"><?php echo esc_html( $icon ); ?></p>
				<?php endif; ?>
				<<?php echo $heading; ?>><a href="<?php echo esc_url( get_permalink( $service ) ); ?>"><?php echo esc_html( get_the_title( $service ) ); ?></a></<?php echo $heading; ?>>
				<?php $excerpt = get_the_excerpt( $service ); ?>
				<?php if ( '' !== $excerpt ) : ?>
					<p><?php echo esc_html( wp_strip_all_tags( $excerpt ) ); ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return ob_get_clean();
} );

add_action( 'admin_post_haohaomandarin_setup_services', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You cannot configure this theme.', 'haohaomandarin' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'haohaomandarin_setup_services' );
	$result = haohaomandarin_setup_services_page();
	$redirect = is_wp_error( $result )
		? admin_url( 'themes.php?page=haohaomandarin&services_error=1' )
		: get_edit_post_link( $result, 'raw' );
	wp_safe_redirect( $redirect );
	exit;
} );
