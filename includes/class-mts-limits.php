<?php
/** Explicit budgets for authenticated studio requests; never change WordPress upload settings. */
if(!defined('ABSPATH')){exit;}
class MTS_Limits {
    const PROJECT_BYTES=1048576;
    const CSS_BYTES=65536;
    const IMAGE_BYTES=8388608;
    const SVG_BYTES=1048576;
    const PREVIEW_IMAGE_BYTES=3145728;
    const PREVIEW_IMAGES_BYTES=4194304;
    const EXPORT_IMAGES_BYTES=8388608;
    const FONT_BYTES=4194304;
    const FONTS_BYTES=8388608;
    const PREVIEW_HTML_BYTES=20971520;
    const ASSETS_BYTES=25165824;
    public static function error($message){return new WP_Error('mts_resource_limit',$message,array('status'=>413));}
    public static function read($path,$max,$label){
        $size=@filesize($path);
        if(false===$size||$size>$max){return self::error($label.__( ' exceeds the limit of ', 'minimal-theme-studio' ).round($max/1048576,1).__( ' MB.', 'minimal-theme-studio' ));}
        $bytes=@file_get_contents($path,false,null,0,$max+1);
        if(false===$bytes){return new WP_Error('mts_asset_read',__( 'Unable to read ', 'minimal-theme-studio' ).$label.'.',array('status'=>400));}
        return strlen($bytes)>$max?self::error($label.__( ' exceeds the allowed limit.', 'minimal-theme-studio' )):$bytes;
    }
    public static function total($files,$max,$label){$total=0;foreach($files as $bytes){$total+=strlen($bytes);if($total>$max){return self::error($label.' : limite totale de '.round($max/1048576).__( ' MB limit exceeded.', 'minimal-theme-studio' ));}}return true;}
}
