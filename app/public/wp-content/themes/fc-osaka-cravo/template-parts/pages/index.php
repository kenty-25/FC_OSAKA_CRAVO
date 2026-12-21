<?php
/**
 * Page component: Index.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
?>
<main id="main" class="site-main" tabindex="-1">
	<?php if ( is_post_type_archive( 'gallery' ) ) : ?>
		<?php get_template_part( 'template-parts/components/page-hero', null, array( 'eyebrow' => 'GALLERY', 'title' => 'フォトギャラリー' ) ); ?>
	<?php endif; ?>
	<div class="container content-width">
		<?php if ( have_posts() ) : ?>
			<div class="card-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></a>
						<?php endif; ?>
						<div class="card-body">
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<section class="empty-state"><?php if ( is_post_type_archive( 'gallery' ) ) : ?><p><?php esc_html_e( '画像を準備中です。', 'fc-osaka-cravo' ); ?></p><?php else : ?><h1><?php esc_html_e( '記事がありません', 'fc-osaka-cravo' ); ?></h1><?php endif; ?></section>
		<?php endif; ?>
	</div>
</main>