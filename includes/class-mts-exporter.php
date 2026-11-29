<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class MTS_Exporter {
    public static function files( $project ) {
        $fonts = MTS_Fonts::prepare( $project, 'export' );
        if ( is_wp_error( $fonts ) ) { return $fonts; }
        $images=MTS_Images::prepare($project,'export');if(is_wp_error($images)){return $images;}
        $theme=MTS_Project::theme_json($project,$fonts,$images);
        $theme['styles']['css']=self::site_css($theme,$project,$images);
        $name = str_replace( array( '*/', "\r", "\n" ), '', $project['name'] );
        $slug = MTS_Project::slug( $project );
        $minimum = MTS_Design::minimum( $project );
        $info=MTS_Project::theme_info($project['themeInfo']??array());if(is_wp_error($info))return $info;
        $headers=array('Theme Name'=>$name,'Theme URI'=>$info['themeUri'],'Description'=>$info['description'],'Author'=>$info['author'],'Author URI'=>$info['authorUri'],'Version'=>$info['themeVersion'],'Requires at least'=>$minimum,'Requires PHP'=>'7.4','License'=>$info['license'],'License URI'=>$info['licenseUri'],'Text Domain'=>$slug);
        $header="/*\n";
        foreach($headers as $key=>$value){if($value!=='')$header.=$key.': '.str_replace(array('/*','*/',"\r","\n"),array('','',' ',' '),$value)."\n";}
        $header.="*/\n";
        $loop = '<!-- wp:query {"queryId":0,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title {"isLink":true} /--><!-- wp:post-excerpt /--><!-- /wp:post-template --><!-- wp:query-pagination --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination --><!-- wp:query-no-results --><!-- wp:paragraph --><p>' . esc_html__( 'No posts to display.', 'minimal-theme-studio' ) . '</p><!-- /wp:paragraph --><!-- /wp:query-no-results --></div><!-- /wp:query -->';
        $single = '<!-- wp:post-title {"level":1} /--><!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->';
        $screenshot=MTS_Images::screenshot($project['themeInfo']['screenshotId']??0);if(is_wp_error($screenshot))return $screenshot;
        $budget=MTS_Limits::total($screenshot+$images['files'],MTS_Limits::EXPORT_IMAGES_BYTES,__( 'Project images', 'minimal-theme-studio' ));if(is_wp_error($budget))return $budget;
        $budget=MTS_Limits::total($screenshot+$fonts['files']+$images['files'],MTS_Limits::ASSETS_BYTES,__( 'Theme assets', 'minimal-theme-studio' ));if(is_wp_error($budget)){return $budget;}
        return $screenshot + $fonts['files'] + $images['files'] + MTS_Patterns::files($project) + MTS_Adaptation::export_files($project) + MTS_Motion::files($project) + MTS_Styles::editor_files($project) + MTS_Group_Styles::files($project) + self::parts() + array(
            'style.css' => $header,
            'theme.json' => wp_json_encode( $theme, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n",
            'templates/index.html' => self::template( $loop, $project ),
            'templates/single.html' => self::template( $single, $project ),
            'templates/page.html' => self::template( $single, $project ),
            'templates/typography.html' => self::template( MTS_Project::specimen( $project, $images ), $project ),
            'functions.php' => self::bootstrap() . self::image_css_setup($images) . MTS_Adaptation::export_setup($project) . MTS_Design::theme_setup( $project ) . MTS_Group_Styles::setup( $project ) . MTS_Patterns::setup($project) . MTS_Motion::setup($project),
            'README.txt' => self::readme( $name ),
        );
    }

    private static function readme( $name ) {
        $instructions = array(
            __( 'Install this ZIP under Appearance > Themes > Add New.', 'minimal-theme-studio' ),
            __( 'Typography, the palette, and styles are defined in theme.json. Additional CSS is available in theme.json under styles.css and in the Site Editor under Styles > Additional CSS. The theme works independently.', 'minimal-theme-studio' ),
            __( 'Optical H1 alignment is a Studio grid feature. The exported theme uses native heading behavior.', 'minimal-theme-studio' ),
            __( 'The grid guides and handles belong to Studio. Editable patterns are included in patterns/ and appear in the block inserter. FAQ and tab patterns are hidden if their native blocks are unavailable. CSS transitions and smooth scrolling are included in Additional CSS. Optional JavaScript animations add assets/motion.js, loaded in the footer and respecting reduced motion preferences. No external service is required.', 'minimal-theme-studio' ),
            __( 'All exported templates share parts/header.html and parts/footer.html. Edit them under Appearance > Editor > Patterns > Template Parts. The header logo, title, and navigation, and the footer title and tagline use native blocks. Navigation initially shows the page list, which you can replace with a custom menu.', 'minimal-theme-studio' ),
            __( 'The Typography template contains the sample board and any examples you added. Gutenberg uses the list variants registered by the theme. Native tabs require WordPress 7.1 and accordions require WordPress 6.9.', 'minimal-theme-studio' ),
            __( 'System fonts remain local to the visitor’s device. Files for the fonts in use are included in assets/fonts and declared in theme.json. Studio’s bundled fonts keep their SIL OFL licenses under assets/fonts/<family>/OFL.txt.', 'minimal-theme-studio' ),
            __( 'Content width, wide width, site padding, and gutters are defined in theme.json. Wide width can scale fluidly within a maximum.', 'minimal-theme-studio' ),
            __( 'Only media used by project styles is included in assets/images, such as backgrounds, decorative images, bullets, and separators. The Image and Text pattern and Typography template include an empty Image block for you to fill in Gutenberg. The explicitly selected theme thumbnail is included as screenshot.png or screenshot.jpg. Style media paths remain relative to the theme. The theme registers custom block styles in Gutenberg.', 'minimal-theme-studio' ),
            __( 'If Force fluid typography in WordPress is enabled, inc/fluid-typography.php scales px and rem sizes in blocks and presets. assets/editor-fluid-typography.js provides the equivalent preview in Gutenberg. The entered value remains the reference. Percentages and bounds are stored under settings.custom.studioFluidTypography in theme.json. Existing CSS formulas are preserved. No additional visitor-side JavaScript is needed.', 'minimal-theme-studio' ),
            __( 'Site Editor customizations can override theme styles. If the site already has Additional CSS, save and merge it with the new defaults. WordPress gives user CSS precedence.', 'minimal-theme-studio' ),
        );
        return $name . "\n\n" . implode( "\n", $instructions ) . "\n";
    }

    /** Default additional CSS: WordPress displays this value in the Global Styles CSS editor. */
    private static function site_css($theme,$p,$images) {
        $chunks=array(
            __( 'Vertical rhythm', 'minimal-theme-studio' )=>MTS_CSS::portable(MTS_Project::rhythm_css($p)),
            __( 'Components', 'minimal-theme-studio' )=>MTS_CSS::portable(MTS_Design::css($p,false,$images),false),
            __( 'Fields, states, and native additions', 'minimal-theme-studio' )=>$theme['styles']['css']??'',
        );
        // Exact duplicate rules can safely keep their last occurrence in this ordered cascade.
        $seen=array();$out=array();
        foreach(array_reverse($chunks,true)as $title=>$css){
            $rules=array();preg_match_all('/([^{}]+)\{([^{}]*)\}/',$css,$matches,PREG_SET_ORDER);
            foreach(array_reverse($matches)as $m){$selector=trim($m[1]);$decl=trim($m[2]);$key=$selector.'{'.$decl.'}';if(!$decl||isset($seen[$key]))continue;$seen[$key]=true;$rules[]=$key;}
            $out[]='/* '.str_replace('*/', '', $title).' */'."\n".implode("\n",array_reverse($rules));
        }
        return str_replace('url("images/', 'url("file:./assets/images/', implode("\n\n",array_reverse($out)))."\n\n".MTS_Motion::css($p);
    }

    private static function image_css_setup($images) {
        if(empty($images['urls']))return '';
        return <<<'CSS_ASSETS'

// Resolve portable theme-image references in additional CSS on the current site.
$resolve_theme_css_images = static function ($data) {
    $json=$data->get_data();$css=$json['styles']['css']??'';
    if(strpos($css,'file:./assets/images/')===false)return $data;
    $css=preg_replace_callback('~url\(["\']?file:\./(assets/images/[a-zA-Z0-9._-]+)["\']?\)~',static function($m){return 'url("'.esc_url_raw(get_theme_file_uri($m[1])).'")';},$css);
    $data->update_with(array('version'=>3,'styles'=>array('css'=>$css)));return $data;
};
add_filter('wp_theme_json_data_theme',$resolve_theme_css_images);
add_filter('wp_theme_json_data_user',$resolve_theme_css_images,20);
unset($resolve_theme_css_images);
CSS_ASSETS;
    }

    private static function template($content, $project) {
        return '<!-- wp:template-part {"slug":"header","tagName":"header"} /-->' . "\n\n" .
            MTS_Project::wrap($content, $project) . "\n\n" .
            '<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->' . "\n";
    }

    /** Native, site-specific content. No copied demo branding, URLs or menu IDs. */
    private static function parts() {
        return array(
            'parts/header.html' => <<<'MTS_HEADER'
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":48} /-->
<!-- wp:site-title {"level":0,"fontSize":"medium"} /--></div>
<!-- /wp:group -->
<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"}} -->
<!-- wp:page-list /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
MTS_HEADER
,
            'parts/footer.html' => <<<'MTS_FOOTER'
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-title {"level":0,"fontSize":"medium"} /-->
<!-- wp:site-tagline {"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
MTS_FOOTER
        );
    }

    private static function bootstrap() {
        return <<<'MTS_PHP'
<?php
/** Native typography and portable styles. No plugin dependency. */
add_action( 'after_setup_theme', function () {
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
} );

MTS_PHP;
    }

    public static function archive( $project ) {
        if ( ! function_exists( 'wp_tempnam' ) ) { require_once ABSPATH . 'wp-admin/includes/file.php'; }
        if ( ! class_exists( 'ZipArchive' ) ) {
            return new WP_Error( 'mts_zip_missing', __( 'Enable the PHP zip extension on this host.', 'minimal-theme-studio' ), array( 'status' => 500 ) );
        }
        $files = self::files( $project );
        if ( is_wp_error( $files ) ) { return $files; }
        $path = wp_tempnam( 'mts-theme.zip' );
        if ( ! $path ) { return new WP_Error( 'mts_temp_failed', __( 'Unable to create a temporary file.', 'minimal-theme-studio' ) ); }
        $zip = new ZipArchive();
        if ( true !== $zip->open( $path, ZipArchive::OVERWRITE ) ) {
            wp_delete_file( $path );
            return new WP_Error( 'mts_zip_failed', __( 'Unable to create the ZIP.', 'minimal-theme-studio' ) );
        }
        $root = MTS_Project::slug( $project ) . '/';
        foreach ( $files as $relative => $contents ) {
            if ( ! $zip->addFromString( $root . $relative, $contents ) ) {
                $zip->close();
                wp_delete_file( $path );
                return new WP_Error( 'mts_zip_failed', __( 'Unable to add files to the ZIP.', 'minimal-theme-studio' ) );
            }
        }
        if ( ! $zip->close() ) { wp_delete_file( $path ); return new WP_Error( 'mts_zip_failed', __( 'Unable to finalize the ZIP.', 'minimal-theme-studio' ) ); }
        return $path;
    }
}
