<?php
/**
 * Brochure buttons shown under the video in the "Come Funziona" section of the product pages.
 *
 * Args: 'download' (PDF url), 'browse' (online flipbook url, optional).
 * Missing URLs fall back to '#' (placeholder until the real links are known).
 *
 * @package Immensive
 */

$immensive_bro_download = ! empty( $args['download'] ) ? (string) $args['download'] : '#';
$immensive_bro_browse   = ! empty( $args['browse'] ) ? (string) $args['browse'] : '#';
$immensive_bro_extra    = static function ( $url ) {
	return '#' === $url ? '' : ' target="_blank" rel="noopener"';
};
?>
<div class="ih-pfunziona__brochure ih-pbenefici__actions">
	<a class="ih-btn ih-btn--cyan ih-pbenefici__btn" href="<?php echo esc_url( $immensive_bro_download ); ?>"<?php echo $immensive_bro_extra( $immensive_bro_download ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Scarica la Brochure', 'immensive' ); ?></a>
	<a class="ih-btn ih-btn--ghost-dark ih-pbenefici__btn" href="<?php echo esc_url( $immensive_bro_browse ); ?>"<?php echo $immensive_bro_extra( $immensive_bro_browse ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'Sfoglia la Brochure', 'immensive' ); ?></a>
</div>
