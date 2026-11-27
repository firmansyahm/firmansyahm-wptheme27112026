<?php get_header(); ?>
<main id="main-content" class="hh-work-page hh-work-list">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<article <?php post_class( 'hh-work-inner' ); ?>>
			<header class="hh-work-heading">
				<?php the_title( '<h1>', '</h1>' ); ?>
			</header>
			<div class="hh-work-list-content">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
