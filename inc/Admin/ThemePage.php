<?php
/**
 * Appearance > Tangnest Theme: versions, release notes and "Check for Updates".
 *
 * @package Tangnest\Theme
 */

namespace Tangnest\Theme\Admin;

use Tangnest\Theme\Update\GitHubUpdater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class ThemePage {

	const CHECK_ACTION = 'tnt_check_updates';
	const NOTICE_ARG   = 'tnt_checked';

	/** @var GitHubUpdater */
	private $updater;

	public function __construct( GitHubUpdater $updater ) {
		$this->updater = $updater;
	}

	public function register() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_post_' . self::CHECK_ACTION, array( $this, 'handle_check' ) );
		add_action( 'admin_notices', array( $this, 'themes_screen_line' ) );
	}

	public function menu() {
		$title = __( 'Tangnest Theme', 'tangnest-theme' );
		$hook  = add_theme_page( $title, $title, 'edit_theme_options', GitHubUpdater::PAGE_SLUG, array( $this, 'render' ) );
		if ( $hook ) {
			add_action( 'load-' . $hook, array( $this, 'maybe_details' ) );
		}
	}

	/**
	 * One line on Appearance > Themes, so that the update page is easy to find.
	 */
	public function themes_screen_line() {
		$screen = get_current_screen();
		if ( ! $screen || 'themes' !== $screen->id || ! current_user_can( 'update_themes' ) || ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		/* translators: %s: version. */
		echo '<div class="notice notice-info"><p>' . esc_html( sprintf( __( 'Tangnest theme %s.', 'tangnest-theme' ), $this->updater->installed_version() ) )
			. ' <a href="' . esc_url( admin_url( 'themes.php?page=' . GitHubUpdater::PAGE_SLUG ) ) . '">' . esc_html__( 'Check for Updates', 'tangnest-theme' ) . '</a></p></div>';
	}

	public function handle_check() {
		if ( ! current_user_can( 'update_themes' ) ) {
			wp_die( esc_html__( 'You are not allowed to update themes.', 'tangnest-theme' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( self::CHECK_ACTION );

		$status = $this->updater->check_now();

		wp_safe_redirect( add_query_arg( self::NOTICE_ARG, $status, admin_url( 'themes.php?page=' . GitHubUpdater::PAGE_SLUG ) ) );
		exit;
	}

	/**
	 * The small "View version details" window of WordPress: release notes only, no admin menu.
	 */
	public function maybe_details() {
		if ( ! isset( $_GET['tnt_view'] ) || 'details' !== $_GET['tnt_view'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		iframe_header( __( 'Tangnest Theme', 'tangnest-theme' ) );
		echo '<div class="wrap">';
		$this->render_notes( $this->updater->get_release() );
		echo '</div>';
		iframe_footer();
		exit;
	}

	public function render() {
		$release    = $this->updater->get_release();
		$last_check = $this->updater->last_check();
		$error      = $this->updater->last_error();
		$never      = __( 'Not known', 'tangnest-theme' );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Tangnest Theme', 'tangnest-theme' ); ?></h1>
			<?php $this->render_notice( $error ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Installed version', 'tangnest-theme' ); ?></th>
					<td><?php echo esc_html( $this->updater->installed_version() ); ?></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Latest version', 'tangnest-theme' ); ?></th>
					<td><?php echo esc_html( $release ? $release['version'] : $never ); ?></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Last check', 'tangnest-theme' ); ?></th>
					<td><?php echo esc_html( $last_check ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $last_check ) : $never ); ?></td>
				</tr>
				<?php if ( '' !== $error ) : ?>
					<tr>
						<th scope="row"><?php esc_html_e( 'Last problem', 'tangnest-theme' ); ?></th>
						<td><?php echo esc_html( $error ); ?></td>
					</tr>
				<?php endif; ?>
			</table>

			<?php if ( current_user_can( 'update_themes' ) ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="<?php echo esc_attr( self::CHECK_ACTION ); ?>">
					<?php wp_nonce_field( self::CHECK_ACTION ); ?>
					<p><button type="submit" class="button button-primary"><?php esc_html_e( 'Check for Updates', 'tangnest-theme' ); ?></button></p>
				</form>
			<?php endif; ?>

			<p><?php esc_html_e( 'Updates are found only while this theme is active. If the theme is not active, update it by uploading the zip in Appearance > Themes > Add New.', 'tangnest-theme' ); ?></p>

			<?php $this->render_notes( $release ); ?>
		</div>
		<?php
	}

	/**
	 * One message after "Check for Updates".
	 *
	 * @param string $error Reason of the last failed check.
	 */
	private function render_notice( $error ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$status = isset( $_GET[ self::NOTICE_ARG ] ) && is_string( $_GET[ self::NOTICE_ARG ] ) ? sanitize_key( wp_unslash( $_GET[ self::NOTICE_ARG ] ) ) : '';
		$class  = 'notice-success';
		$link   = '';

		if ( 'update' === $status ) {
			$message = __( 'A new version is available.', 'tangnest-theme' );
			$link    = ' <a href="' . esc_url( self_admin_url( 'update-core.php' ) ) . '">' . esc_html__( 'Go to Updates', 'tangnest-theme' ) . '</a>';
		} elseif ( 'none' === $status ) {
			$message = __( 'You have the latest version.', 'tangnest-theme' );
		} elseif ( 'error' === $status ) {
			$class   = 'notice-warning';
			$message = '' !== $error
				/* translators: %s: reason. */
				? sprintf( __( 'GitHub could not be reached or has no usable release. %s', 'tangnest-theme' ), $error )
				: __( 'GitHub could not be reached or has no usable release.', 'tangnest-theme' );
		} else {
			return;
		}

		// $link is escaped above.
		echo '<div class="notice ' . esc_attr( $class ) . '"><p>' . esc_html( $message ) . $link . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * @param array|null $release Release data.
	 */
	private function render_notes( $release ) {
		if ( ! $release ) {
			echo '<p>' . esc_html__( 'Release notes are not available right now.', 'tangnest-theme' ) . '</p>';
			return;
		}
		$notes = '' !== trim( $release['notes'] ) ? $release['notes'] : __( 'No release notes.', 'tangnest-theme' );
		/* translators: %s: version. */
		echo '<h2>' . esc_html( sprintf( __( 'Release notes: %s', 'tangnest-theme' ), $release['version'] ) ) . '</h2>';
		echo wpautop( esc_html( $notes ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
