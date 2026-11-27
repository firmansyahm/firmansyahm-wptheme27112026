<?php get_header(); ?>
<main id="main-content" class="hh-work-page">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<article <?php post_class( 'hh-work-inner hh-project-detail' ); ?>>
			<header class="hh-work-heading">
				<a class="hh-work-back" href="<?php echo esc_url( haohaomandarin_portfolio_url() ); ?>"><?php esc_html_e( 'All projects', 'haohaomandarin' ); ?></a>
				<?php the_title( '<h1>', '</h1>' ); ?>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="hh-project-cover">
					<?php the_post_thumbnail( 'large' ); ?>
				</figure>
			<?php endif; ?>
			<div class="hh-entry hh-project-content">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
