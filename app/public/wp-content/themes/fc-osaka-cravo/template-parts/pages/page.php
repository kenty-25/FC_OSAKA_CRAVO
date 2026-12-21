<?php
/**
 * Page component: Page.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
?>
<main id="main" class="site-main" tabindex="-1">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php get_template_part( 'template-parts/components/page-hero', null, array( 'eyebrow' => 'INFORMATION', 'title' => get_the_title() ) ); ?>
	<div class="container content-width">
			<article <?php post_class( 'entry-content' ); ?>>
				<div class="prose"><?php the_content(); ?></div>
			</article>
	</div>
	<?php endwhile; ?>
</main>