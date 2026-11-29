<?php
/**
 * Private quote request log and retention.
 *
 * @package HaoHaoMandarin
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	$capabilities = array_fill_keys( array(
		'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts',
		'publish_posts', 'read_private_posts', 'read', 'delete_posts', 'delete_private_posts',
		'delete_published_posts', 'delete_others_posts', 'edit_private_posts', 'edit_published_posts',
	), 'manage_options' );
	$capabilities['create_posts'] = 'do_not_allow';

	register_post_type( 'hh_quote_request', array(
		'labels'              => array(
			'name'          => __( 'Quote Requests', 'haohaomandarin' ),
			'singular_name' => __( 'Quote Request', 'haohaomandarin' ),
			'edit_item'     => __( 'View Quote Request', 'haohaomandarin' ),
		),
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'show_in_rest'        => false,
		'show_in_nav_menus'   => false,
		'show_in_admin_bar'   => false,
		'can_export'          => false,
		'rewrite'             => false,
		'query_var'           => false,
		'menu_icon'           => 'dashicons-email',
		'capabilities'        => $capabilities,
		'map_meta_cap'        => false,
		'supports'            => false,
	) );

	if ( ! wp_next_scheduled( 'haohaomandarin_purge_quotes' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'haohaomandarin_purge_quotes' );
	}
} );

add_action( 'switch_theme', function () {
	wp_clear_scheduled_hook( 'haohaomandarin_purge_quotes' );
} );

function haohaomandarin_save_quote_request( array $request ) {
	$post_id = wp_insert_post( array(
		'post_type'   => 'hh_quote_request',
		'post_status' => 'private',
		'post_title'  => __( 'Quote request', 'haohaomandarin' ),
	), true );

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	if ( ! add_post_meta( $post_id, '_hh_quote_data', wp_slash( $request ), true ) ) {
		wp_delete_post( $post_id, true );
		return new WP_Error( 'hh_quote_storage_failed', __( 'The quote request could not be stored.', 'haohaomandarin' ) );
	}

	return $post_id;
}

/**
 * Store the request before handing the notification to WordPress mail.
 */
function haohaomandarin_record_and_mail_quote( array $request ) {
	$post_id = haohaomandarin_save_quote_request( $request );
	$body    = "Name: {$request['name']}\nEmail: {$request['email']}\nProject: {$request['project']}\nGoals: {$request['goals']}\n\n{$request['message']}";
	$sent    = wp_mail(
		get_option( 'admin_email' ),
		'Website quote request',
		$body,
		array( "Reply-To: {$request['email']}" )
	);

	$saved = ! is_wp_error( $post_id );
	if ( $saved ) {
		update_post_meta( $post_id, '_hh_quote_delivery', $sent ? 'accepted' : 'failed' );
	}

	return $sent ? 'sent' : ( $saved ? 'received' : 'error' );
}

function haohaomandarin_quote_delivery_label( $post_id ) {
	$labels = array(
		'accepted' => __( 'Accepted by mail system', 'haohaomandarin' ),
		'failed'   => __( 'Email attempt failed', 'haohaomandarin' ),
	);
	$status = get_post_meta( $post_id, '_hh_quote_delivery', true );

	return $labels[ $status ] ?? __( 'Email status pending', 'haohaomandarin' );
}

add_filter( 'manage_hh_quote_request_posts_columns', function ( $columns ) {
	unset( $columns['date'] );
	$columns['hh_quote_contact']  = __( 'Name', 'haohaomandarin' );
	$columns['hh_quote_delivery'] = __( 'Email status', 'haohaomandarin' );
	$columns['date']              = __( 'Date', 'haohaomandarin' );
	return $columns;
} );

add_action( 'manage_hh_quote_request_posts_custom_column', function ( $column, $post_id ) {
	if ( 'hh_quote_contact' === $column ) {
		$request = get_post_meta( $post_id, '_hh_quote_data', true );
		echo esc_html( $request['name'] ?? '' );
	} elseif ( 'hh_quote_delivery' === $column ) {
		echo esc_html( haohaomandarin_quote_delivery_label( $post_id ) );
	}
}, 10, 2 );

add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'hh_quote_request' === $post->post_type ) {
		unset( $actions['inline hide-if-no-js'] );
		if ( isset( $actions['edit'] ) ) {
			$actions['edit'] = '<a href="' . esc_url( get_edit_post_link( $post->ID, 'raw' ) ) . '">' . esc_html__( 'View request', 'haohaomandarin' ) . '</a>';
		}
	}
	return $actions;
}, 10, 2 );

add_action( 'add_meta_boxes_hh_quote_request', function () {
	remove_meta_box( 'submitdiv', 'hh_quote_request', 'side' );
	add_meta_box( 'hh_quote_details', __( 'Request details', 'haohaomandarin' ), function ( $post ) {
		$request = get_post_meta( $post->ID, '_hh_quote_data', true );
		$labels  = array(
			'name'    => __( 'Name', 'haohaomandarin' ),
			'email'   => __( 'Email', 'haohaomandarin' ),
			'project' => __( 'Project type', 'haohaomandarin' ),
			'goals'   => __( 'Goals', 'haohaomandarin' ),
			'message' => __( 'Message', 'haohaomandarin' ),
		);
		?>
		<p><strong><?php echo esc_html( haohaomandarin_quote_delivery_label( $post->ID ) ); ?></strong></p>
		<p><?php echo esc_html( get_post_time( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), false, $post, true ) ); ?></p>
		<dl>
			<?php foreach ( $labels as $field => $label ) : ?>
				<dt><strong><?php echo esc_html( $label ); ?></strong></dt>
				<dd><?php echo nl2br( esc_html( $request[ $field ] ?? '' ) ); ?></dd>
			<?php endforeach; ?>
		</dl>
		<?php
	}, 'hh_quote_request', 'normal' );
} );

add_action( 'haohaomandarin_purge_quotes', function () {
	$expired = get_posts( array(
		'post_type'              => 'hh_quote_request',
		'post_status'            => array( 'private', 'trash' ),
		'posts_per_page'         => 100,
		'fields'                 => 'ids',
		'orderby'                => 'date',
		'order'                  => 'ASC',
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
		'date_query'             => array(
			array(
				'column' => 'post_date_gmt',
				'before' => gmdate( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS ),
			),
		),
	) );

	foreach ( $expired as $post_id ) {
		wp_delete_post( $post_id, true );
	}
} );
