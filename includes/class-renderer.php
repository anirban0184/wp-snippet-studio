<?php
/** Render approved content only; never interpret code or nested shortcodes. @package WPSnippetStudio */

namespace GlowingCoders\WPSnippetStudio;

defined( 'ABSPATH' ) || exit;

final class Renderer {
	public function __construct( private Repository $repository ) {}

	public function register(): void {
		add_shortcode( 'wpsstudio', array( $this, 'shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'styles' ), 20 );
	}

	/** Publish reviewed CSS only on frontend requests, never in wp-admin. */
	public function styles(): void {
		if ( is_admin() || is_multisite() || ! Installer::ready() || self::paused() ) {
			return;
		}
		foreach ( $this->repository->active_css() as $row ) {
			if ( ! $this->repository->valid_content( $row ) ) {
				continue;
			}
			$handle = 'wpsstudio-css-' . (int) $row['id'];
			wp_register_style( $handle, false, array(), WPSSTUDIO_VERSION );
			wp_enqueue_style( $handle );
			wp_add_inline_style( $handle, $row['code'] );
		}
	}

	public static function paused(): bool {
		return ( defined( 'WPSSTUDIO_SAFE_MODE' ) && WPSSTUDIO_SAFE_MODE ) || '1' === get_option( 'wpsstudio_safe_mode', '0' );
	}

	public function shortcode( array|string $attributes = array() ): string {
		if ( is_multisite() || ! Installer::ready() || self::paused() || ! is_array( $attributes ) ) {
			return '';
		}
		$id = Validator::id( $attributes['id'] ?? '' );
		if ( ! $id ) {
			return '';
		}
		$row = $this->repository->get( $id );
		if ( ! $row || 'css' === $row['type'] || 'active' !== $row['status'] || ! $this->repository->valid_content( $row ) ) {
			return '';
		}
		return 'html' === $row['type'] ? Validator::html( $row['code'] ) : nl2br( esc_html( $row['code'] ), false );
	}
}
