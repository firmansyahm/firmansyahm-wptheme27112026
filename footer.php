<?php $footer = haohaomandarin_chrome_values( 'footer' ); ?>
<footer class="hh-footer">
	<div class="hh-footer-inner">
		<div class="hh-footer-identity">
			<p><?php echo esc_html( $footer['intro'] ); ?></p>
			<div class="hh-socials">
				<?php foreach ( array( 'Facebook', 'Instagram', 'LinkedIn', 'YouTube', 'WhatsApp' ) as $index => $network ) : ?>
					<?php $url = $footer[ strtolower( $network ) ]; ?>
					<?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $network ); ?>"><?php endif; ?>
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/social-' . ( $index + 1 ) . '.webp' ) ); ?>" alt="">
					<?php if ( $url ) : ?></a><?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Quick links', 'haohaomandarin' ); ?>">
			<h2><?php echo esc_html( $footer['menu_heading'] ); ?></h2>
			<?php haohaomandarin_navigation( 'footer', 'hh-footer-menu' ); ?>
		</nav>
		<nav aria-label="<?php esc_attr_e( 'Services', 'haohaomandarin' ); ?>">
			<h2><?php echo esc_html( $footer['services_heading'] ); ?></h2>
			<?php wp_nav_menu( array( 'theme_location' => 'footer_services', 'container' => false, 'menu_class' => 'hh-nav-list', 'fallback_cb' => false ) ); ?>
		</nav>
		<div class="hh-contact-info">
			<h2><?php echo esc_html( $footer['quote_heading'] ); ?></h2>
			<?php foreach ( array( 'email', 'phone', 'address', 'hours' ) as $index => $field ) : ?>
				<div class="hh-contact-line">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/contact-' . ( $index + 1 ) . '.webp' ) ); ?>" alt="<?php echo $footer[ $field ] ? esc_attr( ucfirst( $field ) ) : ''; ?>">
					<?php if ( $footer[ $field ] ) : ?>
						<span><?php echo esc_html( $footer[ $field ] ); ?></span>
					<?php else : ?>
						<i aria-hidden="true"></i>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			<?php haohaomandarin_quote_link( $footer['quote_label'], $footer['quote_url'], 'hh-footer-cta' ); ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
