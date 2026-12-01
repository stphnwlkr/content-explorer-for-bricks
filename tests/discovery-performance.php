<?php
/** Run only with an isolated WordPress database: CEB_ISOLATED_TEST=1 php tests/discovery-performance.php /path/wp-config.php */
if ( '1' !== getenv( 'CEB_ISOLATED_TEST' ) || empty( $argv[1] ) ) { exit( 1 ); }
require $argv[1];
require_once ABSPATH . 'wp-admin/includes/user.php';

const CEB_TEST_CURSOR = 'ceb_hub_map_cursor_v1';
const CEB_TEST_LOCK = 'ceb_hub_map_lock';
$admin = get_users( array( 'role' => 'administrator', 'number' => 1 ) )[0]->ID;
wp_set_current_user( $admin );
$created = array();
$author = 0;
$checks = 0;
$writes = 0;
$scans = 0;
$matches = 0;
$assert = static function ( bool $ok, string $message ) use ( &$checks ): void {
	if ( ! $ok ) { throw new RuntimeException( $message ); }
	++$checks;
	echo "PASS: $message\n";
};
$create = static function ( string $title, array $args = array() ) use ( &$created, $admin ): int {
	$id = wp_insert_post( $args + array( 'post_title' => $title, 'post_type' => 'page', 'post_status' => 'publish', 'post_author' => $admin ), true );
	if ( is_wp_error( $id ) ) { throw new RuntimeException( $id->get_error_message() ); }
	$created[] = $id;
	return $id;
};
$get = static function ( string $path, int $after = 0 ): WP_REST_Response {
	$request = new WP_REST_Request( 'GET', '/ceb-hub-sort/v1/connections/' . $path );
	$request->set_param( 'after', $after );
	return rest_do_request( $request );
};
$warm = static function ( string $path, int $after = 0 ) use ( $get ): array {
	for ( $i = 0; $i < 100; ++$i ) {
		$response = $get( $path, $after );
		$data = $response->get_data();
		if ( 200 !== $response->get_status() ) { throw new RuntimeException( 'Cannot read test map' ); }
		if ( empty( $data['indexing'] ) ) { return $data; }
	}
	throw new RuntimeException( 'Discovery cursor did not complete' );
};
$observe_meta = static function ( $meta_id, int $id, string $key ) use ( &$writes ): void {
	if ( in_array( $key, array( '_ceb_hub_map_link', '_ceb_hub_map_uses' ), true ) ) { ++$writes; }
};
$observe_query = static function ( string $sql ) use ( &$scans ): string {
	if ( str_contains( $sql, 'WHERE ID >' ) && str_contains( $sql, 'LIMIT 50' ) ) { ++$scans; }
	return $sql;
};
$observe_matches = static function ( $context ) use ( &$matches ) {
	++$matches;
	return $context;
};
$meta_hooks = array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' );
$ids = static fn( array $rows ): array => array_column( $rows, 'id' );
$link = static fn( int $id ): string => '<a href="' . get_permalink( $id ) . '">Destination</a>';

try {
	$one = $create( 'Discovery target A' );
	$two = $create( 'Discovery target B' );
	$source = $create( 'Discovery source', array( 'post_content' => $link( $one ) ) );
	$template = $create( 'Discovery template', array( 'post_type' => 'bricks_template' ) );
	update_post_meta( $template, '_bricks_template_type', 'content' );
	update_post_meta( $template, '_bricks_template_settings', array( 'templateConditions' => array( array( 'main' => 'ids', 'ids' => array( (string) $source ) ) ) ) );
	$warm( 'site' );

	foreach ( $meta_hooks as $hook ) { add_action( $hook, $observe_meta, 10, 3 ); }
	add_filter( 'query', $observe_query );
	add_filter( 'bricks/database/archive_post_type', $observe_matches );
	$last_changed = wp_cache_get_last_changed( 'posts' );
	CEB_Hub_Connections::index( $source );
	CEB_Hub_Connections::index( $source );
	$assert( 0 === $writes && $last_changed === wp_cache_get_last_changed( 'posts' ), 'Unchanged indexing leaves metadata and WordPress query freshness intact' );

	$matches = $scans = 0;
	$data = $warm( 'site', $one - 1 );
	$item = $warm( (string) $source );
	$assert( 0 === $matches && 0 === $scans, 'Warm site and item discovery reuse indexed assignments without resolver calls' );
	$assert( in_array( array( 'from' => $source, 'to' => $template, 'kind' => 'uses' ), $data['edges'], true ) && in_array( $template, $ids( $item['uses'] ), true ), 'Warm index retains Bricks assignments in both views' );
	CEB_Hub_Connections::invalidate();
	$last_changed = wp_cache_get_last_changed( 'posts' );
	$warm( 'site', $one - 1 );
	$assert( 0 === $writes && $last_changed === wp_cache_get_last_changed( 'posts' ), 'Rebuilding the entire unchanged index writes no connection metadata' );
	wp_update_post( array( 'ID' => $source, 'post_content' => $link( $two ) ) );
	$assert( 2 === $writes && -1 === (int) get_option( CEB_TEST_CURSOR ), 'Editing an ordinary link writes only the removed and added destinations' );
	$assert( ! in_array( $source, $ids( $warm( (string) $one )['from'] ), true ) && in_array( $source, $ids( $warm( (string) $two )['from'] ), true ), 'Warm reverse queries immediately reflect the edit' );
	$assert( in_array( $two, $ids( $warm( (string) $source )['to'] ), true ), 'Warm outgoing data immediately reflects the edit' );

	$revision = $create( 'Discovery revision', array( 'post_type' => 'revision', 'post_parent' => $source, 'post_status' => 'inherit', 'post_name' => $source . '-revision-fixture' ) );
	$assert( -1 === (int) get_option( CEB_TEST_CURSOR ), 'Creating a revision leaves discovery complete' );
	$autosave = $create( 'Discovery autosave', array( 'post_type' => 'revision', 'post_parent' => $source, 'post_status' => 'inherit', 'post_name' => $source . '-autosave-v1' ) );
	wp_update_post( array( 'ID' => $autosave, 'post_content' => $link( $one ) ) );
	update_metadata( 'post', $autosave, '_bricks_page_settings', array( 'headerDisabled' => true ) );
	$assert( $source === wp_is_post_autosave( $autosave ) && -1 === (int) get_option( CEB_TEST_CURSOR ), 'Autosave creation, updates and revision metadata leave discovery complete' );
	wp_update_post( array( 'ID' => $revision, 'post_name' => $source . '-revision-renamed' ) );
	wp_delete_post( $revision, true );
	wp_delete_post( $autosave, true );
	$internal = $create( 'Discovery internal style', array( 'post_type' => 'wp_global_styles' ) );
	wp_update_post( array( 'ID' => $internal, 'post_name' => 'discovery-style-renamed', 'post_status' => 'draft' ) );
	wp_delete_post( $internal, true );
	$assert( -1 === (int) get_option( CEB_TEST_CURSOR ), 'Updating and deleting revisions or unrelated internal records leave discovery complete' );

	$invalidate = static function ( callable $change, string $message ) use ( $assert ): void {
		update_option( CEB_TEST_CURSOR, -1, false );
		$change();
		$assert( false === get_option( CEB_TEST_CURSOR ), $message );
	};
	$invalidate( static fn() => wp_update_post( array( 'ID' => $source, 'post_name' => 'discovery-url-change' ) ), 'URL changes invalidate discovery' );
	$invalidate( static fn() => wp_update_post( array( 'ID' => $source, 'post_parent' => $one ) ), 'Hierarchy changes invalidate discovery' );
	$invalidate( static fn() => wp_update_post( array( 'ID' => $source, 'post_status' => 'draft' ) ), 'Status changes invalidate discovery' );
	$invalidate( static fn() => wp_delete_post( $one, true ), 'Deleting mapped content invalidates discovery' );
	$invalidate( static fn() => update_post_meta( $template, '_bricks_template_settings', array( 'templateConditions' => array() ) ), 'Changing Bricks conditions invalidates discovery' );
	$front = get_option( 'page_on_front' );
	try {
		$invalidate( static fn() => update_option( 'page_on_front', $two ), 'Changing the front page setting invalidates discovery' );
	} finally {
		update_option( 'page_on_front', $front );
	}

	$author = wp_insert_user( array( 'user_login' => 'ceb-discovery-' . wp_generate_uuid4(), 'user_pass' => wp_generate_password(), 'role' => 'author' ) );
	if ( is_wp_error( $author ) ) { throw new RuntimeException( $author->get_error_message() ); }
	$hidden = $create( 'Discovery private admin entry', array( 'post_status' => 'private', 'post_type' => 'post' ) );
	$owned = $create( 'Discovery author entry', array( 'post_type' => 'post', 'post_author' => $author ) );
	update_post_meta( $owned, '_bricks_page_content_2', array( array( 'name' => 'button', 'settings' => array( 'link' => array( 'type' => 'internal', 'postId' => $hidden ) ) ) ) );
	$admin_map = $warm( 'site', $hidden - 1 );
	$assert( in_array( $hidden, $ids( $admin_map['nodes'] ), true ) && in_array( array( 'from' => $owned, 'to' => $hidden, 'kind' => 'link' ), $admin_map['edges'], true ), 'Admin discovery warms cached IDs and sees the private edge' );
	wp_set_current_user( $author );
	$author_map = $warm( 'site', $hidden - 1 );
	$assert( in_array( $owned, $ids( $author_map['nodes'] ), true ) && ! in_array( $hidden, $ids( $author_map['nodes'] ), true ) && ! in_array( $hidden, array_column( $author_map['edges'], 'to' ), true ), 'Warm site caches do not reveal private nodes or edges to another user' );
	$assert( ! in_array( $hidden, $ids( $warm( (string) $owned )['to'] ), true ) && 200 !== $get( (string) $hidden )->get_status(), 'Warm item maps still filter targets and check route permissions' );
	wp_set_current_user( $admin );

	$first = $create( 'Discovery batch start', array( 'post_type' => 'post' ) );
	$batch_ids = array( $first );
	for ( $i = 0; $i < 205; ++$i ) { $batch_ids[] = $create( 'Discovery batch ' . $i, array( 'post_type' => 'post' ) ); }
	$last = end( $batch_ids );
	wp_update_post( array( 'ID' => $first, 'post_content' => $link( $last ) ) );
	$first_chunk = $warm( 'site', $first - 1 );
	$second_chunk = $warm( 'site', $first_chunk['next_cursor'] );
	$assert( ! $first_chunk['done'] && $second_chunk['done'] && $batch_ids === array_merge( $ids( $first_chunk['nodes'] ), $ids( $second_chunk['nodes'] ) ), 'Larger maps read all records in bounded chunks with no duplicates or omissions' );
	$assert( in_array( array( 'from' => $first, 'to' => $last, 'kind' => 'link' ), $first_chunk['edges'], true ), 'A link across two chunks is retained for the complete map' );
	$exact_chunk = $warm( 'site', $batch_ids[5] );
	$assert( $exact_chunk['done'] && array_slice( $batch_ids, 6 ) === $ids( $exact_chunk['nodes'] ), 'Exactly 200 records arrive in one response without an empty follow-up' );
	update_option( CEB_TEST_CURSOR, $first - 1, false );
	$scans = 0;
	$get( 'site' );
	$cursor = (int) get_option( CEB_TEST_CURSOR );
	$assert( $scans >= 1 && $scans <= 4 && $cursor >= $first && $cursor <= $first + 199, 'One request advances at most four 50-record batches' );

	update_option( CEB_TEST_CURSOR, $first - 1, false );
	$scans = 0;
	$slow = static function ( string $sql ): string {
		if ( str_contains( $sql, 'WHERE ID >' ) && str_contains( $sql, 'LIMIT 50' ) ) { usleep( 170000 ); }
		return $sql;
	};
	add_filter( 'query', $slow );
	try {
		$get( 'site' );
		$assert( 1 === $scans, 'The time budget stops the request between batches' );
	} finally { remove_filter( 'query', $slow ); }

	update_option( CEB_TEST_CURSOR, $first - 1, false );
	$scans = 0;
	add_option( CEB_TEST_LOCK, time() . ':other-worker', '', false );
	$locked = $get( 'site' )->get_data();
	$assert( ! empty( $locked['indexing'] ) && 0 === $scans && $first - 1 === (int) get_option( CEB_TEST_CURSOR ), 'A live index lock prevents scans and cursor changes' );
	add_filter( 'pre_option_' . CEB_TEST_LOCK, '__return_empty_string' );
	try {
		$locked = $get( 'site' )->get_data();
		$assert( ! empty( $locked['indexing'] ) && 0 === $scans, 'Atomic lock acquisition also rejects a worker with a stale cache miss' );
	} finally { remove_filter( 'pre_option_' . CEB_TEST_LOCK, '__return_empty_string' ); }
	delete_option( CEB_TEST_LOCK );

	update_option( CEB_TEST_CURSOR, $first, false );
	$scans = 0;
	$stalled = static function ( string $sql ): string {
		return str_contains( $sql, 'LIMIT 50' ) ? str_replace( 'WHERE ID > ', 'WHERE ID = ', $sql ) : $sql;
	};
	add_filter( 'query', $stalled, 20 );
	try {
		$stalled_map = $get( 'site' )->get_data();
		$assert( ! empty( $stalled_map['indexing'] ) && 1 === $scans && $first === (int) get_option( CEB_TEST_CURSOR ), 'A non-advancing scan returns immediately' );
	} finally { remove_filter( 'query', $stalled, 20 ); }

	$scans = 0;
	$invalidate_during_scan = static function ( string $sql ): string {
		if ( str_contains( $sql, 'WHERE ID >' ) && str_contains( $sql, 'LIMIT 50' ) ) { CEB_Hub_Connections::invalidate(); }
		return $sql;
	};
	add_filter( 'query', $invalidate_during_scan, 20 );
	try {
		$invalidated = $get( 'site' )->get_data();
		$assert( ! empty( $invalidated['indexing'] ) && 1 === $scans && false === get_option( CEB_TEST_CURSOR ) && false === get_option( CEB_TEST_LOCK ), 'A concurrent invalidation cannot be overwritten by batch progress' );
	} finally { remove_filter( 'query', $invalidate_during_scan, 20 ); }
	echo "SUCCESS: $checks discovery assertions\n";
} finally {
	wp_set_current_user( $admin );
	foreach ( $meta_hooks as $hook ) { remove_action( $hook, $observe_meta, 10 ); }
	remove_filter( 'query', $observe_query );
	remove_filter( 'bricks/database/archive_post_type', $observe_matches );
	foreach ( array_reverse( $created ) as $id ) { wp_delete_post( $id, true ); }
	if ( is_int( $author ) && $author ) { wp_delete_user( $author ); }
	delete_option( CEB_TEST_LOCK );
	delete_option( CEB_TEST_CURSOR );
}
