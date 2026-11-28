<?php
/** Shared, bounded adaptation. Stored element values always remain reference values. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class MTS_Adaptation {
    public static function defaults() {
        return array( 'profile'=>'composition', 'typography'=>'stable', 'spacing'=>'stable', 'content'=>'stable', 'minViewport'=>400, 'maxViewport'=>2000, 'minScale'=>1, 'maxScale'=>1.125, 'contentMinScale'=>1, 'contentMaxScale'=>1.125, 'linkContentTypography'=>false, 'forceWordPressTypography'=>true );
    }
    public static function value( $p ) {
        $input=$p['adaptation']??array();$a=array_replace(self::defaults(),array('contentMinScale'=>$input['minScale']??1,'contentMaxScale'=>$input['maxScale']??1.125),$input);
        // Older projects with different progressions stay independent; never change their values.
        if(!array_key_exists('linkContentTypography',$input))$a['linkContentTypography']='lecture'===$a['profile']&&'all'===$a['typography']&&'follow'===$a['content']&&$a['minScale']==$a['contentMinScale']&&$a['maxScale']==$a['contentMaxScale'];
        return $a;
    }
    public static function validate( $input ) {
        if ( null === $input ) { return self::defaults(); }
        if ( ! is_array( $input ) || array_diff( array_keys( $input ), array_keys( self::defaults() ) ) ) { return self::error(); }
        $out = self::value(array('adaptation'=>$input));
        foreach ( array('profile'=>array('composition','lecture','mixte'),'typography'=>array('stable','titles','all'),'spacing'=>array('stable','follow'),'content'=>array('stable','follow')) as $key=>$choices ) {
            if ( ! in_array( $out[$key], $choices, true ) ) { return self::error(); }
        }
        foreach ( array('minViewport'=>array(240,2400),'maxViewport'=>array(400,4000),'minScale'=>array(.75,1),'maxScale'=>array(1,1.5),'contentMinScale'=>array(.75,1),'contentMaxScale'=>array(1,1.5)) as $key=>$range ) {
            if ( ! is_numeric($out[$key]) || ! is_finite((float)$out[$key]) || $out[$key]<$range[0] || $out[$key]>$range[1] ) { return self::error(); }
            $out[$key]=round((float)$out[$key],6);
        }
        if(!is_bool($out['linkContentTypography'])||!is_bool($out['forceWordPressTypography']))return self::error();
        if($out['linkContentTypography']&&('follow'!==$out['content']||'stable'===$out['typography']||$out['minScale']!==$out['contentMinScale']||$out['maxScale']!==$out['contentMaxScale']))return self::error();
        if ( $out['maxViewport'] - $out['minViewport'] < 160 ) { return self::error(); }
        return $out;
    }
    private static function error() { return new WP_Error('mts_invalid_adaptation',__( 'Invalid responsive settings. Viewport bounds must be at least 160 px apart. Minimum scale: 75–100%. Maximum scale: 100–150%.', 'minimal-theme-studio' ),array('status'=>400)); }
    public static function fluid( $p, $role ) {
        $a=self::value($p);
        if('reading'===$role){return 'follow'===($a['content']??'stable');}
        if ( in_array($role,array('space','heading-space'),true) ) {
            return 'follow'===$a['spacing'] && ('all'===$a['typography'] || ('heading-space'===$role && 'titles'===$a['typography']));
        }
        return 'all'===$a['typography'] || ('heading'===$role && 'titles'===$a['typography']);
    }
    private static function number( $v ) { return rtrim(rtrim(number_format($v,8,'.',''),'0'),'.'); }
    public static function unit( $p, $role ) {
        if ( ! self::fluid($p,$role) ) { return '1rem'; }
        $a=self::value($p);if('reading'===$role){$a['minScale']=$a['contentMinScale'];$a['maxScale']=$a['contentMaxScale'];}$slope=($a['maxScale']-$a['minScale'])/($a['maxViewport']-$a['minViewport']);
        return 'clamp('.self::number($a['minScale']).'rem, calc('.self::number($a['minScale']-$slope*$a['minViewport']).'rem + '.self::number($slope*1600).'vw), '.self::number($a['maxScale']).'rem)';
    }
    public static function length( $rem, $p, $role ) {
        if ( ! self::fluid($p,$role) || 0==(float)$rem ) { return self::number($rem).'rem'; }
        return 'calc('.self::number($rem).' * var(--wp--custom--adaptation--'.$role.'-unit))';
    }
    public static function selector_role( $selector ) {
        $selector=preg_replace('~/\*.*?\*/~s','',$selector);
        return preg_match('/(?<![\w-])h[1-6](?![\w-])|\.wp-block-heading(?![\w-])/',$selector)?'heading':'text';
    }
    public static function dimension( $value, $p, $role ) {
        if ( ! is_string($value) || ! self::fluid($p,$role) || preg_match('/(?:calc|clamp|min|max|var)\(/i',$value) ) { return $value; }
        return preg_replace_callback('/(?<![\w.#-])(-?(?:\d*\.)?\d+)(rem|px)\b/',static function($m)use($p,$role){return self::length((float)$m[1]/('px'===$m[2]?16:1),$p,$role);},$value);
    }
    public static function css( $css, $p ) {
        if ( 'stable'===self::value($p)['typography'] ) { return $css; }
        // A paragraph's custom after-gap may target both paragraphs and headings.
        // Split that case so Mixed never enlarges paragraph-to-paragraph spacing.
        if ('titles'===self::value($p)['typography']) {
            $all=':is(h1,h2,h3,h4,h5,h6,p)';$heads=':is(h1,h2,h3,h4,h5,h6)';
            $css=preg_replace_callback('/([^{}]*p\+'.preg_quote($all,'/').'[^{}]*)\{([^{}]*)\}/',static function($m)use($all,$heads){return str_replace('p+'.$all,'p+p',$m[1]).'{'.$m[2].'}'.str_replace('p+'.$all,'p+'.$heads,$m[1]).'{'.$m[2].'}';},$css);
        }
        return preg_replace_callback('/([^{}]+)\{([^{}]*)\}/',static function($rule)use($p){
            $role=self::selector_role($rule[1]);$space='heading'===$role?'heading-space':'space';
            $decl=preg_replace_callback('/(^|;)(\s*)([a-z-]+)\s*:\s*([^;]*)(?=;|$)/i',static function($m)use($p,$role,$space,$rule){
                $prop=strtolower($m[3]);$value=$m[4];
                if(in_array($prop,array('font-size','line-height'),true)){$value=self::dimension($value,$p,$role);}
                elseif(preg_match('/^(?:margin(?:-[a-z-]+)?|padding(?:-[a-z-]+)?|gap|row-gap|column-gap|text-indent|border-spacing)$/',$prop)){$value=self::dimension($value,$p,$space);}
                elseif(in_array($prop,array('min-block-size','block-size','inline-size'),true)&&preg_match('/form|input|textarea|select/',$rule[1])){$value=self::dimension($value,$p,$space);}
                return $m[1].$m[2].$m[3].':'.$value;
            },$rule[2]);return $rule[1].'{'.$decl.'}';
        },$css);
    }
    private static function walk_style( $style, $p, $role ) {
        if(!is_array($style)){return $style;}
        foreach($style as $key=>&$value){
            if('typography'===$key&&is_array($value)){
                foreach(array('fontSize','lineHeight')as $prop){if(isset($value[$prop])){
                    $v=$value[$prop];
                    if('fontSize'===$prop&&is_string($v)&&0===strpos($v,'var:preset|font-size|')){
                        $slug=substr($v,21);$preset_role=in_array($slug,array('large','x-large','xx-large'),true)?'heading':'text';
                        if(self::fluid($p,$role)!==self::fluid($p,$preset_role)){foreach(MTS_Project::font_presets($p['scale'],$p['hierarchy']??'regular')as $preset){if($preset['slug']===$slug){$v=self::dimension($preset['size'],$p,$role);}}}
                    }else{$v=self::dimension($v,$p,$role);}
                    $value[$prop]=$v;
                }}
            }elseif('spacing'===$key&&is_array($value)){$value=self::walk_spacing($value,$p,'heading'===$role?'heading-space':'space');}
            elseif('css'===$key&&is_string($value)){$value=self::css($value,$p);}
            elseif(is_array($value)){$value=self::walk_style($value,$p,preg_match('/^h[1-6]$|^heading$|^core\/heading$/',(string)$key)?'heading':$role);}
        }unset($value);return $style;
    }
    private static function walk_spacing( $values, $p, $role ) {
        foreach($values as &$v){$v=is_array($v)?self::walk_spacing($v,$p,$role):self::dimension($v,$p,$role);}unset($v);return $values;
    }
    public static function theme_json( $json, $p ) {
        $a=self::value($p);
        $json['settings']['custom']['studioFluidTypography']=array_intersect_key($a,array_flip(array('typography','forceWordPressTypography','minViewport','maxViewport','minScale','maxScale')));
        $json['settings']['custom']['adaptation']=array();
        foreach(array('text','heading','space','heading-space','reading')as $role){$json['settings']['custom']['adaptation'][$role.'-unit']=self::unit($p,$role);}
        foreach($json['settings']['typography']['fontSizes']as &$preset){$role=in_array($preset['slug'],array('large','x-large','xx-large'),true)?'heading':'text';$preset['size']=self::dimension($preset['size'],$p,$role);}unset($preset);
        foreach($json['settings']['spacing']['spacingSizes']as &$preset){$preset['size']=self::dimension($preset['size'],$p,'space');}unset($preset);
        foreach($json['settings']['custom']['rhythm']as &$v){$v=self::dimension($v,$p,'space');}unset($v);
        $json['settings']['layout']['contentSize']=self::dimension($json['settings']['layout']['contentSize'],$p,'reading');
        $json['styles']=self::walk_style($json['styles'],$p,'text');
        return $json;
    }
    public static function export_files($p){
        $a=self::value($p);if(!$a['forceWordPressTypography']||$a['typography']==='stable')return array();
        return array('inc/fluid-typography.php'=>file_get_contents(__DIR__.'/theme-fluid-typography.php'),'assets/editor-fluid-typography.js'=>file_get_contents(dirname(__DIR__).'/assets/editor-fluid-typography.js'));
    }
    public static function export_setup($p){return self::export_files($p)?"\nrequire_once get_theme_file_path( 'inc/fluid-typography.php' );\n":'';}
}
