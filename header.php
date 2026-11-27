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
<header class="hh-header">
	<div class="hh-header-inner">
		<div class="hh-brand">
			<?php the_custom_logo(); ?>
			<a class="hh-brand-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
		</div>
		<div class="hh-nav-wrap">
			<nav class="hh-menu-large" aria-label="<?php esc_attr_e( 'Primary menu', 'haohaomandarin' ); ?>">
				<?php haohaomandarin_navigation( 'primary', 'hh-primary-desktop' ); ?>
			</nav>
			<a class="hh-nav-cta" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Get a quote', 'haohaomandarin' ); ?></a>
			<details class="hh-menu-small">
				<summary><?php esc_html_e( 'Menu', 'haohaomandarin' ); ?></summary>
				<nav aria-label="<?php esc_attr_e( 'Primary menu', 'haohaomandarin' ); ?>">
					<?php haohaomandarin_navigation( 'primary', 'hh-primary-mobile' ); ?>
				</nav>
				<a class="hh-nav-cta" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Get a quote', 'haohaomandarin' ); ?></a>
			</details>
		</div>
	</div>
</header>
