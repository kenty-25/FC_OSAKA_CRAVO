<?php
/**
 * School and personal lesson page template.
 *
 * @package FC_Osaka_CRAVO
 */
get_header();
$queried_object = get_queried_object();
$post_type = ( $queried_object instanceof WP_Post && 'personal' === $queried_object->post_name ) ? 'lesson' : 'school';
$items = new WP_Query( array(
	'post_type'      => $post_type,
	'posts_per_page' => 20,
	'post_status'    => 'publish',
) );
$request_path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH ), '/' );
$is_personal  = 'lesson' === $post_type || 'personal' === $request_path;
?>
<main id="main" class="site-main" tabindex="-1">
	<section class="dedicated-hero">
		<div class="container"><p><?php echo $is_personal ? 'PERSONAL LESSON' : 'ACADEMY'; ?></p><?php fc_cravo_page_breadcrumb( $is_personal ? 'パーソナルレッスン' : 'アカデミー' ); ?><h1><?php echo $is_personal ? 'パーソナルレッスン' : 'アカデミー'; ?></h1><span><?php echo $is_personal ? '一人ひとりの課題に合わせた個別指導' : 'スクールとパーソナルレッスン'; ?></span></div>
	</section>
	<?php if ( ! $is_personal ) : ?>
		<nav class="academy-jump-nav" aria-label="アカデミーメニュー">
			<div class="container"><a href="#school-program"><span>01</span><strong>スクール</strong><small>女子小学生対象</small><b>→</b></a><a href="#personal-program"><span>02</span><strong>パーソナルレッスン</strong><small>個人・ペア指導</small><b>→</b></a></div>
		</nav>
	<?php endif; ?>
	<section class="section">
		<div class="container">
			<div class="dedicated-intro">
				<h2><?php echo $is_personal ? '一人ひとりの課題に向き合う' : '女の子が安心してサッカーを楽しめる場所'; ?></h2>
				<p><?php echo $is_personal ? '小学生から社会人まで、年代・レベル・ポジションに合わせて、個人またはペアで指導します。' : '初めてボールを蹴る子から、チームで活躍したい選手まで。楽しみながら確かな技術と自信を育てます。'; ?></p>
				<div class="academy-intro-actions">
					<a class="button button-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo $is_personal ? 'レッスンを相談する' : '無料体験を申し込む'; ?></a>
					<?php if ( $is_personal ) : ?><a class="academy-text-link" href="<?php echo esc_url( home_url( '/academy/' ) ); ?>">スクール・アカデミーを見る <span aria-hidden="true">→</span></a><?php endif; ?>
					<?php if ( ! $is_personal ) : ?><a class="academy-text-link" href="<?php echo esc_url( home_url( '/personal/' ) ); ?>">パーソナルレッスンを見る <span aria-hidden="true">→</span></a><?php endif; ?>
				</div>
			</div>
			<?php if ( ! $is_personal ) : ?>
				<div class="academy-photo-block">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/school.jpg' ) ); ?>" alt="CRAVOサッカースクールの練習風景" loading="lazy">
					<div><span>CRAVO SOCCER SCHOOL</span><strong>サッカーを好きになりながら、<br>確かな技術を身につける。</strong></div>
				</div>
			<?php else : ?>
				<div class="academy-photo-block">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/personal.jpg' ) ); ?>" alt="パーソナルレッスンの練習風景" loading="lazy">
					<div><span>ONE TO ONE COACHING</span><strong>課題に合わせて、<br>プレーを変えていく。</strong></div>
				</div>
			<?php endif; ?>
			<?php if ( ! $is_personal ) : ?>
				<section id="school-program" class="academy-programs">
					<header class="academy-section-heading"><p>ACADEMY PROGRAMS</p><h2>目的に合わせて選べる2つのプログラム</h2></header>
					<div class="academy-program-grid">
						<a class="academy-program-card academy-program-school" href="<?php echo esc_url( home_url( '/academy/' ) ); ?>"><span>01 / SCHOOL</span><strong>スクール</strong><p>女子小学生対象。仲間と楽しみながら、基礎技術と自分で考える力を育てます。</p><b>無料体験を見る →</b></a>
						<a id="personal-program" class="academy-program-card academy-program-personal" href="<?php echo esc_url( home_url( '/personal/' ) ); ?>"><span>02 / PERSONAL</span><strong>パーソナルレッスン</strong><p>小学生から社会人まで。個人・ペアで、目標や課題に合わせて指導します。</p><b>詳しい内容を見る →</b></a>
					</div>
				</section>
				<?php
				$academy_news = new WP_Query( array(
					'post_type'      => 'news',
					'posts_per_page' => 3,
					'post_status'    => 'publish',
					'tax_query'      => array(
						array(
							'taxonomy' => 'news_category',
							'field'    => 'slug',
							'terms'    => array( 'academy', 'school' ),
						),
					),
				) );
				?>
				<section class="academy-news">
					<header class="academy-section-heading"><p>NEWS</p><h2>スクール・アカデミーからのお知らせ</h2><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">ニュース一覧 →</a></header>
					<div class="academy-news-grid">
						<?php if ( $academy_news->have_posts() ) : ?>
							<?php while ( $academy_news->have_posts() ) : $academy_news->the_post(); ?>
								<article class="academy-news-card"><a href="<?php the_permalink(); ?>"><div class="academy-news-media"><?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); else : ?><span>CRAVO NEWS</span><?php endif; ?></div><div class="academy-news-copy"><div><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time><b>アカデミー</b></div><h3><?php the_title(); ?></h3><span>記事を読む →</span></div></a></article>
							<?php endwhile; wp_reset_postdata(); ?>
						<?php else : ?>
							<?php foreach ( array( 'スクール体験会のお知らせ', 'アカデミー活動レポート', 'パーソナルレッスン受付中' ) as $index => $dummy_news ) : ?>
								<article class="academy-news-card"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>"><div class="academy-news-media"><span>CRAVO NEWS</span></div><div class="academy-news-copy"><div><time>2026.0<?php echo esc_html( $index + 3 ); ?>.15</time><b>アカデミー</b></div><h3><?php echo esc_html( $dummy_news ); ?></h3><span>記事を読む →</span></div></a></article>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
				</section>
			<?php endif; ?>
			<?php if ( $is_personal ) : ?>
				<section class="academy-content-block">
					<header class="academy-section-heading"><p>MENU</p><h2>レッスン内容</h2></header>
					<div class="academy-feature-grid">
						<?php foreach ( array( 'ドリブル' => '運ぶ・仕掛けるドリブルを分解し、実戦で使える技術へ。', 'キック' => '基礎からロングフィード、シュート精度まで丁寧に指導。', '試合分析' => 'プレーを振り返り、次の試合で修正するポイントを明確に。', 'ポジション別指導' => 'GK・DF・MF・FWそれぞれの役割と判断を個別に指導。' ) as $index => $content ) : ?>
							<?php $lesson_title = $index; ?>
							<article class="academy-feature-card"><span><?php echo esc_html( str_pad( (string) ( array_search( $lesson_title, array_keys( array( 'ドリブル' => 1, 'キック' => 2, '試合分析' => 3, 'ポジション別指導' => 4 ) ), true ) + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><h3><?php echo esc_html( $lesson_title ); ?></h3><p><?php echo esc_html( $content ); ?></p></article>
						<?php endforeach; ?>
					</div>
				</section>
				<section class="academy-content-block academy-dark-block">
					<header class="academy-section-heading"><p>PRICE</p><h2>料金の目安</h2></header>
					<div class="academy-price-grid"><div><strong>60分</strong><span>1回 7,000円</span><small>ペア：1人 5,000円</small></div><div><strong>90分</strong><span>1回 10,000円</span><small>ペア：1人 7,000円</small></div><div><strong>初回体験</strong><span>60分 4,000円</span><small>交通費は別途となります</small></div></div>
				</section>
				<section class="academy-content-block">
					<header class="academy-section-heading"><p>FLOW</p><h2>レッスンの流れ</h2></header>
					<div class="academy-flow-grid"><?php foreach ( array( 'お申し込み・ご相談', '内容と日程のご提案', '体験レッスン', '継続レッスン' ) as $index => $flow ) : ?><div><strong>0<?php echo esc_html( $index + 1 ); ?></strong><h3><?php echo esc_html( $flow ); ?></h3><p>年代や課題を伺い、目標に合わせた内容をご提案します。</p></div><?php endforeach; ?></div>
				</section>
				<section class="academy-content-block">
					<header class="academy-section-heading"><p>FAQ</p><h2>よくあるご質問</h2></header>
					<div class="academy-faq"><?php foreach ( array( 'どの年代が対象ですか？' => '小学生から社会人まで対応しています。女子選手はもちろん、男子の小・中学生もご相談いただけます。', 'どこでレッスンをしますか？' => '大阪府内を中心に、ご希望のエリアを伺いながら実施場所を相談します。', '保護者は見学できますか？' => '見学は自由です。レッスン後に、その日の内容と自主練習のポイントをお伝えします。' ) as $question => $answer ) : ?><details><summary><?php echo esc_html( $question ); ?></summary><p><?php echo esc_html( $answer ); ?></p></details><?php endforeach; ?></div>
				</section>
			<?php else : ?>
				<section class="academy-content-block">
					<header class="academy-section-heading"><p>TARGET</p><h2>女子小学生対象</h2></header>
					<div class="academy-target"><strong>初心者歓迎</strong><p>女の子だけの環境でサッカーをしたいという声から生まれたスクールです。レベルに合わせて、一人ひとりを丁寧に指導します。</p></div>
				</section>
				<section class="academy-content-block">
					<header class="academy-section-heading"><p>CURRICULUM</p><h2>指導内容</h2></header>
					<div class="academy-feature-grid">
						<?php foreach ( array( '基礎技術' => '止める・蹴る・運ぶ。すべてのプレーの土台を丁寧に反復します。', '個人技術' => '1対1で仕掛ける力や、ボールを守る体の使い方を育てます。', '判断力向上' => 'ゲーム形式で、状況を見て考え、選ぶ力を伸ばします。' ) as $index => $content ) : ?>
							<?php $lesson_title = $index; ?>
							<article class="academy-feature-card"><span><?php echo esc_html( str_pad( (string) ( array_search( $lesson_title, array_keys( array( '基礎技術' => 1, '個人技術' => 2, '判断力向上' => 3 ) ), true ) + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><h3><?php echo esc_html( $lesson_title ); ?></h3><p><?php echo esc_html( $content ); ?></p></article>
						<?php endforeach; ?>
					</div>
				</section>
				<section class="academy-content-block academy-dark-block">
					<header class="academy-section-heading"><p>OVERVIEW</p><h2>スクール概要</h2></header>
					<div class="academy-overview"><div><span>開催日</span><strong>毎週金曜日</strong></div><div><span>対象</span><strong>小学生の女子<br>初心者歓迎</strong></div><div><span>時間</span><strong>低学年 16:00〜17:15<br>高学年 17:15〜18:30</strong></div><div><span>場所</span><strong>リノアス八尾屋上<br>フットサルガーデン</strong></div><div><span>月謝</span><strong>6,400円（税込）</strong></div><div><span>体験</span><strong>無料体験受付中</strong></div></div>
					<p class="academy-overview-note">開催場所・時間は変更になる場合があります。体験参加や最新の開催情報はお問い合わせください。</p>
				</section>
				<section class="academy-content-block">
					<header class="academy-section-heading"><p>WHY CRAVO</p><h2>スクールで大切にすること</h2></header>
					<div class="academy-note-grid"><div><strong>01</strong><h3>好きになる</h3><p>できた喜びを積み重ね、サッカーを続けるきっかけをつくります。</p></div><div><strong>02</strong><h3>自分で考える</h3><p>答えを一方的に教えず、プレーを選ぶ力を育てます。</p></div><div><strong>03</strong><h3>仲間と成長する</h3><p>女の子同士で安心して挑戦できる環境を大切にします。</p></div></div>
				</section>
				<section class="academy-content-block">
					<header class="academy-section-heading"><p>FAQ</p><h2>よくあるご質問</h2></header>
					<div class="academy-faq"><details open><summary>サッカー未経験でも参加できますか？</summary><p>もちろん参加できます。ボールの扱い方から、一人ひとりのペースに合わせて丁寧に指導します。</p></details><details><summary>無料体験では何を持っていけばよいですか？</summary><p>動きやすい服装、飲み物、タオルをご用意ください。詳細はお申し込み時にご案内します。</p></details></div>
				</section>
			<?php endif; ?>
			<section class="academy-contact-cta"><p><?php echo $is_personal ? 'BOOKING' : 'FREE TRIAL'; ?></p><h2><?php echo $is_personal ? 'まずはお気軽にご相談ください' : '無料体験受付中'; ?></h2><a class="button button-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせ・お申し込み <span aria-hidden="true">→</span></a></section>
			<section class="academy-form-block" id="trial-form">
				<header class="academy-section-heading"><p><?php echo $is_personal ? 'BOOKING' : 'FREE TRIAL'; ?></p><h2><?php echo $is_personal ? 'レッスンのお申し込み・ご相談' : '無料体験のお申し込み'; ?></h2></header>
				<p><?php echo $is_personal ? '年代・カテゴリー・お困りのプレーをお知らせください。内容と日程をご提案します。' : 'ご希望の曜日・学年をご記入のうえ、お気軽にお問い合わせください。'; ?></p>
				<?php echo do_shortcode( '[fc_cravo_contact_form]' ); ?>
			</section>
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
