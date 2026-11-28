<?php
/**
 * Title: About
 * Slug: haohaomandarin/about
 * Categories: featured
 *
 * @package HaoHaoMandarin
 */

defined( 'ABSPATH' ) || exit;

$principles = array(
	array( '◇', __( 'Start with the goal', 'haohaomandarin' ), __( 'Define who the site is for, what visitors need to do, and what the first release should include.', 'haohaomandarin' ) ),
	array( '✦', __( 'Design for real screens', 'haohaomandarin' ), __( 'Plan navigation and content for desktop and mobile, with readable text and clear actions.', 'haohaomandarin' ) ),
	array( '▤', __( 'Make updates straightforward', 'haohaomandarin' ), __( 'Give editors a clear place to manage pages, services, and projects in WordPress.', 'haohaomandarin' ) ),
	array( '↗', __( 'Test and hand over', 'haohaomandarin' ), __( 'Check the main visitor journeys and walk site editors through everyday updates.', 'haohaomandarin' ) ),
);
?>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'We design and build websites, online stores, and web applications, with a focus on the people who use and maintain them.', 'haohaomandarin' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"hh-about-page","layout":{"type":"default"}} -->
<div class="wp-block-group hh-about-page">
	<!-- wp:group {"className":"hh-panel hh-about-panel","layout":{"type":"default"}} -->
	<div class="wp-block-group hh-panel hh-about-panel">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'What we do', 'haohaomandarin' ); ?></h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'We take projects from an initial brief through design, development, testing, and launch. We agree on what needs to go live first and build the site so your team can make routine content updates after handover.', 'haohaomandarin' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( haohaomandarin_services_url() ); ?>"><?php esc_html_e( 'Explore services', 'haohaomandarin' ); ?></a></div>
			<!-- /wp:button -->
			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Discuss your project', 'haohaomandarin' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:heading -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'How we work', 'haohaomandarin' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:group {"className":"hh-grid hh-grid-two","layout":{"type":"default"}} -->
	<div class="wp-block-group hh-grid hh-grid-two">
		<?php foreach ( $principles as list( $icon, $title, $description ) ) : ?>
			<!-- wp:group {"className":"hh-card","layout":{"type":"default"}} -->
			<div class="wp-block-group hh-card">
				<!-- wp:paragraph {"className":"hh-symbol"} -->
				<p class="hh-symbol"><?php echo esc_html( $icon ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html( $title ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p><?php echo esc_html( $description ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
