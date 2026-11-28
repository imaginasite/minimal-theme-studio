<?php
/** Run only on a disposable WordPress test installation: WP_ROOT=/path/to/wp php tests/integration.php */
$root = getenv( 'WP_ROOT' );
if ( ! $root || ! is_file( $root . '/wp-load.php' ) ) { fwrite( STDERR, "Set WP_ROOT to a disposable WordPress installation.\n" ); exit( 1 ); }
require $root . '/wp-load.php';
if ( ! class_exists( 'MTS_Fonts' ) ) { require_once dirname( __DIR__ ) . '/includes/class-mts-fonts.php'; }
if ( ! class_exists( 'MTS_Effects' ) ) { require_once dirname( __DIR__ ) . '/includes/class-mts-effects.php'; }
if ( ! class_exists( 'MTS_Images' ) ) { require_once dirname( __DIR__ ) . '/includes/class-mts-images.php'; }
if ( ! class_exists( 'MTS_Styles' ) ) { require_once dirname( __DIR__ ) . '/includes/class-mts-styles.php'; }
if ( ! class_exists( 'MTS_Design' ) ) { require_once dirname( __DIR__ ) . '/includes/class-mts-design.php'; }
if ( ! class_exists( 'MTS_Layout' ) ) { require_once dirname( __DIR__ ) . '/includes/class-mts-layout.php'; }
if ( ! class_exists( 'MTS_Project' ) ) { require_once dirname( __DIR__ ) . '/includes/class-mts-project.php'; }
if ( ! class_exists( 'MTS_Exporter' ) ) { require_once dirname( __DIR__ ) . '/includes/class-mts-exporter.php'; }
if ( ! class_exists( 'MTS_Plugin' ) ) { require_once dirname( __DIR__ ) . '/includes/class-mts-plugin.php'; }

$checks = 0;
function mts_assert( $condition, $message ) {
    global $checks;
    if ( ! $condition ) { throw new RuntimeException( $message ); }
    ++$checks;
    echo "PASS $message\n";
}
$project = MTS_Project::defaults();
mts_assert( ! is_wp_error( MTS_Project::validate( $project ) ), 'Default project validates' );
foreach ( array( null, array(), array( 'name' => '', 'typography' => array() ) ) as $bad ) {
    mts_assert( is_wp_error( MTS_Project::validate( $bad ) ), 'Reject incomplete project' );
}
foreach ( array( array( 'size', -1 ), array( 'size', '1rem; color:red' ), array( 'lineHeight', 10 ), array( 'font', 'arbitrary-css' ) ) as $case ) {
    $bad = $project;
    $bad['typography']['h1'][ $case[0] ] = $case[1];
    $bad['typography']['h1']['scaleLinked'] = false;
    mts_assert( is_wp_error( MTS_Project::validate( $bad ) ), 'Reject invalid ' . $case[0] );
}
$project['name'] = 'Épure ../ Studio */ Test';
$project['typography']['h1'] = array( 'font' => 'serif', 'size' => 3.2, 'lineHeight' => 1.35, 'rank' => 5, 'scaleLinked' => false );
$json = MTS_Project::theme_json( $project );
mts_assert( 3 === $json['version'], 'theme.json format version 3' );
mts_assert( '3.2rem' === $json['styles']['elements']['h1']['typography']['fontSize'] && 5 === count( $json['settings']['typography']['fontSizes'] ), 'H1 customization exported' );
mts_assert( ! isset( $json['styles']['elements']['h2']['typography']['fontWeight'] ), 'Preserve native heading weights' );
$files = MTS_Exporter::files( $project );
mts_assert( isset( $files['style.css'], $files['templates/index.html'], $files['theme.json'] ), 'Required block theme files exist' );
mts_assert( 1 === substr_count( $files['style.css'], '*/' ), 'Theme name cannot escape header comment' );
foreach ( array( 'index', 'single', 'page', 'typography' ) as $template ) {
    $blocks = parse_blocks( $files[ 'templates/' . $template . '.html' ] );
    mts_assert( 'core/template-part' === $blocks[0]['blockName'] && $blocks[0]['attrs']['slug']==='header' && strpos($files['templates/'.$template.'.html'],'<main class=')!==false, 'Parse ' . $template . ' with shared header and main content' );
}
$request = new WP_REST_Request( 'POST', '/minimal-theme-studio/v1/preview' );
$request->set_header( 'content-type', 'application/json' );
$request->set_body( wp_json_encode( $project ) );
$response = MTS_Plugin::preview( $request )->get_data();
mts_assert( false !== strpos( $response['html'], 'css/dist/block-library/style.min.css' ), 'Preview includes the core block stylesheet' );
$next_preview = MTS_Plugin::preview( $request )->get_data();
mts_assert( false !== strpos( $next_preview['html'], 'css/dist/block-library/style.min.css' ) && ! wp_style_is( 'mts-preview-block-library', 'registered' ), 'Repeat previews leave the main stylesheet registry untouched' );
mts_assert( false !== strpos( $response['html'], '3.2rem' ), 'Native WordPress style engine renders custom size' );
mts_assert( false !== strpos( $response['html'], '--wp--preset--font-size--medium: 1rem' ) && false !== strpos( $response['html'], 'font-size: 3.2rem' ), 'Native preset variable and heading reference match' );
mts_assert( 1 === preg_match( '/<h1\b/', $response['html'] ), 'Preview contains a real heading' );
mts_assert( isset( $response['channel'] ) && false !== strpos( $response['html'], 'mts-preview' ), 'Interactive preview uses an authenticated message channel' );
$legacy = $project;
$legacy['version'] = 1;
unset( $legacy['grid'], $legacy['spacing'], $legacy['scale'] );
foreach ( $legacy['typography'] as &$legacy_type ) { unset( $legacy_type['rank'], $legacy_type['scaleLinked'] ); }
unset( $legacy_type );
$migrated = MTS_Project::validate( $legacy );
mts_assert( false === $migrated['grid']['linked'] && 16 === $migrated['version'], 'Legacy drafts migrate without snapping typography' );
mts_assert( $legacy['typography']['h1']['size'] === $migrated['typography']['h1']['size'] && false === $migrated['typography']['h1']['scaleLinked'], 'Legacy font settings preserved' );
foreach ( array( 0, 3, 33, 'infinity', array() ) as $bad_base ) {
    $bad = $project; $bad['grid']['base'] = $bad_base;
    mts_assert( is_wp_error( MTS_Project::validate( $bad ) ), 'Reject invalid grid base' );
}
$bad = $project; $bad['spacing']['h1']['after'] = -1;
mts_assert( is_wp_error( MTS_Project::validate( $bad ) ), 'Reject negative spacing' );
$bad['spacing']['h1']['after'] = '1; color:red';
mts_assert( is_wp_error( MTS_Project::validate( $bad ) ), 'Reject CSS injected as spacing' );
foreach ( array( 4, 8, 10, 12, 32 ) as $base ) {
    $grid = array( 'base' => $base, 'linked' => true );
    foreach ( $project['typography'] as $key => $type ) {
        $pixels = MTS_Project::line_pixels( $type, $grid );
        mts_assert( abs( $pixels / ( $base / 2 ) - round( $pixels / ( $base / 2 ) ) ) < 0.00001, "Line boxes align: $key / $base" );
    }
}
mts_assert( isset( json_decode($files['theme.json'],true)['styles']['css'] ) && false === strpos( json_decode($files['theme.json'],true)['styles']['css'], 'mts-tools' ), 'Export includes rhythm CSS without visual tools' );
mts_assert( false === strpos( $files['functions.php'], 'add_editor_style' ), 'Native global CSS replaces separate rhythm stylesheet' );
mts_assert( !isset( $files['assets/text-metrics.js'] ) && false === strpos( $files['functions.php'], 'mts-theme-text-metrics' ), 'Optical H1 alignment stays in studio only' );
mts_assert( false === strpos( $files['theme.json'], 'mts-optical-ink' ), 'JSON contains no optical grid correction' );

$scaled = MTS_Project::defaults();
mts_assert( 3.051758 === $scaled['typography']['h1']['size'], 'Default H1 follows base times ratio to rank five' );
$scaled['scale']['ratio'] = 1.5;
$scaled['typography']['h2']['scaleLinked'] = false;
$scaled['typography']['h2']['size'] = 2.125;
$resolved = MTS_Project::validate( $scaled );
mts_assert( 7.59375 === $resolved['typography']['h1']['size'], 'Global ratio updates linked H1 server-side' );
mts_assert( 2.125 === $resolved['typography']['h2']['size'], 'Individual override survives scale changes' );
$scaled['typography']['h2']['scaleLinked'] = true;
$resolved = MTS_Project::validate( $scaled );
mts_assert( 5.0625 === $resolved['typography']['h2']['size'], 'Rebinding restores computed size' );
$scaled['typography']['h1']['rank'] = 4;
$resolved = MTS_Project::validate( $scaled );
mts_assert( $resolved['typography']['h1']['size'] === $resolved['typography']['h2']['size'], 'Equal ranks allow equal sizes without changing HTML headings' );
foreach ( array( array('ratio',0), array('ratio',2), array('ratio','CSS'), array('base',0), array('base',4) ) as $case ) {
    $bad = $scaled; $bad['scale'][$case[0]] = $case[1];
    mts_assert( is_wp_error(MTS_Project::validate($bad)), 'Reject invalid scale setting' );
}
foreach ( array(-1, 1.5, 9, 'CSS') as $rank ) {
    $bad = $scaled; $bad['typography']['h1']['rank'] = $rank;
    mts_assert( is_wp_error(MTS_Project::validate($bad)), 'Reject invalid rank' );
}
$bad = $scaled; $bad['typography']['h1']['rank'] = 8;
mts_assert( is_wp_error(MTS_Project::validate($bad)), 'Reject oversized computed sizes without silently clamping' );
$legacy2 = $legacy; $legacy2['version'] = 2; $legacy2['grid'] = array('base'=>8,'linked'=>true);
$migrated2 = MTS_Project::validate($legacy2);
mts_assert( false === $migrated2['typography']['h2']['scaleLinked'] && $legacy2['typography']['h2']['size'] == $migrated2['typography']['h2']['size'], 'Version two draft preserves each size as an override' );
mts_assert( count($json['settings']['typography']['fontSizes']) === 5, 'Five native WordPress size presets exported' );


$context = MTS_Project::defaults();
mts_assert( array( 'heading_body'=>1.5, 'body_heading'=>4.0, 'body_body'=>2.0, 'heading_heading'=>2.0 ) == $context['relations'], 'Default relationships separate groups from their content' );
$context_css = MTS_Project::rhythm_css($context);
mts_assert( false !== strpos($context_css,':is(h1,h2,h3,h4,h5,h6)+p{margin-block-start:0.75rem;}'), 'Heading to paragraph exports a 12px gap' );
mts_assert( false !== strpos($context_css,'p+:is(h1,h2,h3,h4,h5,h6){margin-block-start:2rem;}'), 'Paragraph to heading exports a 32px gap' );
mts_assert( false !== strpos($context_css,'p+p{margin-block-start:1rem;}'), 'Paragraph pairs export a 16px gap' );
$legacy_context = $context; $legacy_context['version']=3; unset($legacy_context['relations'], $legacy_context['rhythmMode']);
foreach($legacy_context['spacing'] as &$old_space)unset($old_space['override']);unset($old_space);
$legacy_context['spacing']['h2']['after']=3;
$context_migrated=MTS_Project::validate($legacy_context);
mts_assert( $context_migrated['spacing']['h2']['override'] && !$context_migrated['spacing']['body']['override'], 'Migration preserves deliberate nondefault spacing and replaces generic 16px gaps' );
mts_assert( false !== strpos(MTS_Project::rhythm_css($context_migrated),'h2+:is(h1,h2,h3,h4,h5,h6,p){margin-block-start:1.5rem;}'), 'Legacy spacing exceptions are exported after contextual rules' );
foreach(array(-1,33,'CSS') as $invalid_gap){$bad=$context;$bad['relations']['heading_body']=$invalid_gap;mts_assert(is_wp_error(MTS_Project::validate($bad)),'Reject invalid contextual gap');}
$bad=$context;unset($bad['relations']['body_heading']);mts_assert(is_wp_error(MTS_Project::validate($bad)),'Reject incomplete relational settings');
mts_assert( 10 === count(array_filter(parse_blocks(MTS_Project::specimen()),function($block){return in_array($block['blockName'],array('core/heading','core/paragraph'),true);})), 'Specimen demonstrates all four relationship types' );
mts_assert( false === strpos($response['html'],'mts-baseline') && false === strpos($response['html'],'mts-line-guides'), 'Precision lines removed from preview' );


$per_level = MTS_Project::defaults(); $per_level['rhythmMode'] = 'custom';
$per_level['headingGaps']['h1'] = array('before'=>6,'after'=>2);
$per_level['headingGaps']['h2'] = array('before'=>4.5,'after'=>1.5);
$validated_levels = MTS_Project::validate($per_level);
mts_assert( !is_wp_error($validated_levels) && 4.5 === $validated_levels['headingGaps']['h2']['before'], 'Per-level gaps are validated independently' );
$level_css = MTS_Project::rhythm_css($validated_levels);
mts_assert( false !== strpos($level_css,'p+h2{margin-block-start:2.25rem;}'), 'Export includes distinct 36px spacing before H2' );
mts_assert( false !== strpos($level_css,'h1+p{margin-block-start:1rem;}'), 'Export includes distinct 16px spacing after H1' );
mts_assert( false === strpos($level_css,'h1:first-child{margin-block-start:'), 'No new margin is added before a first H1' );
foreach(array(-1,33,'CSS') as $bad_value){$bad=$per_level;$bad['headingGaps']['h1']['after']=$bad_value;mts_assert(is_wp_error(MTS_Project::validate($bad)),'Reject invalid per-level gap');}
$bad=$per_level;unset($bad['headingGaps']['h3']);mts_assert(is_wp_error(MTS_Project::validate($bad)),'Reject missing heading gap level');
$old_gaps=$per_level;unset($old_gaps['headingGaps'],$old_gaps['suggestionBasis'],$old_gaps['rhythmMode']);$old_gaps['relations']['body_heading']=5;$old_gaps['version']=4;
$imported=MTS_Project::validate($old_gaps);
mts_assert( null === $imported['headingGaps']['h1']['before'] && $imported['relations'] == $old_gaps['relations'], 'Old projects keep their effective spacing until suggestions are applied' );
$per_level['suggestionBasis']='[1,1,1.25,8,true]';
mts_assert('[1,1,1.25,8,true]' === MTS_Project::validate($per_level)['suggestionBasis'],'Suggestion snapshot survives server validation');

$inherit = MTS_Project::defaults();
mts_assert( 16 === $inherit['version'] && 'system' === $inherit['defaultFont'], 'Default project has a global font' );
mts_assert( array( 'inherit' ) === array_values( array_unique( array_column( $inherit['typography'], 'font' ) ) ), 'All new typography follows global font' );
$inherit['defaultFont'] = 'serif';
$inherited_json = MTS_Project::theme_json( $inherit );
mts_assert( 'var:preset|font-family|serif' === $inherited_json['styles']['typography']['fontFamily'], 'Global family sets theme root' );
mts_assert( 'var:preset|font-family|serif' === ($inherited_json['styles']['elements']['h1']['typography']['fontFamily'] ?? $inherited_json['styles']['typography']['fontFamily']) && 'var:preset|font-family|serif' === ($inherited_json['styles']['blocks']['core/paragraph']['typography']['fontFamily'] ?? $inherited_json['styles']['typography']['fontFamily']), 'Heading and paragraph resolve to the global family in export' );
$inherit['typography']['h1']['font'] = 'mono';
$inherit['typography']['body']['font'] = 'cursive';
$inherit['defaultFont'] = 'sans';
$inherited_json = MTS_Project::theme_json( $inherit );
mts_assert( 'var:preset|font-family|mono' === $inherited_json['styles']['elements']['h1']['typography']['fontFamily'], 'Explicit heading family survives global change' );
mts_assert( 'var:preset|font-family|cursive' === $inherited_json['styles']['blocks']['core/paragraph']['typography']['fontFamily'], 'Explicit paragraph family survives global change' );
mts_assert( 'var:preset|font-family|sans' === $inherited_json['styles']['typography']['fontFamily'] && 'var:preset|font-family|sans' === ($inherited_json['styles']['elements']['h2']['typography']['fontFamily'] ?? $inherited_json['styles']['typography']['fontFamily']), 'Paragraph override does not redefine global or inherited headings' );
$inherit['typography']['h1']['font'] = 'inherit';
mts_assert( 'var:preset|font-family|sans' === (MTS_Project::theme_json( $inherit )['styles']['elements']['h1']['typography']['fontFamily'] ?? MTS_Project::theme_json( $inherit )['styles']['typography']['fontFamily']), 'Returning a heading to default follows the global font' );
foreach ( array( null, array(), 'inherit', 'invalid-css;' ) as $font ) {
    $bad = $inherit; $bad['defaultFont'] = $font;
    mts_assert( is_wp_error( MTS_Project::validate( $bad ) ), 'Reject invalid global family' );
}
$old = MTS_Project::defaults(); unset( $old['defaultFont'] ); $old['version'] = 5;
foreach ( $old['typography'] as &$item ) { $item['font'] = 'serif'; } unset( $item );
$old['typography']['h1']['font'] = 'mono';
$migration = MTS_Project::validate( $old );
mts_assert( 'serif' === $migration['defaultFont'] && 'inherit' === $migration['typography']['body']['font'] && 'inherit' === $migration['typography']['h2']['font'], 'Old draft adopts paragraph font as default and links matching levels' );
mts_assert( 'mono' === $migration['typography']['h1']['font'] && $old['spacing'] == $migration['spacing'] && $old['scale'] == $migration['scale'], 'Migration preserves differing families and other settings' );
$inherit['defaultFont'] = 'wp-font-999999';
mts_assert( ! is_wp_error( MTS_Project::validate( $inherit ) ) && is_wp_error( MTS_Fonts::prepare( $inherit, 'preview' ) ), 'Missing global family preserves draft and reports an explicit rendering error' );

$unified = MTS_Project::defaults();
mts_assert( 'recommended' === $unified['rhythmMode'] && 2.0 === (float) $unified['headingGaps']['h1']['after'] && 4.5 === (float) $unified['headingGaps']['h2']['before'], 'Defaults are the actual per-title recommended rhythm' );
mts_assert( $unified == MTS_Project::apply_recommended( $unified ), 'Default rhythm and return-to-recommended use one calculation' );
$unified['scale']['ratio'] = 1.5;
$larger = MTS_Project::validate( $unified );
mts_assert( 13.5 === (float) $larger['headingGaps']['h1']['before'] && 3.0 === (float) $larger['headingGaps']['h1']['after'], 'Recommended mode follows changed scale on server' );
$custom = $larger; $custom['rhythmMode'] = 'custom'; $custom['headingGaps']['h1']['after'] = 2.5; $custom['scale']['ratio'] = 1.25;
$kept = MTS_Project::validate( $custom );
mts_assert( 'custom' === $kept['rhythmMode'] && 2.5 === $kept['headingGaps']['h1']['after'] && 13.5 === $kept['headingGaps']['h1']['before'], 'Custom rhythm survives typography changes' );
$legacy_fixed = MTS_Project::defaults(); unset( $legacy_fixed['rhythmMode'] ); $legacy_fixed['version'] = 6; $legacy_fixed['relations'] = MTS_Project::relation_defaults(); $legacy_fixed['headingGaps'] = MTS_Project::heading_gap_defaults();
$adopted = MTS_Project::validate( $legacy_fixed );
mts_assert( 'recommended' === $adopted['rhythmMode'] && $adopted['headingGaps'] == MTS_Project::defaults()['headingGaps'], 'Old untouched fixed profile becomes the recommended default' );
$legacy_fixed['headingGaps']['h1']['after'] = 2.5;
$preserved = MTS_Project::validate( $legacy_fixed );
mts_assert( 'custom' === $preserved['rhythmMode'] && 2.5 === $preserved['headingGaps']['h1']['after'], 'Old per-level customization is preserved' );
$legacy_applied = MTS_Project::defaults(); unset( $legacy_applied['rhythmMode'] );
mts_assert( 'recommended' === MTS_Project::validate( $legacy_applied )['rhythmMode'], 'Old applied recommendations become linked recommendations' );
foreach ( array( null, true, 'fixed', array() ) as $mode ) { $bad = $unified; $bad['rhythmMode'] = $mode; mts_assert( is_wp_error( MTS_Project::validate( $bad ) ), 'Reject invalid rhythm mode' ); }
$css = MTS_Project::rhythm_css( MTS_Project::defaults() );
mts_assert( false !== strpos( $css, 'p+h2{margin-block-start:2.25rem;}' ) && false !== strpos( $css, 'h1+p{margin-block-start:1rem;}' ), 'Default export contains applied 36px-before-H2 and 16px-after-H1 values' );

foreach ( array( 4, 8, 10, 32 ) as $unit ) {
    $spaced = MTS_Project::defaults(); $spaced['grid']['base'] = $unit;
    $spaced = MTS_Project::validate( $spaced );
    $exported_spacing = MTS_Project::theme_json( $spaced )['settings']['spacing'];
    mts_assert( 5 === count( $exported_spacing['spacingSizes'] ), 'Exactly five spacing presets for grid ' . $unit );
    mts_assert( array( __( 'Extra small', 'minimal-theme-studio' ), __( 'Small', 'minimal-theme-studio' ), __( 'Medium', 'minimal-theme-studio' ), __( 'Large', 'minimal-theme-studio' ), __( 'Extra large', 'minimal-theme-studio' ) ) === array_column( $exported_spacing['spacingSizes'], 'name' ), 'Five ordered native spacing labels' );
    $px = array_map( static function ( $preset ) { return (float) $preset['size'] * 16; }, $exported_spacing['spacingSizes'] );
    mts_assert( array_map( static function ( $factor ) use ( $unit ) { return (float) ( $unit * $factor ); }, array( 1, 2, 3, 4, 8 ) ) === $px, 'Spacing sizes use selected unit times 1, 2, 3, 4 and 8' );
    mts_assert( false === $exported_spacing['defaultSpacingSizes'] && ! isset( $exported_spacing['spacingScale'] ), 'Core choices disabled and no additional theme scale generated' );
    mts_assert( $exported_spacing['margin'] && $exported_spacing['padding'] && $exported_spacing['blockGap'], 'Margin, padding and gap controls are enabled' );
}
$native = clone WP_Theme_JSON_Resolver::get_core_data();
$native->merge( new WP_Theme_JSON( MTS_Project::theme_json( MTS_Project::defaults() ), 'theme' ) );
$native_css = $native->get_stylesheet();
mts_assert( false !== strpos( $native_css, '--wp--preset--spacing--50: 1.5rem' ) && false !== strpos( $native_css, '--wp--preset--spacing--70: 4rem' ), 'Native WordPress generates 24px and 64px spacing variables' );
mts_assert( false === $native->get_settings()['spacing']['defaultSpacingSizes'] && 5 === count( $native->get_settings()['spacing']['spacingSizes']['theme'] ), 'Native settings expose only five theme presets with default choices disabled' );

wp_set_current_user( 0 );
mts_assert( ! MTS_Plugin::allowed(), 'Anonymous access denied' );
$zip_path = MTS_Exporter::archive( $project );
mts_assert( ! is_wp_error( $zip_path ), 'Build export ZIP' );
$zip = new ZipArchive();
$zip->open( $zip_path );
$prefix = MTS_Project::slug( $project ) . '/';
foreach ( $files as $path => $contents ) {
    mts_assert( $contents === $zip->getFromName( $prefix . $path ), 'ZIP byte equality: ' . $path );
}
$zip->close();
unlink( $zip_path );
echo "$checks checks passed.\n";
