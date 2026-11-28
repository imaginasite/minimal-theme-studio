<?php
/** Decorative images: attachment IDs in projects, local files in standalone themes. */
if(!defined('ABSPATH')){exit;}
class MTS_Images {
    public static function properties(){return array('imageId','imageSize','imageGap','imageOffset','imagePosition','imageFit','separatorMode','separatorWidth','separatorHeight');}
    private static function error($message = null){return new WP_Error('mts_invalid_image',$message ?? __( 'Invalid image or dimensions.', 'minimal-theme-studio' ),array('status'=>400));}
    public static function validate_property($key,$prop,$value){
        if('image'===$key&&'imageId'!==$prop){return self::error();}
        if(!preg_match('/^(image|button|list|separator|body|heading|h[1-6]|link|tabs|accordion)(--[a-z][a-z0-9-]*)?$/D',$key)){return self::error();}
        if('imageId'===$prop){return is_numeric($value)&&is_finite((float)$value)&&(float)$value===floor((float)$value)&&$value>=0&&$value<=PHP_INT_MAX?(int)$value:self::error();}
        $enums=array('imagePosition'=>array('before','after'),'imageFit'=>array('contain','repeat','stretch'),'separatorMode'=>array('line','dots','image'));
        if(isset($enums[$prop])){return in_array($value,$enums[$prop],true)?$value:self::error();}
        $ranges=array('imageSize'=>array(4,256),'imageGap'=>array(0,8),'imageOffset'=>array(-128,128),'separatorWidth'=>array(1,100),'separatorHeight'=>array(.5,32));
        if(!isset($ranges[$prop])||!is_numeric($value)||!is_finite((float)$value)||$value<$ranges[$prop][0]||$value>$ranges[$prop][1]){return self::error();}
        return round((float)$value,6);
    }
    public static function keys($p){
        $d=MTS_Design::design($p);$keys=array('button','list','separator','image','body','h1','h2','h3','h4','h5','h6','link','tabs','accordion');foreach(MTS_Styles::keys($d['extraStyles']??array())as $key)if(preg_match('/^(body|heading|link|tabs|accordion)--/',$key))$keys[]=$key;
        foreach(array('buttonStyles'=>'button','listStyles'=>'list','separatorStyles'=>'separator')as $field=>$type){foreach($d[$field]??array()as $style){if($field==='listStyles'&&!empty($style['ordered']))continue;$keys[]=$type.'--'.$style['slug'];}}
        return $keys;
    }
    private static function needed($key,$props){
        if(empty($props['imageId'])){return false;}
        if(0===strpos($key,'list')&&($props['marker']??'disc')!=='image'){return false;}
        if(0===strpos($key,'separator')&&($props['separatorMode']??'line')!=='image'){return false;}
        return true;
    }
    public static function ids($p,$mode='preview'){
        $ids=array();if(!empty($p['siteBackground']['imageId']))$ids[(int)$p['siteBackground']['imageId']]=true;foreach(self::keys($p)as $key){
            // A specimen image is content for the Studio preview, never a theme style asset.
            if('export'===$mode&&'image'===$key)continue;
            $normal=MTS_Design::effective($p,$key);
            if(self::needed($key,$normal)){$ids[(int)$normal['imageId']]=true;}
            if(0===strpos($key,'button')){$hover=array_replace($normal,MTS_Design::effective($p,$key,'hover'));if(self::needed($key,$hover)){$ids[(int)$hover['imageId']]=true;}}
        }return array_keys($ids);
    }
    public static function file($id){
        $root=realpath(wp_upload_dir(null,false)['basedir']);$path=get_attached_file($id,true);$file=$path?realpath($path):false;
        if('attachment'!==get_post_type($id)||!$root||!$file||0!==strpos($file,$root.DIRECTORY_SEPARATOR)||!is_file($file)||!is_readable($file)){return self::error(__( 'An image in use is unavailable locally. Replace it in its style.', 'minimal-theme-studio' ));}
        // The media library and its upload plugins own image acceptance/sanitization.
        $mime=sanitize_mime_type(get_post_mime_type($id));
        if(!wp_attachment_is_image($id)||0!==strpos($mime,'image/')){return self::error(__( 'Choose an image from the WordPress Media Library.', 'minimal-theme-studio' ));}
        $ext=sanitize_key(strtolower(pathinfo($file,PATHINFO_EXTENSION)));
        // An attachment MIME label alone must never make executable bytes installable.
        if(!in_array($ext,array('jpg','jpeg','jpe','png','gif','webp','avif','svg','ico','bmp','tif','tiff','heic','heif','jxl'),true)){return self::error(__( 'Image file extension not allowed in exports.', 'minimal-theme-studio' ));}
        $max='svg'===$ext?MTS_Limits::SVG_BYTES:MTS_Limits::IMAGE_BYTES;
        if(filesize($file)>$max){return MTS_Limits::error(__( 'Image too large. The limit is 8 MB, or 1 MB for SVG.', 'minimal-theme-studio' ));}
        return array('file'=>$file,'mime'=>$mime,'ext'=>$ext);
    }
    public static function screenshot($id){
        if(!$id)return array();
        $asset=self::file($id);if(is_wp_error($asset))return new WP_Error('mts_screenshot',__( 'The theme image is unavailable. Replace or remove it under Theme information.', 'minimal-theme-studio' ),array('status'=>400));
        $size=wp_getimagesize($asset['file']);
        if(!$size||!in_array($size[2],array(IMAGETYPE_PNG,IMAGETYPE_JPEG),true)||!in_array($asset['ext'],array('png','jpg','jpeg','jpe'),true))return self::error(__( 'Choose a PNG or JPG image for the theme.', 'minimal-theme-studio' ));
        $bytes=MTS_Limits::read($asset['file'],MTS_Limits::IMAGE_BYTES,__( 'Theme image', 'minimal-theme-studio' ));if(is_wp_error($bytes))return $bytes;
        return array('screenshot.'.(IMAGETYPE_PNG===$size[2]?'png':'jpg')=>$bytes);
    }
    public static function screenshot_url($id){return $id?(wp_get_attachment_image_url($id,'medium')?:''):'';}
    public static function metadata($p){
        $out=array();foreach(self::ids($p)as $id){$out[$id]=array('id'=>$id,'url'=>wp_get_attachment_url($id),'name'=>basename((string)get_attached_file($id,true)));}return $out;
    }
    private static function preview_file($id,$asset){
        if('svg'===$asset['ext']){return $asset;}
        // Prefer existing WordPress derivatives; never modify or re-encode the original.
        $meta=wp_get_attachment_metadata($id);$candidates=array();
        foreach(array('large','medium_large','medium')as $size){if(!empty($meta['sizes'][$size]['file'])){$candidates[]=dirname($asset['file']).'/'.basename($meta['sizes'][$size]['file']);}}
        $candidates[]=$asset['file'];$root=realpath(wp_upload_dir(null,false)['basedir']);
        foreach($candidates as $candidate){$path=realpath($candidate);if(!$path||0!==strpos($path,$root.DIRECTORY_SEPARATOR)||!is_file($path)||!is_readable($path)||filesize($path)>MTS_Limits::PREVIEW_IMAGE_BYTES){continue;}
            $ext=strtolower(pathinfo($path,PATHINFO_EXTENSION));if(!in_array($ext,array('jpg','jpeg','jpe','png','gif','webp','avif','ico','bmp','tif','tiff','heic','heif','jxl'),true)){continue;}
            $dimensions=wp_getimagesize($path);if(!$dimensions||$dimensions[0]*$dimensions[1]>4194304){continue;}
            return array('file'=>$path,'ext'=>$ext,'mime'=>$dimensions['mime']??$asset['mime']);
        }
        return MTS_Limits::error(__( 'Image preview is too large. Choose an image up to 3 MB and 4 megapixels, or generate its WordPress thumbnails.', 'minimal-theme-studio' ));
    }
    public static function prepare($p,$mode='preview'){
        $out=array('mode'=>$mode,'files'=>array(),'urls'=>array(),'metadata'=>array(),'htmlUrls'=>array());
        $ids=self::ids($p,$mode);if(count($ids)>32){return MTS_Limits::error(__( 'Use no more than 32 distinct images per project.', 'minimal-theme-studio' ));}
        foreach($ids as $id){
            $asset=self::file($id);if(is_wp_error($asset)){return $asset;}
            if('preview'===$mode){$asset=self::preview_file($id,$asset);if(is_wp_error($asset)){return $asset;}}
            $bytes=MTS_Limits::read($asset['file'],'preview'===$mode?MTS_Limits::PREVIEW_IMAGE_BYTES:MTS_Limits::IMAGE_BYTES,__( 'An image', 'minimal-theme-studio' ));if(is_wp_error($bytes)){return $bytes;}
            $name='assets/images/image-'.substr(hash('sha256',$bytes),0,20).'.'.$asset['ext'];
            if(!isset($out['files'][$name])){$out['files'][$name]=$bytes;}
            $budget=MTS_Limits::total($out['files'],'preview'===$mode?MTS_Limits::PREVIEW_IMAGES_BYTES:MTS_Limits::EXPORT_IMAGES_BYTES,__( 'Project images', 'minimal-theme-studio' ));if(is_wp_error($budget)){return $budget;}
            if('preview'===$mode)$out['htmlUrls'][$id]='data:'.$asset['mime'].';base64,'.base64_encode($bytes);
            $out['urls'][$id]='preview'===$mode?$out['htmlUrls'][$id]:'images/'.basename($name);
            $out['metadata'][$id]=array('id'=>$id,'url'=>wp_get_attachment_url($id),'name'=>basename($asset['file']));
        }
        // Bundled chart illustrations belong exclusively to the Studio, not exported themes.
        $chart='preview'===$mode?MTS_Context::image($p):null;
        if($chart){$bytes=MTS_Limits::read($chart['file'],MTS_Limits::IMAGE_BYTES,__( 'Preset image', 'minimal-theme-studio' ));if(is_wp_error($bytes))return $bytes;$out['files'][$chart['path']]=$bytes;
            $budget=MTS_Limits::total($out['files'],'preview'===$mode?MTS_Limits::PREVIEW_IMAGES_BYTES:MTS_Limits::EXPORT_IMAGES_BYTES,__( 'Project images', 'minimal-theme-studio' ));if(is_wp_error($budget))return $budget;
            $out['chartImage']='data:image/webp;base64,'.base64_encode($bytes);$out['chartImagePath']=$chart['path'];
        }return $out;
    }
    private static function image_url($props,$assets){$url=$assets['urls'][$props['imageId']??0]??'';return $url?'var(--mts-image-'.(int)$props['imageId'].')':'none';}
    private static function selector($key,$p){
        if(preg_match('/^(body|heading|link|tabs|accordion)--/',$key,$m)){foreach($p['design']['extraStyles'][$m[1]]??array()as $style)if($key===$m[1].'--'.$style['slug'])return MTS_Styles::selector($m[1],$m[1],$style['slug'],$style['level']??'');}
        $native=array('body'=>'p','h1'=>'h1','h2'=>'h2','h3'=>'h3','h4'=>'h4','h5'=>'h5','h6'=>'h6','link'=>'a:where(:not(.wp-element-button))','tabs'=>'.wp-block-tab-list button','accordion'=>'.wp-block-accordion-heading__toggle');if(isset($native[$key]))return $native[$key];
        if(0===strpos($key,'button')){return 'button'===$key?'.wp-block-button .wp-block-button__link':MTS_Design::button_selector(substr($key,8));}
        $type=0===strpos($key,'separator')?'separator':'list';$selector=('list'===$type?'ul':'').'.wp-block-'.$type;
        if($key!==$type){$selector.='.is-style-'.substr($key,strlen($type)+2);}return $selector;
    }
    private static function button_css($selector,$props,$assets,$base){
        if(empty($props['imageId'])){return $selector.'::before{content:none;}'."\n";}
        $size=($props['imageSize']??16)/16;$gap=($props['imageGap']??1)*$base/16;$order=($props['imagePosition']??'before')==='after'?1:-1;
        return $selector.'{display:inline-flex;align-items:center;justify-content:center;gap:'.$gap.'rem;}'.
            $selector.'::before{content:"";display:block;flex:0 0 '.$size.'rem;width:'.$size.'rem;height:'.$size.'rem;order:'.$order.';background-image:'.self::image_url($props,$assets).';background-size:contain;background-position:center;background-repeat:no-repeat;}'."\n";
    }
    public static function css($p,$assets=array(),$preview=false){
        $css=':root{';foreach($assets['urls']??array()as $id=>$url){$css.='--mts-image-'.(int)$id.':url("'.$url.'");';}$css.="}\n";$base=$p['grid']['base'];
        foreach(self::keys($p)as $key){
            if('image'===$key){continue;}
            $props=MTS_Design::effective($p,$key);$selector=self::selector($key,$p);
            if(preg_match('/^(body|heading|h[1-6]|link|tabs|accordion)(--|$)/',$key)){
                if(0===strpos($key,'accordion'))$selector.=' .wp-block-accordion-heading__toggle-title';
                $after=($props['imagePosition']??'before')==='after';$tabs=0===strpos($key,'tabs');$pseudo=$tabs||$after?'::after':'::before';
                if(empty($props['imageId'])){if(array_key_exists('imageId',$props))$css.=$selector.($tabs?'::after':'::before,'.$selector.'::after').'{content:none;}';continue;}
                if(!$tabs)$css.=$selector.'::before,'.$selector.'::after{content:none;}';
                $size=($props['imageSize']??16)/16;$gap=($props['imageGap']??1)*$base/16;$offset=($props['imageOffset']??0)/16;
                if($tabs)$css.=$selector.'{display:inline-flex;align-items:center;gap:'.$gap.'rem;}';
                $css.=$selector.$pseudo.'{content:"";display:inline-block;width:'.$size.'rem;height:'.$size.'rem;flex-shrink:0;vertical-align:middle;position:relative;top:'.$offset.'rem;background-image:'.self::image_url($props,$assets).';background-size:contain;background-position:center;background-repeat:no-repeat;'.($tabs?'order:'.($after?1:-1).';':'margin-inline-'.($after?'start':'end').':'.$gap.'rem;').'}';continue;
            }
            if(0===strpos($key,'button')){
                $css.=self::button_css($selector,$props,$assets,$base);
                $hover=array_replace($props,MTS_Design::effective($p,$key,'hover'));
                $css.=self::button_css($selector.':hover',$hover,$assets,$base);
                if($preview){$css.=self::button_css($selector.'.mts-state-hover',$hover,$assets,$base);}continue;
            }
            if(0===strpos($key,'list')){
                if(($props['marker']??'disc')!=='image'||empty($props['imageId'])){
                    if('list'!==$key){$css.=$selector.'{padding-inline-start:'.(($props['indent']??3)*$base/16).'rem;}'.$selector.'>li{padding-inline-start:0;min-height:0;}';}
                    $css.=$selector.'>li::before{content:none;}';
                    continue;
                }
                $size=($props['imageSize']??16)/16;$gap=($props['imageGap']??1)*$base/16;$offset=($props['imageOffset']??2)/16;
                $indent=max(0,($props['indent']??3)*$base/16-$size-$gap);
                $css.=$selector.'{list-style:none;padding-inline-start:'.$indent.'rem;}'.
                    $selector.'>li{position:relative;min-height:'.($size+max(0,$offset)).'rem;padding-inline-start:'.($size+$gap).'rem;}'.
                    $selector.'>li::before{content:"";position:absolute;inset-inline-start:0;top:'.$offset.'rem;width:'.$size.'rem;height:'.$size.'rem;background-image:'.self::image_url($props,$assets).';background-repeat:no-repeat;background-position:center;background-size:contain;}'."\n";continue;
            }
            $mode=$props['separatorMode']??'line';$width=$props['separatorWidth']??25;
            $css.=$selector.'{color:'.MTS_Design::reference($props['text']??'inherit',true).';margin-block-start:'.(($props['before']??2)*$base/16).'rem;margin-block-end:'.(($props['after']??2)*$base/16).'rem;box-sizing:border-box;max-width:none;--mts-separator-width:'.$width.'%;width:var(--mts-separator-width);margin-inline:auto;opacity:1;background:none;border:0;';
            if('image'===$mode){$fit=$props['imageFit']??'stretch';$css.='height:'.(($props['separatorHeight']??4)*$base/16).'rem;background-image:'.self::image_url($props,$assets).';background-position:center;background-repeat:'.('repeat'===$fit?'repeat-x':'no-repeat').';background-size:'.('stretch'===$fit?'100% 100%':('repeat'===$fit?'auto 100%':'contain')).';';}
            elseif('line'===$mode){$css.='height:0;border-block-start:'.($props['borderWidth']??1).'px solid currentColor;';}
            else{$css.='height:auto;text-align:center;';}
            $css.='}'.$selector.'::before{content:'.('dots'===$mode?'"···"':'none').';'.('dots'===$mode?'font-size:1.5rem;letter-spacing:1rem;padding-inline-start:1rem;':'').'}'."\n";
        }
        // Core's optional block theme stylesheet otherwise forces these separators to 100px.
        // Keep width values in the low-specificity variant cascade; strengthen only this geometry rule.
        $css.=':root .wp-block-separator:not(.is-style-wide):not(.is-style-dots){width:var(--mts-separator-width,100%);}' . "\n";
        return $css;
    }
}
