<?php
/** Disposable WP only. WP_ROOT=... MTS_TEST_FONT=/path/to/font.woff2 php tests/font-library.php */
$root = getenv( 'WP_ROOT' ); $fixture = getenv( 'MTS_TEST_FONT' );
if ( ! $root || ! $fixture || ! is_file( $fixture ) ) { fwrite( STDERR, "Set WP_ROOT and MTS_TEST_FONT (a licensed local font fixture).\n" ); exit( 1 ); }
require $root . '/wp-load.php';
foreach ( array( 'fonts', 'project', 'exporter', 'plugin' ) as $class ) { if (!class_exists('MTS_'.ucfirst($class))) { require_once dirname( __DIR__ ) . '/includes/class-mts-' . $class . '.php'; } }
$checks = 0;
function font_assert( $ok, $message ) { global $checks; if ( ! $ok ) { throw new RuntimeException( $message ); } ++$checks; echo "PASS $message\n"; }
wp_set_current_user( get_users( array( 'role' => 'administrator', 'number' => 1 ) )[0]->ID );
$dir = wp_font_dir();
$filename = 'mts-fixture-' . wp_generate_uuid4() . '.' . pathinfo( $fixture, PATHINFO_EXTENSION );
$path = $dir['basedir'] . '/' . $filename;
copy( $fixture, $path );
$family_id = 0; $face_id = 0;
try {
    $request = new WP_REST_Request( 'POST', '/wp/v2/font-families' );
    $request->set_param( 'font_family_settings', wp_json_encode( array( 'name' => 'MTS Fixture', 'slug' => 'mts-fixture-' . wp_generate_uuid4(), 'fontFamily' => '"MTS Fixture"' ) ) );
    $response = rest_do_request( $request );
    font_assert( 201 === $response->get_status(), 'Native REST installs family' );
    $family_id = $response->get_data()['id'];
    $request = new WP_REST_Request( 'POST', '/wp/v2/font-families/' . $family_id . '/font-faces' );
    $request->set_param( 'font_face_settings', wp_json_encode( array( 'fontFamily' => 'MTS Fixture', 'fontStyle' => 'normal', 'fontWeight' => '200 800', 'src' => $dir['baseurl'] . '/' . $filename ) ) );
    $response = rest_do_request( $request );
    font_assert( 201 === $response->get_status(), 'Native REST installs variable face' );
    $face_id = $response->get_data()['id']; $slug = 'wp-font-' . $family_id;
    $catalog = MTS_Project::fonts();
    font_assert( isset( $catalog['system'], $catalog[$slug] ) && '200 800' === $catalog[$slug]['faces'][0]['fontWeight'], 'Catalog combines system defaults and native installed faces' );
    font_assert($catalog[$slug]['family']==='"MTS Fixture", sans-serif','Imported bare family gets a generic fallback');
    $project = MTS_Project::defaults(); $project['typography']['h1']['font'] = $slug;
    font_assert( ! is_wp_error( MTS_Project::validate( $project ) ), 'Installed font selection validates' );
    $prepared = MTS_Fonts::prepare( $project, 'preview' );
    font_assert( 1 === count( $prepared['families'] ) && 0 === count( $prepared['files'] ), 'Preview embeds selected family only' );
    $request = new WP_REST_Request( 'POST' ); $request->set_header( 'content-type', 'application/json' ); $request->set_body( wp_json_encode( $project ) );
    $html = MTS_Plugin::preview( $request )->get_data()['html'];
    font_assert( false !== strpos( $html, '@font-face{' ) && false !== strpos( $html, 'data:font/' . strtolower(pathinfo($fixture, PATHINFO_EXTENSION)) . ';base64,' ), 'Native font renderer embeds data URI for opaque sandbox' );
    $files = MTS_Exporter::files( $project ); $json = json_decode( $files['theme.json'], true );
    $font = end( $json['settings']['typography']['fontFamilies'] );
    $asset = substr( $font['fontFace'][0]['src'][0], 7 );
    font_assert( isset( $files[$asset] ) && file_get_contents( $fixture ) === $files[$asset], 'Export includes exact local font bytes with theme-relative src' );
    font_assert( '200 800' === $font['fontFace'][0]['fontWeight'], 'Variable weight range survives export' );
    font_assert( false === strpos( $files['theme.json'], $dir['baseurl'] ), 'Export has no dependency on source installation URLs' );
    $global = MTS_Project::defaults(); $global['defaultFont'] = $slug;
    $global_files = MTS_Exporter::files( $global );
    font_assert( isset( $global_files[$asset] ), 'Default family is bundled when all elements inherit' );
    foreach ( $global['typography'] as &$item ) { $item['font'] = 'serif'; } unset( $item );
    font_assert( isset( MTS_Exporter::files( $global )[$asset] ), 'Default family remains bundled for root even when every element overrides it' );
    $component=MTS_Project::defaults();$component['design']['styles']['form']['normal']=array('font'=>$slug);
    $component_files=MTS_Exporter::files($component);
    font_assert(isset($component_files[$asset]),'A font used only by form fields is bundled');
    $component_json=json_decode($component_files['theme.json'],true);
    font_assert($component_json['styles']['elements']['textInput']['typography']['fontFamily']==='var:preset|font-family|'.$slug,'Form field font uses native preset');
    $project['typography']['body']['font'] = $slug;
    font_assert( count( MTS_Exporter::files( $project ) ) === count( $files ), 'Repeated use deduplicates font files' );
    $archive = MTS_Exporter::archive( $project ); $zip = new ZipArchive(); $zip->open( $archive );
    font_assert( $files[$asset] === $zip->getFromName( MTS_Project::slug( $project ) . '/' . $asset ), 'ZIP contains exact font asset' );
    $zip->close(); unlink( $archive );
    font_assert( false === MTS_Fonts::local_file( $dir['baseurl'] . '/../wp-config.php' ), 'Reject path traversal' );
    font_assert( false === MTS_Fonts::local_file( 'https://example.org/font.woff2' ), 'Reject remote fetches' );
    $outside = tempnam( sys_get_temp_dir(), 'mts' ) . '.woff2'; copy( $fixture, $outside );
    $link = $dir['basedir'] . '/mts-escape.woff2'; symlink( $outside, $link );
    font_assert( false === MTS_Fonts::local_file( $dir['baseurl'] . '/mts-escape.woff2' ), 'Reject symlink outside native font directory' );
    unlink( $link ); unlink( $outside );
    unlink( $path );
    font_assert( is_wp_error( MTS_Exporter::files( $project ) ), 'Missing font file prevents misleading standalone export' );
    wp_delete_post( $face_id, true ); $face_id = 0; wp_delete_post( $family_id, true ); $family_id = 0;
    font_assert( ! is_wp_error( MTS_Project::validate( $project ) ) && $slug === MTS_Project::validate( $project )['typography']['h1']['font'], 'Removed family keeps draft selection without resetting project' );
    font_assert( is_wp_error( MTS_Fonts::prepare( $project, 'preview' ) ), 'Removed family reports clear preview error' );
    $project['typography']['h1']['font'] = 'system'; $project['typography']['body']['font'] = 'system';
    font_assert( ! is_wp_error( MTS_Exporter::files( $project ) ), 'Choosing system font restores standalone export' );
} finally {
    if ( $face_id ) { wp_delete_post( $face_id, true ); } if ( $family_id ) { wp_delete_post( $family_id, true ); } if ( is_file( $path ) ) { unlink( $path ); }
}
echo "$checks font library checks passed.\n";
