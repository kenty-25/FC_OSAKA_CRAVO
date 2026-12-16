<?php
/**
 * Official partner logo strip, shared by the home page and the footer.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$partners = new WP_Query( array(
	'post_type'      => 'sponsor',
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'meta_key'       => '_fc_cravo_order',
	'orderby'        => array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ),
	'no_found_rows'  => true,
) );
?>
<section class="fc-partners" aria-labelledby="fc-partners-title">
	<div class="fc-container">
		<header class="fc-partners__head">
			<p class="fc-eyebrow">SUPPORTING OUR CHALLENGE</p>
			<h2 id="fc-partners-title" class="fc-partners__title">OFFICIAL <em>PARTNER</em></h2>
		</header>
		<ul class="fc-partners__grid">
			<?php if ( $partners->have_posts() ) : ?>
				<?php while ( $partners->have_posts() ) : $partners->the_post(); ?>
					<?php
					$partner_url  = get_post_meta( get_the_ID(), '_fc_cravo_url', true );
					$partner_logo = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
					?>
					<li class="fc-partners__item">
						<?php if ( $partner_url ) : ?><a href="<?php echo esc_url( $partner_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( get_the_title() . '（新しいタブで開きます）' ); ?>"><?php endif; ?>
						<?php if ( $partner_logo ) : ?><img src="<?php echo esc_url( $partner_logo ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" decoding="async"><?php else : ?><span><?php echo esc_html( get_the_title() ); ?></span><?php endif; ?>
						<?php if ( $partner_url ) : ?></a><?php endif; ?>
					</li>
				<?php endwhile; wp_reset_postdata(); ?>
			<?php else : ?>
				<?php for ( $i = 0; $i < 6; $i++ ) : ?>
					<li class="fc-partners__item is-placeholder"><span>PARTNER<br>募集中</span></li>
				<?php endfor; ?>
			<?php endif; ?>
		</ul>
		<a class="fc-link-arrow" href="<?php echo esc_url( home_url( '/partner/' ) ); ?>"><span>パートナー企業を見る</span><svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20"><path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
	</div>
</section>
