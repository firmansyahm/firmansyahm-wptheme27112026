<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'hh-site' ); ?>>
<?php wp_body_open(); ?>
<a class="hh-skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'haohaomandarin' ); ?></a>
<?php
$header = haohaomandarin_chrome_values( 'header' );
$whatsapp_url = esc_url( $header['whatsapp'] ?: get_theme_mod( 'hh_footer_whatsapp', '' ) );
?>
<header class="hh-header">
	<div class="hh-header-inner">
		<div class="hh-brand">
			<?php the_custom_logo(); ?>
			<a class="hh-skip-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		</div>
		<div class="hh-nav-wrap">
			<nav class="hh-menu-large" aria-label="<?php esc_attr_e( 'Primary menu', 'haohaomandarin' ); ?>">
				<?php haohaomandarin_navigation( 'primary', 'hh-primary-desktop' ); ?>
			</nav>
			<div class="hh-header-actions">
				<?php haohaomandarin_quote_link( $header['quote_label'], $header['quote_url'], 'hh-nav-cta' ); ?>
				<?php if ( $whatsapp_url ) : ?>
					<a class="hh-whatsapp" href="<?php echo $whatsapp_url; ?>" aria-label="<?php esc_attr_e( 'WhatsApp', 'haohaomandarin' ); ?>">
				<?php else : ?>
					<span class="hh-whatsapp" role="img" aria-label="<?php esc_attr_e( 'WhatsApp', 'haohaomandarin' ); ?>">
				<?php endif; ?>
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round">
						<path d="M3.5 17.3a9.6 9.6 0 1 1 3.4 3.2L2 22z"/>
						<path fill="currentColor" stroke="none" d="M8.1 6.8c.4-.3 1-.3 1.2.2l1 2.2c.2.4-.2.8-.8 1.4.8 1.6 2 2.8 3.6 3.6.5-.6 1-1.3 1.5-1.1l2.3 1.1c.5.2.4.9.1 1.5-.5 1-1.6 1.4-2.7 1.2-3.6-.8-7.2-4.4-7.7-7.5-.2-1 .4-2.1 1.5-2.6z"/>
					</svg>
				<?php if ( $whatsapp_url ) : ?></a><?php else : ?></span><?php endif; ?>
			</div>
			<details class="hh-menu-small">
				<summary><?php esc_html_e( 'Menu', 'haohaomandarin' ); ?></summary>
				<nav aria-label="<?php esc_attr_e( 'Primary menu', 'haohaomandarin' ); ?>">
					<?php haohaomandarin_navigation( 'primary', 'hh-primary-mobile' ); ?>
				</nav>
			</details>
			<dialog id="hh-mobile-navigation" class="hh-menu-dialog" aria-label="<?php esc_attr_e( 'Menu', 'haohaomandarin' ); ?>">
				<form method="dialog">
					<button class="hh-menu-close" autofocus><?php esc_html_e( 'Close', 'haohaomandarin' ); ?> <span aria-hidden="true">×</span></button>
				</form>
			</dialog>
		</div>
	</div>
</header>
