<?php
/**
 * School and personal lesson page template.
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
$post_type = get_queried_object() && 'personal' === get_queried_object()->post_name ? 'lesson' : 'school';
$items = new WP_Query( array(
	'post_type'      => $post_type,
	'posts_per_page' => 20,
	'post_status'    => 'publish',
) );
$is_personal = 'lesson' === $post_type;
?>
<main id="main" class="site-main">
	<section class="dedicated-hero">
		<div class="container"><p><?php echo $is_personal ? 'PERSONAL LESSON' : 'ACADEMY / SCHOOL'; ?></p><h1><?php echo $is_personal ? 'パーソナルレッスン' : 'スクール・アカデミー'; ?></h1></div>
	</section>
	<section class="section">
		<div class="container">
			<div class="dedicated-intro">
				<h2><?php echo $is_personal ? '一人ひとりに合った指導' : 'サッカーを始める年代から'; ?></h2>
				<p><?php echo $is_personal ? '目的とレベルに合わせた個別指導の案内です。正式なコース・料金・予約方法は準備中です。' : 'スクール、アカデミー、体験参加に関する正式情報は準備中です。'; ?></p>
				<a class="button button-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせ</a>
			</div>
			<?php if ( $items->have_posts() ) : ?>
				<div class="card-grid">
					<?php while ( $items->have_posts() ) : $items->the_post(); ?>
						<article class="card">
							<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
							<div class="card-body"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
