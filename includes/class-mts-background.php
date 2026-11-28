<?php
/** Site background: native Global Styles and portable local media. */
if(!defined('ABSPATH'))exit;
class MTS_Background {
    public static function defaults(){return array('color'=>'palette:base','imageId'=>0,'gradient'=>'','size'=>'cover','position'=>'center center','repeat'=>'no-repeat','attachment'=>'scroll');}
    public static function schema(){
        $properties=array();foreach(self::defaults()as $key=>$value)$properties[$key]=array('type'=>$key==='color'?array('string','null'):($key==='imageId'?'integer':'string'));
        $properties['imageId']['minimum']=0;$properties['imageId']['description']='Existing local media only. No URLs or downloads; zero clears the image.';
        $properties['color']['description']='palette:slug, #RRGGBB, #RRGGBBAA, transparent or null to clear the theme background colour.';
        $properties['gradient']['maxLength']=4096;$properties['gradient']['description']='linear-gradient(...) or radial-gradient(...) with CSS colors; empty clears. No URL or declarations.';
        foreach(array('size'=>array('cover','contain','auto'),'repeat'=>array('no-repeat','repeat','repeat-x','repeat-y'),'attachment'=>array('scroll','fixed'),'position'=>array('left top','center top','right top','left center','center center','right center','left bottom','center bottom','right bottom'))as $key=>$values)$properties[$key]['enum']=$values;
        return array('type'=>'object','additionalProperties'=>false,'properties'=>$properties);
    }
    private static function error($field){return new WP_Error('mts_background',__( 'Invalid site background: ', 'minimal-theme-studio' ).$field.'.',array('status'=>400));}
    public static function gradient($v,$palette){
        if(''===$v)return true;
        if(!is_string($v)||strlen($v)>4096||!preg_match('/^(?:linear|radial)-gradient\(.+\)$/isD',$v)||preg_match('/[;{}<>@\\\\]/',$v)||!MTS_Effects::valid_css('background-image:'.$v.';'))return false;
        preg_match_all('/var\(([^)]+)\)/',$v,$vars);foreach($vars[1]as $var){if(!preg_match('/^--wp--preset--color--([a-z0-9-]+)$/D',trim($var),$m)||!in_array($m[1],array_column($palette,'slug'),true))return false;}
        return true;
    }
    public static function validate($value,$palette){
        if(null===$value){$out=self::defaults();if(!in_array('base',array_column($palette,'slug'),true))$out['color']=null;return $out;}
        if(!is_array($value)||array_diff(array_keys($value),array_keys(self::defaults())))return self::error(__( 'settings', 'minimal-theme-studio' ));
        $out=array_replace(self::defaults(),$value);if(!array_key_exists('color',$value)&&!in_array('base',array_column($palette,'slug'),true))$out['color']=null;$color=$out['color'];
        if(null!==$color&&(!is_string($color)||!('transparent'===$color||preg_match('/^#[a-f0-9]{6}(?:[a-f0-9]{2})?$/iD',$color)||(strpos($color,'palette:')===0&&in_array(substr($color,8),array_column($palette,'slug'),true)))))return self::error('couleur');
        if(!is_int($out['imageId'])||$out['imageId']<0)return self::error('image');
        if(!self::gradient($out['gradient'],$palette))return self::error(__( 'gradient', 'minimal-theme-studio' ));
        foreach(array('size'=>array('cover','contain','auto'),'repeat'=>array('no-repeat','repeat','repeat-x','repeat-y'),'attachment'=>array('scroll','fixed'),'position'=>array('left top','center top','right top','left center','center center','right center','left bottom','center bottom','right bottom'))as $field=>$choices)if(!in_array($out[$field],$choices,true))return self::error($field);
        return $out;
    }
    public static function theme_json($j,$p,$assets=null){
        $bg=array_replace(self::defaults(),$p['siteBackground']??array());$color=$bg['color'];unset($j['styles']['color']['background']);
        if(null!==$color)$j['styles']['color']['background']=MTS_Design::reference($color);
        $j['settings']['background']=array('backgroundImage'=>true,'backgroundSize'=>true);
        if($bg['imageId']){
            if(null===$assets)$assets=MTS_Images::prepare($p,'export');
            $url=!is_wp_error($assets)?($assets['urls'][$bg['imageId']]??''):'';
            if($url){$j['styles']['background']=array('backgroundImage'=>array('url'=>strpos($url,'data:')===0?$url:'file:./assets/'.$url),'backgroundSize'=>$bg['size'],'backgroundPosition'=>$bg['position'],'backgroundRepeat'=>$bg['repeat'],'backgroundAttachment'=>$bg['attachment']);}
        }
        if($bg['gradient']){if($bg['imageId']){$j['styles']['background']['gradient']=$bg['gradient'];$j['settings']['background']['gradient']=true;$j['$schema']='https://schemas.wp.org/wp/7.1/theme.json';}else $j['styles']['color']['gradient']=$bg['gradient'];}
        return $j;
    }
    public static function css($p,$assets){
        // Trusted local image bytes for the iframe, including WordPress versions without layered backgrounds.
        $bg=$p['siteBackground']??self::defaults();$url=$bg['imageId']?($assets['htmlUrls'][$bg['imageId']]??''):'';$layers=array();if($bg['gradient'])$layers[]=$bg['gradient'];if($url)$layers[]='url("'.$url.'")';
        $css=$layers?'body{background-image:'.implode(',',$layers).';background-size:'.$bg['size'].';background-position:'.$bg['position'].';background-repeat:'.$bg['repeat'].';background-attachment:'.$bg['attachment'].';}':'';
        return $css;
    }
    public static function rebind($p,$old_palette){
        if(empty($p['siteBackground']))return $p;$available=array_column($p['design']['palette'],'slug');
        foreach($old_palette as $color)if(!in_array($color['slug'],$available,true)){
            if($p['siteBackground']['color']==='palette:'.$color['slug'])$p['siteBackground']['color']=$color['color'];
            $p['siteBackground']['gradient']=str_replace('var(--wp--preset--color--'.$color['slug'].')',$color['color'],$p['siteBackground']['gradient']);
        }return $p;
    }
}
