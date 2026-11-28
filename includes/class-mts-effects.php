<?php
/** Shared box controls, reusable shadows and scoped developer declarations. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class MTS_Effects {
    public static function defaults() {
        return array(
            array('slug'=>'natural','name'=>__( 'Natural', 'minimal-theme-studio' ),'x'=>6,'y'=>6,'blur'=>9,'spread'=>0,'color'=>'#000000','opacity'=>20),
            array('slug'=>'deep','name'=>__( 'Deep', 'minimal-theme-studio' ),'x'=>12,'y'=>12,'blur'=>50,'spread'=>0,'color'=>'#000000','opacity'=>40),
            array('slug'=>'sharp','name'=>__( 'Crisp', 'minimal-theme-studio' ),'x'=>6,'y'=>6,'blur'=>0,'spread'=>0,'color'=>'#000000','opacity'=>20),
            array('slug'=>'outlined','name'=>__( 'Outline', 'minimal-theme-studio' ),'x'=>6,'y'=>6,'blur'=>0,'spread'=>-3,'color'=>'#ffffff','opacity'=>100,
                'layers'=>array(array('x'=>6,'y'=>6,'blur'=>0,'spread'=>0,'color'=>'#000000','opacity'=>100))),
            array('slug'=>'crisp','name'=>__( 'Bold contrast', 'minimal-theme-studio' ),'x'=>6,'y'=>6,'blur'=>0,'spread'=>0,'color'=>'#000000','opacity'=>100),
        );
    }

    /** Built-in names written to projects by the English and previous French interfaces. */
    public static function default_shadow_names() {
        return array(
            'natural' => array( 'Natural', 'Naturelle' ),
            'deep' => array( 'Deep', 'Profonde' ),
            'sharp' => array( 'Crisp', 'Nette' ),
            'outlined' => array( 'Outline', 'Contour' ),
            'crisp' => array( 'Bold contrast', 'Franche' ),
        );
    }

    public static function matches_default_shadows( $shadows ) {
        $defaults = self::defaults();
        $names = self::default_shadow_names();
        foreach ( $shadows as $index => &$shadow ) {
            if ( isset( $defaults[ $index ], $names[ $shadow['slug'] ] ) && in_array( $shadow['name'], $names[ $shadow['slug'] ], true ) ) {
                $shadow['name'] = $defaults[ $index ]['name'];
            }
        }
        return $shadows == $defaults;
    }
    private static function error() { return new WP_Error('mts_invalid_effects',__( 'Invalid CSS or effects. Check the CSS declarations, sides, and shadows.', 'minimal-theme-studio' ),array('status'=>400)); }
    public static function properties() {
        return array('radiusCorners','radiusLinked','paddingSides','paddingUnit','paddingLinked','marginSides','marginUnit','marginLinked','borderSides','borderUnit','borderLinked','borderStyle','shadow','shadowType','shadowCustom','customCss');
    }
    public static function sides() { return array('top','right','bottom','left'); }
    public static function shadow_ranges() { return array('x'=>array(-128,128),'y'=>array(-128,128),'blur'=>array(0,192),'spread'=>array(-64,128),'opacity'=>array(0,100)); }
    private static function clean_shadow($value) {
        if(!is_array($value)){return self::error();}
        $out=array();
        foreach(self::shadow_ranges() as $key=>$range){
            $v=$value[$key]??null;
            if(!is_numeric($v)||!is_finite((float)$v)||$v<$range[0]||$v>$range[1]){return self::error();}
            $out[$key]=round((float)$v,3);
        }
        if(!isset($value['color'])||!is_string($value['color'])||!preg_match('/^#[a-f0-9]{6}(?:[0-9a-fA-F]{2})?$/iD',$value['color'])){return self::error();}
        $out['color']=strtolower($value['color']);
        if(isset($value['layers'])){
            if(!is_array($value['layers'])||count($value['layers'])>3){return self::error();}
            $out['layers']=array();
            foreach($value['layers'] as $layer){
                if(!is_array($layer)||isset($layer['layers'])){return self::error();}
                $clean=self::clean_shadow($layer);if(is_wp_error($clean)){return $clean;}$out['layers'][]=$clean;
            }
        }
        return $out;
    }
    public static function validate_shadows($input) {
        if(!is_array($input)||count($input)>12){return self::error();}
        $out=array();$slugs=array();
        foreach($input as $preset){
            if(!is_array($preset)||!isset($preset['slug'],$preset['name'])||!is_string($preset['slug'])||!preg_match('/^[a-z][a-z0-9-]{0,47}$/D',$preset['slug'])||isset($slugs[$preset['slug']])||!is_string($preset['name'])||!trim($preset['name'])||strlen($preset['name'])>100){return self::error();}
            $clean=self::clean_shadow($preset);if(is_wp_error($clean)){return $clean;}
            $out[]=array_merge(array('slug'=>$preset['slug'],'name'=>sanitize_text_field($preset['name'])),$clean);$slugs[$preset['slug']]=true;
        }
        // Preserve old named values and references; only supply missing core presets.
        foreach(self::defaults() as $preset){if(!isset($slugs[$preset['slug']])){$out[]=array_merge(array('slug'=>$preset['slug'],'name'=>$preset['name']),self::clean_shadow($preset));}}
        if(count($out)>12){return self::error();}
        return $out;
    }
    public static function validate_property($prop,$val,$shadows) {
        if('radiusCorners'===$prop){
            if(!is_array($val)||array_diff(array_keys($val),array('topLeft','topRight','bottomRight','bottomLeft'))){return self::error();}
            foreach($val as $corner=>$v){if(null===$v)continue;if(!is_numeric($v)||!is_finite((float)$v)||$v<0||$v>64)return self::error();$val[$corner]=round((float)$v,6);}return $val;
        }
        if(in_array($prop,array('paddingSides','marginSides','borderSides'),true)){
            if(!is_array($val)||array_diff(array_keys($val),self::sides())){return self::error();}
            foreach($val as $side=>$v){if(null===$v||('marginSides'===$prop&&'auto'===$v)){continue;}if(!is_numeric($v)||!is_finite((float)$v)||$v<('marginSides'===$prop?-256:0)||$v>256){return self::error();}$val[$side]=round((float)$v,6);}return $val;
        }
        if(in_array($prop,array('paddingUnit','marginUnit','borderUnit'),true)){return in_array($val,'borderUnit'===$prop?array('px','rem'):array('grid','px','rem','em','%'),true)?$val:self::error();}
        if(in_array($prop,array('paddingLinked','marginLinked','borderLinked','radiusLinked'),true)){return is_bool($val)?$val:self::error();}
        if('borderStyle'===$prop){return in_array($val,array('solid','dashed','dotted','double','none'),true)?$val:self::error();}
        if('shadow'===$prop){return is_string($val)&&(''===$val||in_array($val,array('none','custom'),true)||in_array(substr($val,7),array_column($shadows,'slug'),true)&&0===strpos($val,'shadow:'))?$val:self::error();}
        if('shadowType'===$prop){return in_array($val,array('box','drop'),true)?$val:self::error();}
        if('shadowCustom'===$prop){return self::clean_shadow($val);}
        if('customCss'===$prop){return self::valid_css($val)?trim($val):self::error();}
        return self::error();
    }
    public static function css_functions(){return array('attr','calc-size','round','mod','rem','abs','sign','pow','sqrt','hypot','log','exp','sin','cos','tan','asin','acos','atan','atan2','var','env','calc','min','max','clamp','rgb','rgba','hsl','hsla','hwb','lab','lch','oklab','oklch','color','color-mix','light-dark','linear-gradient','radial-gradient','conic-gradient','repeating-linear-gradient','repeating-radial-gradient','repeating-conic-gradient','cubic-bezier','steps','linear','matrix','matrix3d','perspective','rotate','rotatex','rotatey','rotatez','rotate3d','scale','scalex','scaley','scalez','scale3d','translate','translatex','translatey','translatez','translate3d','skew','skewx','skewy','inset','circle','ellipse','polygon','path','blur','brightness','contrast','drop-shadow','grayscale','hue-rotate','invert','opacity','saturate','sepia','fit-content','repeat','minmax','counter','counters');}
    /** Declarations only: no selectors, rules, markup or executable URL syntax. */
    public static function valid_css($css) {
        if(!is_string($css)||strlen($css)>10000||preg_match('/[<>{}@\\\\\\\\]|url\s*\(|expression\s*\(|javascript\s*:|behavior\s*:|-moz-binding/i',$css)){return false;}
        $css=preg_replace('~/\*.*?\*/~s','',$css);
        $functions=self::css_functions();
        // CSS escapes are rejected above; comments cannot hide a forbidden function.
        $function_css=preg_replace("/([\"']).*?\\1/s",'""',$css);
        preg_match_all('/(?<![a-z0-9_-])([a-z_-][a-z0-9_-]*)\s*\(/i',$function_css,$calls);
        foreach($calls[1]as $function){if(!in_array(strtolower($function),$functions,true)){return false;}}
        foreach(explode(';',$css) as $declaration){
            if(!trim($declaration)){continue;}
            if(!preg_match('/^\s*(--[a-z0-9_-]+|[a-z-]+)\s*:\s*(.+)\s*$/isD',$declaration,$m)){return false;}
            $depth=0;$quote='';
            for($i=0;$i<strlen($m[2]);$i++){$c=$m[2][$i];if($quote){if($c===$quote){$quote='';}continue;}if('"'===$c||"'"===$c){$quote=$c;}elseif('('===$c){++$depth;}elseif(')'===$c&&--$depth<0){return false;}}
            if($depth||$quote){return false;}
        }
        return false===strpos($css,'/*')&&false===strpos($css,'*/');
    }
    public static function dimension($value,$unit,$base) { if('auto'===$value)return 'auto';return 'grid'===$unit?round($value*$base/16,6).'rem':$value.$unit; }
    public static function shadow_value($s,$drop=false) {
        $hex=ltrim($s['color'],'#');$rgb=array(hexdec(substr($hex,0,2)),hexdec(substr($hex,2,2)),hexdec(substr($hex,4,2)));
        $value=$s['x'].'px '.$s['y'].'px '.$s['blur'].'px '.($drop?'':$s['spread'].'px ').'rgba('.implode(',',$rgb).','.($s['opacity']/100).')';
        if(!$drop){foreach($s['layers']??array() as $layer){$value.=', '.self::shadow_value($layer);}}
        return $value;
    }
    public static function drop_filter($s) {
        $filter='drop-shadow('.self::shadow_value($s,true).')';
        foreach($s['layers']??array() as $layer){$filter.=' drop-shadow('.self::shadow_value($layer,true).')';}
        return $filter;
    }
    public static function shadow_reference($props,$css=false) {
        $s=$props['shadow']??'';
        if(''===$s){return '';}if('none'===$s){return 'none';}
        if('custom'===$s){return isset($props['shadowCustom'])?(($props['shadowType']??'box')==='drop'?self::drop_filter($props['shadowCustom']):self::shadow_value($props['shadowCustom'])):'';}
        $slug=substr($s,7);
        if(($props['shadowType']??'box')==='drop'){return 'var(--mts--drop-filter--'.$slug.')';}
        return $css?'var(--wp--preset--shadow--'.$slug.')':'var:preset|shadow|'.$slug;
    }
    public static function native_style($props,$base) {
        $out=array();
        foreach(array('padding','margin') as $group){foreach($props[$group.'Sides']??array() as $side=>$v){if(null!==$v){$out['spacing'][$group][$side]=self::dimension($v,$props[$group.'Unit']??'grid',$base);}}}
        if(isset($props['borderSides'])){
            // Independent sides replace the shorthand width; zero is an explicit side.
            foreach($props['borderSides'] as $side=>$v){if(null!==$v){$out['border'][$side]=array('width'=>self::dimension($v,$props['borderUnit']??'px',$base),'style'=>$props['borderStyle']??'solid');if(isset($props['borderColor'])){$out['border'][$side]['color']=MTS_Design::reference($props['borderColor']);}}}
        }elseif(isset($props['borderStyle'])){$out['border']['style']=$props['borderStyle'];}
        if(isset($props['radiusCorners'])){
            foreach(array('topLeft','topRight','bottomRight','bottomLeft')as $corner){$v=$props['radiusCorners'][$corner]??$props['radius']??null;if(null!==$v)$out['border']['radius'][$corner]=$v.'px';}
        }
        $shadow=self::shadow_reference($props);
        if($shadow&&($props['shadowType']??'box')!=='drop'){$out['shadow']=$shadow;}
        return $out;
    }
    public static function css_props($props,$base) {
        $css='';
        foreach(array('padding','margin') as $group){foreach($props[$group.'Sides']??array() as $side=>$v){if(null!==$v){$css.=$group.'-'.$side.':'.self::dimension($v,$props[$group.'Unit']??'grid',$base).';';}}}
        foreach($props['borderSides']??array() as $side=>$v){if(null!==$v){$css.='border-'.$side.'-width:'.self::dimension($v,$props['borderUnit']??'px',$base).';border-'.$side.'-style:'.($props['borderStyle']??'solid').';';}}
        if(!isset($props['borderSides'])&&isset($props['borderStyle'])){$css.='border-style:'.$props['borderStyle'].';';}
        foreach(array('topLeft'=>'top-left','topRight'=>'top-right','bottomRight'=>'bottom-right','bottomLeft'=>'bottom-left')as $corner=>$css_corner){if(isset($props['radiusCorners'][$corner]))$css.='border-'.$css_corner.'-radius:'.$props['radiusCorners'][$corner].'px;';}
        $shadow=self::shadow_reference($props,true);
        if($shadow){$css.=($props['shadowType']??'box')==='drop'?'filter:'.$shadow.';box-shadow:none;':'box-shadow:'.$shadow.';filter:none;';}
        return $css;
    }
    public static function preset_css($presets) {
        $css=':root{';foreach($presets as $s){$css.='--mts--drop-shadow--'.$s['slug'].':'.self::shadow_value($s,true).';--mts--drop-filter--'.$s['slug'].':'.self::drop_filter($s).';';}return $css."}\n";
    }
}
