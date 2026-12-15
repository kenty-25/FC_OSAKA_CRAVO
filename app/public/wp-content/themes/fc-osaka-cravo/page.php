<?php
get_header();
?>
<main id="main" class="site-main" tabindex="-1">
	<div class="container content-width">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'entry-content' ); ?>>
				<header class="page-header"><h1><?php the_title(); ?></h1></header>
				<div class="prose"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php get_footer(); ?>
