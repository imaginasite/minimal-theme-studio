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
        $loop = '<!-- wp:query {"queryId":0,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title {"isLink":true} /--><!-- wp:post-excerpt /--><!-- /wp:post-template --><!-- wp:query-pagination --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination --><!-- wp:query-no-results --><!-- wp:paragraph --><p>Aucun article à afficher.</p><!-- /wp:paragraph --><!-- /wp:query-no-results --></div><!-- /wp:query -->';
        $single = '<!-- wp:post-title {"level":1} /--><!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->';
        $screenshot=MTS_Images::screenshot($project['themeInfo']['screenshotId']??0);if(is_wp_error($screenshot))return $screenshot;
        $budget=MTS_Limits::total($screenshot+$images['files'],MTS_Limits::EXPORT_IMAGES_BYTES,'Images du projet');if(is_wp_error($budget))return $budget;
        $budget=MTS_Limits::total($screenshot+$fonts['files']+$images['files'],MTS_Limits::ASSETS_BYTES,'Assets du thème');if(is_wp_error($budget)){return $budget;}
        return $screenshot + $fonts['files'] + $images['files'] + MTS_Patterns::files($project) + MTS_Adaptation::export_files($project) + MTS_Motion::files($project) + MTS_Styles::editor_files($project) + self::parts() + array(
            'style.css' => $header,
            'theme.json' => wp_json_encode( $theme, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n",
            'templates/index.html' => self::template( $loop, $project ),
            'templates/single.html' => self::template( $single, $project ),
            'templates/page.html' => self::template( $single, $project ),
            'templates/typography.html' => self::template( MTS_Project::specimen( $project, $images ), $project ),
            'functions.php' => self::bootstrap() . self::image_css_setup($images) . MTS_Adaptation::export_setup($project) . MTS_Design::theme_setup( $project ) . MTS_Patterns::setup($project) . MTS_Motion::setup($project),
            'README.txt' => "{$name}\n\nInstallez ce ZIP via Apparence > Thèmes > Ajouter un thème.\nLa typographie, la palette et les styles sont définis dans theme.json. Le CSS complémentaire est dans styles.css de theme.json et dans Styles > CSS additionnel de l’éditeur du site. Aucun plugin n’est requis.\nLe calage optique du H1 appartient uniquement à la grille du Studio ; aucun script de déplacement du titre n’est exporté.\nLes guides et poignées ne sont pas exportés. Les compositions modifiables se trouvent dans patterns/ et dans l’inserteur Gutenberg. Les FAQ et onglets sont masqués si leurs blocs natifs ne sont pas disponibles. Les transitions et le défilement fluide sont inclus dans le CSS additionnel ; les animations JavaScript ajoutent assets/motion.js. Le script est chargé en pied de page et respecte prefers-reduced-motion. Aucun service externe ni plugin supplémentaire n’est requis.\nLes parties parts/header.html et parts/footer.html sont partagées par tous les modèles exportés. Modifiez-les dans Apparence > Éditeur > Compositions > Parties de modèle. Le logo, le titre et la navigation de l’en-tête, ainsi que le titre et le slogan du pied de page utilisent les blocs natifs du site. La navigation utilise initialement la liste des pages, remplaçable par un menu personnalisé.\nLe modèle Typographie permet de retrouver la planche de démonstration avec les éléments ajoutés. Les variantes de listes sont enregistrées par le thème dans Gutenberg. Les onglets natifs nécessitent WordPress 7.1 ; les accordéons nécessitent WordPress 6.9.\nLes familles système restent locales à l’appareil. Les fichiers des polices utilisées sont inclus dans assets/fonts et déclarés dans theme.json. Les familles libres fournies par Studio conservent leurs licences SIL OFL : voir assets/fonts/<famille>/OFL.txt.\nLes largeurs de contenu et étendue, les bords et la gouttière sont définis dans theme.json. La grande largeur peut être fluide et plafonnée.\nSeules les images utilisées par les styles de ce projet sont incluses dans assets/images : fonds, décorations, puces et séparateurs. Les illustrations des aperçus et les autres médias WordPress ne sont pas exportés. Les compositions Image et texte et le modèle Typographie contiennent un bloc Image vide à compléter dans Gutenberg. La miniature du thème choisie explicitement est conservée dans screenshot.png ou screenshot.jpg. Les chemins des médias de style restent locaux au thème. Les variantes personnalisées sont enregistrées par le thème dans Gutenberg.\nSi Forcer les typos fluides dans WordPress est activé, inc/fluid-typography.php adapte les tailles numériques px/rem des blocs et préréglages, et assets/editor-fluid-typography.js assure le même aperçu dans Gutenberg. La valeur saisie reste une référence ; les pourcentages et bornes sont dans settings.custom.studioFluidTypography de theme.json. Les formules CSS existantes sont conservées. Aucun JavaScript supplémentaire côté visiteurs.\nLes personnalisations enregistrées dans l’éditeur de site peuvent remplacer les styles du thème. Si du CSS additionnel existe déjà, le sauvegarder et le fusionner avec cette nouvelle base : WordPress conserve le CSS utilisateur en priorité.\n",
        );
    }

    /** Default additional CSS: WordPress displays this value in the Global Styles CSS editor. */
    private static function site_css($theme,$p,$images) {
        $chunks=array(
            'Rythme vertical'=>MTS_CSS::portable(MTS_Project::rhythm_css($p)),
            'Composants'=>MTS_CSS::portable(MTS_Design::css($p,false,$images),false),
            'Champs, états et compléments natifs'=>$theme['styles']['css']??'',
        );
        // Exact duplicate rules can safely keep their last occurrence in this ordered cascade.
        $seen=array();$out=array();
        foreach(array_reverse($chunks,true)as $title=>$css){
            $rules=array();preg_match_all('/([^{}]+)\{([^{}]*)\}/',$css,$matches,PREG_SET_ORDER);
            foreach(array_reverse($matches)as $m){$selector=trim($m[1]);$decl=trim($m[2]);$key=$selector.'{'.$decl.'}';if(!$decl||isset($seen[$key]))continue;$seen[$key]=true;$rules[]=$key;}
            $out[]='/* '.$title.' */'."\n".implode("\n",array_reverse($rules));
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
            return new WP_Error( 'mts_zip_missing', 'L’extension PHP ZipArchive doit être activée sur cet hébergement.', array( 'status' => 500 ) );
        }
        $files = self::files( $project );
        if ( is_wp_error( $files ) ) { return $files; }
        $path = wp_tempnam( 'mts-theme.zip' );
        if ( ! $path ) { return new WP_Error( 'mts_temp_failed', 'Impossible de créer un fichier temporaire.' ); }
        $zip = new ZipArchive();
        if ( true !== $zip->open( $path, ZipArchive::OVERWRITE ) ) {
            wp_delete_file( $path );
            return new WP_Error( 'mts_zip_failed', 'Impossible de créer le ZIP.' );
        }
        $root = MTS_Project::slug( $project ) . '/';
        foreach ( $files as $relative => $contents ) {
            if ( ! $zip->addFromString( $root . $relative, $contents ) ) {
                $zip->close();
                wp_delete_file( $path );
                return new WP_Error( 'mts_zip_failed', 'Échec de l’ajout des fichiers au ZIP.' );
            }
        }
        if ( ! $zip->close() ) { wp_delete_file( $path ); return new WP_Error( 'mts_zip_failed', 'Échec de la finalisation du ZIP.' ); }
        return $path;
    }
}
