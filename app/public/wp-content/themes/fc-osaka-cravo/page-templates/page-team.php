<?php
/**
 * TEAM page template.
 *
 * @package FC_Osaka_CRAVO
 */
get_header();

$players_query = new WP_Query( array(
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
$player_groups = array( 'GK' => array(), 'DF' => array(), 'MF' => array(), 'FW' => array(), 'LOAN' => array() );
foreach ( $players_query->posts as $player_post ) {
	$position = strtoupper( (string) get_post_meta( $player_post->ID, '_fc_cravo_position', true ) );
	$position = isset( $player_groups[ $position ] ) ? $position : 'FW';
	$player_groups[ $position ][] = $player_post;
}
$position_labels = array( 'GK' => 'ゴールキーパー', 'DF' => 'ディフェンダー', 'MF' => 'ミッドフィルダー', 'FW' => 'フォワード', 'LOAN' => '期限付き移籍' );
$available_positions = array_keys( array_filter( $player_groups ) );
if ( empty( $players_query->posts ) ) {
	$available_positions = array( 'GK', 'DF', 'MF', 'FW' );
}
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="team-hero">
		<div class="container"><p>PLAYERS</p><?php fc_cravo_page_breadcrumb( '選手・スタッフ' ); ?><h1>選手・スタッフ</h1><span>FC大阪CRAVOで活動するメンバー</span></div>
	</section>
	<section class="team-directory">
		<div class="container">
			<nav class="position-filters" aria-label="ポジション別選手一覧">
				<?php foreach ( $available_positions as $position ) : ?>
					<a href="#position-<?php echo esc_attr( strtolower( $position ) ); ?>"><?php echo esc_html( $position ); ?></a>
				<?php endforeach; ?>
				<a href="#staff">STAFF</a>
			</nav>
			<?php if ( $players_query->have_posts() ) : ?>
				<?php foreach ( $player_groups as $position => $position_players ) : ?>
					<?php if ( empty( $position_players ) ) : continue; endif; ?>
					<section class="position-section" id="position-<?php echo esc_attr( strtolower( $position ) ); ?>">
						<header class="position-heading"><h2><?php echo esc_html( $position ); ?></h2><p><?php echo esc_html( $position_labels[ $position ] ); ?></p></header>
						<div class="player-card-grid">
							<?php foreach ( $position_players as $player_post ) : ?>
								<?php
								$number       = get_post_meta( $player_post->ID, '_fc_cravo_number', true );
								$english_name = get_post_meta( $player_post->ID, '_fc_cravo_english_name', true );
								?>
								<a class="player-card-link" href="<?php echo esc_url( get_permalink( $player_post ) ); ?>"><article class="player-profile-card">
									<div class="player-card-visual">
										<?php if ( has_post_thumbnail( $player_post->ID ) ) : ?>
											<?php echo get_the_post_thumbnail( $player_post->ID, 'medium_large', array( 'loading' => 'lazy' ) ); ?>
										<?php else : ?>
											<div class="player-card-placeholder"><span><?php echo esc_html( $position ); ?></span></div>
										<?php endif; ?>
										<strong><?php echo esc_html( $number ?: '--' ); ?></strong>
										<p><?php echo esc_html( $english_name ?: get_the_title( $player_post ) ); ?></p>
									</div>
									<div class="player-card-copy"><span><?php echo esc_html( $position ); ?></span><h3><?php echo esc_html( get_the_title( $player_post ) ); ?></h3></div>
								</article></a>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endforeach; ?>
			<?php else : ?>
				<div class="team-preview-notice">表示サンプル（管理画面から選手を登録すると実データに切り替わります）</div>
				<?php foreach ( array( 'GK', 'DF', 'MF', 'FW' ) as $dummy_position ) : ?>
					<section class="position-section" id="position-<?php echo esc_attr( strtolower( $dummy_position ) ); ?>">
						<header class="position-heading"><h2><?php echo esc_html( $dummy_position ); ?></h2><p><?php echo esc_html( $position_labels[ $dummy_position ] ); ?></p></header>
						<div class="player-card-grid">
							<?php for ( $i = 1; $i <= ( 'GK' === $dummy_position ? 1 : 2 ); $i++ ) : ?>
								<article class="player-profile-card">
									<div class="player-card-visual">
										<div class="player-card-placeholder"><span><?php echo esc_html( $dummy_position ); ?></span></div>
										<strong><?php echo esc_html( str_pad( (string) ( $i + ( 'GK' === $dummy_position ? 1 : 10 ) ), 2, '0', STR_PAD_LEFT ) ); ?></strong>
										<p>PLAYER SAMPLE</p>
									</div>
									<div class="player-card-copy"><span><?php echo esc_html( $dummy_position ); ?></span><h3>選手サンプル <?php echo esc_html( $i ); ?></h3></div>
								</article>
							<?php endfor; ?>
						</div>
					</section>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</section>
	<section class="team-staff" id="staff">
		<div class="container">
			<header class="position-heading"><h2>STAFF</h2><p>スタッフ</p></header>
			<?php if ( $staff->have_posts() ) : ?>
				<div class="player-card-grid staff-grid">
					<?php while ( $staff->have_posts() ) : $staff->the_post(); ?>
						<article class="player-profile-card">
							<div class="player-card-visual">
								<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); else : ?><div class="player-card-placeholder"><span>STAFF</span></div><?php endif; ?>
								<strong></strong>
								<p><?php echo esc_html( get_post_meta( get_the_ID(), '_fc_cravo_role', true ) ); ?></p>
							</div>
							<div class="player-card-copy"><span>STAFF</span><h3><?php the_title(); ?></h3></div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			<?php else : ?>
				<div class="player-card-grid staff-grid">
					<article class="player-profile-card">
						<div class="player-card-visual"><div class="player-card-placeholder"><span>STAFF</span></div><strong></strong><p>COACH SAMPLE</p></div>
						<div class="player-card-copy"><span>STAFF</span><h3>スタッフサンプル</h3></div>
					</article>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
