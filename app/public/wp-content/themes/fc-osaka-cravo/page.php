<?php
get_header();
?>
<main id="main" class="site-main" tabindex="-1">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="dedicated-hero">
			<div class="container"><p>INFORMATION</p><?php fc_cravo_page_breadcrumb( get_the_title() ); ?><h1><?php the_title(); ?></h1></div>
		</section>
	<div class="container content-width">
			<article <?php post_class( 'entry-content' ); ?>>
				<div class="prose"><?php the_content(); ?></div>
			</article>
	</div>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
