<?php
/** CSS lifecycle and HTML breakout regression checks on disposable WordPress. */
use GlowingCoders\WPSnippetStudio\{Repository, Renderer};
require __DIR__ . '/bootstrap.php';
$repo = new Repository();
$renderer = new Renderer( $repo );
$data = array( 'title' => 'Brand button styles', 'description' => 'Frontend CSS', 'type' => 'css', 'code' => '.brand-button > span { color: #ed1c24; } @media (max-width: 600px) { .brand-button { padding: 8px; } }' );
$id = 0;
$checks = 0;
$check = static function ( $condition ) use ( &$checks ) {
	if ( ! $condition ) { throw new RuntimeException( 'CSS check failed at ' . ( $checks + 1 ) ); }
	++$checks;
};
try {
	foreach ( array( '</style><script>alert(1)</script>', '<style>body{color:red}</style>', "body{color:red}\0" ) as $bad ) {
		$check( is_wp_error( $repo->save( array_merge( $data, array( 'code' => $bad ) ) ) ) );
	}
	$id = $repo->save( $data );
	$check( is_int( $id ) );
	$row = $repo->get( $id );
	$check( 'inactive' === $row['status'] && 'frontend' === $row['scope'] && $repo->valid_content( $row ) );
	$check( ! in_array( $id, array_map( 'intval', array_column( $repo->active_css(), 'id' ) ), true ) );
	$check( true === $repo->status( $id, (int) $row['revision'], true ) );
	$check( '' === $renderer->shortcode( array( 'id' => (string) $id ) ) );
	$renderer->styles();
	$handle = 'wpsstudio-css-' . $id;
	$check( wp_style_is( $handle, 'enqueued' ) );
	$check( array( $data['code'] ) === wp_styles()->get_data( $handle, 'after' ) );
	wp_dequeue_style( $handle );
	update_option( 'wpsstudio_safe_mode', '1' );
	$renderer->styles();
	$check( ! wp_style_is( $handle, 'enqueued' ) );
	update_option( 'wpsstudio_safe_mode', '0' );
	$row = $repo->get( $id );
	$repo->save( array_merge( $data, array( 'code' => 'body { color: red; }' ) ), $id, (int) $row['revision'] );
	$check( 'inactive' === $repo->get( $id )['status'] );
	$row = $repo->get( $id );
	$repo->status( $id, (int) $row['revision'], true );
	global $wpdb;
	$wpdb->update( $wpdb->prefix . 'wpsstudio_snippets', array( 'code' => 'body{display:none}' ), array( 'id' => $id ) );
	$renderer->styles();
	$check( ! wp_style_is( $handle, 'enqueued' ) );
	WP_CLI::success( $checks . ' CSS lifecycle and security checks passed.' );
} finally {
	update_option( 'wpsstudio_safe_mode', '0' );
	if ( is_int( $id ) && $id ) {
		$row = $repo->get( $id );
		if ( $row ) { $repo->delete( $id, (int) $row['revision'] ); }
	}
}
