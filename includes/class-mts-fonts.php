<?php
/** Native Font Library adapter and licensed local chart fonts. Existing families are never replaced. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class MTS_Fonts {
    /** Stable slugs keep projects independent of native database IDs. Original OFL font binaries. */
    public static function bundled() {
        $definitions = array(
            'libre-baskerville' => array('Libre Baskerville', 'serif', '400 700', 'LibreBaskerville-Variable.ttf', 'LibreBaskerville-Italic-Variable.ttf'),
            'source-sans-3' => array('Source Sans 3', 'sans-serif', '200 900', 'SourceSans3-Variable.ttf', 'SourceSans3-Italic-Variable.ttf'),
            'eb-garamond' => array('EB Garamond', 'serif', '400 800', 'EBGaramond-Variable.ttf', 'EBGaramond-Italic-Variable.ttf'),
            'instrument-serif' => array('Instrument Serif', 'serif', '400', 'InstrumentSerif-Regular.ttf', 'InstrumentSerif-Italic.ttf'),
            'work-sans' => array('Work Sans', 'sans-serif', '100 900', 'WorkSans-Variable.ttf', 'WorkSans-Italic-Variable.ttf'),
            'open-sans' => array('Open Sans', 'sans-serif', '300 800', 'OpenSans-Variable.ttf', 'OpenSans-Italic-Variable.ttf'),
            'outfit' => array('Outfit', 'sans-serif', '100 900', 'Outfit-Variable.ttf', null),
            'poppins' => array('Poppins', 'sans-serif', '400', array('100'=>'Poppins-Thin.ttf', '200'=>'Poppins-ExtraLight.ttf', '300'=>'Poppins-Light.ttf', '400'=>'Poppins-Regular.ttf', '500'=>'Poppins-Medium.ttf', '600'=>'Poppins-SemiBold.ttf', '700'=>'Poppins-Bold.ttf', '800'=>'Poppins-ExtraBold.ttf', '900'=>'Poppins-Black.ttf'), array('100'=>'Poppins-ThinItalic.ttf', '200'=>'Poppins-ExtraLightItalic.ttf', '300'=>'Poppins-LightItalic.ttf', '400'=>'Poppins-Italic.ttf', '500'=>'Poppins-MediumItalic.ttf', '600'=>'Poppins-SemiBoldItalic.ttf', '700'=>'Poppins-BoldItalic.ttf', '800'=>'Poppins-ExtraBoldItalic.ttf', '900'=>'Poppins-BlackItalic.ttf')),
            'inter' => array('Inter', 'sans-serif', '100 900', 'Inter-Variable.ttf', 'Inter-Italic-Variable.ttf'),
            'dm-sans' => array('DM Sans', 'sans-serif', '100 1000', 'DMSans-Variable.ttf', 'DMSans-Italic-Variable.ttf'),
        );
        $out = array();
        foreach ($definitions as $slug => $d) {
            $faces = array();
            foreach (array('normal' => $d[3], 'italic' => $d[4]) as $style => $source) {
                if (!$source) { continue; }
                foreach (is_array($source) ? $source : array($d[2] => $source) as $weight => $file) {
                    $faces[] = array('fontFamily' => $d[0], 'fontStyle' => $style, 'fontWeight' => (string)$weight, 'fontDisplay' => 'swap', 'src' => array($file));
                }
            }
            $out[$slug] = array('label' => $d[0] . ' · Studio', 'family' => '"' . $d[0] . '", ' . $d[1], 'faces' => $faces);
        }
        return $out;
    }

    public static function catalogue() {
        $bundled = self::bundled(); $native = self::installed();
        // Hide aliases we installed ourselves; preserve pre-existing native choices and project IDs.
        foreach ($native as $id => $font) {
            foreach ($bundled as $preset) {
                if (get_post_meta((int)substr($id,8), '_mts_bundled_font', true) && self::family_name($font['family']) === self::family_name($preset['family'])) { unset($native[$id]); break; }
            }
        }
        return $bundled + $native;
    }

    private static function family_name($family) { return strtolower(trim(explode(',', $family)[0], "\"' ")); }

    /** A generic fallback belongs to the family stack, never to @font-face's family name. */
    public static function with_fallback($family) {
        if(preg_match('/(?:^|,)\s*(?:serif|sans-serif|monospace|cursive|fantasy|system-ui|ui-serif|ui-sans-serif|ui-monospace|ui-rounded|emoji|math|fangsong)\s*$/i',$family)){return $family;}
        $name=self::family_name($family);$fallback='sans-serif';
        foreach(self::bundled()as $font){if(self::family_name($font['family'])===$name){$fallback=trim(substr($font['family'],strrpos($font['family'],',')+1));break;}}
        return rtrim($family,', ').', '.$fallback;
    }

    public static function used($project) {
        $fonts = array(MTS_Project::default_font($project),MTS_Project::heading_font($project));
        $fonts = array_merge($fonts, array_column($project['typography'], 'font'));
        foreach ($project['design']['styles'] ?? array() as $states) {
            foreach ($states as $props) { if (isset($props['font'])) { $fonts[] = $props['font']; } }
        }
        return array_unique($fonts);
    }

    /** Use native controllers only when applying a chart; never install while browsing previews. */
    public static function install_for_project($project) {
        $catalogue = self::bundled(); $installed = self::installed();
        foreach (self::used($project) as $slug) {
            if (!isset($catalogue[$slug])) { continue; }
            $font = $catalogue[$slug]; $exists = false;
            foreach ($installed as $native) { if (self::family_name($native['family']) === self::family_name($font['family'])) { $exists = true; break; } }
            if ($exists) { continue; }
            $dir = wp_font_dir();
            if (!empty($dir['error'])) { return new WP_Error('mts_font_install', $dir['error'], array('status'=>500)); }
            $request = new WP_REST_Request('POST', '/wp/v2/font-families');
            $request->set_param('font_family_settings', wp_json_encode(array('name'=>str_replace(' · Studio','',$font['label']), 'slug'=>$slug, 'fontFamily'=>$font['family'])));
            $response = rest_do_request($request);
            if ($response->get_status() !== 201) { return new WP_Error('mts_font_install', __( 'Unable to install the family in the WordPress Font Library.', 'minimal-theme-studio' ), array('status'=>500)); }
            $id = $response->get_data()['id']; $created = array(); $failed = false;
            update_post_meta($id, '_mts_bundled_font', $slug);
            foreach ($font['faces'] as $face) {
                $source = dirname(__DIR__) . '/assets/fonts/' . $slug . '/' . $face['src'][0];
                if (!is_readable($source)) { $failed = true; break; }
                $name = 'mts-' . $slug . '-' . substr(hash_file('sha256', $source),0,16) . '.ttf';
                $path = $dir['basedir'] . '/' . $name;
                // phpcs:ignore PluginCheck.CodeAnalysis.WriteFile.PluginDirectoryWrite -- Copy a bundled font into the writable directory returned by wp_font_dir().
                if (!is_file($path)) { if (!copy($source, $path)) { $failed = true; break; } $created[] = $path; }
                $face['src'] = trailingslashit($dir['baseurl']) . $name;
                $request = new WP_REST_Request('POST', '/wp/v2/font-families/' . $id . '/font-faces');
                $request->set_param('font_face_settings', wp_json_encode($face));
                $face_response = rest_do_request($request);
                if ($face_response->get_status() !== 201) { $failed = true; break; }
                // Match core upload metadata so deleting a face in WordPress also removes its file.
                add_post_meta($face_response->get_data()['id'], '_wp_font_face_file', $name);
            }
            if ($failed) {
                foreach (get_posts(array('post_type'=>'wp_font_face','post_parent'=>$id,'numberposts'=>-1)) as $post) { wp_delete_post($post->ID,true); }
                wp_delete_post($id,true); foreach ($created as $path) { wp_delete_file($path); }
                return new WP_Error('mts_font_install',__( 'Unable to install font files in WordPress.', 'minimal-theme-studio' ),array('status'=>500));
            }
            copy(dirname(__DIR__) . '/assets/fonts/' . $slug . '/OFL.txt', $dir['basedir'] . '/mts-' . $slug . '-OFL.txt');
        }
        return true;
    }

    /** Local fonts for the chart cards only, not the surrounding WordPress interface. */
    public static function enqueue_samples($plugin_file) {
        $css = '';
        foreach (self::bundled() as $slug => $font) {
            foreach ($font['faces'] as $face) {
                $url = plugins_url('assets/fonts/' . $slug . '/' . rawurlencode($face['src'][0]), $plugin_file);
                $css .= '@font-face{font-family:"' . $face['fontFamily'] . '";font-style:' . $face['fontStyle'] . ';font-weight:' . $face['fontWeight'] . ';font-display:swap;src:url("' . esc_url_raw($url) . '") format("truetype");}';
            }
        }
        wp_add_inline_style('mts-admin', $css);
    }

    public static function installed() {
        $fonts = array();
        // These native post types exist independently of the active theme/Global Styles.
        $families = get_posts( array( 'post_type' => 'wp_font_family', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
        foreach ( $families as $post ) {
            $settings = json_decode( $post->post_content, true );
            if ( empty( $settings['fontFamily'] ) || ! self::safe_value( $settings['fontFamily'] ) ) { continue; }
            $faces = array();
            foreach ( get_posts( array( 'post_type' => 'wp_font_face', 'post_status' => 'publish', 'post_parent' => $post->ID, 'numberposts' => -1, 'orderby' => 'ID', 'order' => 'ASC' ) ) as $face_post ) {
                $face = json_decode( $face_post->post_content, true );
                if ( ! is_array( $face ) || empty( $face['src'] ) ) { continue; }
                $clean = array();
                foreach ( array( 'fontFamily', 'fontStyle', 'fontWeight', 'fontDisplay', 'fontStretch', 'fontVariant', 'fontFeatureSettings', 'fontVariationSettings', 'unicodeRange', 'ascentOverride', 'descentOverride', 'lineGapOverride', 'sizeAdjust' ) as $key ) {
                    if ( isset( $face[ $key ] ) && self::safe_value( $face[ $key ] ) ) { $clean[ $key ] = $face[ $key ]; }
                }
                $sources = array_filter( (array) $face['src'], 'is_string' );
                if ( ! $sources ) { continue; }
                $clean['fontFamily'] = isset( $clean['fontFamily'] ) ? $clean['fontFamily'] : trim( explode( ',', $settings['fontFamily'] )[0], "\"' " );
                $clean['src'] = array_values( $sources );
                $faces[] = $clean;
            }
            if ( $faces ) {
                $fonts[ 'wp-font-' . $post->ID ] = array( 'label' => sanitize_text_field( $post->post_title ) . ' · WordPress', 'family' => self::with_fallback($settings['fontFamily']), 'faces' => $faces );
            }
        }
        return $fonts;
    }

    private static function safe_value( $value ) {
        return is_scalar( $value ) && ! preg_match( '/[;{}<>\\r\\n]/', (string) $value );
    }

    /** Only files inside the native font directory; no HTTP fetches or arbitrary paths. */
    public static function local_file( $url ) {
        $dir = wp_get_font_dir();
        $base = trailingslashit( $dir['baseurl'] );
        if ( ! is_string( $url ) || 0 !== strpos( $url, $base ) ) { return false; }
        $relative = rawurldecode( substr( strtok( $url, '?#' ), strlen( $base ) ) );
        if ( false !== strpos( $relative, "\0" ) ) { return false; }
        $root = realpath( $dir['basedir'] );
        $path = $root ? realpath( $root . '/' . $relative ) : false;
        if ( ! $path || 0 !== strpos( wp_normalize_path( $path ), trailingslashit( wp_normalize_path( $root ) ) ) || ! is_readable( $path ) || ! is_file( $path ) ) { return false; }
        return preg_match( '/\.(woff2?|ttf|otf)$/i', $path ) ? $path : false;
    }

    /** Convert selected families to self-contained preview data or theme-relative assets. */
    public static function prepare( $project, $mode ) {
        $bundled = self::bundled();
        $catalog = $bundled + self::installed();
        $families = array(); $files = array(); $native = array();
        $used=array_values(array_diff(self::used($project),array('inherit')));if(count($used)>12){return MTS_Limits::error(__( 'Use no more than 12 distinct font families per project.', 'minimal-theme-studio' ));}
        $total=0;
        foreach ( $used as $slug ) {
            $is_bundled = isset($bundled[$slug]);
            if (!$is_bundled && 0 !== strpos($slug, 'wp-font-')) { continue; }
            if ( ! isset( $catalog[ $slug ] ) ) { return new WP_Error( 'mts_font_missing', __( 'A font in use was deleted from WordPress. Reinstall it or choose another family.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
            $font = $catalog[ $slug ]; $faces = array();
            if(count($font['faces'])>24){return MTS_Limits::error(__( 'A family can include up to 24 variants.', 'minimal-theme-studio' ));}
            foreach ( $font['faces'] as $face ) {
                $sources = array();
                foreach ( $face['src'] as $url ) {
                    $path = $is_bundled ? dirname(__DIR__) . '/assets/fonts/' . $slug . '/' . $url : self::local_file( $url );
                    if ( ! $path || !is_file($path) || !is_readable($path) ) { return new WP_Error( 'mts_font_unavailable', __( 'Font file unavailable: ', 'minimal-theme-studio' ) . $font['label'] . __( '. Check that it is in the local WordPress Font Library.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
                    $size=filesize($path);$total+=$size;
                    if($total>MTS_Limits::FONTS_BYTES){return MTS_Limits::error(__( 'Fonts are limited to 8 MB per project.', 'minimal-theme-studio' ));}
                    $contents = MTS_Limits::read($path,MTS_Limits::FONT_BYTES,__( 'A font', 'minimal-theme-studio' ));
                    if(is_wp_error($contents)){return $contents;}
                    if ( false === $contents ) { return new WP_Error( 'mts_font_read', __( 'Unable to read the font: ', 'minimal-theme-studio' ) . $font['label'], array( 'status' => 400 ) ); }
                    $extension = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
                    $relative = 'assets/fonts/' . hash( 'sha256', $contents ) . '.' . $extension;
                    if ( 'preview' === $mode ) {
                        $sources[] = 'data:font/' . $extension . ';base64,' . base64_encode( $contents );
                    } else {
                        $files[ $relative ] = $contents;
                        $sources[] = 'file:./' . $relative;
                    }
                }
                $face['src'] = $sources;
                $faces[] = $face;
                if ( 'preview' === $mode ) {
                    $kebab = array();
                    foreach ( $face as $property => $value ) { $kebab[ strtolower( preg_replace( '/([a-z])([A-Z])/', '$1-$2', $property ) ) ] = $value; }
                    $native[] = array( $kebab );
                }
            }
            if ($is_bundled && 'preview' !== $mode) {
                $files['assets/fonts/' . $slug . '/OFL.txt'] = file_get_contents(dirname(__DIR__) . '/assets/fonts/' . $slug . '/OFL.txt');
            }
            $families[] = array( 'name' => str_replace( array(' · WordPress', ' · Studio'), '', $font['label'] ), 'slug' => $slug, 'fontFamily' => self::with_fallback($font['family']), 'fontFace' => $faces );
        }
        return array( 'families' => $families, 'files' => $files, 'native' => $native );
    }

    public static function preview_styles( $prepared ) {
        if ( ! $prepared['native'] ) { return ''; }
        ob_start();
        wp_print_font_faces( $prepared['native'] );
        return ob_get_clean();
    }
}
