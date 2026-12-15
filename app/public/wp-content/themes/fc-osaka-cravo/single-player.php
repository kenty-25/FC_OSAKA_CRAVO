<?php
/**
 * Single player profile.
 *
 * @package FC_Osaka_CRAVO
 */
get_header();

$player_id = get_the_ID();
$meta_keys = array( 'player_name', 'english_name', 'kana_name', 'number', 'position', 'birth_date', 'birthplace', 'height', 'weight', 'dominant_foot', 'career', 'profile', 'history', 'honors', 'personality' );
$player_meta = array();
foreach ( $meta_keys as $meta_key ) {
	$player_meta[ $meta_key ] = get_post_meta( $player_id, '_fc_cravo_' . $meta_key, true );
}
$profile_photo_id = absint( get_post_meta( $player_id, '_fc_cravo_profile_photo', true ) );
$profile_photo_id = $profile_photo_id ?: get_post_thumbnail_id( $player_id );
$age = '';
if ( $player_meta['birth_date'] ) {
	$birth_date = new DateTime( $player_meta['birth_date'] );
	$today      = new DateTime( 'today' );
	$age        = (string) $birth_date->diff( $today )->y;
}
$personality = array();
if ( $player_meta['personality'] ) {
	foreach ( preg_split( '/\r\n|\r|\n/', $player_meta['personality'] ) as $line ) {
		$parts = array_map( 'trim', explode( '｜', $line, 2 ) );
		if ( 2 === count( $parts ) && $parts[0] && $parts[1] ) {
			$personality[] = $parts;
		}
	}
}
?>
<main id="main" class="site-main player-single" tabindex="-1">
	<section class="player-single-hero">
		<div class="container player-single-hero-inner">
			<div class="player-single-photo">
				<?php if ( $profile_photo_id ) : echo wp_get_attachment_image( $profile_photo_id, 'large', false, array( 'loading' => 'eager' ) ); else : ?><div class="player-single-placeholder"><?php echo esc_html( $player_meta['position'] ?: 'PLAYER' ); ?></div><?php endif; ?>
			</div>
			<div class="player-single-heading">
				<p><?php echo esc_html( $player_meta['position'] ?: 'PLAYER' ); ?></p>
				<strong><?php echo esc_html( $player_meta['number'] ?: '--' ); ?></strong>
				<span><?php echo esc_html( $player_meta['english_name'] ?: 'FC OSAKA CRAVO PLAYER' ); ?></span>
				<h1><?php echo esc_html( $player_meta['player_name'] ?: get_the_title() ); ?></h1>
				<?php if ( $player_meta['kana_name'] ) : ?><small><?php echo esc_html( $player_meta['kana_name'] ); ?></small><?php endif; ?>
			</div>
		</div>
	</section>
	<section class="player-single-body section">
		<div class="container">
			<nav class="player-breadcrumb" aria-label="パンくず"><a href="<?php echo esc_url( home_url( '/players/' ) ); ?>">選手一覧</a><span> / </span><span><?php echo esc_html( $player_meta['player_name'] ?: get_the_title() ); ?></span></nav>
			<div class="player-profile-layout">
				<div>
					<header class="player-single-section-heading"><p>PROFILE</p><h2>プロフィール</h2></header>
					<dl class="player-facts">
						<?php foreach ( array( 'kana_name' => '名前', 'birth_date' => '生年月日', 'birthplace' => '出身地', 'height' => '身長', 'weight' => '体重', 'position' => 'ポジション', 'dominant_foot' => '利き足' ) as $key => $label ) : ?>
							<?php if ( $player_meta[ $key ] ) : ?><div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $player_meta[ $key ] . ( 'height' === $key ? ' cm' : ( 'weight' === $key ? ' kg' : '' ) ) ); ?></dd></div><?php endif; ?>
						<?php endforeach; ?>
					</dl>
					<?php if ( $player_meta['profile'] ) : ?><div class="player-copy"><h3>PLAYER NOTE</h3><p><?php echo nl2br( esc_html( $player_meta['profile'] ) ); ?></p></div><?php endif; ?>
				</div>
				<aside class="player-single-number"><span>PLAYER</span><strong><?php echo esc_html( $player_meta['number'] ?: '--' ); ?></strong><small><?php echo esc_html( $player_meta['position'] ?: 'FC OSAKA CRAVO' ); ?></small></aside>
			</div>
			<?php if ( $player_meta['history'] ) : ?><section class="player-story"><header class="player-single-section-heading"><p>PLAYER STORY</p><h2>選手の歩み</h2></header><div class="player-story-copy"><?php echo nl2br( esc_html( $player_meta['history'] ) ); ?></div></section><?php endif; ?>
			<?php if ( $player_meta['career'] || $player_meta['honors'] ) : ?><section class="player-career"><header class="player-single-section-heading"><p>CAREER</p><h2>経歴・実績</h2></header><?php if ( $player_meta['career'] ) : ?><div><h3>CAREER</h3><p><?php echo nl2br( esc_html( $player_meta['career'] ) ); ?></p></div><?php endif; ?><?php if ( $player_meta['honors'] ) : ?><div><h3>HONORS</h3><p><?php echo nl2br( esc_html( $player_meta['honors'] ) ); ?></p></div><?php endif; ?></section><?php endif; ?>
			<?php if ( $personality ) : ?><section class="player-personality"><header class="player-single-section-heading"><p>PERSONALITY</p><h2>パーソナリティー</h2></header><div class="player-personality-grid"><?php foreach ( $personality as $item ) : ?><div><span><?php echo esc_html( $item[0] ); ?></span><strong><?php echo esc_html( $item[1] ); ?></strong></div><?php endforeach; ?></div></section><?php endif; ?>
			<div class="player-single-back"><a class="button button-primary" href="<?php echo esc_url( home_url( '/players/' ) ); ?>">選手一覧へ戻る</a></div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
