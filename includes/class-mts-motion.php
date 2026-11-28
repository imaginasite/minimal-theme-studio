<?php
/** Optional progressive motion, shared by the preview and the standalone theme. */
if(!defined('ABSPATH'))exit;
class MTS_Motion {
    public static function defaults(){return array('cssTransitions'=>false,'jsAnimations'=>false,'smoothScroll'=>true);}
    public static function validate($value){
        if(null===$value)return self::defaults();
        if(!is_array($value)||array_diff(array_keys($value),array_keys(self::defaults())))return new WP_Error('mts_motion',__( 'Invalid animation options.', 'minimal-theme-studio' ),array('status'=>400));
        foreach($value as $v)if(!is_bool($v))return new WP_Error('mts_motion',__( 'Animation settings must be enabled or disabled.', 'minimal-theme-studio' ),array('status'=>400));
        return array_replace(self::defaults(),$value);
    }
    public static function css($p){
        $css=!empty($p['motion']['cssTransitions'])?file_get_contents(dirname(__DIR__).'/assets/theme-transitions.css'):'';
        if($p['motion']['smoothScroll']??true)$css.="\n/* Défilement des ancres : respecte la réduction des animations. */\n@media (prefers-reduced-motion: no-preference) { html { scroll-behavior: smooth; } }\n";
        return $css;
    }
    public static function script($p){return !empty($p['motion']['jsAnimations'])?file_get_contents(dirname(__DIR__).'/assets/theme-motion.js'):'';}
    public static function files($p){$files=array();if(!empty($p['motion']['jsAnimations']))$files['assets/motion.js']=self::script($p);return $files;}
    public static function setup($p){
        $code='';
        if(!empty($p['motion']['jsAnimations']))$code.="    wp_enqueue_script( 'mts-theme-motion', get_theme_file_uri( 'assets/motion.js' ), array(), (string) filemtime( get_theme_file_path( 'assets/motion.js' ) ), true );\n";
        return $code?"\nadd_action( 'wp_enqueue_scripts', static function () {\n".$code."}, 20 );\n":'';
    }
}
