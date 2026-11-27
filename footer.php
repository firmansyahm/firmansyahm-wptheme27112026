<footer class="hh-footer">
	<div class="hh-footer-inner">
		<div>
			<a class="hh-brand-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Footer menu', 'haohaomandarin' ); ?>">
			<h2><?php esc_html_e( 'Explore', 'haohaomandarin' ); ?></h2>
			<?php haohaomandarin_navigation( 'footer', 'hh-footer-menu' ); ?>
		</nav>
		<div>
			<h2><?php esc_html_e( 'Work with us', 'haohaomandarin' ); ?></h2>
			<a href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Request a quote', 'haohaomandarin' ); ?></a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
