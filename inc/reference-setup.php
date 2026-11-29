<?php
/**
 * Install editable reference content once, through the theme setup screen.
 */
defined( 'ABSPATH' ) || exit;

function haohaomandarin_page_url( $slug ) {
	$page_id = (int) get_option( 'haohaomandarin_' . $slug . '_page' );
	$page = $page_id ? get_post( $page_id ) : null;
	if ( ! $page || 'page' !== $page->post_type ) {
		$page = get_page_by_path( $slug );
	}
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

function haohaomandarin_pattern_content( $pattern ) {
	ob_start();
	require get_theme_file_path( 'patterns/' . $pattern . '.php' );
	return trim( ob_get_clean() );
}

function haohaomandarin_seed_entry( $type, $slug, $title, $content, $extra = array() ) {
	$existing = get_page_by_path( $slug, OBJECT, $type );
	if ( $existing ) {
		return $existing->ID;
	}
	return wp_insert_post( wp_slash( array_merge( array(
		'post_type' => $type, 'post_name' => $slug, 'post_title' => $title,
		'post_content' => $content, 'post_status' => 'publish',
	), $extra ) ), true );
}

function haohaomandarin_seed_image( $post_id, $asset ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return true;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$path = get_theme_file_path( 'assets/reference/' . $asset . '.webp' );
	$temp = wp_tempnam( $path );
	if ( ! $temp || ! copy( $path, $temp ) ) {
		return new WP_Error( 'reference_image', 'Could not prepare the reference image.' );
	}
	$id = media_handle_sideload( array( 'name' => $asset . '.webp', 'tmp_name' => $temp ), $post_id );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $temp );
		return $id;
	}
	set_post_thumbnail( $post_id, $id );
	return true;
}

function haohaomandarin_setup_reference() {
	if ( get_option( 'haohaomandarin_reference_installed' ) ) {
		return true;
	}
	foreach ( array( 'blog' => 'Blog', 'contact' => 'Contact' ) as $slug => $title ) {
		$id = haohaomandarin_seed_entry( 'page', $slug, $title, haohaomandarin_pattern_content( $slug ) );
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		update_option( 'haohaomandarin_' . $slug . '_page', $id );
	}

	$services = array(
		'Strategy & Consulting' => 'We map business priorities, user needs and technical constraints into a practical product roadmap.',
		'UI/UX Product Design' => 'We prototype user journeys and design interfaces for the people who use the product every day.',
		'Development & Engineering' => 'We turn approved designs into maintainable websites, stores and web applications.',
		'Testing & Quality Assurance' => 'We check critical journeys, responsive layouts and integrations before release.',
		'Deployment & Launch' => 'We prepare the hosting environment, check release dependencies and coordinate the production handover.',
		'Ongoing Support & Growth' => 'We monitor the live product, prioritise feedback and plan the next round of improvements.',
	);
	$projects = array(
		'Business Management Platform' => array( 'Web Application', 'A concept workspace for tracking customer accounts and operational tasks.' ),
		'Online Store & Checkout' => array( 'E-commerce', 'A storefront concept connecting product discovery with a streamlined checkout.' ),
		'Workflow Automation Tool' => array( 'SaaS Platform', 'A product concept for coordinating recurring tasks across teams.' ),
		'Company Website Redesign' => array( 'Corporate Website', 'A responsive corporate website concept with clear service and contact journeys.' ),
		'Analytics & Reporting Portal' => array( 'Dashboard', 'A reporting interface concept that brings trends and performance indicators into one view.' ),
	);
	foreach ( array( 'hh_service' => $services, 'hh_portfolio' => $projects ) as $type => $items ) {
		$index = 0;
		foreach ( $items as $title => $detail ) {
			++$index;
			$service = 'hh_service' === $type;
			$body = $service ? $detail : $detail[1];
			$content = '<!-- wp:paragraph --><p>' . esc_html( $body ) . '</p><!-- /wp:paragraph -->';
			$id = haohaomandarin_seed_entry( $type, sanitize_title( $title ), $title, $content, array( 'menu_order' => $index - 20 ) );
			if ( is_wp_error( $id ) ) {
				return $id;
			}
			$result = haohaomandarin_seed_image( $id, ( $service ? 'service-' : 'project-' ) . $index );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
			if ( ! $service ) {
				$result = wp_set_post_terms( $id, array( $detail[0] ), 'post_tag', true );
				if ( is_wp_error( $result ) ) {
					return $result;
				}
			}
		}
	}

	$content = '<!-- wp:paragraph --><p>A useful project brief starts with one task a visitor needs to finish. For an online store, that might be choosing the right product and completing checkout on a phone.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Trace the first journey</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>List the screens the visitor moves through, the information they need at each step and what happens when something goes wrong. A missing delivery estimate can matter more than an extra image on a product page.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2 class="wp-block-heading">Choose what to launch</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Build the shortest complete version of that journey. Test it on a real phone, including the confirmation screen and email. Record where people hesitate and use those observations to plan the next release.</p><!-- /wp:paragraph -->';
	$article = haohaomandarin_seed_entry( 'post', 'from-brief-to-first-release', 'From a project brief to a first release', $content );
	if ( is_wp_error( $article ) ) {
		return $article;
	}
	if ( ! has_nav_menu( 'footer_services' ) ) {
		$menu = wp_get_nav_menu_object( 'Agency services' );
		$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( 'Agency services' );
		if ( is_wp_error( $menu_id ) ) {
			return $menu_id;
		}
		$labels = array( 'Web Development', 'E-commerce Solutions', 'Mobile App Development', 'UI/UX Design', 'Product Engineering', 'Digital Marketing', 'Maintenance & Support' );
		$targets = array( 'Development & Engineering', 'Strategy & Consulting', 'Development & Engineering', 'UI/UX Product Design', 'Development & Engineering', 'Ongoing Support & Growth', 'Ongoing Support & Growth' );
		$existing = wp_list_pluck( wp_get_nav_menu_items( $menu_id ) ?: array(), 'title' );
		foreach ( $labels as $index => $label ) {
			if ( in_array( $label, $existing, true ) ) {
				continue;
			}
			$service = get_page_by_path( sanitize_title( $targets[ $index ] ), OBJECT, 'hh_service' );
			$result = wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $label, 'menu-item-type' => 'post_type', 'menu-item-object' => 'hh_service', 'menu-item-object-id' => $service->ID, 'menu-item-status' => 'publish' ) );
			if ( is_wp_error( $result ) ) {
				return $result;
			}
		}
		set_theme_mod( 'nav_menu_locations', array_merge( get_nav_menu_locations(), array( 'footer_services' => $menu_id ) ) );
	}
	update_option( 'haohaomandarin_reference_installed', 1 );
	return true;
}

add_filter( 'page_template', function ( $template ) {
	$ids = array_filter( array( (int) get_option( 'haohaomandarin_blog_page' ), (int) get_option( 'haohaomandarin_contact_page' ) ) );
	if ( $ids && ! get_page_template_slug() && is_page( $ids ) ) {
		return get_theme_file_path( 'template-listing.php' );
	}
	return $template;
} );
