<?php
/**
 * Updates the theme from GitHub releases.
 *
 * Only the tangnest-theme.zip attached to the latest full release is used as the package;
 * GitHub's source-code zip is never offered.
 *
 * @package Tangnest\Theme
 */

namespace Tangnest\Theme\Update;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class GitHubUpdater {

	const SLUG         = 'tangnest-theme';
	const PAGE_SLUG    = 'tangnest-theme';
	const CACHE_KEY    = 'tnt_github_release';
	const ERROR_KEY    = 'tnt_github_error';
	const CHECKED_KEY  = 'tnt_github_last_check';
	const CACHE_TTL    = 6 * HOUR_IN_SECONDS;
	const ERROR_TTL    = 15 * MINUTE_IN_SECONDS;
	const TIMEOUT      = 15;
	const REQUIRES_WP  = '6.6';
	const REQUIRES_PHP = '7.4';
	const LOG_PREFIX   = '[Tangnest Theme] ';

	/** @var string owner/repo. */
	private $repo;

	/** @var string Installed version. */
	private $version;

	/** @var array|null|false Release read during this request (false = not read yet). */
	private $memo = false;

	public function __construct( $repo, $version ) {
		$this->repo    = $repo;
		$this->version = $version;
	}

	public function register() {
		add_filter( 'pre_set_site_transient_update_themes', array( $this, 'inject_update' ) );
		add_filter( 'upgrader_source_selection', array( $this, 'fix_source_folder' ), 10, 4 );
		add_action( 'upgrader_process_complete', array( $this, 'after_update' ), 5, 2 );
		add_filter( 'http_headers_useragent', array( $this, 'download_user_agent' ), 10, 2 );
	}

	/**
	 * @return string
	 */
	public function installed_version() {
		return $this->version;
	}

	/**
	 * Real folder of this theme, also when a child theme is active. WordPress names themes by folder,
	 * and it is not always tangnest-theme: GitHub's source-code zip adds the version.
	 *
	 * @return string
	 */
	private function folder() {
		return get_template();
	}

	/* ------------------------------------------------------------------
	 * Release data
	 * ------------------------------------------------------------------ */

	/**
	 * Latest usable release, or null.
	 *
	 * @return array|null { version, tag, package, url, notes, published }
	 */
	public function get_release() {
		if ( false !== $this->memo ) {
			return $this->memo;
		}

		$cached = get_site_transient( self::CACHE_KEY );
		if ( is_array( $cached ) && ! empty( $cached['package'] ) && ! empty( $cached['version'] ) ) {
			$this->memo = $cached;
			return $cached;
		}

		// A recent error: wait before asking GitHub again.
		if ( get_site_transient( self::ERROR_KEY ) ) {
			$this->memo = null;
			return null;
		}

		$this->memo = $this->fetch_release();
		return $this->memo;
	}

	/**
	 * Reason of the last failed check, or ''.
	 *
	 * @return string
	 */
	public function last_error() {
		$error = get_site_transient( self::ERROR_KEY );
		return is_string( $error ) ? $error : '';
	}

	/**
	 * Time GitHub was last asked (Unix time), or 0.
	 *
	 * @return int
	 */
	public function last_check() {
		return (int) get_site_transient( self::CHECKED_KEY );
	}

	/**
	 * @return string
	 */
	private function user_agent() {
		return 'TangnestTheme/' . $this->version;
	}

	/**
	 * @return string
	 */
	private function download_base() {
		return 'https://github.com/' . $this->repo . '/releases/download/';
	}

	/**
	 * @return array|null
	 */
	private function fetch_release() {
		set_site_transient( self::CHECKED_KEY, time(), 0 );

		$url      = 'https://api.github.com/repos/' . $this->repo . '/releases/latest';
		$response = wp_remote_get(
			$url,
			array(
				'timeout'    => self::TIMEOUT,
				// Replaces WordPress's own User-Agent, which contains the site address.
				'user-agent' => $this->user_agent(),
				'headers'    => array( 'Accept' => 'application/vnd.github+json' ),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $this->fail( 'GitHub request failed: ' . $response->get_error_message() );
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( 200 !== $code ) {
			$reason = 404 === $code ? ' (no published full release yet, or repository not found)' : '';
			return $this->fail( 'GitHub returned HTTP ' . $code . $reason . '.' );
		}

		$data    = json_decode( wp_remote_retrieve_body( $response ), true );
		$tag     = is_array( $data ) && isset( $data['tag_name'] ) && is_string( $data['tag_name'] ) ? $data['tag_name'] : '';
		$version = preg_replace( '/^v/i', '', $tag );
		if ( ! preg_match( '/^\d+(\.\d+)+([.-][0-9A-Za-z.-]+)?$/', $version ) ) {
			return $this->fail( 'GitHub returned an unreadable release answer.' );
		}

		$package = $this->find_package( isset( $data['assets'] ) ? $data['assets'] : array() );
		if ( '' === $package ) {
			return $this->fail( 'Release ' . $tag . ' has no ' . self::SLUG . '.zip attached.' );
		}

		$release = array(
			'version'   => $version,
			'tag'       => $tag,
			'package'   => $package,
			'url'       => 'https://github.com/' . $this->repo . '/releases/tag/' . rawurlencode( $tag ),
			'notes'     => isset( $data['body'] ) && is_string( $data['body'] ) ? $data['body'] : '',
			'published' => isset( $data['published_at'] ) && is_string( $data['published_at'] ) ? $data['published_at'] : '',
		);
		set_site_transient( self::CACHE_KEY, $release, self::CACHE_TTL );

		return $release;
	}

	/**
	 * Address of the attached tangnest-theme.zip, or ''. No other file is accepted.
	 *
	 * @param mixed $assets Release assets from the GitHub API.
	 * @return string
	 */
	private function find_package( $assets ) {
		foreach ( (array) $assets as $asset ) {
			if ( ! is_array( $asset ) || ! isset( $asset['name'], $asset['browser_download_url'] ) ) {
				continue;
			}
			$url = $asset['browser_download_url'];
			if ( self::SLUG . '.zip' === $asset['name'] && is_string( $url ) && 0 === stripos( $url, $this->download_base() ) ) {
				return $url;
			}
		}
		return '';
	}

	/**
	 * Log an error and pause requests for ERROR_TTL.
	 *
	 * @param string $message Error message.
	 * @return null
	 */
	private function fail( $message ) {
		error_log( self::LOG_PREFIX . $message ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		set_site_transient( self::ERROR_KEY, $message, self::ERROR_TTL );
		return null;
	}

	/**
	 * Forget the release and any pause.
	 */
	private function forget() {
		delete_site_transient( self::CACHE_KEY );
		delete_site_transient( self::ERROR_KEY );
		$this->memo = false;
	}

	/* ------------------------------------------------------------------
	 * WordPress update hooks
	 * ------------------------------------------------------------------ */

	/**
	 * Adds this theme to the update_themes transient. Theme entries are arrays.
	 *
	 * @param mixed $transient update_themes transient value.
	 * @return mixed
	 */
	public function inject_update( $transient ) {
		$folder = $this->folder();
		// Not a finished check, or it did not include this theme.
		if ( ! is_object( $transient ) || empty( $transient->checked ) || empty( $transient->checked[ $folder ] ) ) {
			return $transient;
		}

		// WordPress read this from style.css. Right after an update it is newer than TNT_VERSION.
		$installed = (string) $transient->checked[ $folder ];
		$release   = $this->get_release();
		$is_newer  = is_array( $release ) && version_compare( $release['version'], $installed, '>' );

		$item = array(
			'theme'        => $folder,
			'new_version'  => $is_newer ? $release['version'] : $installed,
			'url'          => $this->details_url(),
			'package'      => $is_newer ? $release['package'] : '',
			'requires'     => self::REQUIRES_WP,
			'requires_php' => self::REQUIRES_PHP,
		);

		foreach ( array( 'response', 'no_update' ) as $list ) {
			if ( ! isset( $transient->$list ) || ! is_array( $transient->$list ) ) {
				$transient->$list = array();
			}
			unset( $transient->{$list}[ $folder ] );
		}
		$transient->{ $is_newer ? 'response' : 'no_update' }[ $folder ] = $item;

		return $transient;
	}

	/**
	 * WordPress opens this in a small window. GitHub refuses to be shown there, so it is our page.
	 *
	 * @return string
	 */
	private function details_url() {
		return admin_url( 'themes.php?page=' . self::PAGE_SLUG . '&tnt_view=details' );
	}

	/**
	 * Keeps the installed folder name, for updates of this theme only. The settings (logo, menus,
	 * Customizer) belong to that name.
	 *
	 * @param string|\WP_Error $source        Unpacked source folder.
	 * @param string           $remote_source Parent folder of $source.
	 * @param \WP_Upgrader     $upgrader      Upgrader instance.
	 * @param array            $hook_extra    Extra arguments.
	 * @return string|\WP_Error
	 */
	public function fix_source_folder( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		global $wp_filesystem;

		if ( is_wp_error( $source ) || ! is_array( $hook_extra ) || ! isset( $hook_extra['theme'] ) || $this->folder() !== $hook_extra['theme'] ) {
			return $source;
		}
		if ( ! $wp_filesystem ) {
			return $source;
		}

		$folder = untrailingslashit( $source );
		$style  = $folder . '/style.css';
		$css    = $wp_filesystem->exists( $style ) ? (string) $wp_filesystem->get_contents( $style ) : '';
		// Without a top folder, $source is the parent folder itself and cannot be renamed.
		if ( untrailingslashit( $remote_source ) === $folder || ! preg_match( '/^[ \t*]*Text Domain:\s*' . self::SLUG . '\s*$/mi', $css ) ) {
			return new \WP_Error( 'tnt_bad_package', __( 'The update package does not contain the Tangnest theme.', 'tangnest-theme' ) );
		}

		$desired = untrailingslashit( $remote_source ) . '/' . $this->folder();
		if ( $folder === $desired ) {
			return $source;
		}
		if ( $wp_filesystem->move( $folder, $desired, true ) ) {
			return trailingslashit( $desired );
		}
		return new \WP_Error( 'tnt_rename_failed', __( 'Could not rename the update folder to the folder of the installed theme.', 'tangnest-theme' ) );
	}

	/**
	 * After this theme was updated (alone or in a bulk update).
	 *
	 * @param \WP_Upgrader $upgrader Upgrader instance.
	 * @param array        $options  Update details.
	 */
	public function after_update( $upgrader, $options ) {
		if ( ! is_array( $options ) || ! isset( $options['type'], $options['action'] ) || 'theme' !== $options['type'] || 'update' !== $options['action'] ) {
			return;
		}

		$themes = isset( $options['themes'] ) ? (array) $options['themes'] : array();
		if ( isset( $options['theme'] ) ) {
			$themes[] = $options['theme'];
		}
		if ( ! in_array( $this->folder(), $themes, true ) ) {
			return;
		}

		$this->forget();
		if ( function_exists( 'opcache_reset' ) ) {
			@opcache_reset(); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- may be restricted by opcache.restrict_api.
		}
	}

	/**
	 * Keeps the site address out of the zip download as well.
	 *
	 * @param string $user_agent WordPress's User-Agent.
	 * @param string $url        Requested address.
	 * @return string
	 */
	public function download_user_agent( $user_agent, $url = '' ) {
		return is_string( $url ) && 0 === stripos( $url, $this->download_base() ) ? $this->user_agent() : $user_agent;
	}

	/* ------------------------------------------------------------------
	 * Check now
	 * ------------------------------------------------------------------ */

	/**
	 * Asks GitHub again at once, also during a pause. The caller checks permission and nonce.
	 *
	 * @return string update, none or error.
	 */
	public function check_now() {
		$this->forget();
		delete_site_transient( 'update_themes' );
		wp_update_themes();

		$release = $this->get_release();
		if ( ! is_array( $release ) ) {
			return 'error';
		}
		if ( ! version_compare( $release['version'], $this->version, '>' ) ) {
			return 'none';
		}

		// WordPress.org did not answer, so WordPress saved no result: add our own entry.
		$folder  = $this->folder();
		$updates = get_site_transient( 'update_themes' );
		if ( ! is_object( $updates ) || empty( $updates->response[ $folder ] ) ) {
			$updates                     = is_object( $updates ) ? $updates : new \stdClass();
			$updates->checked            = isset( $updates->checked ) && is_array( $updates->checked ) ? $updates->checked : array();
			$updates->checked[ $folder ] = $this->version;
			set_site_transient( 'update_themes', $updates );
		}
		return 'update';
	}
}
