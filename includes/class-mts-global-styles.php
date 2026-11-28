<?php
/** Shared defaults, with absent element values left to the CSS cascade. */
if(!defined('ABSPATH')){exit;}
class MTS_Global_Styles {
    public static function defaults(){return array('text'=>'palette:contrast','heading'=>null,'link'=>'palette:accent','linkHover'=>'palette:accent','buttonText'=>'palette:base','buttonBackground'=>'palette:accent','surface'=>'palette:accent-2','fieldBackground'=>'palette:base','border'=>'palette:accent-3','focus'=>'palette:accent','success'=>'palette:accent-7','error'=>'palette:accent-8','warning'=>'palette:accent-9');}
    public static function schema(){return array('type'=>'object','additionalProperties'=>false,'properties'=>array_fill_keys(array_keys(self::defaults()),array('type'=>array('string','null'),'description'=>'palette:slug, #RRGGBB/#RRGGBBAA, or null for an empty field. Empty text follows its parent; backgrounds and borders keep native CSS behaviour.')));}
    public static function validate($input,$palette){
        if(null!==$input&&(!is_array($input)||array_diff(array_keys($input),array_keys(self::defaults()))))return new WP_Error('mts_global_styles',__( 'Invalid global styles.', 'minimal-theme-studio' ),array('status'=>400));
        $out=array();foreach(self::defaults()as $key=>$default){$v=array_key_exists($key,$input??array())?$input[$key]:$default;if($v==='')$v=null;if(!array_key_exists($key,$input??array())&&is_string($v)&&strpos($v,'palette:')===0&&!in_array(substr($v,8),array_column($palette,'slug'),true))$v=null;
            if(null!==$v&&(!is_string($v)||!(preg_match('/^#[a-f0-9]{6}(?:[a-f0-9]{2})?$/iD',$v)||($v==='transparent'&&in_array($key,array('buttonBackground','surface','fieldBackground'),true))||(strpos($v,'palette:')===0&&in_array(substr($v,8),array_column($palette,'slug'),true)))))return new WP_Error('mts_global_styles',__( 'Invalid global color: ', 'minimal-theme-studio' ).$key,array('status'=>400));$out[$key]=$v;
        }return $out;
    }
    /** Only the former automatic role assignments are detached. Custom colours are retained. */
    public static function migrate($p,$variants=false){
        $chart=MTS_Charts::definition($p['chart']['id']??'');$reference=$chart?array_replace(MTS_Navigation::chart_styles($chart),$chart['styles']):array();
        foreach($p['design']['styles']as $key=>&$states){if(!$variants&&strpos($key,'--')!==false&&$key!=='button--outline')continue;
            foreach($states as $state=>&$props)foreach(array('text','background','borderColor','outlineColor','indicatorColor')as $prop){
                if(!isset($props[$prop])||self::role($key,$state,$prop,$props[$prop])===null)continue;
                if($variants||(array_key_exists($prop,$reference[$key][$state]??array())&&$reference[$key][$state][$prop]===$props[$prop]))unset($props[$prop]);
            }unset($props);
        }unset($states);return $p;
    }
    public static function role($key,$state,$prop,$value){
        $button=strpos($key,'button')===0||$key==='pagination-current';$outline=$key==='button--outline';
        if($prop==='outlineColor'&&$value==='palette:accent')return 'focus';
        if($prop==='indicatorColor'&&$value==='palette:accent')return 'buttonBackground';
        if($prop==='text'){
            if($value==='palette:contrast')return $key==='link'&&$state==='hover'?'linkHover':'@parent';
            if($value==='palette:base'&&$button&&!$outline)return 'buttonText';
            if($value==='palette:accent'){if($button)return 'buttonBackground';if($key==='link')return $state==='hover'?'linkHover':'link';if(strpos($key,'navigation')===0||strpos($key,'pagination')===0)return 'link';if(in_array($key,array('tabs','accordion','form-choice'),true))return 'buttonBackground';}
            if($value==='palette:accent-8')return 'error';if($value==='palette:accent-7')return 'success';if($value==='palette:accent-9')return 'warning';
        }
        if($prop==='background'){
            if($value==='palette:accent')return 'buttonBackground';if($value==='palette:accent-2')return 'surface';if($value==='palette:base')return 'fieldBackground';
        }
        if($prop==='borderColor'){if($value==='palette:accent-3')return 'border';if($button&&$value==='palette:accent')return 'buttonBackground';}
        return null;
    }
    public static function effective($props,$p,$key,$state){
        $own=$p['design']['styles'][$key][$state]??array();$g=$p['globalStyles']??self::defaults();
        static $charts=array();$id=$p['chart']['id']??'';if($id!==''&&!isset($charts[$id])){$chart=MTS_Charts::definition($id);$charts[$id]=$chart?array_replace(MTS_Navigation::chart_styles($chart),$chart['styles']):array();}$reference=$charts[$id][$key][$state]??array();if($state==='normal')$reference+=MTS_Design::defaults_for($key);if($key==='button--outline')$reference+=array('text'=>'palette:accent','background'=>'transparent','borderColor'=>'palette:accent');
        // Composite/text variants already resolve their base through the same cascade.
        if(strpos($key,'--')===false||($key==='button--outline'&&$state!=='focus'))foreach(array('text','background','borderColor','outlineColor','indicatorColor')as $prop){
            if(array_key_exists($prop,$own)&&$own[$prop]!==null&&$own[$prop]!=='')continue;if(array_key_exists($prop,$own))unset($props[$prop]);if(!isset($props[$prop])&&isset($reference[$prop])&&self::role($key,$state,$prop,$reference[$prop])!==null)$props[$prop]=$reference[$prop];$role=$state==='focus'&&$prop==='outlineColor'?'focus':($key==='form-error'&&$prop==='text'?'error':self::role($key,$state,$prop,$props[$prop]??null));
            if($role!==null){if($role==='@parent')unset($props[$prop]);else{$v=$g[$role]??null;if($v===null||$v==='')unset($props[$prop]);else $props[$prop]=$v;}}
        }
        foreach($props as $prop=>$v)if($v===null||$v==='')unset($props[$prop]);return $props;
    }
    public static function theme_json($j,$p){
        $g=$p['globalStyles']??self::defaults();
        foreach(array('surface','fieldBackground','border','focus','success','error','warning')as $role)if($g[$role]!==null)$j['settings']['custom']['studioDefaults'][$role]=MTS_Design::reference($g[$role],true);
        foreach(array('button'=>array('text'=>'buttonText','background'=>'buttonBackground'),'link'=>array('text'=>'link'))as $element=>$roles)foreach($roles as $prop=>$role)if(!isset($j['styles']['elements'][$element]['color'][$prop]))$j['styles']['elements'][$element]['color'][$prop]=$g[$role]===null?($prop==='text'?'inherit':'transparent'):MTS_Design::reference($g[$role]);
        if($g['linkHover']!==null&&!isset($j['styles']['elements']['link'][':hover']['color']['text']))$j['styles']['elements']['link'][':hover']['color']['text']=MTS_Design::reference($g['linkHover']);
        unset($j['styles']['color']['text']);if($g['text']!==null)$j['styles']['color']['text']=MTS_Design::reference($g['text']);
        unset($j['styles']['elements']['heading']['color']['text']);if($g['heading']!==null)$j['styles']['elements']['heading']['color']['text']=MTS_Design::reference($g['heading']);
        foreach(array('body','h1','h2','h3','h4','h5','h6')as $key){$local=$p['design']['styles'][$key]['normal']['text']??null;if($key==='body'){$target=&$j['styles']['blocks']['core/paragraph'];}else{$target=&$j['styles']['elements'][$key];}
            if($local===null)unset($target['color']['text']);unset($target);
        }
        // Paragraphs share the root type until an actual paragraph override is authored.
        foreach(array('fontFamily'=>'font','fontSize'=>'size','lineHeight'=>'line')as $native=>$local){
            if($native==='fontFamily'&&($p['typography']['body']['font']??'inherit')!=='inherit')continue;
            if(!isset($p['design']['styles']['body']['normal'][$local])&&isset($j['styles']['blocks']['core/paragraph']['typography'][$native])&&($j['styles']['blocks']['core/paragraph']['typography'][$native]??null)===($j['styles']['typography'][$native]??null))unset($j['styles']['blocks']['core/paragraph']['typography'][$native]);
        }
        return $j;
    }
}
