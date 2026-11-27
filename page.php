<?php get_header(); ?>
<main id="main-content" class="hh-section hh-content">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<article <?php post_class( 'hh-entry' ); ?>>
			<?php the_title( '<h1>', '</h1>' ); ?>
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
