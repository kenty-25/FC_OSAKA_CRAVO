<?php
/**
 * Shared sub-page hero.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow   = isset( $args['eyebrow'] ) ? (string) $args['eyebrow'] : '';
$title     = isset( $args['title'] ) ? (string) $args['title'] : '';
$breadcrumb = isset( $args['breadcrumb'] ) ? (string) $args['breadcrumb'] : $title;
$class     = isset( $args['class'] ) ? (string) $args['class'] : 'dedicated-hero';
?>
<section class="<?php echo esc_attr( $class ); ?>">
	<div class="container">
		<p><?php echo esc_html( $eyebrow ); ?></p>
		<?php fc_cravo_page_breadcrumb( $breadcrumb ); ?>
		<h1><?php echo esc_html( $title ); ?></h1>
	</div>
</section>
