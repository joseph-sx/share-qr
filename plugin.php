<?php
/*
Plugin Name: External QR Code for Share
Plugin URI: https://github.com/joseph-sx/share-qr
Description: Displays an externally generated QR code in the Quick Share panel of URL statistics.
Version: 1.0.0
Author: Joseph García
License: MIT
*/

if ( ! defined( 'YOURLS_ABSPATH' ) ) {
	return;
}

if ( ! defined( 'SHARE_QR_API_URL' ) ) {
	define( 'SHARE_QR_API_URL', 'https://wp-barcode.tkh.re/api/qr?v=' );
}

yourls_add_action( 'shareboxes_after', 'share_qr_display', 10, 1 );

/**
 * Displays the QR code in the Quick Share panel.
 *
 * @param array $args Hook arguments.
 * @return void
 */
function share_qr_display( $args ) {

	$longurl  = $args[0] ?? '';
	$shorturl = $args[1] ?? '';
	$title    = $args[2] ?? '';
	$text     = $args[3] ?? '';

	if ( empty( $shorturl ) ) {
		return;
	}

	$qr_url = SHARE_QR_API_URL . rawurlencode( $shorturl );

	?>
	<div class="share-qr">
		<h3><?php yourls_e( 'QR code' ); ?></h3>

		<img
			src="<?php echo htmlspecialchars( $qr_url, ENT_QUOTES, 'UTF-8' ); ?>"
			alt="<?php echo htmlspecialchars( yourls__( 'QR code for the short link' ), ENT_QUOTES, 'UTF-8' ); ?>"
			width="200"
			height="200"
			loading="lazy"
		/>

		<p class="share-qr-note">
			<?php yourls_e( 'Haz click derecho sobre el QR para guardarlo o descargarlo.' ); ?>
		</p>
	</div>

	<style>
		.share-qr {
			margin: 1.5em 0 1.5em;
			min-width: 100%;
			display: inline-block;
			text-align: center;
		}
		.share-qr h3 {
			margin-bottom: .5em;
		}
		.share-qr img {
			display: inline-block;
			max-width: 100%;
			height: auto;
		}
		.share-qr-note {
			margin: .5em 0 0;
			color: #666;
			font-size: .9em;
		}
	</style>
	<?php
}
