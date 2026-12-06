<?php
/** Protected content-management header. @package WPSnippetStudio */

namespace GlowingCoders\WPSnippetStudio;

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap wpsstudio">
	<div class="wpsstudio-heading">
		<h1><span class="dashicons dashicons-editor-code" aria-hidden="true"></span> Glowing Coders Code Studio <span class="wpsstudio-version"><?php echo esc_html( WPSSTUDIO_VERSION ); ?></span></h1>
		<form method="post" action="<?php echo esc_url( $this->url() ); ?>">
			<?php $this->fields( Renderer::paused() ? 'resume' : 'pause' ); ?>
			<button class="button"
			<?php
			if ( Renderer::paused() ) :
				?>
				data-confirm="<?php esc_attr_e( 'Resume output from all active content snippets?', 'glowing-coders-code-studio' ); ?>"<?php endif; ?>><?php echo Renderer::paused() ? esc_html__( 'Resume output', 'glowing-coders-code-studio' ) : esc_html__( 'Pause all output', 'glowing-coders-code-studio' ); ?></button>
		</form>
	</div>
	<p class="wpsstudio-subtitle"><?php esc_html_e( 'Reusable HTML, CSS and plain text. Save inactive, review, then activate where needed.', 'glowing-coders-code-studio' ); ?></p>
	<?php if ( Renderer::paused() ) : ?>
		<div class="notice notice-warning inline"><p><?php esc_html_e( 'All snippet output is paused. Active settings are preserved and snippets remain editable.', 'glowing-coders-code-studio' ); ?></p></div>
	<?php endif; ?>
	<?php if ( $wpsstudio_legacy ) : ?>
		<div class="notice notice-info inline"><p><?php esc_html_e( 'Records from an earlier development build are preserved in the database. Unsupported types are unavailable in this content-only edition. Existing HTML/text content requires review before activation.', 'glowing-coders-code-studio' ); ?></p></div>
	<?php endif; ?>
	<?php if ( $this->error ) : ?>
		<div class="notice notice-error inline" role="alert"><p><?php echo esc_html( $this->error->get_error_message() ); ?></p></div>
	<?php endif; ?>
	<?php
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Fixed read-only notice allow-list.
	$wpsstudio_notice   = isset( $_GET['notice'] ) && is_string( $_GET['notice'] ) ? sanitize_key( wp_unslash( $_GET['notice'] ) ) : '';
	$wpsstudio_messages = array(
		'saved'      => __( 'Snippet saved inactive. Review the filtered content, then activate it from All Snippets.', 'glowing-coders-code-studio' ),
		'activate'   => __( 'Snippet activated.', 'glowing-coders-code-studio' ),
		'deactivate' => __( 'Snippet deactivated.', 'glowing-coders-code-studio' ),
		'delete'     => __( 'Snippet deleted.', 'glowing-coders-code-studio' ),
		'pause'      => __( 'All snippet output paused.', 'glowing-coders-code-studio' ),
		'resume'     => __( 'Snippet output resumed.', 'glowing-coders-code-studio' ),
	);
	if ( isset( $wpsstudio_messages[ $wpsstudio_notice ] ) ) :
		?>
		<div class="notice notice-success inline" role="status"><p><?php echo esc_html( $wpsstudio_messages[ $wpsstudio_notice ] ); ?></p></div>
	<?php endif; ?>
