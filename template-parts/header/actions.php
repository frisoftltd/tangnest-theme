<?php
/**
 * Header buttons: Login or My dashboard, and Enroll Now. Prints nothing when there are none.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Tangnest\Theme\Links;

if ( is_user_logged_in() ) {
	$tn_account_url   = Links::dashboard_url( get_current_user_id() );
	$tn_account_label = Links::dashboard_label( get_current_user_id() );
} else {
	$tn_account_url   = Links::login_url();
	$tn_account_label = __( 'Login', 'tangnest-theme' );
}
$tn_enroll_url = Links::enroll_url();

if ( '' === $tn_account_url && '' === $tn_enroll_url ) {
	return;
}
?>
<div class="tn-actions">
	<?php if ( '' !== $tn_account_url ) : ?>
		<a class="tn-btn tn-btn--outline" href="<?php echo esc_url( $tn_account_url ); ?>"><?php echo esc_html( $tn_account_label ); ?></a>
	<?php endif; ?>
	<?php if ( '' !== $tn_enroll_url ) : ?>
		<a class="tn-btn tn-btn--accent" href="<?php echo esc_url( $tn_enroll_url ); ?>"><?php echo esc_html( Links::enroll_label() ); ?></a>
	<?php endif; ?>
</div>
