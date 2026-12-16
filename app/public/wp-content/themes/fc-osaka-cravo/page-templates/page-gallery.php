<?php
/**
 * Gallery page template.
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
$gallery = new WP_Query( array(
	'post_type'      => 'gallery',
	'posts_per_page' => 24,
	'post_status'    => 'publish',
) );
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="dedicated-hero"><div class="container"><p>GALLERY</p><?php fc_cravo_page_breadcrumb( 'フォトギャラリー' ); ?><h1>フォトギャラリー</h1></div></section>
	<section class="section"><div class="container">
		<?php if ( $gallery->have_posts() ) : ?>
			<div class="gallery-grid">
				<?php while ( $gallery->have_posts() ) : $gallery->the_post(); ?>
					<article>
						<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a><?php else : ?><p>画像準備中</p><?php endif; ?>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<p class="empty-state-inline">フォトギャラリーは準備中です。</p>
		<?php endif; ?>
	</div></section>
</main>
<?php get_footer(); ?>
