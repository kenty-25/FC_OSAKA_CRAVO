<?php
/**
 * Baseline security and access hardening.
 *
 * @package FC_Osaka_CRAVO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_cravo_remove_xmlrpc_methods( $methods ) {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
	return $methods;
}
add_filter( 'xmlrpc_methods', 'fc_cravo_remove_xmlrpc_methods' );

function fc_cravo_ga4() {
	$ga4_id = trim( (string) get_option( 'fc_cravo_ga4_id' ) );
	if ( ! preg_match( '/^G-[A-Z0-9]+$/', $ga4_id ) ) {
		return;
	}
	?>
	<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga4_id ); ?>"></script>
	<script>
	window.dataLayer = window.dataLayer || [];
	function gtag(){dataLayer.push(arguments);}
	gtag('js', new Date());
	gtag('config', '<?php echo esc_js( $ga4_id ); ?>');
	</script>
	<?php
}
add_action( 'wp_head', 'fc_cravo_ga4', 1 );
