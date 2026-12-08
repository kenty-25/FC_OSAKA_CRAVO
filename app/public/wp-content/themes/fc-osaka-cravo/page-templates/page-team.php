<?php
/**
 * TEAM page template.
 *
 * @package FC_Osaka_CRAVO
 */
get_header();

$players = new WP_Query( array(
	'post_type'      => 'player',
	'posts_per_page' => 30,
	'post_status'    => 'publish',
	'meta_key'       => '_fc_cravo_order',
	'orderby'        => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ),
) );
$staff = new WP_Query( array(
	'post_type'      => 'staff',
	'posts_per_page' => 30,
	'post_status'    => 'publish',
	'meta_key'       => '_fc_cravo_order',
	'orderby'        => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ),
) );
?>
<main id="main" class="site-main">
	<section class="dedicated-hero">
		<div class="container">
			<p>TEAM</p>
			<h1>チーム</h1>
		</div>
	</section>
	<section class="section">
		<div class="container">
			<header class="section-heading"><p>PLAYERS</p><h2>選手一覧</h2></header>
			<?php if ( $players->have_posts() ) : ?>
				<div class="people-grid">
					<?php while ( $players->have_posts() ) : $players->the_post(); ?>
						<article class="person-card">
							<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); endif; ?>
							<div><span><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_number', true ) ); ?></span><h3><?php the_title(); ?></h3></div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<p class="empty-state-inline">選手情報は準備中です。</p>
			<?php endif; ?>
		</div>
	</section>
	<section class="section staff-section">
		<div class="container">
			<header class="section-heading"><p>STAFF</p><h2>チームスタッフ</h2></header>
			<?php if ( $staff->have_posts() ) : ?>
				<div class="people-grid staff-grid">
					<?php while ( $staff->have_posts() ) : $staff->the_post(); ?>
						<article class="person-card">
							<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); endif; ?>
							<div><span><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_role', true ) ); ?></span><h3><?php the_title(); ?></h3></div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<p class="empty-state-inline">スタッフ情報は準備中です。</p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
