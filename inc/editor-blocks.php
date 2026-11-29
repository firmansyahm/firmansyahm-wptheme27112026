<?php
/**
 * Editable previews of the site's dynamic content.
 *
 * @package HaoHaoMandarin
 */

defined( 'ABSPATH' ) || exit;

function haohaomandarin_editor_blocks() {
	return array(
		'quote' => array(
			'title'    => __( 'Quote form', 'haohaomandarin' ),
			'icon'     => 'email',
			'render'   => 'haohaomandarin_render_quote',
			'defaults' => haohaomandarin_quote_defaults(),
			'fields'   => array(
				'name'        => __( 'Name field label', 'haohaomandarin' ),
				'email'       => __( 'Email field label', 'haohaomandarin' ),
				'project'     => __( 'Project type label', 'haohaomandarin' ),
				'name_hint' => __( 'Name placeholder', 'haohaomandarin' ),
				'email_hint' => __( 'Email placeholder', 'haohaomandarin' ),
				'goals_hint' => __( 'Goals placeholder', 'haohaomandarin' ),
				'message_hint' => __( 'Message placeholder', 'haohaomandarin' ),
				'placeholder' => __( 'Project type placeholder', 'haohaomandarin' ),
				'options'     => __( 'Project types, separated by |', 'haohaomandarin' ),
				'goals'       => __( 'Goals field label', 'haohaomandarin' ),
				'message'     => __( 'Message field label', 'haohaomandarin' ),
				'button'      => __( 'Submit button text', 'haohaomandarin' ),
				'sent'        => __( 'Success message', 'haohaomandarin' ),
				'received'    => __( 'Saved request message when email fails', 'haohaomandarin' ),
				'error'       => __( 'Error message', 'haohaomandarin' ),
			),
		),
		'services' => array(
			'title'    => __( 'Services list', 'haohaomandarin' ),
			'icon'     => 'admin-tools',
			'render'   => 'haohaomandarin_render_services',
			'defaults' => array( 'layout' => 'home' ),
			'fields'   => array( 'layout' => __( 'Layout', 'haohaomandarin' ) ),
		),
		'portfolio-link' => array(
			'title'    => __( 'Portfolio button', 'haohaomandarin' ),
			'icon'     => 'portfolio',
			'render'   => 'haohaomandarin_render_portfolio_link',
			'defaults' => array( 'label' => __( 'View all projects', 'haohaomandarin' ) ),
			'fields'   => array( 'label' => __( 'Button text', 'haohaomandarin' ) ),
		),
	);
}

add_action( 'init', function () {
	wp_register_script(
		'haohaomandarin-editor-blocks',
		get_theme_file_uri( 'assets/editor-blocks.js' ),
		array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-server-side-render', 'wp-i18n' ),
		wp_get_theme()->get( 'Version' ),
		true
	);

	$editor_blocks = array();
	foreach ( haohaomandarin_editor_blocks() as $slug => $definition ) {
		$attributes = array();
		foreach ( $definition['defaults'] as $key => $value ) {
			$attributes[ $key ] = array( 'type' => 'string', 'default' => $value );
		}

		$name = 'haohaomandarin/' . $slug;
		register_block_type( $name, array(
			'api_version'     => 3,
			'attributes'      => $attributes,
			'render_callback' => $definition['render'],
			'editor_script'   => 'haohaomandarin-editor-blocks',
			'supports'        => array( 'html' => false, 'className' => false, 'customClassName' => false ),
		) );
		$editor_blocks[ $name ] = array(
			'title'      => $definition['title'],
			'icon'       => $definition['icon'],
			'attributes' => $attributes,
			'fields'     => $definition['fields'],
		);
	}
	wp_add_inline_script( 'haohaomandarin-editor-blocks', 'window.haohaomandarinBlocks = ' . wp_json_encode( $editor_blocks, JSON_HEX_TAG ) . ';', 'before' );
} );

/**
 * Convert standalone legacy shortcode blocks while keeping their saved text settings.
 */
function haohaomandarin_upgrade_editor_blocks( array $blocks ) {
	$shortcodes = array(
		'haohaomandarin_quote'          => 'quote',
		'haohaomandarin_services'       => 'services',
		'haohaomandarin_portfolio_link' => 'portfolio-link',
	);
	$definitions = haohaomandarin_editor_blocks();
	$pattern = get_shortcode_regex( array_keys( $shortcodes ) );

	foreach ( $blocks as &$block ) {
		if ( 'core/shortcode' === $block['blockName'] && preg_match( '/^' . $pattern . '$/s', trim( $block['innerHTML'] ), $matches ) && ! $matches[1] && ! $matches[6] && empty( $matches[5] ) ) {
			$slug = $shortcodes[ $matches[2] ];
			$attrs = array_intersect_key( shortcode_parse_atts( $matches[3] ), $definitions[ $slug ]['defaults'] );
			$block = array(
				'blockName'    => 'haohaomandarin/' . $slug,
				'attrs'        => $attrs,
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			);
		} elseif ( $block['innerBlocks'] ) {
			$block['innerBlocks'] = haohaomandarin_upgrade_editor_blocks( $block['innerBlocks'] );
		}
	}
	return $blocks;
}

function haohaomandarin_upgrade_editor_page( $page_id ) {
	$content = get_post_field( 'post_content', $page_id, 'raw' );
	$blocks  = parse_blocks( $content );
	$updated = haohaomandarin_upgrade_editor_blocks( $blocks );

	if ( $blocks === $updated ) {
		return $page_id;
	}

	return wp_update_post( array(
		'ID'           => $page_id,
		'post_content' => wp_slash( serialize_blocks( $updated ) ),
	), true );
}
