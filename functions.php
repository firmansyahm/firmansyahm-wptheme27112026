<?php
/**
 * Theme setup, starter page and quote form.
 *
 * @package HaoHaoMandarin
 */

require_once __DIR__ . '/inc/portfolio.php';
require_once __DIR__ . '/inc/services.php';
require_once __DIR__ . '/inc/about.php';
require_once __DIR__ . '/inc/editor-blocks.php';
require_once __DIR__ . '/inc/quote-requests.php';
require_once __DIR__ . '/inc/reference-setup.php';

function haohaomandarin_global_style_declarations() {
	$declarations = array();
	foreach ( array_keys( haohaomandarin_colors() ) as $slug ) {
		$value = sanitize_hex_color( get_theme_mod( 'hh_color_' . $slug, '' ) );
		if ( $value ) {
			$declarations[] = '--wp--preset--color--' . $slug . ':' . $value;
		}
	}
	$font = get_theme_mod( 'hh_font', 'system' );
	$fonts = haohaomandarin_fonts();
	if ( isset( $fonts[ $font ] ) ) {
		$declarations[] = '--hh-body-font:' . $fonts[ $font ];
	}
	return $declarations;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'haohaomandarin', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_style( 'hh-reference', get_theme_file_uri( 'assets/reference.css' ), array( 'haohaomandarin' ), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'hh-mobile-menu', get_theme_file_uri( 'assets/mobile-menu.js' ), array(), wp_get_theme()->get( 'Version' ), true );
	if ( is_front_page() ) {
		wp_enqueue_script( 'hh-process-typing', get_theme_file_uri( 'assets/process-typing.js' ), array(), wp_get_theme()->get( 'Version' ), true );
		wp_enqueue_script( 'hh-project-navigation', get_theme_file_uri( 'assets/project-navigation.js' ), array(), wp_get_theme()->get( 'Version' ), true );
	}
	$declarations = haohaomandarin_global_style_declarations();
	foreach ( haohaomandarin_chrome_settings() as $section => $settings ) {
		foreach ( $settings as $key => list( , $type ) ) {
			$property = '--hh-' . str_replace( '_', '-', $section . '_' . $key );
			$value    = get_theme_mod( 'hh_' . $section . '_' . $key, '' );

			if ( 'color' === $type ) {
				$color = sanitize_hex_color( $value );
				if ( $color ) {
					$declarations[] = $property . ':' . $color;
				}
			} elseif ( 'image' === $type && absint( $value ) ) {
				$url = wp_get_attachment_image_url( absint( $value ), 'full' );
				if ( $url ) {
					$url = str_replace( array( '"', '\\', '<', '>' ), array( '%22', '%5C', '%3C', '%3E' ), sanitize_url( $url ) );
					$declarations[] = $property . ':url("' . $url . '")';
				}
			}
		}
	}
	wp_add_inline_style( 'haohaomandarin', 'body.hh-site{' . implode( ';', $declarations ) . '}' );
} );

add_filter( 'block_editor_settings_all', function ( $settings ) {
	$settings['styles'][] = array(
		'css' => '.editor-styles-wrapper{' .
			implode( ';', haohaomandarin_global_style_declarations() ) .
			';background-color:var(--wp--preset--color--background);color:var(--wp--preset--color--foreground);font-family:var(--hh-body-font,var(--wp--preset--font-family--body));}',
	);
	return $settings;
} );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'style.css', 'assets/reference.css' ) );
	register_nav_menus( array(
		'footer_services' => __( 'Footer services', 'haohaomandarin' ),
		'primary' => __( 'Primary menu', 'haohaomandarin' ),
		'footer'  => __( 'Footer menu', 'haohaomandarin' ),
	) );
} );

function haohaomandarin_colors() {
	return array(
		'background' => array( __( 'Background', 'haohaomandarin' ), '#000000' ),
		'foreground' => array( __( 'Text', 'haohaomandarin' ), '#f7faf8' ),
		'accent'     => array( __( 'Accent', 'haohaomandarin' ), '#43f540' ),
		'cyan'       => array( __( 'Secondary accent', 'haohaomandarin' ), '#48e6eb' ),
	);
}

function haohaomandarin_fonts() {
	return array(
		'system' => '"HH Barlow Semi", Arial, sans-serif',
		'serif'  => 'Georgia, serif',
		'mono'   => 'ui-monospace, Consolas, monospace',
	);
}

add_action( 'customize_register', function ( $customizer ) {
	$customizer->add_section( 'hh_styles', array(
		'title'    => __( 'Theme Styles', 'haohaomandarin' ),
		'priority' => 35,
	) );

	foreach ( haohaomandarin_colors() as $slug => list( $label, $default ) ) {
		$id = 'hh_color_' . $slug;
		$customizer->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => 'sanitize_hex_color' ) );
		$customizer->add_control( new WP_Customize_Color_Control( $customizer, $id, array(
			'label'   => $label,
			'section' => 'hh_styles',
		) ) );
	}

	$customizer->add_setting( 'hh_font', array(
		'default'           => 'system',
		'sanitize_callback' => static function ( $value ) {
			return is_string( $value ) && isset( haohaomandarin_fonts()[ $value ] ) ? $value : 'system';
		},
	) );
	$customizer->add_control( 'hh_font', array(
		'label'   => __( 'Body typography', 'haohaomandarin' ),
		'section' => 'hh_styles',
		'type'    => 'select',
		'choices' => array(
			'system' => __( 'Barlow Semi Condensed', 'haohaomandarin' ),
			'serif'  => __( 'Georgia', 'haohaomandarin' ),
			'mono'   => __( 'Monospace', 'haohaomandarin' ),
		),
	) );
} );

function haohaomandarin_chrome_settings() {
	$settings = array(
		'header' => array(
			'background'       => array( __( 'Background color', 'haohaomandarin' ), 'color', '' ),
			'background_image' => array( __( 'Background image', 'haohaomandarin' ), 'image', 0 ),
			'quote_label'      => array( __( 'Quote button label', 'haohaomandarin' ), 'text', __( 'Get a quote', 'haohaomandarin' ) ),
			'whatsapp'         => array( __( 'WhatsApp URL', 'haohaomandarin' ), 'link', '' ),
			'quote_url'        => array( __( 'Quote button link', 'haohaomandarin' ), 'link', home_url( '/#quote' ) ),
			'quote_color'      => array( __( 'Quote button background color', 'haohaomandarin' ), 'color', '' ),
			'quote_text'       => array( __( 'Quote button text color', 'haohaomandarin' ), 'color', '' ),
		),
		'footer' => array(
			'background'       => array( __( 'Background color', 'haohaomandarin' ), 'color', '' ),
			'background_image' => array( __( 'Background image', 'haohaomandarin' ), 'image', 0 ),
			'menu_heading'     => array( __( 'Footer menu heading', 'haohaomandarin' ), 'text', __( 'Quick links', 'haohaomandarin' ) ),
			'quote_heading'    => array( __( 'Quote section heading', 'haohaomandarin' ), 'text', __( 'Contact us', 'haohaomandarin' ) ),
			'quote_label'      => array( __( 'Quote link label', 'haohaomandarin' ), 'text', '' ),
			'quote_url'        => array( __( 'Quote link destination', 'haohaomandarin' ), 'link', home_url( '/#quote' ) ),
			'quote_color'      => array( __( 'Quote link color', 'haohaomandarin' ), 'color', '' ),
		),
	);
	foreach ( array( 'Facebook', 'Instagram', 'LinkedIn', 'YouTube', 'WhatsApp' ) as $network ) {
		$settings['footer'][ strtolower( $network ) ] = array( $network . ' URL', 'link', '' );
	}
	foreach ( array( 'email' => 'Email', 'phone' => 'Phone', 'address' => 'Address', 'hours' => 'Opening hours' ) as $key => $label ) {
		$settings['footer'][ $key ] = array( $label, 'text', '' );
	}
	$settings['footer']['intro'] = array( __( 'Introduction', 'haohaomandarin' ), 'text', 'We design, build and grow digital products that create real business impact.' );
	$settings['footer']['services_heading'] = array( __( 'Services heading', 'haohaomandarin' ), 'text', 'Our services' );
	return $settings;
}

function haohaomandarin_chrome_values( $section ) {
	$values = array();
	foreach ( haohaomandarin_chrome_settings()[ $section ] as $key => list( , , $default ) ) {
		$values[ $key ] = get_theme_mod( 'hh_' . $section . '_' . $key, $default );
	}
	return $values;
}

add_action( 'customize_register', function ( $customizer ) {
	$sections = array(
		'header' => __( 'Header', 'haohaomandarin' ),
		'footer' => __( 'Footer', 'haohaomandarin' ),
	);
	$sanitizers = array(
		'color' => 'sanitize_hex_color',
		'image' => 'absint',
		'link'  => static function ( $value ) {
			return is_string( $value ) ? sanitize_url( $value ) : '';
		},
		'text'  => 'sanitize_text_field',
	);

	foreach ( haohaomandarin_chrome_settings() as $section => $settings ) {
		$section_id = 'hh_' . $section;
		$customizer->add_section( $section_id, array(
			'title'    => $sections[ $section ],
			'priority' => 40,
		) );

		foreach ( $settings as $key => list( $label, $type, $default ) ) {
			$id = $section_id . '_' . $key;
			$customizer->add_setting( $id, array(
				'default'           => $default,
				'sanitize_callback' => $sanitizers[ $type ],
			) );

			$args = array( 'label' => $label, 'section' => $section_id );
			if ( 'color' === $type ) {
				$customizer->add_control( new WP_Customize_Color_Control( $customizer, $id, $args ) );
			} elseif ( 'image' === $type ) {
				$args['mime_type'] = 'image';
				$customizer->add_control( new WP_Customize_Media_Control( $customizer, $id, $args ) );
			} else {
				$args['type'] = 'text';
				if ( 'link' === $type ) {
					$args['description'] = __( 'Use a URL, a site-relative path, or a section link such as /#quote. Clear the field to hide the link.', 'haohaomandarin' );
				}
				$customizer->add_control( $id, $args );
			}
		}
	}
} );

function haohaomandarin_quote_link( $label, $url, $class ) {
	$url = esc_url( $url );
	if ( '' !== $label && '' !== $url ) {
		printf( '<a class="%s" href="%s">%s</a>', esc_attr( $class ), $url, esc_html( $label ) );
	}
}

function haohaomandarin_navigation( $location, $instance ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( array(
			'theme_location' => $location,
			'container'      => false,
			'menu_id'        => $instance,
			'menu_class'     => 'hh-nav-list',
			'fallback_cb'    => false,
		) );
		return;
	}

	$links = array(
		''          => __( 'Home', 'haohaomandarin' ),
		'services'  => __( 'Services', 'haohaomandarin' ),
		'portfolio' => __( 'Portfolio', 'haohaomandarin' ),
		'pricing'   => __( 'Pricing', 'haohaomandarin' ),
		'about'     => __( 'About Us', 'haohaomandarin' ),
		'blog'      => __( 'Blog', 'haohaomandarin' ),
		'contact'   => __( 'Contact', 'haohaomandarin' ),
	);
	echo '<ul class="hh-nav-list">';
	foreach ( $links as $anchor => $label ) {
		$url = 'portfolio' === $anchor ? haohaomandarin_portfolio_url() : home_url( $anchor ? '/#' . $anchor : '/' );
		if ( in_array( $anchor, array( 'blog', 'contact' ), true ) ) {
			$url = haohaomandarin_page_url( $anchor );
		}
		if ( 'services' === $anchor ) {
			$url = haohaomandarin_services_url();
		}
		if ( 'about' === $anchor && $about = haohaomandarin_get_about_page() ) {
			$url = get_permalink( $about );
		}
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

add_filter( 'nav_menu_item_id', function ( $id, $item, $args ) {
	return ! empty( $args->menu_id ) && 0 === strpos( $args->menu_id, 'hh-' ) ? $args->menu_id . '-' . $item->ID : $id;
}, 10, 3 );

add_action( 'admin_menu', function () {
	add_theme_page( 'HaoHaoMandarin', 'HaoHaoMandarin', 'edit_theme_options', 'haohaomandarin', 'haohaomandarin_setup_screen' );
} );

function haohaomandarin_setup_screen() {
	$starter = get_post( (int) get_option( 'haohaomandarin_starter_page' ) );
	?>
	<div class="wrap">
		<h1>HaoHaoMandarin</h1>
		<?php if ( isset( $_GET['setup_error'] ) ) : ?>
			<div class="notice notice-error"><p>The starter page could not be created.</p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['portfolio_error'] ) ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'The portfolio page could not be created.', 'haohaomandarin' ); ?></p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['services_error'] ) ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'The services page could not be created.', 'haohaomandarin' ); ?></p></div>
		<?php endif; ?>
		<?php if ( $starter && 'trash' !== $starter->post_status ) : ?>
			<p><a href="<?php echo esc_url( get_edit_post_link( $starter->ID, 'raw' ) ); ?>">Edit the starter page</a></p>
		<?php endif; ?>
		<p>Set the editable landing page as the site's homepage. Existing pages will be kept.</p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="haohaomandarin_setup">
			<?php wp_nonce_field( 'haohaomandarin_setup' ); ?>
			<?php submit_button( 'Set up homepage' ); ?>
		</form>
		<h2><?php esc_html_e( 'Portfolio', 'haohaomandarin' ); ?></h2>
		<p><?php esc_html_e( 'Create or open the editable page that lists your published projects.', 'haohaomandarin' ); ?></p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="haohaomandarin_setup_portfolio">
			<?php wp_nonce_field( 'haohaomandarin_setup_portfolio' ); ?>
			<?php submit_button( __( 'Set up Portfolio', 'haohaomandarin' ), 'secondary' ); ?>
		</form>
		<h2><?php esc_html_e( 'Services', 'haohaomandarin' ); ?></h2>
		<p><?php esc_html_e( 'Create or open the editable page that lists your published services.', 'haohaomandarin' ); ?></p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="haohaomandarin_setup_services">
			<?php wp_nonce_field( 'haohaomandarin_setup_services' ); ?>
			<?php submit_button( __( 'Set up Services', 'haohaomandarin' ), 'secondary' ); ?>
		</form>
	</div>
	<?php
}

function haohaomandarin_setup_homepage() {
	$reference = haohaomandarin_setup_reference();
	if ( is_wp_error( $reference ) ) {
		return $reference;
	}
	$portfolio = haohaomandarin_setup_portfolio_page();
	if ( is_wp_error( $portfolio ) ) {
		return $portfolio;
	}
	$services = haohaomandarin_setup_services_page();
	if ( is_wp_error( $services ) ) {
		return $services;
	}
	$services_upgrade = haohaomandarin_upgrade_editor_page( $services );
	if ( is_wp_error( $services_upgrade ) ) {
		return $services_upgrade;
	}
	$about = haohaomandarin_setup_about_page();
	if ( is_wp_error( $about ) ) {
		return $about;
	}

	$starter = get_post( (int) get_option( 'haohaomandarin_starter_page' ) );
	if ( $starter && 'page' === $starter->post_type && 'publish' === $starter->post_status ) {
		$page_id = haohaomandarin_upgrade_editor_page( $starter->ID );
		if ( is_wp_error( $page_id ) ) {
			return $page_id;
		}
	} else {
		ob_start();
		require get_theme_file_path( 'patterns/landing.php' );
		$content = ob_get_clean();

		$page_id = wp_insert_post(
			array(
				'post_title'   => 'Home',
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => wp_slash( $content ),
			),
			true
		);
		if ( is_wp_error( $page_id ) ) {
			return $page_id;
		}
		update_option( 'haohaomandarin_starter_page', $page_id );
	}
	update_option( 'page_on_front', $page_id );
	update_option( 'show_on_front', 'page' );
	return $page_id;
}

add_action( 'admin_post_haohaomandarin_setup', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'You cannot configure this theme.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'haohaomandarin_setup' );
	$result = haohaomandarin_setup_homepage();
	wp_safe_redirect( is_wp_error( $result ) ? admin_url( 'themes.php?page=haohaomandarin&setup_error=1' ) : get_edit_post_link( $result, 'raw' ) );
	exit;
} );

function haohaomandarin_quote_defaults() {
	return array(
		'name'        => __( 'Name *', 'haohaomandarin' ),
		'email'       => __( 'Email *', 'haohaomandarin' ),
		'project'     => __( 'Project type *', 'haohaomandarin' ),
		'name_hint' => __( 'Your name', 'haohaomandarin' ),
		'email_hint' => __( 'Your email', 'haohaomandarin' ),
		'goals_hint' => __( 'e.g. build a new website, redesign, scale, etc.', 'haohaomandarin' ),
		'message_hint' => __( 'Tell us a bit more about your requirements…', 'haohaomandarin' ),
		'placeholder' => __( 'Select a project type', 'haohaomandarin' ),
		'options'     => __( 'Website|Online store|Web application|Other', 'haohaomandarin' ),
		'goals'       => __( 'What are your goals? (optional)', 'haohaomandarin' ),
		'message'     => __( 'Message', 'haohaomandarin' ),
		'button'      => __( 'Yes, I Want My Free Quote →', 'haohaomandarin' ),
		'sent'        => __( 'Thanks. Your quote request has been sent.', 'haohaomandarin' ),
		'received'    => __( 'Thanks. We received your quote request.', 'haohaomandarin' ),
		'error'       => __( 'Your request could not be sent. Please try again.', 'haohaomandarin' ),
	);
}

function haohaomandarin_render_quote( $attributes ) {
	$labels  = shortcode_atts( haohaomandarin_quote_defaults(), $attributes, 'haohaomandarin_quote' );
	$status  = isset( $_GET['hh_quote'] ) && is_string( $_GET['hh_quote'] ) ? sanitize_key( wp_unslash( $_GET['hh_quote'] ) ) : '';
	$page_id = get_queried_object_id();

	ob_start();
	?>
	<?php if ( in_array( $status, array( 'sent', 'received', 'error' ), true ) ) : ?>
		<p class="hh-form-status" role="status"><?php echo esc_html( $labels[ $status ] ); ?></p>
	<?php endif; ?>
	<form class="hh-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="haohaomandarin_quote">
		<input type="hidden" name="page_id" value="<?php echo esc_attr( $page_id ); ?>">
		<?php wp_nonce_field( 'haohaomandarin_quote_' . $page_id, '_hh_nonce', false ); ?>
		<label><?php echo esc_html( $labels['name'] ); ?><input name="name" placeholder="<?php echo esc_attr( $labels['name_hint'] ); ?>" autocomplete="name" maxlength="120" required></label>
		<label><?php echo esc_html( $labels['email'] ); ?><input name="email" placeholder="<?php echo esc_attr( $labels['email_hint'] ); ?>" type="email" autocomplete="email" maxlength="254" required></label>
		<label><?php echo esc_html( $labels['project'] ); ?>
			<select name="project" required>
				<option value=""><?php echo esc_html( $labels['placeholder'] ); ?></option>
				<?php foreach ( array_filter( array_map( 'trim', explode( '|', $labels['options'] ) ) ) as $option ) : ?>
					<option value="<?php echo esc_attr( $option ); ?>"><?php echo esc_html( $option ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label><?php echo esc_html( $labels['goals'] ); ?><input name="goals" placeholder="<?php echo esc_attr( $labels['goals_hint'] ); ?>" maxlength="300"></label>
		<label><?php echo esc_html( $labels['message'] ); ?><textarea name="message" placeholder="<?php echo esc_attr( $labels['message_hint'] ); ?>" maxlength="4000" required></textarea></label>
		<label class="hh-form-trap" aria-hidden="true">Leave blank<input name="company_url" tabindex="-1" autocomplete="off"></label>
		<button class="wp-element-button" type="submit"><?php echo esc_html( $labels['button'] ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}

add_shortcode( 'haohaomandarin_quote', 'haohaomandarin_render_quote' );

function haohaomandarin_process_quote() {
	$raw_field = static function ( $key, $limit ) {
		return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] )
			? substr( wp_unslash( $_POST[ $key ] ), 0, $limit )
			: '';
	};

	$page_id = absint( $raw_field( 'page_id', 20 ) );
	$return  = 'publish' === get_post_status( $page_id ) ? get_permalink( $page_id ) : home_url( '/' );
	$status  = 'error';
	if ( wp_verify_nonce( $raw_field( '_hh_nonce', 20 ), 'haohaomandarin_quote_' . $page_id ) ) {
		$request = array(
			'name'    => sanitize_text_field( $raw_field( 'name', 480 ) ),
			'email'   => sanitize_email( $raw_field( 'email', 254 ) ),
			'project' => sanitize_text_field( $raw_field( 'project', 480 ) ),
			'goals'   => sanitize_text_field( $raw_field( 'goals', 1200 ) ),
			'message' => sanitize_textarea_field( $raw_field( 'message', 16000 ) ),
		);
		if ( $request['name'] && is_email( $request['email'] ) && $request['project'] && $request['message'] && '' === $raw_field( 'company_url', 1 ) ) {
			$status = haohaomandarin_record_and_mail_quote( $request );
		}
	}
	wp_safe_redirect( add_query_arg( 'hh_quote', $status, $return ) . '#quote', 303 );
	exit;
}

add_action( 'admin_post_haohaomandarin_quote', 'haohaomandarin_process_quote' );
add_action( 'admin_post_nopriv_haohaomandarin_quote', 'haohaomandarin_process_quote' );
