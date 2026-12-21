<?php
/**
 * Shared sub-page section heading.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow  = isset( $args['eyebrow'] ) ? (string) $args['eyebrow'] : '';
$title    = isset( $args['title'] ) ? (string) $args['title'] : '';
$link_url = isset( $args['link_url'] ) ? (string) $args['link_url'] : '';
$link_text = isset( $args['link_text'] ) ? (string) $args['link_text'] : '';
?>
<header class="section-heading">
	<p><?php echo esc_html( $eyebrow ); ?></p>
	<h2><?php echo esc_html( $title ); ?></h2>
	<?php if ( $link_url && $link_text ) : ?>
		<a href="<?php echo esc_url( $link_url ); ?>"><?php echo esc_html( $link_text ); ?></a>
	<?php endif; ?>
</header>
