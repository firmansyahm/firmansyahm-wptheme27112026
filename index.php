<?php get_header(); ?>
<main id="main-content" class="hh-section hh-content">
	<?php if ( is_home() ) : ?>
		<h1><?php echo esc_html( single_post_title( '', false ) ?: __( 'Blog', 'haohaomandarin' ) ); ?></h1>
	<?php elseif ( is_archive() ) : ?>
		<?php the_archive_title( '<h1>', '</h1>' ); ?>
	<?php elseif ( is_search() ) : ?>
		<h1><?php printf( esc_html__( 'Search results for %s', 'haohaomandarin' ), esc_html( get_search_query( false ) ) ); ?></h1>
	<?php endif; ?>
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class(); ?>>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No posts found.', 'haohaomandarin' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
