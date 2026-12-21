<?php
/**
 * Page component: Recruitment.
 *
 * @package FC_Osaka_CRAVO
 */
?>
<?php
$sections = fc_cravo_sponsorship_sections();
$content = array();
foreach ( $sections as $key => $section ) {
	$content[ $key ] = fc_cravo_sponsorship_entries( $key, $section );
}
?>
<main id="main" class="site-main sponsorship-page" tabindex="-1">
	<section class="partner-hero recruitment-hero">
		<div class="container">
			<p>RECRUITMENT</p>
			<?php fc_cravo_page_breadcrumb( 'スポンサー募集' ); ?>
			<div class="sponsorship-hero-main">
				<div>
					<h1>スポンサー募集</h1>
					<p class="sponsorship-intro-title">地域とともに、<em>挑戦</em>をつなぐ。</p>
				</div>
				<div class="sponsorship-intro-content">
					<p>企業・団体の皆さまとともに、クラブと地域の未来を育んでいきます。</p>
					<a class="sponsorship-intro-link" href="#plan">プランを見る <span aria-hidden="true">→</span></a>
				</div>
			</div>
			<nav class="sponsorship-page-nav" aria-label="スポンサー募集ページ内のナビゲーション">
				<a href="#concept">コンセプト <span aria-hidden="true">↓</span></a>
				<a href="#benefits">パートナーシップの価値 <span aria-hidden="true">↓</span></a>
				<a href="#plan">プラン <span aria-hidden="true">↓</span></a>
				<a href="#faq">よくある質問 <span aria-hidden="true">↓</span></a>
			</nav>
		</div>
	</section>
	<section class="section sponsorship-concept" id="concept">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'CONCEPT', 'title' => 'コンセプト' ) ); ?>
			<?php if ( $content['concept']['sample'] ) : ?><p class="sponsorship-sample-notice">表示サンプル：正式な内容は準備中です。</p><?php endif; ?>
			<?php if ( empty( $content['concept']['items'] ) ) : ?><p>コンセプトを表示できません。クラブへお問い合わせください。</p><?php endif; ?>
			<?php if ( ! empty( $content['concept']['items'] ) ) : ?>
				<p class="sponsorship-concept-lead">クラブと地域の未来を、ともに。</p>
			<?php endif; ?>
			<?php foreach ( array_chunk( $content['concept']['items'], 2 ) as $pair ) : ?>
				<div class="sponsorship-concept-layout<?php echo 1 === count( $pair ) ? ' is-single' : ''; ?>">
					<article>
						<h3><?php echo esc_html( $pair[0][0] ); ?></h3>
						<p><?php echo esc_html( $pair[0][1] ); ?></p>
					</article>
					<div class="sponsorship-concept-emblem" aria-hidden="true">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cravo-emblem.png' ) ); ?>" alt="" width="90" height="110" loading="lazy">
					</div>
					<?php if ( isset( $pair[1] ) ) : ?>
						<article>
							<h3><?php echo esc_html( $pair[1][0] ); ?></h3>
							<p><?php echo esc_html( $pair[1][1] ); ?></p>
						</article>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			<?php if ( ! empty( $content['concept']['items'] ) ) : ?>
				<a class="sponsorship-text-link" href="#inquiry">パートナーシップを相談する <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>
	</section>
	<section class="section sponsorship-values">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'TEAM VALUES', 'title' => 'チームバリュー' ) ); ?>
			<?php if ( $content['values']['sample'] ) : ?><p class="sponsorship-sample-notice">表示サンプル：正式な内容は準備中です。</p><?php endif; ?>
			<?php if ( empty( $content['values']['items'] ) ) : ?><p>チームバリューを表示できません。クラブへお問い合わせください。</p><?php endif; ?>
			<div class="sponsorship-values-grid">
				<?php foreach ( $content['values']['items'] as $index => $item ) : ?><article><span><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></article><?php endforeach; ?>
			</div>
		</div>
	</section>
	<section class="section sponsorship-ideas" id="benefits">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'BENEFITS', 'title' => 'パートナーシップの価値' ) ); ?>
			<?php if ( $content['benefits']['sample'] ) : ?><p class="sponsorship-sample-notice">表示サンプル：正式な内容は準備中です。</p><?php endif; ?>
			<?php if ( empty( $content['benefits']['items'] ) ) : ?><p>パートナーシップの価値を表示できません。クラブへお問い合わせください。</p><?php endif; ?>
			<div class="sponsorship-benefits-list">
				<?php foreach ( $content['benefits']['items'] as $index => $item ) : ?>
					<article>
						<span aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
						<h3><?php echo esc_html( $item[0] ); ?></h3>
						<p><?php echo esc_html( $item[1] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<section class="section sponsorship-activation">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'ACTIVATION', 'title' => '企業課題に応じた活用' ) ); ?>
			<?php if ( $content['activation']['sample'] ) : ?><p class="sponsorship-sample-notice">表示サンプル：正式な内容は準備中です。</p><?php endif; ?>
			<?php if ( empty( $content['activation']['items'] ) ) : ?><p>活用方法を表示できません。クラブへお問い合わせください。</p><?php endif; ?>
			<div class="sponsorship-list">
				<?php foreach ( $content['activation']['items'] as $index => $item ) : ?><article><span><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><div><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></div></article><?php endforeach; ?>
			</div>
		</div>
	</section>
	<section class="section sponsorship-plan" id="plan">
		<div class="container sponsorship-plan-inner">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'PLAN', 'title' => 'パートナーシッププラン' ) ); ?>
			<?php if ( $content['plans']['sample'] ) : ?><p class="sponsorship-sample-notice">表示サンプル：プランの内容・費用は未定です。</p><?php endif; ?>
			<?php if ( empty( $content['plans']['items'] ) ) : ?><p>プランを表示できません。クラブへお問い合わせください。</p><?php endif; ?>
			<div class="sponsorship-plan-grid">
				<?php foreach ( $content['plans']['items'] as $index => $item ) : ?>
					<?php $plan_details = $item['details']; ?>
					<article>
						<span class="sponsorship-plan-number" aria-hidden="true">PLAN <?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
						<h3><?php echo esc_html( $item[0] ); ?></h3>
						<p class="sponsorship-plan-summary"><?php echo esc_html( $item[1] ); ?></p>
						<?php if ( ! empty( $plan_details ) ) : ?>
							<ul class="sponsorship-plan-highlights">
								<?php foreach ( array_slice( $plan_details, 0, 4 ) as $detail ) : ?><li><?php echo esc_html( $detail[0] ); ?></li><?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<details class="sponsorship-plan-details" data-sponsorship-plan>
							<summary>詳しく見る<span class="screen-reader-text">：<?php echo esc_html( $item[0] ); ?></span></summary>
							<div class="sponsorship-plan-detail-content">
								<header class="sponsorship-plan-detail-header"><h4 id="sponsorship-plan-title-<?php echo esc_attr( $index ); ?>"><?php echo esc_html( $item[0] ); ?>の詳細</h4></header>
								<div class="sponsorship-plan-detail-body">
									<?php if ( $content['plans']['sample'] ) : ?><p class="sponsorship-plan-detail-notice">表示サンプル：プランの内容・費用は未定です。</p><?php endif; ?>
									<p><?php echo esc_html( $item[1] ); ?></p>
									<?php if ( ! empty( $plan_details ) ) : ?>
										<dl>
											<?php foreach ( $plan_details as $detail ) : ?><div><dt><?php echo esc_html( $detail[0] ); ?></dt><dd><?php echo esc_html( $detail[1] ); ?></dd></div><?php endforeach; ?>
										</dl>
									<?php else : ?>
										<p>詳細についてはお問い合わせください。</p>
									<?php endif; ?>
								</div>
							</div>
						</details>
					</article>
				<?php endforeach; ?>
			</div>
			<a class="sponsorship-text-link" href="#inquiry">プランについて問い合わせる <span aria-hidden="true">→</span></a>
		</div>
	</section>
	<section class="section sponsorship-scenes">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'SCENE', 'title' => 'パートナー活用シーン' ) ); ?>
			<?php if ( $content['scenes']['sample'] ) : ?><p class="sponsorship-sample-notice">表示サンプル：正式な内容は準備中です。</p><?php endif; ?>
			<?php if ( empty( $content['scenes']['items'] ) ) : ?><p>活用シーンを表示できません。クラブへお問い合わせください。</p><?php endif; ?>
			<div class="sponsorship-scenes-grid">
				<?php foreach ( $content['scenes']['items'] as $index => $item ) : ?>
					<?php
					$image_url = isset( $item['image_url'] ) ? $item['image_url'] : '';
					$image_id = $image_url ? attachment_url_to_postid( $image_url ) : 0;
					$image = $image_id && wp_attachment_is_image( $image_id ) ? wp_get_attachment_image( $image_id, 'medium_large', false, array( 'loading' => 'lazy' ) ) : '';
					?>
					<article>
						<div class="sponsorship-scene-image">
							<?php if ( $image ) : ?>
								<?php echo $image; ?>
							<?php else : ?>
								<span><?php echo $image_url ? '画像を表示できません' : '画像準備中'; ?></span>
							<?php endif; ?>
						</div>
						<div class="sponsorship-scene-copy"><span aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><h3><?php echo esc_html( $item[0] ); ?></h3><p><?php echo esc_html( $item[1] ); ?></p></div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<section class="section recruitment-flow-section">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'FLOW', 'title' => 'お問い合わせ後の流れ' ) ); ?>
			<?php if ( $content['flow']['sample'] ) : ?><p class="sponsorship-sample-notice">表示サンプル：正式な内容は準備中です。</p><?php endif; ?>
			<?php if ( empty( $content['flow']['items'] ) ) : ?><p>お問い合わせの流れを表示できません。クラブへお問い合わせください。</p><?php endif; ?>
			<div class="recruitment-flow"><?php foreach ( $content['flow']['items'] as $index => $item ) : ?><article><span><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span><strong><?php echo esc_html( $item[0] ); ?></strong><p><?php echo esc_html( $item[1] ); ?></p></article><?php endforeach; ?></div>
		</div>
	</section>
	<section class="section sponsorship-faq" id="faq">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'FAQ', 'title' => 'よくある質問' ) ); ?>
			<?php if ( $content['faq']['sample'] ) : ?><p class="sponsorship-sample-notice">表示サンプル：正式な内容は準備中です。</p><?php endif; ?>
			<?php if ( empty( $content['faq']['items'] ) ) : ?><p>よくある質問を表示できません。クラブへお問い合わせください。</p><?php endif; ?>
			<div class="player-faq-list"><?php foreach ( $content['faq']['items'] as $item ) : ?><details><summary><?php echo esc_html( $item[0] ); ?></summary><p><?php echo esc_html( $item[1] ); ?></p></details><?php endforeach; ?></div>
		</div>
	</section>
	<section class="partner-contact section" id="inquiry">
		<div class="container">
			<?php get_template_part( 'template-parts/components/section-heading', null, array( 'eyebrow' => 'INQUIRY', 'title' => 'スポンサーお問い合わせ' ) ); ?>
			<p class="recruitment-contact-lead">協賛プラン、費用、掲載場所、地域活動との連携など、お気軽にご相談ください。</p>
			<?php echo do_shortcode( '[fc_cravo_partner_form]' ); ?>
		</div>
	</section>
</main>