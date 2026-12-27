<?php
/**
 * Site footer: logo, short text, contact, footer menu, social pages, copyright.
 *
 * @package Tangnest\Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Tangnest\Theme\Contact;

$tn_menu     = \Tangnest\Theme\Setup::menu( \Tangnest\Theme\Setup::MENU_FOOTER, 1 );
$tn_place    = Contact::get( 'place' );
$tn_email    = Contact::get( 'email' );
$tn_phone    = Contact::phone_url();
$tn_whatsapp = Contact::whatsapp_url();
?>
<footer class="site-footer">
	<div class="tn-footer">
		<div class="tn-footer__about">
			<?php get_template_part( 'template-parts/header/branding' ); ?>
			<p><?php esc_html_e( 'Robotics, coding and computer science are our tools. Thinking is our goal.', 'tangnest-theme' ); ?></p>
		</div>
		<?php if ( '' !== $tn_place . $tn_email . $tn_phone . $tn_whatsapp ) : ?>
			<div class="tn-footer__contact">
				<p class="tn-footer__title"><?php esc_html_e( 'Contact', 'tangnest-theme' ); ?></p>
				<ul class="tn-footer__list">
					<?php if ( '' !== $tn_place ) : ?>
						<li><?php echo esc_html( $tn_place ); ?></li>
					<?php endif; ?>
					<?php if ( '' !== $tn_phone ) : ?>
						<li><a href="<?php echo esc_url( $tn_phone ); ?>"><?php echo esc_html( Contact::get( 'phone' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== $tn_whatsapp ) : ?>
						<li><a href="<?php echo esc_url( $tn_whatsapp ); ?>"><?php echo esc_html( 'WhatsApp ' . Contact::get( 'whatsapp' ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== $tn_email ) : ?>
						<li><a href="<?php echo esc_url( 'mailto:' . $tn_email ); ?>"><?php echo esc_html( $tn_email ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
		<?php endif; ?>
		<?php if ( '' !== $tn_menu ) : ?>
			<nav class="tn-footer__nav" aria-label="<?php esc_attr_e( 'Footer menu', 'tangnest-theme' ); ?>">
				<p class="tn-footer__title"><?php esc_html_e( 'Links', 'tangnest-theme' ); ?></p>
				<?php echo $tn_menu; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- from wp_nav_menu(). ?>
			</nav>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/footer/social' ); ?>
		<p class="tn-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
	</div>
</footer>
