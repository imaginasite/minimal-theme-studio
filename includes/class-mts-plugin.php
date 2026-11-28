<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class MTS_Plugin {
    private static $file;

    public static function boot( $file ) {
        self::$file = $file;
        add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
        add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
        add_filter('rest_pre_dispatch',array(__CLASS__,'limit_request'),10,3);
        add_action( 'admin_post_mts_export', array( __CLASS__, 'download' ) );
    }

    public static function limit_request($result,$server,$request){
        if(null===$result&&(0===strpos($request->get_route(),'/minimal-theme-studio/v1/')||0===strpos($request->get_route(),'/wp-abilities/v1/abilities/minimal-theme-studio/'))&&strlen((string)$request->get_body())>MTS_Limits::PROJECT_BYTES){return MTS_Limits::error(__( 'Request too large. The limit is 1 MB.', 'minimal-theme-studio' ));}
        return $result;
    }

    public static function allowed($request=null) {
        if(!current_user_can('edit_theme_options')){return false;}
        if($request instanceof WP_REST_Request&&strlen((string)$request->get_body())>MTS_Limits::PROJECT_BYTES){return MTS_Limits::error(__( 'Request too large. The limit is 1 MB.', 'minimal-theme-studio' ));}
        return true;
    }

    public static function menu() {
        add_options_page('Minimal Theme Studio','Minimal Theme Studio','manage_options','minimal-theme-studio-settings',array('MTS_Settings','page'));
        add_theme_page( 'Minimal Theme Studio', 'Theme Studio', 'edit_theme_options', 'minimal-theme-studio', array( __CLASS__, 'page' ) );
    }

    public static function page() {
        if ( ! self::allowed() ) { return; }
        echo '<div id="mts-root" class="mts-root"><p>' . esc_html__( 'Loading Theme Studio…', 'minimal-theme-studio' ) . '</p></div><noscript><p>' . esc_html__( 'JavaScript is required to use this editor.', 'minimal-theme-studio' ) . '</p></noscript>';
    }

    public static function assets( $hook ) {
        if('settings_page_minimal-theme-studio-settings'===$hook){MTS_Settings::assets(self::$file);return;}
        if ( 'appearance_page_minimal-theme-studio' !== $hook ) { return; }
        wp_enqueue_media();
        wp_enqueue_style( 'wp-components' );
        wp_enqueue_style( 'mts-admin', plugins_url( 'assets/admin.css', self::$file ), array( 'wp-components' ), MTS_VERSION );
        MTS_I18n::enqueue_script('mts-icons',plugins_url('assets/icons-ui.js',self::$file),array('wp-element'),MTS_VERSION,true);
        MTS_I18n::enqueue_script( 'mts-rhythm', plugins_url( 'assets/rhythm.js', self::$file ), array(), MTS_VERSION, true );
        MTS_I18n::enqueue_script('mts-flow',plugins_url('assets/flow.js',self::$file),array('mts-rhythm'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-spacing-ui',plugins_url('assets/spacing-ui.js',self::$file),array('wp-element','wp-components','mts-inspector-ui','mts-flow'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-history',plugins_url('assets/history.js',self::$file),array(),MTS_VERSION,true);
        MTS_I18n::enqueue_script( 'mts-panels', plugins_url( 'assets/panels.js', self::$file ), array( 'wp-element', 'wp-components' ), MTS_VERSION, true );
        MTS_I18n::enqueue_script('mts-adaptation',plugins_url('assets/adaptation.js',self::$file),array('wp-element','wp-components','mts-panels'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-inspector-ui',plugins_url('assets/inspector-ui.js',self::$file),array('wp-element','wp-components','mts-icons'),MTS_VERSION,true);
        MTS_I18n::enqueue_script( 'mts-effects-ui', plugins_url( 'assets/effects-ui.js', self::$file ), array( 'wp-element', 'wp-components', 'mts-panels', 'mts-inspector-ui','mts-spacing-ui' ), MTS_VERSION, true );
        MTS_I18n::enqueue_script( 'mts-image-ui', plugins_url( 'assets/image-ui.js', self::$file ), array( 'wp-element', 'wp-components', 'mts-panels', 'mts-inspector-ui', 'media-views' ), MTS_VERSION, true );
        MTS_I18n::enqueue_script('mts-text-examples',plugins_url('assets/text-examples.js',self::$file),array('wp-element','wp-components','mts-icons'),MTS_VERSION,true);
        MTS_I18n::enqueue_script( 'mts-styles-ui', plugins_url( 'assets/styles-ui.js', self::$file ), array( 'wp-element', 'wp-components', 'mts-panels','mts-text-examples' ), MTS_VERSION, true );
        MTS_I18n::enqueue_script('mts-global-styles',plugins_url('assets/global-styles.js',self::$file),array('wp-element','wp-components','mts-panels'),MTS_VERSION,true);
        MTS_I18n::enqueue_script( 'mts-design-ui', plugins_url( 'assets/design-ui.js', self::$file ), array( 'wp-element', 'wp-components', 'mts-effects-ui', 'mts-image-ui', 'mts-styles-ui', 'mts-global-styles' ), MTS_VERSION, true );
        MTS_I18n::enqueue_script( 'mts-layout-ui', plugins_url( 'assets/layout-ui.js', self::$file ), array( 'wp-element', 'wp-components', 'mts-panels' ), MTS_VERSION, true );
        MTS_I18n::enqueue_script('mts-projects-ui',plugins_url('assets/projects-ui.js',self::$file),array('wp-element','wp-components','wp-api-fetch'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-charts',plugins_url('assets/charts-ui.js',self::$file),array('wp-element','wp-components','wp-api-fetch','mts-rhythm'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-preview-assets',plugins_url('assets/preview-assets.js',self::$file),array(),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-abilities-ui',plugins_url('assets/abilities-ui.js',self::$file),array('wp-element','wp-components','wp-api-fetch','mts-panels'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-chat-ui',plugins_url('assets/chat-ui.js',self::$file),array('wp-element','wp-components','wp-api-fetch','media-views'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-commands',plugins_url('assets/commands-ui.js',self::$file),array('wp-element','wp-components','wp-api-fetch'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-background-ui',plugins_url('assets/background-ui.js',self::$file),array('mts-design-ui','mts-image-ui'),MTS_VERSION,true);
        MTS_I18n::enqueue_script( 'mts-app', plugins_url( 'assets/app.js', self::$file ), array( 'wp-element', 'wp-components', 'wp-api-fetch', 'mts-background-ui', 'mts-rhythm', 'mts-history','mts-icons', 'mts-preview-assets','mts-abilities-ui','mts-chat-ui','mts-commands', 'mts-design-ui', 'mts-layout-ui', 'mts-projects-ui', 'mts-adaptation', 'mts-charts' ), MTS_VERSION, true );
        MTS_Fonts::enqueue_samples(self::$file);
        $projects=MTS_Projects::listing();
        $saved = MTS_Project::defaults();
        $project = MTS_Project::validate( $saved );
        $image_project=is_wp_error($project)?MTS_Project::defaults():$project;
        $images=MTS_Images::metadata($image_project);
        wp_add_inline_script( 'mts-app', 'window.MTS_CONFIG = ' . wp_json_encode( array(
            'settingsUrl'=>admin_url('options-general.php?page=minimal-theme-studio-settings'),'canConfigure'=>current_user_can('manage_options'),'version' => MTS_VERSION,'ai'=>MTS_Abilities::status(),'chat'=>MTS_Chat::status(),
            'charts'=>MTS_Charts::catalogue(),'paletteRoles'=>MTS_Color_Demo::roles(),
            'hierarchies'=>MTS_Hierarchy::catalogue(),
            'editorOptions'=>MTS_Editor_Options::catalogue(),
            'defaultShadowNames'=>MTS_Effects::default_shadow_names(),
            'cssFunctions'=>MTS_Effects::css_functions(),
            'limits'=>array('imageBytes'=>MTS_Limits::IMAGE_BYTES,'svgBytes'=>MTS_Limits::SVG_BYTES,'projectBytes'=>MTS_Limits::PROJECT_BYTES),
            'specimens'=>MTS_Specimens::options(),
            'projects' => $projects,'projectLimit'=>MTS_Projects::MAX_PROJECTS,
            'textSamples'=>MTS_Styles::text_tags(),
            'images' => $images,
            'project' => is_wp_error( $project ) ? MTS_Project::defaults() : $project,
            'defaults' => MTS_Project::defaults(),
            'fonts' => MTS_Project::fonts(),
            'fontsUrl' => admin_url( is_file( ABSPATH . 'wp-admin/font-library.php' ) ? 'font-library.php' : 'site-editor.php' ),
            'restNonce' => wp_create_nonce( 'wp_rest' ),
            'exportNonce' => wp_create_nonce( 'mts_export' ),
            'exportUrl' => admin_url( 'admin-post.php' ),
            'zipAvailable' => class_exists( 'ZipArchive' ),
            'canInstall'=>current_user_can('install_themes'),
            'capabilities' => array( 'tabs' => WP_Block_Type_Registry::get_instance()->is_registered( 'core/tabs' ), 'accordion' => WP_Block_Type_Registry::get_instance()->is_registered( 'core/accordion' ) ),
        ) ) . ';', 'before' );
    }

    public static function routes() {
        register_rest_route('minimal-theme-studio/v1','/tool-settings',array('methods'=>'POST','callback'=>array('MTS_Settings','save'),'permission_callback'=>static function(){return current_user_can('manage_options');}));
        register_rest_route('minimal-theme-studio/v1','/ai-settings',array('methods'=>'POST','callback'=>array('MTS_Abilities','settings'),'permission_callback'=>static function(){return current_user_can('manage_options');}));
        foreach ( array( 'preview', 'project', 'projects', 'chart', 'install', 'chat', 'command' ) as $route ) {
            register_rest_route( 'minimal-theme-studio/v1', '/' . $route, array(
                'methods' => 'POST',
                'callback' => array( __CLASS__, $route ),
                'permission_callback' => array( __CLASS__, 'allowed' ),
            ) );
        }
    }

    public static function command($request){return MTS_Commands::run($request);}

    public static function chat($request){return MTS_Chat::run($request);}

    public static function install($request){return MTS_Installer::dispatch($request->get_json_params());}

    public static function projects($request) {
        $data=$request->get_json_params();
        return is_array($data)?MTS_Projects::action($data):new WP_Error('mts_projects',__( 'Invalid request.', 'minimal-theme-studio' ),array('status'=>400));
    }
    public static function chart($request) {
        $data=$request->get_json_params();if(!is_array($data)){return new WP_Error('mts_chart',__( 'Invalid request.', 'minimal-theme-studio' ),array('status'=>400));}
        $project=MTS_Charts::apply($data['project']??null,$data['chart']??'');
        if (is_wp_error($project)) { return $project; }
        $installed = MTS_Fonts::install_for_project($project);
        return is_wp_error($installed) ? $installed : array('project'=>$project);
    }
    public static function project( $request ) {
        $data=$request->get_json_params();
        return MTS_Projects::save($data['id']??'', $data['project']??null, $data['revision']??null);
    }

    private static function preview_stylesheet() {
        // Give the iframe its own handle without changing the page's style queue.
        $styles = clone wp_styles();
        $styles->do_concat = false;
        $handle = 'mts-preview-block-library';
        $styles->add( $handle, includes_url( 'css/dist/block-library/style.min.css' ) );
        ob_start();
        $styles->do_item( $handle );
        return ob_get_clean();
    }

    public static function preview( $request ) {
        $project = MTS_Project::validate( $request->get_json_params() );
        if ( is_wp_error( $project ) ) { return $project; }
        $fonts = MTS_Fonts::prepare( $project, 'preview' );
        if ( is_wp_error( $fonts ) ) { return $fonts; }
        $images=MTS_Images::prepare($project);if(is_wp_error($images)){return $images;}
        // Core + project only: never merge the active theme or user Global Styles.
        $engine = clone WP_Theme_JSON_Resolver::get_core_data();
        $engine->merge( new WP_Theme_JSON( MTS_Project::theme_json( $project, $fonts, $images ), 'theme' ) );
        $css = $engine->get_stylesheet();
        $channel = wp_generate_uuid4();
        $preview_edges=MTS_Layout::spacing($project)['padding'];
        $preview_gutters='body{--mts-demo-gap:var(--wp--preset--spacing--'.MTS_Layout::spacing_slug(MTS_Layout::value($project)['gutter']).');--mts-preview-edge-left:'.$preview_edges['left'].';--mts-preview-edge-right:'.$preview_edges['right'].';}';
        $mode=in_array($request->get_param('mode'),array('workshop','colors'),true)?$request->get_param('mode'):'page';
        $demo_items='colors'===$mode?MTS_Color_Demo::items($project):('page'===$mode?MTS_Demo::items($project):array(array('id'=>'demo-type-separator','type'=>'separator','style'=>'')));
        $workshop=$project;$workshop['design']['canvas']=array_values(array_filter($project['design']['canvas'],static function($item){return !in_array($item['type'],MTS_Demo::text_types(),true);}));
        $separator=$project;$separator['design']['canvas']=array(array('id'=>'demo-type-separator','type'=>'separator','style'=>''));
        $preview_content='colors'===$mode?MTS_Color_Demo::html($project,$images):MTS_Demo::comparison($project,$images).('page'===$mode?MTS_Demo::html($project,$images):'<div class="mts-workshop-preview is-layout-flow">'.MTS_Design::specimen($separator,$images).MTS_Design::specimen($workshop,$images).'</div>');
        $preview_config = array( 'mode'=>$mode,'demoItems'=>$demo_items,'channel' => $channel, 'project' => $project, 'specimens' => MTS_Specimens::catalogue(), 'translations' => MTS_I18n::preview_messages( self::$file ) );
        $html = '<!doctype html><html lang="' . esc_attr( MTS_I18n::locale() ) . '" data-mts-mode="' . $mode . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . esc_html__( 'Typography preview', 'minimal-theme-studio' ) . '</title>' .
            self::preview_stylesheet() .
            MTS_Fonts::preview_styles( $fonts ) .
            '<style>' . $css . MTS_Project::rhythm_css( $project ) . MTS_Design::css( $project, true, $images ) . MTS_Forms::css($project,true) . MTS_Motion::css($project) . MTS_Background::css($project,$images) . '</style>' .
            '<style>' . file_get_contents( dirname( __DIR__ ) . '/assets/preview.css' ) . $preview_gutters . '</style></head><body><div class="wp-site-blocks">' .
            do_blocks( MTS_Project::wrap(  $preview_content, $project ) ) . '</div>' .
            '<script>window.MTS_PREVIEW=' . wp_json_encode( $preview_config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';</script><script>' .
            file_get_contents( dirname( __DIR__ ) . '/assets/rhythm.js' ) . file_get_contents( dirname( __DIR__ ) . '/assets/flow.js' ) . file_get_contents( dirname( __DIR__ ) . '/assets/adaptation.js' ) . file_get_contents( dirname( __DIR__ ) . '/assets/text-metrics.js' ) . file_get_contents( dirname( __DIR__ ) . '/assets/preview.js' ) . MTS_Motion::script($project) . '</script></body></html>';
        if(strlen($html)>MTS_Limits::PREVIEW_HTML_BYTES){return MTS_Limits::error(__( 'Preview is too large. Use fewer media files or fonts.', 'minimal-theme-studio' ));}
        return rest_ensure_response( MTS_Preview_Assets::response($html,$request->get_header('X-MTS-Assets')) + array( 'slug' => MTS_Project::slug( $project ), 'channel' => $channel, 'demoItems'=>$demo_items ) );
    }

    public static function download() {
        if ( ! self::allowed() ) { wp_die( esc_html__( 'Access denied.', 'minimal-theme-studio' ), '', array( 'response' => 403 ) ); }
        check_admin_referer( 'mts_export' );
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Decode the JSON intact so the project validator can check each field.
        $raw = isset( $_POST['project'] ) && is_string( $_POST['project'] ) ? wp_unslash( $_POST['project'] ) : '';
        if ( strlen( $raw ) > MTS_Limits::PROJECT_BYTES ) { wp_die( esc_html__( 'Project too large.', 'minimal-theme-studio' ), '', array( 'response' => 400 ) ); }
        $project = MTS_Project::validate( json_decode( $raw, true ) );
        if ( is_wp_error( $project ) ) { wp_die( esc_html( $project->get_error_message() ), '', array( 'response' => 400 ) ); }
        $path = MTS_Exporter::archive( $project );
        if ( is_wp_error( $path ) ) { wp_die( esc_html( $path->get_error_message() ), '', array( 'response' => 500 ) ); }
        while ( ob_get_level() ) { ob_end_clean(); }
        nocache_headers();
        header( 'Content-Type: application/zip' );
        header( 'Content-Disposition: attachment; filename="' . MTS_Project::slug( $project ) . '.zip"' );
        header( 'Content-Length: ' . filesize( $path ) );
        readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
        wp_delete_file( $path );
        exit;
    }
}
