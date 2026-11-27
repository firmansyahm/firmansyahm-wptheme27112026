<?php $footer = haohaomandarin_chrome_values( 'footer' ); ?>
<footer class="hh-footer">
	<div class="hh-footer-inner">
		<div>
			<a class="hh-brand-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Footer menu', 'haohaomandarin' ); ?>">
			<?php if ( '' !== $footer['menu_heading'] ) : ?>
				<h2><?php echo esc_html( $footer['menu_heading'] ); ?></h2>
			<?php endif; ?>
			<?php haohaomandarin_navigation( 'footer', 'hh-footer-menu' ); ?>
		</nav>
		<?php if ( $footer['quote_heading'] || ( $footer['quote_label'] && $footer['quote_url'] ) ) : ?>
			<div>
				<?php if ( '' !== $footer['quote_heading'] ) : ?>
					<h2><?php echo esc_html( $footer['quote_heading'] ); ?></h2>
				<?php endif; ?>
				<?php haohaomandarin_quote_link( $footer['quote_label'], $footer['quote_url'], 'hh-footer-cta' ); ?>
			</div>
		<?php endif; ?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
