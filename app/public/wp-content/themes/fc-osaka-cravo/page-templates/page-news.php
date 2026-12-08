<?php
/**
 * NEWS and event page template.
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
$post_type = get_queried_object() && 'events' === get_queried_object()->post_name ? 'event' : 'news';
$items = new WP_Query( array(
	'post_type'      => $post_type,
	'posts_per_page' => 12,
	'post_status'    => 'publish',
) );
?>
<main id="main" class="site-main">
	<section class="dedicated-hero"><div class="container"><p>NEWS &amp; EVENT</p><h1><?php echo 'event' === $post_type ? 'イベント' : 'お知らせ'; ?></h1></div></section>
	<section class="section">
		<div class="container">
			<div class="card-grid">
				<?php if ( $items->have_posts() ) : ?>
					<?php while ( $items->have_posts() ) : $items->the_post(); ?>
						<article class="card">
							<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
							<div class="card-body"><time><?php echo esc_html( get_the_date() ); ?></time><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2></div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php else : ?>
					<p class="empty-state-inline">掲載情報は準備中です。</p>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
