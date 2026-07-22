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

yourls_add_action( 'shareboxes_before', 'share_qr_display', 10, 4 );

/**
 * Displays the QR code in the Quick Share panel.
 *
 * @param string $longurl  Destination URL.
 * @param string $shorturl Short URL.
 * @param string $title    Link title.
 * @param string $text     Share text.
 * @return void
 */
function share_qr_display( $longurl, $shorturl, $title, $text ) {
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
	</div>

	<style>
		.share-qr {
			margin: 0 0 1.5em;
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
	</style>
	<?php
}