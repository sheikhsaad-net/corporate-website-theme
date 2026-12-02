<?php
/**
 * Brochure buttons shown under the video in the "Come Funziona" section of the product pages.
 *
 * Args: 'product' (weld|electro|firefighter|forklift|crane), or explicit 'download' / 'browse' URLs.
 * Missing URLs fall back to '#' (placeholder until the real links are known).
 *
 * @package Immensive
 */

/*
 * 'product' => key of the brochure viewer in wp-content/uploads/brochure/
 * (flipbook: index.html?product=<key>, list in assets/js/products.js there).
 * Explicit 'download' / 'browse' URLs still win when passed.
 */
$immensive_bro_pdfs = array(
	'weld'        => 'weld/brochure_weld.pdf',
	'electro'     => 'electro/electro_profile.pdf',
	'firefighter' => 'firefighter/firefighter-profile.pdf',
	'forklift'    => 'forklift/brochure_forklift.pdf',
	'crane'       => 'crane/brochure_Crane_A4_Digitale.pdf',
);
$immensive_bro_key  = isset( $args['product'] ) ? (string) $args['product'] : '';
$immensive_bro_base = content_url( '/uploads/brochure/' );

$immensive_bro_download = ! empty( $args['download'] ) ? (string) $args['download'] : ( isset( $immensive_bro_pdfs[ $immensive_bro_key ] ) ? $immensive_bro_base . $immensive_bro_pdfs[ $immensive_bro_key ] : '#' );
$immensive_bro_browse   = ! empty( $args['browse'] ) ? (string) $args['browse'] : ( isset( $immensive_bro_pdfs[ $immensive_bro_key ] ) ? $immensive_bro_base . 'index.html?product=' . rawurlencode( $immensive_bro_key ) : '#' );
$immensive_bro_extra    = static function ( $url ) {
	return '#' === $url ? '' : ' target="_blank" rel="noopener"';
};
?>
<div class="ih-pfunziona__brochure ih-pbenefici__actions">
	<a class="ih-btn ih-btn--cyan ih-pbenefici__btn" href="<?php echo esc_url( $immensive_bro_download ); ?>"<?php echo $immensive_bro_extra( $immensive_bro_download ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Scarica la Brochure', 'immensive' ); ?></a>
	<a class="ih-btn ih-btn--ghost-dark ih-pbenefici__btn" href="<?php echo esc_url( $immensive_bro_browse ); ?>"<?php echo $immensive_bro_extra( $immensive_bro_browse ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Sfoglia la Brochure', 'immensive' ); ?></a>
</div>
