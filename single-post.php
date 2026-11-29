<?php get_header(); ?>
<main id="main-content" class="hh-work-page hh-article">
	<?php while ( have_posts() ) : the_post(); ?>
	<article <?php post_class( 'hh-work-inner' ); ?>>
		<a class="hh-work-back" href="<?php echo esc_url( haohaomandarin_page_url( 'blog' ) ); ?>">← <?php esc_html_e( 'Blog', 'haohaomandarin' ); ?></a>
		<header class="hh-work-heading">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php the_title( '<h1>', '</h1>' ); ?>
		</header>
		<?php if ( has_post_thumbnail() ) : ?><figure class="hh-project-cover"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
		<div class="hh-project-content"><?php the_content(); wp_link_pages(); ?></div>
		<?php the_post_navigation(); ?>
	</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
