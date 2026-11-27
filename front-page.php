<?php
if ( 'page' !== get_option( 'show_on_front' ) ) {
	$posts_template = get_home_template();
	require $posts_template ?: get_index_template();
	return;
}

get_header();
?>
<main id="main-content" class="hh-entry">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php the_content(); ?>
		<?php wp_link_pages(); ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
