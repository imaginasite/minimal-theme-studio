<?php
/** Palette references, component styles and a native-block specimen. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class MTS_Design {
    public static function defaults() {
        return array(
            'palette' => array(
                array( 'slug' => 'base', 'name' => 'Base', 'color' => '#ffffff' ),
                array( 'slug' => 'contrast', 'name' => 'Contrast', 'color' => '#1d2327' ),
                array( 'slug' => 'accent', 'name' => 'Accent 1', 'color' => '#2271b1' ),
                array( 'slug' => 'accent-2', 'name' => 'Accent 2', 'color' => '#f0f0f1' ),
                array( 'slug' => 'accent-3', 'name' => 'Accent 3', 'color' => '#d5d9de' ),
                array('slug'=>'accent-7','name'=>'Accent 7','color'=>'#26714b'),
                array('slug'=>'accent-8','name'=>'Accent 8','color'=>'#b43843'),
                array('slug'=>'accent-9','name'=>'Accent 9','color'=>'#986400'),
            ),
            'shadows' => MTS_Effects::defaults(), 'styles' => array(), 'extraStyles'=>array_fill_keys(array_keys(MTS_Styles::families()),array()),'textSelections'=>array(),'textExamples'=>array(),'articleOrder'=>array(), 'separatorStyles'=>array(array('slug'=>'wide','name'=>'Large'),array('slug'=>'dots','name'=>__( 'Dotted', 'minimal-theme-studio' ))), 'buttonStyles' => array(array('slug'=>'outline','name'=>__( 'Outline', 'minimal-theme-studio' ))), 'listStyles' => array(), 'canvas' => array(),
        );
    }
    public static function types() { return array_merge(array( 'link', 'button', 'tabs', 'accordion', 'list', 'separator' ),MTS_Content::types(),MTS_Navigation::types(),array('image','table','ordered-list'),MTS_Group_Styles::FAMILIES); }
    public static function part_blocks() {
        return array(
            'tabs-container' => 'core/tabs', 'tabs-list' => 'core/tab-list',
            'tabs-panels' => 'core/tab-panels', 'tabs-panel' => 'core/tab-panel',
            'accordion-container' => 'core/accordion', 'accordion-item' => 'core/accordion-item',
            'accordion-panel' => 'core/accordion-panel',
        );
    }
    public static function palette_name($slug,$name){
        // Older projects stored these French palette names regardless of locale.
        $legacy=array('base'=>array('Fond'),'contrast'=>array('Texte'),'accent'=>array('Action','Accent'),'accent-2'=>array('Surface'),'accent-3'=>array('Bordure'),'accent-7'=>array('Succès'),'accent-8'=>array('Erreur'),'accent-9'=>array('Avertissement'));
        $names=array('base'=>'Base','contrast'=>'Contrast','accent'=>'Accent 1','accent-2'=>'Accent 2','accent-3'=>'Accent 3','accent-7'=>'Accent 7','accent-8'=>'Accent 8','accent-9'=>'Accent 9');
        return in_array($name,$legacy[$slug]??array(),true)?$names[$slug]:$name;
    }
    public static function validate( $input, $complete_legacy_palette = true ) {
        $out = self::defaults();
        if ( null === $input ) { return $out; }
        if ( ! is_array( $input ) ) { return self::error(); }
        if ( isset( $input['palette'] ) ) {
            if ( ! is_array( $input['palette'] ) || count( $input['palette'] ) < 1 || count( $input['palette'] ) > 24 ) { return self::error(); }
            $out['palette'] = array(); $slugs = array();
            foreach ( $input['palette'] as $p ) {
                if ( ! is_array( $p ) || ! isset( $p['slug'], $p['name'], $p['color'] ) || ! self::slug_valid( $p['slug'] ) || isset( $slugs[$p['slug']] ) || ! is_string( $p['name'] ) || '' === trim( $p['name'] ) || strlen( $p['name'] ) > 100 || ! is_string( $p['color'] ) || ! preg_match( '/^#[0-9a-fA-F]{6}(?:[0-9a-fA-F]{2})?$/D', $p['color'] ) ) { return self::error(); }
                $out['palette'][] = array( 'slug' => $p['slug'], 'name' => self::palette_name($p['slug'],sanitize_text_field( $p['name'] )), 'color' => strtolower( $p['color'] ) ); $slugs[$p['slug']] = true;
            }
        }
        if ( isset( $input['shadows'] ) ) {
            $out['shadows'] = MTS_Effects::validate_shadows( $input['shadows'] );
            if ( is_wp_error( $out['shadows'] ) ) { return $out['shadows']; }
        }
        // Complete the original four-entry palette without replacing its edited colors.
        if ( $complete_legacy_palette && array_column( $out['palette'], 'slug' ) === array( 'base', 'contrast', 'accent', 'accent-2' ) ) {
            $out['palette'][] = self::defaults()['palette'][4];
        }
        if ( isset( $input['listStyles'] ) ) {
            if ( ! is_array( $input['listStyles'] ) || count( $input['listStyles'] ) > 32 ) { return self::error(); }
            foreach ( $input['listStyles'] as $style ) {
                if ( ! is_array( $style ) || ! isset( $style['slug'], $style['name'], $style['marker'] ) || ! self::slug_valid( $style['slug'] ) || ! is_string( $style['name'] ) || '' === trim( $style['name'] ) || strlen( $style['name'] ) > 100 || ! in_array( $style['marker'], !empty($style['ordered'])?self::ordered_markers():self::markers(), true ) || (isset($style['ordered'])&&!is_bool($style['ordered'])) || isset( $out['listStyles'][$style['slug']] ) ) { return self::error(); }
                $out['listStyles'][$style['slug']] = array( 'slug' => $style['slug'], 'name' => sanitize_text_field( $style['name'] ), 'marker' => $style['marker'] );if(!empty($style['ordered']))$out['listStyles'][$style['slug']]['ordered']=true;
            }
        }
        foreach(array(false,true)as $ordered)if(count(array_filter($out['listStyles'],static function($s)use($ordered){return !empty($s['ordered'])===$ordered;}))>16)return self::error();
        if(isset($input['buttonStyles'])){
            if(!is_array($input['buttonStyles'])||count($input['buttonStyles'])>16){return self::error();}
            $out['buttonStyles']=array();$button_slugs=array();
            foreach($input['buttonStyles'] as $style){
                if(!is_array($style)||!isset($style['slug'],$style['name'])||!self::slug_valid($style['slug'])||'fill'===$style['slug']||isset($button_slugs[$style['slug']])||!is_string($style['name'])||!trim($style['name'])||strlen($style['name'])>100){return self::error();}
                $out['buttonStyles'][]=array('slug'=>$style['slug'],'name'=>sanitize_text_field($style['name']));$button_slugs[$style['slug']]=true;
            }
            if(!isset($button_slugs['outline'])){array_unshift($out['buttonStyles'],array('slug'=>'outline','name'=>__( 'Outline', 'minimal-theme-studio' )));}
            if(count($out['buttonStyles'])>16){return self::error();}
        }
        if(isset($input['separatorStyles'])){
            if(!is_array($input['separatorStyles'])||count($input['separatorStyles'])>16){return self::error();}
            $out['separatorStyles']=array();$seen=array();
            foreach($input['separatorStyles']as $style){
                if(!is_array($style)||!isset($style['slug'],$style['name'])||!self::slug_valid($style['slug'])||'default'===$style['slug']||isset($seen[$style['slug']])||!is_string($style['name'])||!trim($style['name'])||strlen($style['name'])>100){return self::error();}
                $out['separatorStyles'][]=array('slug'=>$style['slug'],'name'=>sanitize_text_field($style['name']));$seen[$style['slug']]=true;
            }
            foreach(self::defaults()['separatorStyles']as $style){if(!isset($seen[$style['slug']])){$out['separatorStyles'][]=$style;}}
            if(count($out['separatorStyles'])>16){return self::error();}
        }
        $variant_keys=array();foreach($out['listStyles']as $style)$variant_keys[]=(!empty($style['ordered'])?'ordered-list':'list').'--'.$style['slug'];
        $out['listStyles'] = array_values( $out['listStyles'] );
        foreach($out['buttonStyles'] as $style){$variant_keys[]='button--'.$style['slug'];}
        foreach($out['separatorStyles']as $style){$variant_keys[]='separator--'.$style['slug'];}
        $out['extraStyles']=MTS_Styles::validate($input['extraStyles']??null);
        if(is_wp_error($out['extraStyles'])){return $out['extraStyles'];}
        $out['textExamples']=MTS_Styles::validate_examples($input['textExamples']??null);if(is_wp_error($out['textExamples']))return $out['textExamples'];
        $out['textSelections']=MTS_Styles::validate_selections($input['textSelections']??null,$out['extraStyles'],$out['textExamples']);
        if(is_wp_error($out['textSelections'])){return $out['textSelections'];}
        $out['articleOrder']=MTS_Styles::validate_article_order($input['articleOrder']??null);if(is_wp_error($out['articleOrder']))return $out['articleOrder'];
        $variant_keys=array_merge($variant_keys,MTS_Styles::keys($out['extraStyles']));
        $keys = array_merge( self::types(), array_keys( self::part_blocks() ), MTS_Elements::keys(), MTS_Forms::keys(), MTS_Content::keys(), MTS_Navigation::keys(), array( 'body','h1','h2','h3','h4','h5','h6' ), $variant_keys );
        if ( isset( $input['styles'] ) ) {
            if ( ! is_array( $input['styles'] ) || count( $input['styles'] ) > count( $keys ) ) { return self::error(); }
            foreach ( $input['styles'] as $key => $states ) {
                if ( ! in_array( $key, $keys, true ) || ! is_array( $states ) ) { return self::error(); }
                $group_part = MTS_Group_Styles::part( $key );
                if ( $group_part && false === strpos( $key, '--' ) ) { return self::error(); }
                foreach ( $states as $state => $props ) {
                    if ( $group_part && 'normal' !== $state ) { return self::error(); }
                    if ( ! in_array( $state, array( 'normal','hover','active','focus','disabled','readonly','invalid' ), true ) || ! is_array( $props ) ) { return self::error(); }
                    if('focus'===$state&&!MTS_Elements::focus_key($key)){return self::error();}
                    if(in_array($state,array('readonly','invalid'),true)&&'form'!==$key){return self::error();}
                    if('disabled'===$state&&!in_array($key,array('form','form-choice','button'),true)){return self::error();}
                    if ( ('button' === $key || 0 === strpos($key,'button--')) && array_key_exists( 'padding', $props ) ) {
                        // Preserve an explicitly configured uniform padding on both axes.
                        if ( ! array_key_exists( 'paddingH', $props ) ) { $props['paddingH'] = $props['padding']; }
                        if ( ! array_key_exists( 'paddingV', $props ) ) { $props['paddingV'] = $props['padding']; }
                        unset( $props['padding'] );
                    }
                    $clean = array();
                    foreach ( $props as $prop => $val ) {
                        if ( $group_part && ! in_array( $prop, MTS_Group_Styles::properties( $group_part ), true ) ) { return self::error(); }
                        if ( in_array($prop,array('indicatorVisible','indicatorHeight','indicatorColor'),true) && (('tabs'!==$key && 0!==strpos($key,'tabs--')) || 'active'!==$state) ) { return self::error(); }
                        if ( null === $val ) { if ( ! in_array( $prop, array_merge( array_keys(self::ranges()), array('text','background','borderColor','indicatorColor','indicatorVisible','font','weight','fontStyle','textTransform','decoration','marker','justify','wrap'), MTS_Effects::properties(), MTS_Images::properties(), MTS_Elements::properties() ), true ) ) { return self::error(); } $clean[$prop] = null; continue; }
                        if(in_array($prop,MTS_Elements::properties(),true)){
                            $val=MTS_Elements::validate_property($prop,$val,$out['palette']);if(is_wp_error($val)){return $val;}
                        } elseif(in_array($prop,MTS_Images::properties(),true)){
                            $val=MTS_Images::validate_property($key,$prop,$val);if(is_wp_error($val)){return $val;}
                        } elseif ( in_array( $prop, MTS_Effects::properties(), true ) ) {
                            $val = MTS_Effects::validate_property( $prop, $val, $out['shadows'] );
                            if ( is_wp_error( $val ) ) { return $val; }
                        } elseif ( 'indicatorVisible' === $prop ) {
                            if(!is_bool($val)){return self::error();}
                        } elseif ( in_array( $prop, array( 'text','background','borderColor','indicatorColor' ), true ) ) {
                            if ( null === $val || '' === $val ) { continue; }
                            if ( ! is_string( $val ) ) { return self::error(); }
                            if ( 0 === strpos( $val, 'palette:' ) ) {
                                if ( ! in_array( substr( $val, 8 ), array_column( $out['palette'], 'slug' ), true ) ) { return self::error(); }
                            } elseif ( ! ('background' === $prop && 'transparent' === $val) && ! preg_match( '/^#[0-9a-fA-F]{6}(?:[0-9a-fA-F]{2})?$/D', $val ) ) { return self::error(); }
                        } elseif ( isset( self::ranges()[$prop] ) ) {
                            $range = self::ranges()[$prop];
                            if('sizeRank'===$prop&&(!preg_match('/^(heading|body)--/',$key)||'normal'!==$state||!is_numeric($val)||(float)$val!==(float)(int)$val)){return self::error();}
                            if ( ! is_numeric( $val ) || ! is_finite( (float) $val ) || $val < $range[0] || $val > $range[1] ) { return self::error(); }
                            $val = round( (float) $val, 6 );
                        } elseif ('font'===$prop) {
                            if(!is_string($val)||(!isset(MTS_Project::fonts()[$val])&&!preg_match('/^wp-font-[1-9][0-9]*$/D',$val))){return self::error();}
                        } elseif ( 'weight' === $prop ) {
                            if ( ! in_array( (string) $val, array( '300','400','500','600','700','800','900' ), true ) ) { return self::error(); } $val = (string) $val;
                        } elseif(in_array($prop,array('fontStyle','textTransform'),true)){
                            if(!in_array($val,'fontStyle'===$prop?array('normal','italic'):array('none','uppercase','lowercase','capitalize'),true))return self::error();
                        } elseif ( 'decoration' === $prop ) {
                            if ( ! in_array( $val, array( 'none','underline','line-through','underline line-through' ), true ) ) { return self::error(); }
                        } elseif ( 'justify' === $prop ) {
                            if ( ! in_array( $val, array( 'flex-start', 'center', 'flex-end', 'space-between' ), true ) ) { return self::error(); }
                        } elseif ( 'wrap' === $prop ) {
                            if ( ! in_array( $val, array( 'wrap', 'nowrap' ), true ) ) { return self::error(); }
                        } elseif ( 'marker' === $prop ) {
                            if ( ! in_array( $val, 0===strpos($key,'ordered-list')?self::ordered_markers():self::markers(), true ) ) { return self::error(); }
                        } else { return self::error(); }
                        $clean[$prop] = $val;
                    }
                    if ( $group_part ) {
                        foreach ( $clean as $prop => $val ) {
                            if ( null === $val || '' === $val ) { unset( $clean[$prop] ); }
                            elseif ( is_array( $val ) && ! array_filter( $val, static function( $part_value ) { return null !== $part_value; } ) ) { unset( $clean[$prop] ); }
                        }
                        if ( ! $clean ) { continue; }
                    }
                    $out['styles'][$key][$state] = $clean;
                }
            }
        }
        if ( isset( $input['canvas'] ) ) {
            if ( ! is_array( $input['canvas'] ) || count( $input['canvas'] ) > 40 ) { return self::error(); }
            $ids = array();
            foreach ( $input['canvas'] as $item ) {
                if ( ! is_array( $item ) || ! isset( $item['id'], $item['type'] ) || ! self::slug_valid( $item['id'] ) || isset( $ids[$item['id']] ) || ! in_array( $item['type'], self::types(), true ) ) { return self::error(); }
                $style = isset( $item['style'] ) ? $item['style'] : '';
                if ( ! is_string( $style ) || ( '' !== $style && ( ! in_array($item['type'],array_merge(array('list','ordered-list','button','separator'),array_keys(MTS_Styles::families())),true) || ! in_array( $style, array_column( 'button'===$item['type']?$out['buttonStyles']:('separator'===$item['type']?$out['separatorStyles']:(in_array($item['type'],array('list','ordered-list'),true)?array_values(array_filter($out['listStyles'],static function($s)use($item){return !empty($s['ordered'])===('ordered-list'===$item['type']);})):$out['extraStyles'][$item['type']])), 'slug' ), true ) ) ) ) { return self::error(); }
                $out['canvas'][] = array( 'id' => $item['id'], 'type' => $item['type'], 'style' => $style ); $ids[$item['id']] = true;if(isset($item['order'])){if(!is_int($item['order'])||$item['order']<0||$item['order']>9999999999999)return self::error();$out['canvas'][count($out['canvas'])-1]['order']=$item['order'];}
            }
        }
        return $out;
    }
    /** Legacy tracking used em; convert once at the old element font size. */
    public static function migrate_tracking( $project ) {
        $design = $project['design'];
        foreach ( $design['styles'] as $key => &$states ) {
            $font_size = isset( $project['typography'][$key] ) ? $project['typography'][$key]['size'] : $project['typography']['body']['size'];
            if ( 'accordion' === $key ) { $font_size = $project['typography']['h3']['size']; }
            $normal_size = $states['normal']['size'] ?? $font_size;
            foreach ( $states as &$props ) {
                if ( ! isset( $props['letterSpacing'] ) ) { continue; }
                if ( $props['letterSpacing'] < -0.1 || $props['letterSpacing'] > 1 ) { return self::error(); }
                $props['letterSpacing'] = round( $props['letterSpacing'] * ( $props['size'] ?? $normal_size ) * 16, 6 );
            }
            unset( $props );
        }
        unset( $states );
        return $design;
    }
    private static function error() { return new WP_Error( 'mts_invalid_design', __( 'Invalid palette or styles. Check colors, names, and values.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
    private static function slug_valid( $v ) { return is_string( $v ) && preg_match( '/^[a-z][a-z0-9-]{0,47}$/D', $v ); }
    public static function ordered_markers(){return array('decimal','decimal-leading-zero','lower-alpha','upper-alpha','lower-roman','upper-roman','none');}
    public static function markers() { return array( 'disc','circle','square','decimal','arrow','check','dash','none','image','decimal-leading-zero','lower-alpha','upper-alpha','lower-roman','upper-roman' ); }
    public static function ranges() { return array( 'indicatorHeight'=>array(0,16), 'letterSpacing' => array(-32,192), 'sizeRank' => array(0,8), 'size' => array(.5,6), 'line' => array(.8,3), 'borderWidth' => array(0,12), 'radius' => array(0,64), 'padding' => array(0,8), 'paddingH' => array(0,8), 'paddingV' => array(0,8), 'gap' => array(0,8), 'before' => array(0,16), 'after' => array(0,16), 'indent' => array(0,8) ); }
    public static function design( $p ) { return isset( $p['design'] ) ? $p['design'] : self::defaults(); }
    public static function reference( $v, $css = false ) { return 0 === strpos( $v, 'palette:' ) ? ( $css ? 'var(--wp--preset--color--' . substr( $v, 8 ) . ')' : 'var:preset|color|' . substr( $v, 8 ) ) : $v; }
    public static function defaults_for( $key ) {
        if(in_array($key,MTS_Forms::keys(),true)){return MTS_Forms::defaults($key);}
        if(in_array($key,MTS_Elements::keys(),true)){return MTS_Elements::defaults($key);}
        if(in_array($key,array_merge(MTS_Navigation::types(),MTS_Navigation::keys()),true)){return MTS_Navigation::defaults($key);}
        if(in_array($key,array_merge(MTS_Content::types(),MTS_Content::keys()),true)){return MTS_Content::defaults($key);}
        if ( 'separator' === $key ) { return array('text'=>'palette:contrast','borderWidth'=>1,'separatorMode'=>'line','separatorWidth'=>25,'separatorHeight'=>4,'before'=>2,'after'=>2); }
        if ( 'link' === $key ) { return array( 'text'=>'palette:accent','decoration'=>'underline' ); }
        if ( 'button' === $key ) { return array( 'text'=>'palette:base','background'=>'palette:accent','paddingH'=>3,'paddingV'=>1.5,'radius'=>4,'weight'=>'600','decoration'=>'none' ); }
        if ( 'tabs' === $key ) { return array( 'text'=>'palette:contrast','background'=>'palette:accent-2','padding'=>1.5,'radius'=>0 ); }
        if ( 'accordion' === $key ) { return array( 'text'=>'palette:contrast','background'=>'palette:accent-2','padding'=>2,'radius'=>0,'borderWidth'=>1,'borderColor'=>'palette:accent-3' ); }
        if(in_array($key,array('tabs-panel','accordion-panel'),true)){return array('background'=>'palette:base','text'=>'palette:contrast');}
        if ( 'tabs-list' === $key ) { return array( 'gap'=>0, 'justify'=>'flex-start', 'wrap'=>'wrap' ); }
        if ( 'tabs-container' === $key ) { return array( 'gap'=>2 ); }
        if ( in_array( $key, array( 'accordion-container', 'accordion-item' ), true ) ) { return array( 'gap'=>0 ); }
        if('ordered-list'===$key)return array('indent'=>3,'gap'=>1,'marker'=>'decimal');
        if ( 0 === strpos( $key, 'list' ) ) { return array( 'indent'=>3,'gap'=>1,'marker'=>'disc' ); }
        return array();
    }
    public static function effective( $p, $key, $state = 'normal' ) { return MTS_Global_Styles::effective(self::base_effective($p,$key,$state),$p,$key,$state); }
    private static function base_effective( $p, $key, $state = 'normal' ) {
        $d = self::design( $p );
        if('focus'===$state&&MTS_Elements::focus_key($key)){$base=false!==strpos($key,'--')?self::effective($p,explode('--',$key)[0],'focus'):MTS_Elements::focus_defaults();if(!in_array('accent',array_column($d['palette'],'slug'),true)){$base['outlineColor']='#2271b1';}$overrides=$d['styles'][$key]['focus']??array();foreach(array('outlineWidth','outlineOffset','outlineStyle','outlineColor')as $prop){if(array_key_exists($prop,$overrides)&&null===$overrides[$prop])unset($overrides[$prop]);}return array_replace($base,$overrides);}
        $extra=MTS_Styles::resolve($p,$key,$state);if(null!==$extra){return $extra;}
        if(0===strpos($key,'separator--')){
            $base=self::defaults_for('separator');$base['separatorWidth']=100;
            if('separator--dots'===$key){$base['separatorMode']='dots';}
            if('normal'!==$state){$base=array();}
            return array_replace($base,$d['styles'][$key][$state]??array());
        }
        if(0===strpos($key,'button--')){
            $base=self::effective($p,'button',$state);
            $base+=array('borderWidth'=>0,'borderColor'=>'palette:accent','shadow'=>'none');
            if('button--outline'===$key){
                $base=array_replace($base,array('text'=>'palette:accent','background'=>'transparent','borderWidth'=>1));
            }
            if('hover'===$state&&'button--outline'===$key){$base=array('text'=>'palette:accent','background'=>'transparent','borderColor'=>'palette:accent');}
            elseif('normal'!==$state&&'hover'!==$state){$base=array();}
            foreach($base as $prop=>$v){if(is_string($v)&&0===strpos($v,'palette:')&&!in_array(substr($v,8),array_column($d['palette'],'slug'),true)){unset($base[$prop]);}}
            return array_replace($base,$d['styles'][$key][$state]??array());
        }
        // Defaults follow built-in palette references only while these entries exist.
        $base = self::defaults_for( 0 === strpos($key,'list--') ? 'list' : (0===strpos($key,'ordered-list--')?'ordered-list':$key) );
        if('accordion'===$key&&'normal'===$state&&'titles'===MTS_Adaptation::value($p)['typography']){$heading=$p['typography']['h3'];$reference=$p['design']['styles']['h3']['normal']??array();$base['size']=$reference['size']??$heading['size'];$base['line']=$reference['line']??MTS_Project::line_pixels($heading,$p['grid'])/($base['size']*16);}
        foreach ( $base as $prop => $v ) { if ( is_string($v) && 0 === strpos($v,'palette:') && ! in_array(substr($v,8),array_column($d['palette'],'slug'),true) ) { unset($base[$prop]); } }
        if ( 0 === strpos( $key,'list--' ) || 0===strpos($key,'ordered-list--') ) { foreach ( $d['listStyles'] as $s ) { if ( $key === (!empty($s['ordered'])?'ordered-list':'list').'--'.$s['slug'] ) { $base['marker']=$s['marker']; } } }
        if ( 'hover' === $state && in_array($key,array('link','button'),true) ) { $base = array('text'=>'palette:contrast'); if('button'===$key){$base=array('background'=>'palette:accent');} }
        elseif ( 'active' === $state && in_array($key,array('tabs','accordion'),true) ) { $base=array('text'=>'palette:contrast','background'=>'palette:accent-2');if('tabs'===$key)$base['indicatorColor']='palette:accent'; }
        elseif ( 'normal' !== $state ) { $base=MTS_Forms::defaults($key,$state); }
        if('form-error'===$key&&'normal'===$state&&in_array('accent-8',array_column($d['palette'],'slug'),true))$base['text']='palette:accent-8';
        if('form'===$key&&'invalid'===$state){$base['borderColor']=self::effective($p,'form-error')['text']??'#b32d2e';}
        foreach($base as $prop=>$v){if(is_string($v)&&0===strpos($v,'palette:')&&!in_array(substr($v,8),array_column($d['palette'],'slug'),true)){unset($base[$prop]);}}
        $props=array_replace( $base, $d['styles'][$key][$state] ?? array() );return 'normal'===$state?MTS_Component_Rhythm::normalize($key,$props):$props;
    }
    public static function native_style( $props, $base ) {
        $out=array();
        if(isset($props['font'])){$out['typography']['fontFamily']='var:preset|font-family|'.$props['font'];}
        foreach(array('text'=>'text','background'=>'background')as $a=>$b){if(isset($props[$a])){$out['color'][$b]=self::reference($props[$a]);}}
        foreach(array('size'=>'fontSize','line'=>'lineHeight','weight'=>'fontWeight','fontStyle'=>'fontStyle','textTransform'=>'textTransform','decoration'=>'textDecoration','letterSpacing'=>'letterSpacing')as $a=>$b){if(isset($props[$a])){$out['typography'][$b]='size'===$a?$props[$a].'rem':('letterSpacing'===$a?$props[$a].'px':(string)$props[$a]);}}
        foreach(array('borderColor'=>'color','borderWidth'=>'width','radius'=>'radius')as $a=>$b){if(isset($props[$a])){$out['border'][$b]='borderColor'===$a?self::reference($props[$a]):$props[$a].'px';}}
        if(isset($props['borderWidth'])){$out['border']['style']='solid';}
        if(isset($props['padding'])){$v=($props['padding']*$base/16).'rem';$out['spacing']['padding']=array_fill_keys(array('top','right','bottom','left'),$v);}
        foreach(array('paddingH'=>array('left','right'),'paddingV'=>array('top','bottom'))as $axis=>$sides){if(isset($props[$axis])){foreach($sides as $side){$out['spacing']['padding'][$side]=($props[$axis]*$base/16).'rem';}}}
        foreach(array('before'=>'top','after'=>'bottom')as $a=>$b){if(isset($props[$a])){$out['spacing']['margin'][$b]=($props[$a]*$base/16).'rem';}}
        return MTS_CSS::native(array_replace_recursive( $out, MTS_Effects::native_style( $props, $base ) ),$props['customCss']??'');
    }
    public static function theme_json( $json, $p ) {
        $d=self::design($p);$base=$p['grid']['base'];
        $json['settings']['shadow']=array('defaultPresets'=>false,'presets'=>array_map(static function($shadow){return array('slug'=>$shadow['slug'],'name'=>$shadow['name'],'shadow'=>MTS_Effects::shadow_value($shadow));},$d['shadows']));
        $advanced = self::advanced_css( $p );
        if ( $advanced ) { $json['styles']['css'] = $advanced; }
        $json['settings']['color']=array('defaultPalette'=>false,'palette'=>$d['palette']);
        foreach(array('body','h1','h2','h3','h4','h5','h6')as $key){$normal=self::native_style($d['styles'][$key]['normal']??array(),$base);if('body'===$key){$json['styles']['blocks']['core/paragraph']=array_replace_recursive($json['styles']['blocks']['core/paragraph'],$normal);}else{$json['styles']['elements'][$key]=array_replace_recursive($json['styles']['elements'][$key],$normal);}}
        foreach(array('link','button')as $key){$normal=self::native_style(self::effective($p,$key),$base);$hover=self::native_style(self::effective($p,$key,'hover'),$base);if($hover){$normal[':hover']=$hover;}if($normal){$json['styles']['elements'][$key]=$normal;}}
        foreach($d['buttonStyles']??self::defaults()['buttonStyles'] as $style){
            $json['styles']['blocks']['core/button']['variations'][$style['slug']]=self::native_style(self::effective($p,'button--'.$style['slug']),$base);
        }
        $json['styles']['blocks']['core/separator']=self::separator_style(self::effective($p,'separator'),$base);
        foreach($d['separatorStyles']??self::defaults()['separatorStyles']as $style){
            $json['styles']['blocks']['core/separator']['variations'][$style['slug']]=self::separator_style(self::effective($p,'separator--'.$style['slug']),$base);
        }
        // core/list represents both ul and ol. Apply authored list styles through ul-scoped portable CSS only.
        foreach ( self::part_blocks() as $key => $block ) {
            $props = self::effective( $p, $key );
            $style = self::native_style( $props, $base );
            if ( 'tabs-list' === $key ) {
                // Core routes these tab-list properties to buttons; the parent bar
                // needs its own selector in the portable component stylesheet.
                unset( $style['color'], $style['border'], $style['spacing']['padding'] );
                if ( empty( $style['spacing'] ) ) { unset( $style['spacing'] ); }
            }
            if ( isset( $props['gap'] ) ) { $style['spacing']['blockGap'] = ( $props['gap'] * $base / 16 ) . 'rem'; }
            if ( $style ) { $json['styles']['blocks'][$block] = $style; }
        }
        // Borders, padding and state colors target the toggle in components.css,
        // avoiding a second border on the heading wrapper.
        $accordion=self::native_style(self::effective($p,'accordion'),$base);
        unset($accordion['border'],$accordion['spacing'],$accordion['color'],$accordion['shadow']);
        if($accordion){$json['styles']['blocks']['core/accordion-heading']=$accordion;}
        return MTS_Navigation::theme_json(MTS_Elements::theme_json(MTS_Content::theme_json(MTS_Styles::theme_json($json,$p),$p),$p),$p);
    }
    private static function separator_style($props,$base){$style=self::native_style($props,$base);if(in_array($props['separatorMode']??'line',array('image','dots'),true)){$style['border']=array('width'=>'0px','style'=>'none');}return $style;}
    public static function css_props( $props, $base ) {
        $css='';if(isset($props['font'])){$css.='font-family:var(--wp--preset--font-family--'.$props['font'].');';}$map=array('text'=>'color','background'=>'background-color','borderColor'=>'border-color','weight'=>'font-weight','fontStyle'=>'font-style','textTransform'=>'text-transform','decoration'=>'text-decoration');
        foreach($map as $a=>$b){if(isset($props[$a])){$css.=$b.':'.self::reference((string)$props[$a],true).';';}}
        foreach(array('size'=>'font-size','line'=>'line-height','borderWidth'=>'border-width','radius'=>'border-radius','padding'=>'padding','before'=>'margin-block-start','after'=>'margin-block-end')as $a=>$b){if(isset($props[$a])){$v=$props[$a];$unit='';if(in_array($a,array('padding','before','after'),true)){$v=$v*$base/16;$unit='rem';}elseif('size'===$a){$unit='rem';}elseif('line'!==$a){$unit='px';}$css.=$b.':'.$v.$unit.';';}}
        foreach(array('paddingH'=>array('left','right'),'paddingV'=>array('top','bottom'))as $axis=>$sides){if(isset($props[$axis])){foreach($sides as $side){$css.='padding-'.$side.':'.($props[$axis]*$base/16).'rem;';}}}
        if(isset($props['letterSpacing'])){$css.='letter-spacing:'.$props['letterSpacing'].'px;';}
        if(isset($props['borderWidth'])){$css.='border-style:solid;';}return $css . MTS_Effects::css_props( $props, $base ).MTS_Elements::extra_props($props);
    }
    public static function css( $p, $preview = false, $images = array() ) {
        $d=self::design($p);$b=$p['grid']['base'];$css="/* Component styles; native palette variables remain live. */\n";
        $css .= MTS_Effects::preset_css( $d['shadows'] ?? MTS_Effects::defaults() );
        foreach ( array('body','h1','h2','h3','h4','h5','h6') as $key ) {
            $selector = 'body' === $key ? 'p' : $key;
            $props = $d['styles'][$key]['normal'] ?? array();
            $css .= $selector . '{' . MTS_Effects::css_props( $props, $b ) . "}\n";
        }
        // Small selector-specific rules supplement native theme.json capabilities.
        $selectors=array('link'=>'a:where(:not(.wp-element-button))','button'=>'.wp-element-button, .wp-block-button__link','tabs'=>'.wp-block-tab-list button','accordion'=>'.wp-block-accordion-heading__toggle');
        foreach($selectors as $key=>$selector){
            if($preview||!in_array($key,array('link','button'),true))$css.=$selector.'{'.self::css_props(self::effective($p,$key),$b)."}\n";
            foreach(array('hover','active')as $state){if('active'===$state&&!in_array($key,array('tabs','accordion'),true)){continue;}
                $sels=array();foreach(explode(', ',$selector)as $sel){$suffix='hover'===$state?':hover':('tabs'===$key?'[aria-selected="true"]':'[aria-expanded="true"]');$sels[]=$sel.$suffix;if($preview){$sels[]=$sel.'.mts-state-'.$state;}}
                $css.=implode(',',$sels).'{'.self::css_props(self::effective($p,$key,$state),$b)."}\n";
                if('button'===$key&&'hover'===$state&&((self::effective($p,$key,$state)['background']??'')==='palette:accent'))$css.=implode(',',$sels).'{background:color-mix(in srgb, var(--wp--preset--color--accent) 88%, black);}' ;
                if('tabs'===$key && 'active'===$state){$css.=self::indicator_css($sels,self::effective($p,$key,$state));}
            }
        }
        foreach($d['buttonStyles']??self::defaults()['buttonStyles'] as $style){
            $key='button--'.$style['slug'];$selector=self::button_selector($style['slug']);
            if($preview||!in_array($key,array('link','button'),true))$css.=$selector.'{'.self::css_props(self::effective($p,$key),$b)."}\n";
            $sels=array($selector.':hover');if($preview){$sels[]=$selector.'.mts-state-hover';}
            $css.=implode(',',$sels).'{'.self::css_props(self::effective($p,$key,'hover'),$b)."}\n";
        }
        $outline=self::effective($p,'button--outline','hover');if(($outline['background']??'')==='transparent'&&($outline['text']??'')==='palette:accent')$css.=self::button_selector('outline').':hover{background:color-mix(in srgb, var(--wp--preset--color--accent) 10%, transparent);}' ;
        $parts = array(
            'tabs-container'=>'.wp-block-tabs', 'tabs-list'=>':where(.wp-block-tabs) .wp-block-tab-list',
            'tabs-panels'=>'.wp-block-tab-panels', 'tabs-panel'=>'.wp-block-tab-panel',
            'accordion-container'=>'.wp-block-accordion', 'accordion-item'=>'.wp-block-accordion-item',
            'accordion-panel'=>'.wp-block-accordion-panel',
        );
        foreach ( $parts as $key => $selector ) {
            $props = self::effective( $p, $key );
            $css .= $selector . '{box-sizing:border-box;' . self::css_props( $props, $b );
            if ( isset( $props['gap'] ) ) { $css .= 'gap:' . ( $props['gap'] * $b / 16 ) . 'rem;'; }
            if ( isset( $props['justify'] ) ) { $css .= 'justify-content:' . $props['justify'] . ';'; }
            if ( isset( $props['wrap'] ) ) { $css .= 'flex-wrap:' . $props['wrap'] . ';'; }
            $css .= "}\n";
            if ( isset( $props['gap'] ) && in_array( $key, array( 'tabs-container','accordion-container','accordion-item' ), true ) ) {
                $css .= $selector . '>:where(*+*){margin-block-start:' . ( $props['gap'] * $b / 16 ) . "rem;}\n";
            }
            if ( in_array( $key, array( 'tabs-panel','accordion-panel' ), true ) ) {
                // Paragraphs have their own global typography; explicitly chosen
                // panel typography must also reach those text blocks.
                $text = array_intersect_key( $props, array_flip( array( 'text','size','line','weight','fontStyle','textTransform','decoration','letterSpacing' ) ) );
                $css .= $selector . ' :where(p,li){' . self::css_props( $text, $b ) . "}\n";
            }
        }
        foreach(array_merge(array(array('slug'=>'','marker'=>'disc'),array('slug'=>'','marker'=>'decimal','ordered'=>true)),$d['listStyles'])as $s){$family=!empty($s['ordered'])?'ordered-list':'list';$key=$family.(''===$s['slug']?'':'--'.$s['slug']);$props=self::effective($p,$key);$selector=(!empty($s['ordered'])?'ol':'ul').'.wp-block-list'.(''===$s['slug']?'':'.is-style-'.$s['slug']);
            $nativeOrdered=$family==='ordered-list'&&$s['slug']===''&&!isset($d['styles'][$key]['normal']['marker']);
            $marker=$props['marker']??$s['marker'];if('image'===$marker){$marker=empty($props['imageId'])?'disc':'none';}
            // css_props already includes all box effects. Keep the marker in this same rule.
            $css.=$selector.'{'.self::css_props($props,$b).'padding-inline-start:'.(($props['indent']??3)*$b/16).'rem;'.(!$nativeOrdered?'list-style-type:'.(in_array($marker,array('arrow','check','dash'),true)?'disc':$marker).';':'').'}'."\n";
            if(!$nativeOrdered){if(in_array($marker,array('arrow','check','dash'),true)){$glyph=array('arrow'=>'→','check'=>'✓','dash'=>'—')[$marker];$css.=$selector.'>li::marker{content:"'.$glyph.'  ";}' ."\n";}else{$css.=$selector.'>li::marker{content:normal;}' ."\n";}}
            $css.=$selector.'>li+li{margin-block-start:'.(($props['gap']??1)*$b/16).'rem;}' ."\n";
        }
        return MTS_Adaptation::css($css . MTS_Elements::css($p,$preview) . MTS_Navigation::css($p,$preview) . MTS_Content::css($p,$preview) . MTS_Images::css($p,$images,$preview) . MTS_Styles::css($p,$preview) . self::advanced_css( $p, $preview ) . MTS_Styles::css($p,$preview,true).MTS_Elements::focus_css($p,$preview),$p) . ( $preview ? MTS_Group_Styles::preview_css( $p ) : '' );
    }
    /** Native active-tab marker: independent of button borders and box spacing. */
    public static function indicator_css($selectors,$props) {
        $selectors=array_map(static function($s){return $s.'::before';},$selectors);
        $visible=$props['indicatorVisible']??true;
        $height=$props['indicatorHeight']??2;
        $color=isset($props['indicatorColor'])?self::reference($props['indicatorColor'],true):'currentColor';
        return implode(',',$selectors).'{content:"";position:absolute;pointer-events:none;left:0;bottom:0;width:100%;display:'.($visible?'block':'none').';border-bottom:'.$height.'px solid '.$color.";}\n";
    }
    public static function advanced_css( $p, $preview = false ) {
        $selectors = array_merge( array('body'=>'p','h1'=>'h1','h2'=>'h2','h3'=>'h3','h4'=>'h4','h5'=>'h5','h6'=>'h6',
            'link'=>'a:where(:not(.wp-element-button))','button'=>'.wp-element-button, .wp-block-button__link','tabs'=>'.wp-block-tab-list button','accordion'=>'.wp-block-accordion-heading__toggle','list'=>'ul.wp-block-list','ordered-list'=>'ol.wp-block-list','separator'=>'.wp-block-separator'),
            array_combine(array_keys(self::part_blocks()),array('.wp-block-tabs',':where(.wp-block-tabs) .wp-block-tab-list','.wp-block-tab-panels','.wp-block-tab-panel','.wp-block-accordion','.wp-block-accordion-item','.wp-block-accordion-panel')) );
        $selectors=array_merge($selectors,MTS_Content::selectors(),MTS_Elements::selectors(),MTS_Navigation::selectors());
        $css='';
        foreach ( self::design($p)['styles'] as $key=>$states ) {
            $selector=$selectors[$key]??(0===strpos($key,'ordered-list--')?'ol.wp-block-list.is-style-'.substr($key,14):(0===strpos($key,'list--')?'ul.wp-block-list.is-style-'.substr($key,6):(0===strpos($key,'button--')?self::button_selector(substr($key,8)):(0===strpos($key,'separator--')?'.wp-block-separator.is-style-'.substr($key,11):''))));
            if(!$selector){continue;}
            foreach($states as $state=>$props){
                if(empty($props['customCss'])||in_array($state,array('focus','disabled','readonly','invalid'),true)){continue;}
                $suffix='hover'===$state?':hover':('active'===$state?('tabs'===$key?'[aria-selected="true"]':'[aria-expanded="true"]'):'');
                $sels=array_map(static function($sel)use($suffix){return $sel.$suffix;},explode(', ',$selector));
                if($preview&&'normal'!==$state){foreach(explode(', ',$selector)as $sel){$sels[]=$sel.'.mts-state-'.$state;}}
                $css.=implode(',',$sels).'{'.$props['customCss']."}\n";
            }
        }
        return $css;
    }
    public static function button_selector($slug) {return '.wp-block-button.is-style-'.$slug.' .wp-block-button__link';}
    private static function block( $type,$html,$attrs=array() ) {return '<!-- wp:'.$type.(empty($attrs)?'':' '.wp_json_encode($attrs)).' -->'.$html.'<!-- /wp:'.$type.' -->';}
    public static function specimen( $p, $assets=null ) {
        $out='';foreach(self::design($p)['canvas']as $item){$type=$item['type'];$html=MTS_Content::specimen($type,$item['id']).MTS_Elements::specimen($type,$p,$assets).MTS_Navigation::specimen($type);$styleClass=$item['style']?' is-style-'.$item['style']:'';$styleAttrs=$item['style']?array('className'=>'is-style-'.$item['style']):array();
            if(in_array($type,MTS_Group_Styles::FAMILIES,true)){$html=MTS_Group_Styles::specimen($item,'preview'===($assets['mode']??''));}
            if('separator'===$type){$cl=$item['style']?' is-style-'.$item['style']:'';$attrs=$item['style']?array('className'=>'is-style-'.$item['style']):array();$html=self::block('separator','<hr class="wp-block-separator has-alpha-channel-opacity'.$cl.'"/>',$attrs);}
            if('link'===$type){$html=self::block('paragraph','<p><a href="#exemple">' . esc_html__( 'A link to explore', 'minimal-theme-studio' ) . '</a></p>');}
            if('button'===$type){$cl=$item['style']?' is-style-'.$item['style']:'';$attrs=$item['style']?array('className'=>'is-style-'.$item['style']):array();$html=self::block('buttons','<div class="wp-block-buttons">'.self::block('button','<div class="wp-block-button'.$cl.'"><a class="wp-block-button__link wp-element-button" href="#exemple">' . esc_html__( 'Explore', 'minimal-theme-studio' ) . '</a></div>',$attrs).'</div>');}
            if(in_array($type,array('list','ordered-list'),true)){$tag='ordered-list'===$type?'ol':'ul';$cl=$item['style']?' is-style-'.$item['style']:'';$attrs=$item['style']?array('className'=>'is-style-'.$item['style']):array();$lis='';foreach(array(__( 'A first list item', 'minimal-theme-studio' ),__( 'A second item for comparison', 'minimal-theme-studio' ),__( 'A sequence of well-ordered ideas', 'minimal-theme-studio' ))as $text){$lis.=self::block('list-item','<li>'.$text.'</li>');}$html=self::block('list','<'.$tag.' class="wp-block-list'.$cl.'">'.$lis.'</'.$tag.'>',array_merge($attrs,'ol'===$tag?array('ordered'=>true):array()));}
            if('tabs'===$type){$list=self::block('tab-list','<div class="wp-block-tab-list" role="tablist"><button type="button" role="tab">' . esc_html__( 'Overview', 'minimal-theme-studio' ) . '</button><button type="button" role="tab">' . esc_html__( 'Details', 'minimal-theme-studio' ) . '</button></div>');$panels='';foreach(array(__( 'Overview', 'minimal-theme-studio' ),__( 'Details', 'minimal-theme-studio' ))as $i=>$label){$panels.=self::block('tab-panel','<section class="wp-block-tab-panel" role="tabpanel" tabindex="0">'.self::block('paragraph','<p>'.($i?__( 'The details complete the picture.', 'minimal-theme-studio' ):__( 'A first panel to introduce the content.', 'minimal-theme-studio' )).'</p>').'</section>',array('label'=>$label));}$html=self::block('tabs','<div class="wp-block-tabs'.$styleClass.'">'.$list.self::block('tab-panels','<div class="wp-block-tab-panels">'.$panels.'</div>').'</div>',$styleAttrs);}
            if('accordion'===$type){$items='';foreach(array(__( 'A first topic', 'minimal-theme-studio' ),__( 'A second topic', 'minimal-theme-studio' ))as $i=>$label){$heading=self::block('accordion-heading','<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">'.$label.'</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>');$panel=self::block('accordion-panel','<div class="wp-block-accordion-panel" role="region">'.self::block('paragraph','<p>' . esc_html__( 'Click the heading to reveal the content.', 'minimal-theme-studio' ) . '</p>').'</div>');$items.=self::block('accordion-item','<div class="wp-block-accordion-item">'.$heading.$panel.'</div>',$styleAttrs);}$html=self::block('accordion','<div class="wp-block-accordion'.$styleClass.'" role="group">'.$items.'</div>',$styleAttrs);}
            $html=MTS_Context::component($html,$type,$p,$item['id']);
            $sample_gap=MTS_Adaptation::length(MTS_Layout::value($p)['gutter']*$p['grid']['base']/16,$p,'space');$class='mts-sample-'.$item['id'];$out.=self::block('group','<div class="wp-block-group '.$class.'" style="margin-top:'.$sample_gap.';margin-bottom:'.(0).'rem">'.$html.'</div>',array('className'=>$class,'style'=>array('spacing'=>array('margin'=>array('top'=>$sample_gap,'bottom'=>'0rem')))));
        }return $out;
    }
    public static function minimum( $p ) { if(!empty($p['siteBackground']['imageId'])&&!empty($p['siteBackground']['gradient']))return '7.1'; $v=(MTS_Content::has_form($p)||MTS_Elements::has_focus($p))?'6.9':'6.6';foreach(self::design($p)['canvas']as $item){if('tabs'===$item['type']){return '7.1';}if('accordion'===$item['type']){$v='6.9';}}return $v; }
    public static function theme_setup( $p ) {
        // phpcs:disable WordPress.PHP.DevelopmentFunctions.error_log_var_export -- Serialize the style names and labels as PHP literals in the exported theme's functions.php.
        $styles=self::design($p)['listStyles'];$code='';foreach($styles as $s){$code.="    register_block_style( 'core/list', ".var_export(array('name'=>$s['slug'],'label'=>$s['name'].(!empty($s['ordered'])?' · OL':' · UL')),true)." );\n";}
        foreach(self::design($p)['buttonStyles']??self::defaults()['buttonStyles'] as $s){
            if('outline'===$s['slug']){continue;}
            $code.="    register_block_style( 'core/button', ".var_export(array('name'=>$s['slug'],'label'=>$s['name'].(!empty($s['ordered'])?' · OL':' · UL')),true)." );\n";
        }
        foreach(self::design($p)['separatorStyles']??self::defaults()['separatorStyles']as $s){
            if(in_array($s['slug'],array('wide','dots'),true)){continue;}
            $code.="    register_block_style( 'core/separator', ".var_export(array('name'=>$s['slug'],'label'=>$s['name'].(!empty($s['ordered'])?' · OL':' · UL')),true)." );\n";
        }
        // phpcs:enable WordPress.PHP.DevelopmentFunctions.error_log_var_export
        return ($code?"add_action( 'init', function () {\n".$code."} );\n":'' ) . MTS_Styles::setup($p);
    }
}
