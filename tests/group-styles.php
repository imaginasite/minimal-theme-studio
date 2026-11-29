<?php
/** Disposable WordPress only. WP_ROOT=... php tests/group-styles.php */
require getenv( 'WP_ROOT' ) . '/wp-load.php';

function group_check( $result, $label ) {
    if ( is_wp_error( $result ) ) { throw new RuntimeException( $label . ': ' . $result->get_error_message() ); }
    if ( ! $result ) { throw new RuntimeException( $label ); }
    echo "PASS $label\n";
}

$base = MTS_Project::defaults();
$legacy = $base;
unset( $legacy['design']['extraStyles']['section'], $legacy['design']['extraStyles']['card'] );
group_check( MTS_Project::validate( $legacy ) === MTS_Project::validate( $base ), 'Old projects gain two empty families' );
group_check( MTS_Charts::signature( $legacy ) === MTS_Charts::signature( $base ), 'Existing design preset signatures stay valid' );
$baseline = MTS_Project::theme_json( $base );

$studio = array(
    'createStyles' => array(
        array( 'type' => 'section', 'slug' => 'featured', 'name' => 'Featured' ),
        array( 'type' => 'card', 'slug' => 'featured', 'name' => 'Featured' ),
        array( 'type' => 'card', 'slug' => 'empty', 'name' => 'Inherited' ),
    ),
    'elements' => array(
        'section--featured' => array( 'normal' => array(
            'color' => array( 'background' => 'var:preset|color|contrast', 'text' => 'var:preset|color|base' ),
            'spacing' => array( 'padding' => array( 'top' => 'var:preset|spacing|60' ), 'blockGap' => 'var:preset|spacing|40' ),
        ) ),
        'section-headings--featured' => array( 'normal' => array( 'color' => array( 'text' => '#eedd99' ) ) ),
        'section-links--featured' => array( 'normal' => array( 'color' => array( 'text' => '#eeccaa' ) ) ),
        'card--featured' => array( 'normal' => array(
            'color' => array( 'background' => 'var:preset|color|accent-2', 'text' => 'var:preset|color|contrast' ),
            'border' => array( 'radius' => '8px', 'width' => '1px', 'color' => 'var:preset|color|accent-3' ),
            'spacing' => array( 'padding' => 'var:preset|spacing|50' ),
            'shadow' => 'var:preset|shadow|' . $base['design']['shadows'][0]['slug'],
        ) ),
        'card-headings--featured' => array( 'normal' => array( 'color' => array( 'text' => '#345678' ), 'typography' => array( 'fontFamily' => 'var:preset|font-family|serif' ) ) ),
        'card-buttons--featured' => array( 'normal' => array( 'color' => array( 'background' => '#675483', 'text' => '#ffffff' ) ) ),
    ),
);
$ai = MTS_Chat::response( $base, wp_json_encode( array( 'summary' => 'Named section and cards', 'studio' => $studio ) ) );
group_check( $ai, 'The assistant creates and configures multiple parts in one proposal' );
$project = $ai['project'];
group_check( MTS_Project::validate( $project ) === $project, 'Named styles round trip' );
group_check( array_column( $project['design']['canvas'], 'type' ) === array( 'section', 'card', 'card' ), 'One example per creation is appended in order' );
group_check( empty( $project['design']['styles']['card--empty'] ), 'Creation does not materialize inherited values' );
group_check( ! isset( $project['design']['styles']['section--featured']['normal']['paddingSides']['left'] ), 'Omitted sides inherit in a partial padding edit' );
group_check( MTS_Project::theme_json( $project )['styles']['blocks'] === $baseline['styles']['blocks'], 'No global block style changes' );
group_check( MTS_Charts::apply( $project, 'editorial' )['design']['styles']['section--featured']['normal']['background'] === 'palette:contrast', 'Changing preset preserves existing linked roles' );

$files = MTS_Exporter::files( $project );
group_check( $files, 'Export succeeds' );
$section = json_decode( $files['styles/mts-section-featured.json'], true );
$card = json_decode( $files['styles/mts-card-featured.json'], true );
group_check( $section['blockTypes'] === array( 'core/group' ) && $card['blockTypes'] === $section['blockTypes'] && $section['slug'] !== $card['slug'], 'Both families use independent native Group style slugs' );
group_check( $section['styles']['spacing']['padding'] === array( 'top' => 'var:preset|spacing|60' ) && $section['styles']['spacing']['blockGap'] === 'var:preset|spacing|40', 'Export preserves sparse spacing and uses project presets' );
group_check( $card['styles']['blocks']['core/heading']['typography']['fontFamily'] === 'var:preset|font-family|serif' && ! isset( $card['styles']['blocks']['core/heading']['typography']['fontSize'] ), 'Part font preset leaves the scale and responsive size intact' );
group_check( $section['styles']['blocks']['core/paragraph']['color']['text'] === 'inherit' && ! isset( $card['styles']['blocks']['core/paragraph']['typography'] ), 'Container foreground reaches text without overriding typography' );
group_check( $card['styles']['elements']['button']['color']['background'] === '#675483' && $section['styles']['elements']['link']['color']['text'] === '#eeccaa', 'Links and buttons receive independent WordPress element styles' );
group_check( strpos( $files['templates/typography.html'], MTS_Elements::image_placeholder() ) !== false && ! preg_grep( '~^assets/images/~', array_keys( $files ) ) && strpos( implode( '', $files ), 'chart-images/standard.webp' ) === false, 'The card demo image never enters the theme export' );

$preview = MTS_Design::specimen( $project, array( 'mode' => 'preview' ) );
group_check( strpos( $preview, 'chart-images/standard.webp' ) !== false && strpos( $preview, 'is-style-mts-card-featured' ) !== false, 'Studio renders the styled native example with its preview-only image' );

$selection = array( 'type' => 'card', 'style' => 'featured', 'part' => 'container' );
$scope = MTS_Commands::scope( $project, $selection );
group_check( $scope, 'Named group style has an inspector command scope' );
group_check( $scope['parts']['headings']['target'] === 'card-headings--featured' && isset( MTS_Commands::context( $project, $scope )['parts']['buttons'] ), 'Inspector exposes the same five editable parts' );
$variant_schema = MTS_Parameter_Schema::read( $project, 'design.styles.card--featured', MTS_Abilities::changes_schema() );
group_check( isset( $variant_schema['schema']['properties']['normal']['properties']['gap'] ) && ! isset( $variant_schema['schema']['properties']['normal']['properties']['font'] ), 'Parameter discovery matches the editable container controls' );
$scoped_context = MTS_Theme_Patch::context( $base, 'Add a new card' );
group_check( isset( $scoped_context['sharedStyleSchema']['properties']['typography'], $scoped_context['overview']['groupStyles']['parts']['buttons'] ), 'The assistant receives the group contract before any variant exists' );
$command = array( 'selection' => $selection, 'edits' => array(
    array( 'part' => 'headings', 'state' => 'normal', 'values' => array( 'text' => null ) ),
    array( 'part' => 'container', 'state' => 'normal', 'values' => array( 'radius' => '12px' ) ),
) );
$command_result = MTS_Commands::apply( $project, $scope, $command['edits'] );
group_check( $command_result, 'Scoped command modifies two parts' );
$next = $command_result['project'];
group_check( ! isset( $next['design']['styles']['card-headings--featured']['normal']['text'] ) && $next['design']['styles']['card--featured']['normal']['radius'] === 12.0, 'Commands clear overrides back to inheritance and keep unrelated values' );

foreach ( array( 'card' => array( 'normal' => array( 'padding' => 2 ) ), 'card--featured' => array( 'normal' => array( 'imageId' => 1 ) ), 'card-links--featured' => array( 'hover' => array( 'weight' => '700' ) ) ) as $key => $value ) {
    $invalid = $project;
    $invalid['design']['styles'][ $key ] = $value;
    group_check( is_wp_error( MTS_Project::validate( $invalid ) ), 'Reject unsupported group override ' . $key );
}

$removed = $project;
$removed['design']['canvas'] = array_slice( $removed['design']['canvas'], 1 );
group_check( isset( MTS_Exporter::files( $removed )['styles/mts-section-featured.json'] ), 'Removing an example keeps the reusable style' );
$removed['design']['extraStyles']['section'] = array();
foreach ( MTS_Styles::base_keys( 'section' ) as $key ) { unset( $removed['design']['styles'][ $key . '--featured' ] ); }
$removed = MTS_Project::validate( $removed );
group_check( $removed, 'Style removal clears the definition and its part properties' );
group_check( ! isset( MTS_Exporter::files( $removed )['styles/mts-section-featured.json'] ), 'Removed style is absent from the theme' );

$previous = get_option( MTS_Abilities::OPTION, null );
$user_before = get_current_user_id();
$user = wp_create_user( 'mts-groups-' . wp_generate_password( 8, false ), wp_generate_password() );
group_check( $user, 'Created an isolated Abilities test user' );
try {
    update_option( MTS_Abilities::OPTION, true );
    wp_set_current_user( $user );
    group_check( is_wp_error( MTS_Abilities::execute( 'list-projects' ) ), 'Abilities respect theme editing permissions' );
    ( new WP_User( $user ) )->add_cap( 'edit_theme_options' );
    wp_set_current_user( 0 );
    wp_set_current_user( $user );
    $record = MTS_Abilities::execute( 'create-project', array( 'name' => 'Group styles test' ) );
    group_check( $record, 'Connected assistant can open a project' );
    $input = array( 'project_id' => $record['id'], 'revision' => $record['revision'], 'studio' => $studio );
    $proposal = wp_get_ability( MTS_Abilities::NS . 'preview-changes' )->execute( $input );
    group_check( $proposal, 'The native preview ability accepts same-proposal creation and part edits' );
    group_check( ! $proposal['saved'] && ! MTS_Projects::open( $record['id'] )['project']['design']['extraStyles']['card'], 'Preview leaves the project unchanged' );
    if ( wp_has_ability( 'mcp-adapter/execute-ability' ) ) {
        $mcp = wp_get_ability( 'mcp-adapter/execute-ability' )->execute( array( 'ability_name' => MTS_Abilities::NS . 'preview-changes', 'parameters' => $input ) );
        group_check( $mcp, 'The MCP adapter resolves the exposed preview ability' );
        group_check( $mcp['success'] && $mcp['data']['project']['design']['extraStyles']['card'] === $proposal['project']['design']['extraStyles']['card'], 'The MCP adapter validates the same group proposal' );
    }
    $update = wp_get_ability( MTS_Abilities::NS . 'update-project' );
    $saved = $update->execute( $input );
    group_check( $saved, 'The native update ability saves the same proposal' );
    group_check( $saved['revision'] === $record['revision'] + 1 && is_wp_error( $update->execute( $input ) ), 'Update uses and increments the current revision' );
} finally {
    if ( null === $previous ) { delete_option( MTS_Abilities::OPTION ); }
    else { update_option( MTS_Abilities::OPTION, $previous ); }
    require_once ABSPATH . 'wp-admin/includes/user.php';
    wp_delete_user( $user );
    wp_set_current_user( $user_before );
}

// Optional fixture for the browser suite. Install only on the disposable site.
$fixture = getenv( 'MTS_GROUP_FIXTURE' );
if ( $fixture ) {
    $inner = MTS_Group_Styles::specimen( $project['design']['canvas'][1], false );
    $local = '<!-- wp:paragraph {"style":{"color":{"text":"#98452c"}}} --><p class="has-text-color" style="color:#98452c">Local block color</p><!-- /wp:paragraph -->';
    $inner = str_replace( '</div><!-- /wp:group -->', $local . '</div><!-- /wp:group -->', $inner );
    $outer = MTS_Group_Styles::specimen( $project['design']['canvas'][0], false );
    $inherited = MTS_Group_Styles::specimen( $project['design']['canvas'][2], false );
    $nested = str_replace( '</div><!-- /wp:group -->', $inner . $inherited . '</div><!-- /wp:group -->', $outer );
    $plain = '<!-- wp:group {"layout":{"type":"default"}} --><div class="wp-block-group"><!-- wp:paragraph --><p>Unstyled group</p><!-- /wp:paragraph --></div><!-- /wp:group -->';
    $archive = MTS_Exporter::archive( $project );
    group_check( $archive, 'Generated an independent theme ZIP for Gutenberg' );
    file_put_contents( $fixture, wp_json_encode( array(
        'zip' => $archive,
        'theme' => MTS_Project::slug( $project ),
        'markup' => $nested . $plain,
    ) ) );
}
