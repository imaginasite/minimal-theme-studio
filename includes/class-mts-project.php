<?php
/** Project model and theme.json generator. No active theme data is modified. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class MTS_Project {
    public static function fonts() {
        return array(
            'georgia' => array('label'=>__( 'Georgia / Classic serif', 'minimal-theme-studio' ),'family'=>'Georgia, "Times New Roman", serif'),
            'arial' => array('label'=>'Arial / Helvetica','family'=>'Arial, Helvetica, sans-serif'),
            'system' => array( 'label' => __( 'System (system-ui)', 'minimal-theme-studio' ), 'family' => 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif' ),
            'sans' => array( 'label' => __( 'Sans serif', 'minimal-theme-studio' ), 'family' => 'sans-serif' ),
            'serif' => array( 'label' => 'Serif', 'family' => 'serif' ),
            'mono' => array( 'label' => 'Monospace', 'family' => 'monospace' ),
            'cursive' => array( 'label' => 'Cursive', 'family' => 'cursive' ),
        ) + MTS_Fonts::catalogue();
    }

    public static function theme_info($input = array()) {
        $defaults = array('description'=>__( 'Block theme created with Minimal Theme Studio.', 'minimal-theme-studio' ),'author'=>'','authorUri'=>'','themeVersion'=>'1.0.0','themeUri'=>'','license'=>'GPL-2.0-or-later','licenseUri'=>'https://www.gnu.org/licenses/gpl-2.0.html');
        if (!is_array($input)) return new WP_Error('mts_theme_info',__( 'Invalid theme information.', 'minimal-theme-studio' ),array('status'=>400));
        $image=$input['screenshotId']??0;
        if(!is_int($image)||$image<0)return new WP_Error('mts_theme_info',__( 'Invalid theme image.', 'minimal-theme-studio' ),array('status'=>400));
        $result=array('screenshotId'=>$image);
        foreach ($defaults as $key=>$default) {
            $value=$input[$key]??$default;
            if (!is_string($value)||strlen($value)>('description'===$key?2000:500)) return new WP_Error('mts_theme_info',__( 'Invalid or overly long value: ', 'minimal-theme-studio' ).$key,array('status'=>400));
            $value=trim(str_replace(array('/*','*/'),'', $value));
            if (in_array($key,array('authorUri','themeUri','licenseUri'),true)) {
                if ($value!=='' && (!preg_match('~^https?://~i',$value)||!filter_var($value,FILTER_VALIDATE_URL))) return new WP_Error('mts_theme_info',__( 'Enter a complete URL starting with https:// or http://.', 'minimal-theme-studio' ),array('status'=>400));
                $value=esc_url_raw($value,array('http','https'));
            } else $value='description'===$key?sanitize_textarea_field($value):sanitize_text_field($value);
            $result[$key]=$value;
        }
        return $result;
    }

    public static function defaults() {
        $project = array( 'version' => 16, 'themeInfo'=>self::theme_info(), 'hierarchy'=>'regular', 'chart'=>array('id'=>'','signature'=>''), 'adaptation' => MTS_Adaptation::defaults(), 'layout' => MTS_Layout::defaults(), 'design' => MTS_Design::defaults(), 'rhythmMode' => 'recommended', 'defaultFont' => 'system', 'headingFont'=>'inherit', 'globalStyles'=>MTS_Global_Styles::defaults(), 'siteBackground'=>MTS_Background::defaults(), 'motion'=>MTS_Motion::defaults(), 'editorOptions'=>MTS_Editor_Options::defaults(), 'name' => __( 'My minimal theme', 'minimal-theme-studio' ), 'grid' => array( 'base' => 8, 'linked' => true ), 'scale' => array( 'base' => 1, 'ratio' => 1.25 ), 'typography' => array(), 'spacing' => array(), 'relations' => array(), 'headingGaps' => self::heading_gap_defaults(), 'suggestionBasis' => null );
        $ranks = array( 'body' => 0, 'h1' => 5, 'h2' => 4, 'h3' => 3, 'h4' => 2, 'h5' => 1, 'h6' => 0 );
        foreach ( $ranks as $element => $rank ) {
            $project['typography'][ $element ] = array( 'font' => 'inherit', 'size' => self::scale_size( $project['scale'], $rank ), 'rank' => $rank, 'scaleLinked' => true, 'lineHeight' => 'body' === $element ? 1.5 : ( 'h2' === $element ? 1.25 : 1.333333 ) );
            if ( 'h1' === $element ) { $project['typography'][ $element ]['lineHeight'] = 1.2; }
            $project['spacing'][ $element ] = array( 'after' => 2, 'override' => false );
        }
        return self::apply_recommended( $project );
    }

    /** Historical fixed profile, used only to migrate older drafts. */
    public static function relation_defaults() {
        return array( 'heading_body' => 1.5, 'body_body' => 2, 'body_heading' => 4, 'heading_heading' => 2 );
    }

    public static function heading_gap_defaults() {
        return array_fill_keys( array( 'h1','h2','h3','h4','h5','h6' ), array( 'before' => null, 'after' => null ) );
    }

    public static function validate( $input ) {
        if ( ! is_array( $input ) || ! isset( $input['name'], $input['typography'] ) || ! is_array( $input['typography'] ) ) {
            return new WP_Error( 'mts_invalid_project', __( 'Incomplete project.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
        }
        if(strlen(wp_json_encode($input))>MTS_Limits::PROJECT_BYTES){return MTS_Limits::error(__( 'Project too large. The limit is 1 MB.', 'minimal-theme-studio' ));}
        $css_bytes=0;foreach($input['design']['styles']??array()as $states){if(!is_array($states)){continue;}foreach($states as $props){if(is_array($props)&&is_string($props['customCss']??null)){$css_bytes+=strlen($props['customCss']);}}}
        if($css_bytes>MTS_Limits::CSS_BYTES){return MTS_Limits::error(__( 'Custom CSS is limited to 64 KB per project.', 'minimal-theme-studio' ));}
        $name = trim( sanitize_text_field( $input['name'] ) );
        if ( '' === $name || strlen( $name ) > 160 ) {
            return new WP_Error( 'mts_invalid_name', __( 'Enter a theme name of up to 160 bytes.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
        }
        $input=MTS_Styles::scope_headings($input);$input=MTS_Styles::scope_examples($input);if(is_wp_error($input))return $input;
        if(strlen(wp_json_encode($input))>MTS_Limits::PROJECT_BYTES)return MTS_Limits::error(__( 'Style migration is too large.', 'minimal-theme-studio' ));
        $migrated_css=0;foreach($input['design']['styles']??array()as $states){if(!is_array($states))continue;foreach($states as $props)if(is_array($props)&&is_string($props['customCss']??null))$migrated_css+=strlen($props['customCss']);}if($migrated_css>MTS_Limits::CSS_BYTES)return MTS_Limits::error(__( 'Custom CSS is limited to 64 KB per project.', 'minimal-theme-studio' ));
        $result = self::defaults();
        $result['name'] = $name;
        $info=self::theme_info($input['themeInfo']??array());if(is_wp_error($info))return $info;$result['themeInfo']=$info;
        $hierarchy=$input['hierarchy']??'regular';
        if (!is_string($hierarchy)||!isset(MTS_Hierarchy::catalogue()[$hierarchy])) {return new WP_Error('mts_hierarchy',__( 'Invalid hierarchy.', 'minimal-theme-studio' ),array('status'=>400));}
        $result['hierarchy']=$hierarchy;
        $chart=MTS_Charts::metadata($input['chart']??null);if(is_wp_error($chart)){return $chart;}$result['chart']=$chart;
        $design = MTS_Design::validate( $input['design'] ?? null, ($input['version']??1)<14 );
        if ( is_wp_error( $design ) ) { return $design; }
        $result['design'] = $design;
        $globals=MTS_Global_Styles::validate($input['globalStyles']??null,$design['palette']);if(is_wp_error($globals))return $globals;$result['globalStyles']=$globals;
        if(!array_key_exists('globalStyles',$input))$result=MTS_Global_Styles::migrate($result);
        $background=MTS_Background::validate($input['siteBackground']??null,$design['palette']);if(is_wp_error($background))return $background;$result['siteBackground']=$background;if(!array_key_exists('globalStyles',$input)&&$background['color']===null&&in_array('base',array_column($design['palette'],'slug'),true))$result['siteBackground']['color']='palette:base';
        $layout = MTS_Layout::validate( $input['layout'] ?? null );
        if ( is_wp_error( $layout ) ) { return $layout; }
        $result['layout'] = $layout;
        $adaptation=MTS_Adaptation::validate($input['adaptation']??null);if(is_wp_error($adaptation)){return $adaptation;}$result['adaptation']=$adaptation;
        if ( array_key_exists( 'rhythmMode', $input ) && ! in_array( $input['rhythmMode'], array( 'recommended', 'custom' ), true ) ) { return new WP_Error( 'mts_invalid_rhythm_mode', __( 'Invalid rhythm mode.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
        if ( isset( $input['scale'] ) ) {
            $scale = $input['scale'];
            if ( ! is_array( $scale ) || ! isset( $scale['base'], $scale['ratio'] ) || ! is_numeric( $scale['base'] ) || ! is_numeric( $scale['ratio'] ) || ! is_finite( (float) $scale['base'] ) || ! is_finite( (float) $scale['ratio'] ) || $scale['base'] < 0.5 || $scale['base'] > 3 || $scale['ratio'] < 1.01 || $scale['ratio'] > 1.6 ) {
                return new WP_Error( 'mts_invalid_scale', __( 'Base size: 8 to 48 px. Ratio: 1.01 to 1.6.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
            }
            $result['scale'] = array( 'base' => round( (float) $scale['base'], 6 ), 'ratio' => round( (float) $scale['ratio'], 6 ) );
        }
        if ( ! array_key_exists( 'rhythmMode', $input ) ) {
            $result['relations'] = self::relation_defaults();
            $result['headingGaps'] = self::heading_gap_defaults();
            $result['suggestionBasis'] = null;
            foreach ( $result['spacing'] as &$space ) { $space = array( 'after' => 2, 'override' => false ); } unset( $space );
        }
        // A v1 draft keeps its exact typography until the user enables snapping.
        if ( ! isset( $input['grid'] ) && isset( $input['version'] ) && 1 === (int) $input['version'] ) {
            $result['grid']['linked'] = false;
        }
        if ( isset( $input['grid'] ) ) {
            $grid = $input['grid'];
            if ( ! is_array( $grid ) || ! isset( $grid['base'], $grid['linked'] ) || ! is_numeric( $grid['base'] ) || ! is_bool( $grid['linked'] ) || ! is_finite( (float) $grid['base'] ) || $grid['base'] < 4 || $grid['base'] > 32 ) {
                return new WP_Error( 'mts_invalid_grid', __( 'Grid base must be between 4 and 32 px.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
            }
            $result['grid'] = array( 'base' => round( (float) $grid['base'], 6 ), 'linked' => $grid['linked'] );
        }
        if ( isset( $input['spacing'] ) && ! is_array( $input['spacing'] ) ) {
            return new WP_Error( 'mts_invalid_spacing', __( 'Invalid spacing.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
        }
        if ( isset( $input['relations'] ) ) {
            if ( ! is_array( $input['relations'] ) ) { return new WP_Error( 'mts_invalid_relations', __( 'Invalid spacing relationships.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
            foreach ( self::relation_defaults() as $rule => $default_gap ) {
                $gap = isset( $input['relations'][ $rule ] ) ? $input['relations'][ $rule ] : null;
                if ( ! is_numeric( $gap ) || ! is_finite( (float) $gap ) || $gap < 0 || $gap > 32 ) {
                    return new WP_Error( 'mts_invalid_relations', __( 'Each relational gap must be between 0 and 32 units.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
                }
                $result['relations'][ $rule ] = round( (float) $gap, 6 );
            }
        }
        if ( isset( $input['headingGaps'] ) ) {
            if ( ! is_array( $input['headingGaps'] ) ) { return new WP_Error( 'mts_invalid_heading_gap', __( 'Invalid spacing by heading.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
            foreach ( self::heading_gap_defaults() as $tag => $unused ) {
                if ( ! isset( $input['headingGaps'][ $tag ] ) || ! is_array( $input['headingGaps'][ $tag ] ) ) { return new WP_Error( 'mts_invalid_heading_gap', __( 'Missing heading level.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
                foreach ( array( 'before', 'after' ) as $side ) {
                    if ( ! array_key_exists( $side, $input['headingGaps'][ $tag ] ) ) { return new WP_Error( 'mts_invalid_heading_gap', __( 'Incomplete heading spacing.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
                    $gap = $input['headingGaps'][ $tag ][ $side ];
                    if ( null !== $gap && ( ! is_numeric( $gap ) || ! is_finite( (float) $gap ) || $gap < 0 || $gap > 32 ) ) { return new WP_Error( 'mts_invalid_heading_gap', __( 'Heading spacing must be between 0 and 32 units.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
                    $result['headingGaps'][ $tag ][ $side ] = null === $gap ? null : round( (float) $gap, 6 );
                }
            }
        }
        if ( array_key_exists( 'suggestionBasis', $input ) && null === $input['suggestionBasis'] ) { $result['suggestionBasis'] = null; }
        if ( isset( $input['suggestionBasis'] ) ) {
            if ( ! is_string( $input['suggestionBasis'] ) || strlen( $input['suggestionBasis'] ) > 1500 ) { return new WP_Error( 'mts_invalid_suggestion_basis', __( 'Invalid suggestion reference.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
            $result['suggestionBasis'] = sanitize_text_field( $input['suggestionBasis'] );
        }
        $fonts = self::fonts();
        // Old drafts used the paragraph family as the site's root family. Preserve that appearance.
        $legacy_fonts = ! array_key_exists( 'defaultFont', $input );
        $default_font = $legacy_fonts ? ( isset( $input['typography']['body']['font'] ) && 'inherit' !== $input['typography']['body']['font'] ? $input['typography']['body']['font'] : 'system' ) : $input['defaultFont'];
        if ( ! is_string( $default_font ) || ( ! isset( $fonts[ $default_font ] ) && ! preg_match( '/^wp-font-[1-9][0-9]*$/', $default_font ) ) ) {
            return new WP_Error( 'mts_invalid_default_font', __( 'Invalid default font.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
        }
        $result['defaultFont'] = $default_font;
        $heading_font=$input['headingFont']??'inherit';
        if(!is_string($heading_font)||('inherit'!==$heading_font&&!isset($fonts[$heading_font])&&!preg_match('/^wp-font-[1-9][0-9]*$/',$heading_font))){return new WP_Error('mts_heading_font',__( 'Invalid heading font.', 'minimal-theme-studio' ),array('status'=>400));}
        $result['headingFont']=$heading_font;
        $motion=MTS_Motion::validate($input['motion']??null);if(is_wp_error($motion))return $motion;$result['motion']=$motion;
        $options=MTS_Editor_Options::validate($input['editorOptions']??null);if(is_wp_error($options)){return $options;}$result['editorOptions']=$options;
        foreach ( $result['typography'] as $element => $default ) {
            $value = isset( $input['typography'][ $element ] ) ? $input['typography'][ $element ] : null;
            if ( ! is_array( $value ) || ! isset( $value['font'], $value['size'], $value['lineHeight'] ) || ! is_string( $value['font'] ) || ( 'inherit' !== $value['font'] && ! isset( $fonts[ $value['font'] ] ) && ! preg_match( '/^wp-font-[1-9][0-9]*$/', $value['font'] ) ) || ! is_numeric( $value['size'] ) || ! is_numeric( $value['lineHeight'] ) ) {
                return new WP_Error( 'mts_invalid_typography', __( 'Invalid typography for ', 'minimal-theme-studio' ) . $element . '.', array( 'status' => 400 ) );
            }
            $size = (float) $value['size'];
            $line = (float) $value['lineHeight'];
            $rank = isset( $value['rank'] ) ? $value['rank'] : $default['rank'];
            $linked = isset( $input['scale'], $value['scaleLinked'] ) ? $value['scaleLinked'] : false;
            if ( ! is_bool( $linked ) || ! is_numeric( $rank ) || (float) $rank !== (float) (int) $rank || $rank < 0 || $rank > 8 || ( 'body' === $element && 0 !== (int) $rank ) ) {
                return new WP_Error( 'mts_invalid_rank', __( 'Heading rank must be an integer from 0 to 8. Body text stays at rank 0.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
            }
            if ( $linked ) { $size = self::scale_size( $result['scale'], (int) $rank ); }
            if ( ! is_finite( $size ) || ! is_finite( $line ) || $size < 0.5 || $size > 12 || $line < 0.8 || $line > 3 ) {
                return new WP_Error( 'mts_invalid_range', __( 'Size out of range for ', 'minimal-theme-studio' ) . $element . __( ' : 8 to 192 px. Reduce the base size, ratio, or rank. Line height: 0.8 to 3.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
            }
            $result['typography'][ $element ] = array( 'font' => $legacy_fonts && $value['font'] === $default_font ? 'inherit' : $value['font'], 'size' => round( $size, 6 ), 'lineHeight' => round( $line, 6 ), 'rank' => (int) $rank, 'scaleLinked' => $linked );
            if ( isset( $input['spacing'] ) ) {
                $space = isset( $input['spacing'][ $element ]['after'] ) ? $input['spacing'][ $element ]['after'] : null;
                if ( ! is_numeric( $space ) || ! is_finite( (float) $space ) || $space < 0 || $space > 32 ) {
                    return new WP_Error( 'mts_invalid_spacing', __( 'Space after an element must be between 0 and 32 units.', 'minimal-theme-studio' ), array( 'status' => 400 ) );
                }
                $result['spacing'][ $element ]['after'] = round( (float) $space, 6 );
                $override = isset( $input['spacing'][ $element ]['override'] ) ? $input['spacing'][ $element ]['override'] : ( abs( (float) $space - 2 ) > 0.000001 );
                if ( ! is_bool( $override ) ) { return new WP_Error( 'mts_invalid_spacing', __( 'Invalid spacing exception.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
                $result['spacing'][ $element ]['override'] = $override;
            }
        }
        if ( isset( $input['version'] ) && (int) $input['version'] < 9 ) {
            $result['design'] = MTS_Design::migrate_tracking( $result );
            if ( is_wp_error( $result['design'] ) ) { return $result['design']; }
        }
        // Consolidate the old shared heading family without changing the rendered design.
        $consolidated=false;$chart_unchanged=false;
        if(!array_key_exists('headingFont',$input)){
            $families=array_unique(array_map(static function($tag)use($result){return $result['typography'][$tag]['font'];},array('h1','h2','h3','h4','h5','h6')));
            if(count($families)===1&&'inherit'!==reset($families)){
                $family=reset($families);$result['headingFont']=$family===$default_font?'inherit':$family;
                foreach(array('h1','h2','h3','h4','h5','h6')as $tag){$result['typography'][$tag]['font']='inherit';}
                $consolidated=true;$chart_unchanged=!empty($input['chart']['signature'])&&$input['chart']['signature']===MTS_Charts::signature($input);
            }
        }
        $recommended = self::apply_recommended( $result );
        if ( isset( $input['rhythmMode'] ) ) {
            $result['rhythmMode'] = $input['rhythmMode'];
        } else {
            // Migrate only recognizable old defaults or an already-recommended profile.
            $old_defaults = $result['relations'] == self::relation_defaults() && $result['headingGaps'] == self::heading_gap_defaults();
            foreach ( $result['spacing'] as $space ) { $old_defaults = $old_defaults && ! $space['override'] && 2.0 === (float) $space['after']; }
            $matches = $result['relations'] == $recommended['relations'] && $result['headingGaps'] == $recommended['headingGaps'] && $result['spacing'] == $recommended['spacing'];
            $result['rhythmMode'] = $old_defaults || $matches ? 'recommended' : 'custom';
        }
        $out='recommended' === $result['rhythmMode'] ? $recommended : $result;
        if(($consolidated&&$chart_unchanged)||(!array_key_exists('globalStyles',$input)&&!empty($input['chart']['signature'])&&$input['chart']['signature']===MTS_Charts::signature($input))){$out['chart']['signature']=MTS_Charts::signature($out);}
        return $out;
    }

    /** Same recommendation as assets/rhythm.js; spacing units are multiples of the grid. */
    public static function apply_recommended( $project ) {
        $base = $project['grid']['base'];
        $snap = static function ( $pixels ) use ( $base ) { return round( max( 0, min( 32, ceil( $pixels / ( $base / 2 ) - 1e-8 ) / 2 ) ), 6 ); };
        $airy = ($project['chart']['id']??'') === 'atelier' && ($project['hierarchy']??'regular') === 'airy';
        $body_line = self::line_pixels( $project['typography']['body'], $project['grid'] );
        foreach ( self::heading_gap_defaults() as $tag => $unused ) {
            $line = self::line_pixels( $project['typography'][ $tag ], $project['grid'] );
            $project['headingGaps'][ $tag ] = array( 'before' => $snap( max( $body_line * ($airy?1.75:1), $line * ($airy?1.1:0.75) ) ), 'after' => $snap( max( $airy?12:8, min( 24, $line * ($airy?0.3:0.25) ) ) ) );
        }
        $paragraph = $snap( $body_line * ($airy?0.75:2/3) );
        $project['relations'] = array( 'heading_body' => $project['headingGaps']['h3']['after'], 'body_heading' => $project['headingGaps']['h3']['before'], 'body_body' => $paragraph, 'heading_heading' => $paragraph );
        foreach ( $project['spacing'] as &$space ) { $space = array( 'after' => $paragraph, 'override' => false ); } unset( $space );
        $basis = array( 1, $project['scale']['base'], $project['scale']['ratio'], $base, $project['grid']['linked'] );
        foreach ( array( 'body', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) as $key ) { $type = $project['typography'][ $key ]; $basis[] = (float) $type['size']; $basis[] = (float) $type['lineHeight']; $basis[] = $type['rank']; }
        $project['suggestionBasis'] = wp_json_encode( $basis );
        $project['rhythmMode'] = 'recommended';
        return $project;
    }

    public static function slug( $project ) {
        $slug = substr( sanitize_title( $project['name'] ), 0, 70 );
        return $slug ? $slug : 'minimal-theme';
    }

    public static function scale_size( $scale, $rank ) {
        return round( $scale['base'] * pow( $scale['ratio'], $rank ), 6 );
    }

    /** Five shared choices follow the heading profile, independently of local overrides. */
    public static function font_presets( $scale, $hierarchy = 'regular' ) {
        $ranks=MTS_Hierarchy::preset_ranks($hierarchy);
        $definitions = array(
            array( 'small', __( 'Small', 'minimal-theme-studio' ), $scale['base'] * 0.875 ),
            array( 'medium', 'Normal', $scale['base'] ),
            array( 'large', __( 'Large', 'minimal-theme-studio' ), self::scale_size( $scale, $ranks['large'] ) ),
            array( 'x-large', __( 'Extra large', 'minimal-theme-studio' ), self::scale_size( $scale, $ranks['x-large'] ) ),
            array( 'xx-large', __( 'Huge', 'minimal-theme-studio' ), self::scale_size( $scale, $ranks['xx-large'] ) ),
        );
        return array_map( static function ( $item ) {
            return array( 'slug' => $item[0], 'name' => $item[1], 'size' => round( $item[2], 6 ) . 'rem', 'fluid' => false );
        }, $definitions );
    }

    public static function line_pixels( $value, $grid ) {
        $raw = $value['size'] * 16 * $value['lineHeight'];
        if ( ! $grid['linked'] ) { return $raw; }
        $step = $grid['base'] / 2;
        return max( $step, floor( $raw / $step + 0.5 ) * $step, ceil( $value['size'] * 16 * 0.8 / $step ) * $step );
    }

    public static function default_font( $project ) {
        return isset( $project['defaultFont'] ) ? $project['defaultFont'] : ( 'inherit' === $project['typography']['body']['font'] ? 'system' : $project['typography']['body']['font'] );
    }

    public static function heading_font($project) {
        return !empty($project['headingFont'])&&'inherit'!==$project['headingFont']?$project['headingFont']:self::default_font($project);
    }

    private static function type_style( $value, $grid, $key, $default_font, $hierarchy = 'regular' ) {
        $presets=array(0=>'medium');foreach(MTS_Hierarchy::preset_ranks($hierarchy)as $slug=>$rank){$presets[$rank]=$slug;}
        return array(
            'fontFamily' => 'var:preset|font-family|' . ( 'inherit' === $value['font'] ? $default_font : $value['font'] ),
            'fontSize' => ! empty( $value['scaleLinked'] ) && isset( $presets[$value['rank']] ) ? 'var:preset|font-size|' . $presets[$value['rank']] : $value['size'] . 'rem',
            'lineHeight' => $grid['linked'] ? ( self::line_pixels( $value, $grid ) / 16 ) . 'rem' : (string) $value['lineHeight'],
        );
    }

    public static function theme_json( $project, $prepared_fonts = null, $prepared_images = null ) {
        $families = array();
        foreach ( self::fonts() as $slug => $font ) {
            if ( isset($font['faces']) ) { continue; }
            $families[] = array( 'name' => $font['label'], 'slug' => $slug, 'fontFamily' => MTS_Fonts::with_fallback($font['family']) );
        }
        if ( null === $prepared_fonts ) { $prepared_fonts = MTS_Fonts::prepare( $project, 'export' ); }
        if ( ! is_wp_error( $prepared_fonts ) ) { $families = array_merge( $families, $prepared_fonts['families'] ); }
        $type = $project['typography'];
        $default_font = self::default_font( $project );
        $root_type = $type['body'];
        $root_type['font'] = $default_font;
        $grid = $project['grid'];
        $sizes = self::font_presets( $project['scale'], $project['hierarchy']??'regular' );
        $ranks = array();
        foreach ( $type as $key => $value ) {
            $ranks[ $key ] = $value['rank'];
        }
        $block_style = array( 'margin' => array( 'top' => '0', 'bottom' => '0' ) );
        $elements = array( 'heading'=>array('typography'=>array('fontFamily'=>'var:preset|font-family|'.self::heading_font($project))), 'caption' => array( 'typography' => array( 'fontSize' => 'var:preset|font-size|small' ) ) );
        foreach ( array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) as $tag ) {
            $elements[ $tag ] = array( 'typography' => self::type_style( $type[ $tag ], $grid, $tag, self::heading_font($project), $project['hierarchy']??'regular' ), 'spacing' => array( 'margin' => array( 'top' => '0', 'bottom' => '0' ) ) );
        }
        return MTS_Global_Styles::theme_json(MTS_Background::theme_json(MTS_CSS::theme_json(MTS_Editor_Options::theme_json(MTS_Adaptation::theme_json(MTS_Charts::theme_json(MTS_Design::theme_json( array(
            '$schema' => 'https://schemas.wp.org/wp/6.6/theme.json',
            'version' => 3,
            'templateParts' => array( array('name'=>'header','title'=>__( 'Header', 'minimal-theme-studio' ),'area'=>'header'), array('name'=>'footer','title'=>__( 'Footer', 'minimal-theme-studio' ),'area'=>'footer') ),
            'customTemplates' => array( array( 'name' => 'typography', 'title' => __( 'Typography', 'minimal-theme-studio' ), 'postTypes' => array( 'page' ) ) ),
            'settings' => array(
                'layout' => MTS_Layout::settings( $project ),
                'useRootPaddingAwareAlignments' => true,
                'typography' => array( 'fontFamilies' => $families, 'fontSizes' => $sizes, 'defaultFontSizes' => false, 'fluid' => false ),
                'custom' => array( 'typographicScale' => array( 'base' => $project['scale']['base'] . 'rem', 'ratio' => $project['scale']['ratio'], 'ranks' => $ranks ), 'rhythm' => array( 'unit' => ( $grid['base'] / 16 ) . 'rem', 'micro' => ( $grid['base'] / 32 ) . 'rem', 'major' => ( $grid['base'] / 4 ) . 'rem' ) ),
                'spacing' => array(
                    'margin' => true,
                    'padding' => true,
                    'blockGap' => true,
                    'defaultSpacingSizes' => false,
                    'spacingSizes' => array(
                        array( 'slug' => '30', 'name' => __( 'Extra small', 'minimal-theme-studio' ), 'size' => ( $grid['base'] / 16 ) . 'rem' ),
                        array( 'slug' => '40', 'name' => __( 'Small', 'minimal-theme-studio' ), 'size' => ( $grid['base'] / 8 ) . 'rem' ),
                        array( 'slug' => '50', 'name' => __( 'Medium', 'minimal-theme-studio' ), 'size' => ( $grid['base'] * 3 / 16 ) . 'rem' ),
                        array( 'slug' => '60', 'name' => __( 'Large', 'minimal-theme-studio' ), 'size' => ( $grid['base'] / 4 ) . 'rem' ),
                        array( 'slug' => '70', 'name' => __( 'Extra large', 'minimal-theme-studio' ), 'size' => ( $grid['base'] / 2 ) . 'rem' ),
                    ),
                ),
            ),
            'styles' => array(
                'typography' => self::type_style( $root_type, $grid, 'body', $default_font, $project['hierarchy']??'regular' ),
                'spacing' => MTS_Layout::spacing( $project ),
                'elements' => $elements,
                'blocks' => array( 'core/paragraph' => array( 'typography' => self::type_style( $type['body'], $grid, 'body', $default_font, $project['hierarchy']??'regular' ), 'spacing' => $block_style ) ),
            ),
        ), $project ),$project),$project),$project)),$project,$prepared_images),$project);
    }

    /** Shared presentation markup for the iframe and exported demo page. */
    public static function specimen( $project = null, $assets=null ) {
        $html = '';
        $texts = array( __( 'A garden of ideas', 'minimal-theme-studio' ), __( 'Simple, legible forms', 'minimal-theme-studio' ), __( 'A hierarchy with room to breathe', 'minimal-theme-studio' ), __( 'Care in the details', 'minimal-theme-studio' ), __( 'A natural rhythm', 'minimal-theme-studio' ), __( 'Small details matter', 'minimal-theme-studio' ) );
        foreach ( $texts as $index => $text ) {
            $tag = 'h' . ( $index + 1 );
            $html .= '<!-- wp:heading {"level":' . ( $index + 1 ) . '} --><' . $tag . ' class="wp-block-heading">' . $text . '</' . $tag . '><!-- /wp:heading -->' . "\n";
            if ( 0 === $index ) {
                $html .= '<!-- wp:paragraph --><p>' . esc_html__( 'A page starts with words. Typography gives them a voice. Choose a family, adjust the proportions, and observe the reading rhythm.', 'minimal-theme-studio' ) . '</p><!-- /wp:paragraph -->' . "\n";
            }
        }
        $html = str_replace( '<!-- /wp:paragraph -->' . "\n", '<!-- /wp:paragraph -->' . "\n" . '<!-- wp:paragraph --><p>' . esc_html__( 'Two paragraphs in the same group stay close. A new heading signals a change and needs more space.', 'minimal-theme-studio' ) . '</p><!-- /wp:paragraph -->' . "\n", $html );
        $html = str_replace( '</h2><!-- /wp:heading -->', '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'The subheading and this paragraph form a group. Keeping them close makes the content structure easier to read.', 'minimal-theme-studio' ) . '</p><!-- /wp:paragraph -->', $html );
        $html .= '<!-- wp:paragraph --><p>' . esc_html__( 'Body text supports the headings and gives them room. Comfortable line spacing and a legible size make each page easier to read.', 'minimal-theme-studio' ) . '</p><!-- /wp:paragraph -->';
        if($project)$html=MTS_Context::typography($html,$project);
        return ($project?MTS_Styles::text_html($html,$project):$html) . ( $project ? MTS_Design::specimen( $project, $assets ) : '' );
    }

    public static function wrap( $content, $project = null ) {
        $base = $project ? $project['grid']['base'] : 8;
        $y = MTS_Adaptation::length($base/4,$project??array(),'space');
        $attrs = array( 'tagName' => 'main', 'style' => array( 'spacing' => array( 'padding' => array( 'top' => $y, 'bottom' => $y ) ) ), 'layout' => array( 'type' => 'constrained' ) );
        return '<!-- wp:group ' . wp_json_encode( $attrs ) . ' -->' . "\n" .
            '<main class="wp-block-group" style="padding-top:' . $y . ';padding-bottom:' . $y . '">' . $content . '</main><!-- /wp:group -->';
    }

    /** One gap owned by the following block, so adjacent margins never add together. */
    public static function rhythm_css( $project ) {
        $css = "/* Minimal Theme Studio: contextual rhythm, no design guides. */\n";
        $headings = ':is(h1,h2,h3,h4,h5,h6)';
        $all = ':is(h1,h2,h3,h4,h5,h6,p)';
        $rules = array( 'heading_body' => $headings . '+p', 'body_body' => 'p+p', 'body_heading' => 'p+' . $headings, 'heading_heading' => $headings . '+' . $headings );
        $css .= 'body .wp-site-blocks ' . $all . ',body ' . $all . '{--mts-text-space:0px;margin-block-start:0;margin-block-end:0;}' . "\n";
        foreach ( $rules as $rule => $selector ) {
            $space = ( $project['relations'][ $rule ] * $project['grid']['base'] / 16 ) . 'rem';
            $css .= 'body .wp-site-blocks ' . $selector . ',body ' . $selector . '{margin-block-start:' . $space . ';}' . "\n";
        }
        foreach ( $project['headingGaps'] as $tag => $gap ) {
            foreach ( array( 'before', 'after' ) as $side ) {
                if ( null === $gap[ $side ] ) { continue; }
                $selector = 'before' === $side ? 'p+' . $tag : $tag . '+p';
                $space = ( $gap[ $side ] * $project['grid']['base'] / 16 ) . 'rem';
                $css .= 'body .wp-site-blocks ' . $selector . ',body ' . $selector . '{margin-block-start:' . $space . ';}' . "\n";
            }
        }
        foreach ( $project['spacing'] as $key => $value ) {
            $tag = 'body' === $key ? 'p' : $key;
            $space = ( $value['after'] * $project['grid']['base'] / 16 ) . 'rem';
            if ( $value['override'] ) {
                $css .= 'body .wp-site-blocks ' . $tag . '+' . $all . ',body ' . $tag . '+' . $all . '{margin-block-start:' . $space . ';}' . "\n";
            }
            $css .= 'body .wp-site-blocks ' . $tag . ':last-child,body ' . $tag . ':last-child{margin-block-end:' . $space . ';}' . "\n";
        }
        $css=MTS_Adaptation::css($css,$project);$tokens='';preg_match_all('/([^{}]+)\{margin-block-start:([^;]+);\}/',$css,$matches,PREG_SET_ORDER);foreach($matches as $m)$tokens.=$m[1].'{--mts-text-space:'.$m[2].';}';
        return $css.$tokens.MTS_Component_Rhythm::css($project);
    }
}
