<?php
/**
 * Links to our social pages. Prints nothing when every field is empty.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Tangnest\Theme\Contact;

$tn_icons = array(
	'facebook'  => '<path fill="currentColor" stroke="none" d="M13.6 21v-7.6h2.7l.5-3.2h-3.2V8.3c0-1 .4-1.7 1.8-1.7H17V3.8c-.4-.1-1.3-.2-2.2-.2-2.6 0-4.4 1.5-4.4 4.3v2.3H7.6v3.2h2.8V21z"/>',
	'instagram' => '<rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.7"/><path d="M16.6 7.4v.01"/>',
	'x'         => '<path d="M5 5l14 14M19 5L5 19"/>',
	'linkedin'  => '<path d="M6 10v8M11 18v-8M11 13.5c0-2 1.3-3.3 3.2-3.3S17.5 11.5 17.5 13.5V18M6 6.5v.01"/>',
	'youtube'   => '<rect x="3" y="6" width="18" height="12" rx="3.5"/><path fill="currentColor" stroke="none" d="M10.5 9.3v5.4l4.5-2.7z"/>',
);

$tn_items = '';
foreach ( Contact::SOCIAL as $tn_key => $tn_name ) {
	$tn_url = Contact::get( $tn_key );
	if ( '' !== $tn_url ) {
		$tn_items .= '<li><a href="' . esc_url( $tn_url ) . '"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $tn_icons[ $tn_key ] . '</svg><span class="tn-hidden-text">' . esc_html( $tn_name ) . '</span></a></li>';
	}
}
if ( '' === $tn_items ) {
	return;
}
?>
<div class="tn-footer__social">
	<p class="tn-footer__title"><?php esc_html_e( 'Follow Tangnest', 'tangnest-theme' ); ?></p>
	<ul class="tn-social"><?php echo $tn_items; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></ul>
</div>
