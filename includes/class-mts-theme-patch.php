<?php
/** Supported theme.json fragments -> Studio project. Explicit subset, never a raw import. */
if(!defined('ABSPATH')){exit;}
class MTS_Theme_Patch {
    private static function error($path,$expected,$value=null){return new WP_Error('mts_theme_patch',$path.' : '.$expected,array('status'=>400,'path'=>$path,'expected'=>$expected,'received'=>is_scalar($value)||null===$value?$value:gettype($value)));}
    public static function creation_schema(){
        return array('type'=>'array','maxItems'=>16,'description'=>'Append new named block styles, never replace existing definitions. Created before studio.elements in the same proposal. Each creation adds a specimen at the bottom of the corresponding preview.', 'items'=>array('type'=>'object','additionalProperties'=>false,'required'=>array('type','slug','name'),'properties'=>array(
            'type'=>array('type'=>'string','enum'=>array_merge(array('button','list','ordered-list','separator','tabs','accordion','body','h1','h2','h3','h4','h5','h6'),MTS_Group_Styles::FAMILIES)),
            'slug'=>array('type'=>'string','pattern'=>'^[a-z][a-z0-9-]{0,47}$'),
            'name'=>array('type'=>'string','minLength'=>1,'maxLength'=>100))));
    }
    /** Append validated definitions and specimens before resolving same-proposal targets. */
    private static function create_styles($items,&$p,&$changes){
        $valid=rest_validate_value_from_schema($items,self::creation_schema(),'studio.createStyles');if(is_wp_error($valid))return self::error('studio.createStyles',$valid->get_error_message());
        $order=(int)floor(microtime(true)*1000);foreach(array_merge($p['design']['canvas'],$p['design']['textExamples'])as $example)$order=max($order,($example['order']??0)+1);
        foreach($items as $i=>$item){
            $type=$item['type'];$slug=$item['slug'];$path='studio.createStyles.'.$i;
            if(!trim($item['name'])||strlen($item['name'])>100)return self::error($path.'.name','nom non vide, 100 octets maximum');
            $family=preg_match('/^h[1-6]$/D',$type)?'heading':$type;
            $collection=in_array($type,array('list','ordered-list'),true)?'listStyles':($type==='button'?'buttonStyles':($type==='separator'?'separatorStyles':null));
            $current=$collection?$p['design'][$collection]:$p['design']['extraStyles'][$family];
            if(in_array($slug,array_column($current,'slug'),true))return self::error($path.'.slug',__( 'this style already exists; edit studio.elements.', 'minimal-theme-studio' ).($family==='heading'?'heading':$type).'--'.$slug.__( ' without recreating it', 'minimal-theme-studio' ));
            $entry=array('slug'=>$slug,'name'=>sanitize_text_field($item['name']));
            if(in_array($type,array('list','ordered-list'),true)){$entry['marker']=$type==='list'?'disc':'decimal';if($type==='ordered-list')$entry['ordered']=true;}
            if($family==='heading')$entry['level']=$type;
            if($collection){$p['design'][$collection][]=$entry;$changes['design'][$collection]=$p['design'][$collection];}
            else{$p['design']['extraStyles'][$family][]=$entry;$changes['design']['extraStyles'][$family]=$p['design']['extraStyles'][$family];}
            if(in_array($family,array('heading','body'),true)){
                if(count($p['design']['textExamples'])>=40)return self::error($path,__( 'the grid already has 40 text examples', 'minimal-theme-studio' ));
                $used=array_column($p['design']['textExamples'],'index');$slot=0;while(in_array(MTS_Styles::example_index($type,$slot),$used,true))$slot++;
                $index=MTS_Styles::example_index($type,$slot);$p['design']['textExamples'][]=array('index'=>$index,'type'=>$type,'order'=>$order++);$p['design']['textSelections'][$index]=$slug;
                $changes['design']['textExamples']=$p['design']['textExamples'];$changes['design']['textSelections']=$p['design']['textSelections'];
            }else{
                if(count($p['design']['canvas'])>=40)return self::error($path,__( 'the grid already has 40 components', 'minimal-theme-studio' ));
                $id='ai-'.substr(hash('sha256',$type.'--'.$slug),0,20);$ids=array_column($p['design']['canvas'],'id');while(in_array($id,$ids,true))$id.='x';
                $p['design']['canvas'][]=array('id'=>$id,'type'=>$type,'style'=>$slug,'order'=>$order++);$changes['design']['canvas']=$p['design']['canvas'];
            }
        }
        $design=MTS_Design::validate($p['design']);if(is_wp_error($design))return self::error('studio.createStyles',__( 'style limit reached or invalid definition', 'minimal-theme-studio' ));
        $p['design']=$design;return true;
    }
    /** The Studio accepts editable values, not WordPress feature/support switches. */
    public static function settings_schema(){
        $length=array('type'=>array('string','number'),'description'=>'px/rem length equal to an integer multiple of grid.base; must satisfy the Studio layout bounds.');
        return array('type'=>'object','additionalProperties'=>false,'properties'=>array(
            'color'=>array('type'=>'object','additionalProperties'=>false,'properties'=>array('palette'=>array('type'=>'array','maxItems'=>24,'items'=>array('type'=>'object','additionalProperties'=>false,'required'=>array('slug','color'),'properties'=>array('slug'=>array('type'=>'string','pattern'=>'^[a-z][a-z0-9-]{0,47}$'),'name'=>array('type'=>'string','description'=>'Required for new slugs. Keep existing WordPress palette role names.'),'color'=>array('type'=>'string','pattern'=>'^#(?:[a-fA-F0-9]{3}|[a-fA-F0-9]{6}|[a-fA-F0-9]{8})$')))))),
            'layout'=>array('type'=>'object','additionalProperties'=>false,'properties'=>array('contentSize'=>$length,'wideSize'=>$length))));
    }
    public static function targets($p){
        $keys=array_unique(array_merge(array('body','h1','h2','h3','h4','h5','h6'),array_diff(MTS_Design::types(),MTS_Group_Styles::FAMILIES),array_keys(MTS_Design::part_blocks()),MTS_Elements::keys(),MTS_Content::keys(),MTS_Forms::keys(),MTS_Navigation::keys()));
        foreach($p['design']['buttonStyles']as $s)$keys[]='button--'.$s['slug'];
        foreach($p['design']['listStyles']as $s)$keys[]=(!empty($s['ordered'])?'ordered-list':'list').'--'.$s['slug'];
        foreach($p['design']['separatorStyles']as $s)$keys[]='separator--'.$s['slug'];
        return array_values(array_unique(array_merge($keys,MTS_Styles::keys($p['design']['extraStyles']))));
    }
    public static function blocks(){return array('core/paragraph'=>'body','core/button'=>'button','core/list'=>'list','core/separator'=>'separator','core/quote'=>'quote','core/code'=>'preformatted','core/preformatted'=>'preformatted','core/image'=>'image','core/table'=>'table','core/accordion-heading'=>'accordion','core/navigation'=>'navigation')+array_flip(MTS_Design::part_blocks());}
    public static function states($key){
        $states=array('normal');if(in_array($key,array('link','button','tabs','accordion','navigation','pagination'),true)||preg_match('/^(button|tabs|accordion)--/',$key))$states[]='hover';
        if(in_array($key,array('tabs','accordion','navigation','pagination'),true)||preg_match('/^(tabs|accordion)--/',$key))$states[]='active';
        if(MTS_Elements::focus_key($key))$states[]='focus';
        if(in_array($key,array('form','form-choice','button'),true))$states[]='disabled';if('form'===$key)$states=array_merge($states,array('readonly','invalid'));
        return $states;
    }
    private static function fields(){return array(
        'typography.fontFamily'=>array('font','font'), 'typography.fontSize'=>array('size','rem'), 'typography.lineHeight'=>array('line','number'),
        'typography.fontWeight'=>array('weight','weight'), 'typography.letterSpacing'=>array('letterSpacing','px'), 'typography.textDecoration'=>array('decoration','decoration'), 'typography.fontStyle'=>array('fontStyle','fontStyle'), 'typography.textTransform'=>array('textTransform','textTransform'),
        'color.text'=>array('text','color'), 'color.background'=>array('background','background'),
        'border.color'=>array('borderColor','color'), 'border.width'=>array('borderWidth','px'), 'border.style'=>array('borderStyle','borderStyle'), 'border.radius'=>array('radius','px'),
        'spacing.blockGap'=>array('gap','grid'), 'shadow'=>array('shadow','shadow'));
    }
    private static function reference($v,$kind,$p,$path){
        if(null===$v)return null;
        if(!is_string($v))return self::error($path,__( 'a WordPress reference or a supported CSS value', 'minimal-theme-studio' ),$v);
        if(preg_match('/^var:preset\|([a-z-]+)\|([a-z0-9-]+)$/D',$v,$m)||preg_match('/^var\(--wp--preset--([a-z-]+)--([a-z0-9-]+)\)$/D',$v,$m)){
            if($m[1]!==$kind)return self::error($path,__( 'reference of type ', 'minimal-theme-studio' ).$kind,$v);
            $slug=$m[2];
            if('color'===$kind&&in_array($slug,array_column($p['design']['palette'],'slug'),true))return 'palette:'.$slug;
            if('font-family'===$kind&&isset(MTS_Project::fonts()[$slug]))return $slug;
            if('shadow'===$kind&&in_array($slug,array_column($p['design']['shadows'],'slug'),true))return 'shadow:'.$slug;
            if('spacing'===$kind&&isset(array('30'=>1,'40'=>2,'50'=>3,'60'=>4,'70'=>8)[$slug]))return array('30'=>1,'40'=>2,'50'=>3,'60'=>4,'70'=>8)[$slug];
            return self::error($path,__( 'existing project reference', 'minimal-theme-studio' ),$v);
        }
        if('color'===$kind){if(preg_match('/^#([a-f0-9]{3})$/iD',$v,$m))$v='#'.$m[1][0].$m[1][0].$m[1][1].$m[1][1].$m[1][2].$m[1][2];return preg_match('/^#[a-f0-9]{6}(?:[0-9a-fA-F]{2})?$/iD',$v)?strtolower($v):self::error($path,'#RRGGBB ou var:preset|color|slug',$v);}
        if('font-family'===$kind){
            foreach(MTS_Project::fonts()as $id=>$font)if($v===$id||strcasecmp(trim($v),$font['label'])===0||strtolower(trim(explode(',',$v)[0]," \"'"))===strtolower(trim(explode(',',$font['family'])[0]," \"'")))return $id;
            return self::error($path,__( 'an available family, preferably var:preset|font-family|slug', 'minimal-theme-studio' ),$v);
        }
        if('shadow'===$kind&&'none'===$v)return 'none';
        return self::error($path,__( 'supported WordPress preset reference', 'minimal-theme-studio' ),$v);
    }
    private static function number($v,$unit,$p,$path){
        if(null===$v)return null;
        if('grid'===$unit&&is_string($v)&&0===strpos($v,'var'))return self::reference($v,'spacing',$p,$path);
        if('number'===$unit){return is_numeric($v)&&is_finite((float)$v)?(float)$v:self::error($path,__( 'unitless number (multiplier for lineHeight)', 'minimal-theme-studio' ),$v);}
        if((0===$v||0.0===$v||'0'===$v))return 0.0;
        if(!is_string($v)||!preg_match('/^(-?(?:\d+(?:\.\d+)?|\.\d+))(px|rem)$/D',$v,$m))return self::error($path,'longueur en px ou rem'.('grid'===$unit?__( ', or spacing preset', 'minimal-theme-studio' ):''),$v);
        $px=(float)$m[1]*('rem'===$m[2]?16:1);
        return round($px/('rem'===$unit?16:('grid'===$unit?$p['grid']['base']:1)),6);
    }
    private static function value($v,$kind,$p,$path){
        if(null===$v)return null;
        if(in_array($kind,array('px','rem','grid','number'),true))return self::number($v,$kind,$p,$path);
        if('background'===$kind&&'transparent'===$v)return $v;
        if(in_array($kind,array('color','background','font','shadow'),true))return self::reference($v,'font'===$kind?'font-family':('background'===$kind?'color':$kind),$p,$path);
        $enums=array('weight'=>array('300','400','500','600','700','800','900'),'decoration'=>array('none','underline','line-through','underline line-through'),'fontStyle'=>array('normal','italic'),'textTransform'=>array('none','uppercase','lowercase','capitalize'),'borderStyle'=>array('solid','dashed','dotted','double','none'));
        $s=is_scalar($v)?(string)$v:'';return in_array($s,$enums[$kind],true)?$s:self::error($path,implode(', ',$enums[$kind]),$v);
    }
    private static function flatten($value,$path=''){
        $out=array();foreach($value as $k=>$v){$key=$path?$path.'.'.$k:$k;if(is_array($v))$out+=self::flatten($v,$key);else $out[$key]=$v;}return $out;
    }
    /** Normalize a box into grid units while preserving unmodified sides and legacy H/V defaults. */
    private static function box($target,$box,$values,$p,$path,$state='normal'){
        if(is_string($values)||is_numeric($values)||null===$values)$values=array_fill_keys(MTS_Effects::sides(),$values);
        if(!is_array($values)||array_diff(array_keys($values),MTS_Effects::sides()))return self::error($path,'valeur uniforme ou objet top/right/bottom/left',$values);
        $normal=MTS_Design::native_style(MTS_Design::effective($p,$target),$p['grid']['base']);
        $current=$normal['spacing'][$box]??array();
        $group=MTS_Group_Styles::part($target);
        if('normal'!==$state){$over=MTS_Design::native_style(MTS_Design::effective($p,$target,$state),$p['grid']['base']);$current=array_replace($current,$over['spacing'][$box]??array());}
        $sides=array();foreach(MTS_Effects::sides()as $side){
            if('margin'===$box&&'auto'===(array_key_exists($side,$values)?$values[$side]:($current[$side]??null))){$sides[$side]='auto';continue;}
            $n=self::number(array_key_exists($side,$values)?$values[$side]:($current[$side]??($group?null:'0px')),'grid',$p,$path.'.'.$side);if(is_wp_error($n))return $n;if(null!==$n&&(!is_finite($n)||$n<('margin'===$box?-256:0)||$n>256))return self::error($path.'.'.$side,__( 'a value within the side limits, in grid units', 'minimal-theme-studio' ),$values[$side]??null);$sides[$side]=$n;
        }
        $props=array($box.'Sides'=>$sides,$box.'Unit'=>'grid',$box.'Linked'=>count(array_unique($sides,SORT_REGULAR))===1);
        if($group)$props+=array_fill_keys($box==='padding'?array('padding','paddingH','paddingV'):array('before','after'),null);
        return $props;
    }
    public static function translate($project,$theme=array(),$studio=array()){
        if(!is_array($theme)||!is_array($studio))return self::error('proposal',__( 'theme and studio must be objects', 'minimal-theme-studio' ));
        if(array_diff(array_keys($theme),array('styles','settings','version','$schema')))return self::error('theme',__( 'fragment limited to settings, styles, and version', 'minimal-theme-studio' ));
        if(isset($theme['$schema'])&&(!is_string($theme['$schema'])||!preg_match('~^https://schemas\.wp\.org/(?:trunk|wp/[0-9.]+)/theme\.json$~D',$theme['$schema'])))return self::error('theme.$schema',__( 'schemas.wp.org reference only, without downloading', 'minimal-theme-studio' ));
        if(isset($theme['version'])&&3!==$theme['version'])return self::error('theme.version','3',$theme['version']);
        $allowed=array('grid','scale','hierarchy','layout','adaptation','rhythmMode','relations','headingGaps','defaultFont','headingFont','ranks','elements','motion','siteBackground','globalStyles','createStyles');
        if(array_diff(array_keys($studio),$allowed))return self::error('studio',__( 'grid/rhythm settings or elements only', 'minimal-theme-studio' ));
        // Native font references and known family names are canonicalized before Studio validation.
        foreach(array('defaultFont','headingFont')as $field)if(array_key_exists($field,$studio)){
            if('headingFont'===$field&&'inherit'===$studio[$field])continue;
            $font=self::reference($studio[$field],'font-family',$project,'studio.'.$field);
            if(is_wp_error($font))return $font;
            if(null===$font)return self::error('studio.'.$field,__( 'an available font ID; inherit is allowed only for headingFont', 'minimal-theme-studio' ));
            $studio[$field]=$font;
        }
        $controls=$studio;unset($controls['elements'],$controls['createStyles']);$changes=$controls;unset($changes['ranks']);
        // Studio calculations first; native properties in the same proposal take precedence.
        if(array_key_exists('rhythmMode',$controls)&&!in_array($controls['rhythmMode'],array('recommended','custom'),true))return self::error('studio.rhythmMode',__( 'recommended or custom; use studio.adaptation for fluid behavior', 'minimal-theme-studio' ),$controls['rhythmMode']);
        $valid=rest_validate_value_from_schema($controls,MTS_Abilities::studio_schema(),'studio');if(is_wp_error($valid))return self::error('studio',$valid->get_error_message());
        foreach($studio['ranks']??array()as $tag=>$rank)$changes['typography'][$tag]=array('rank'=>$rank,'scaleLinked'=>true);
        $p=$project;
        if(array_key_exists('createStyles',$studio)){$created=self::create_styles($studio['createStyles'],$p,$changes);if(is_wp_error($created))return $created;}
        if(isset($changes['grid']['base'])){$base=$changes['grid']['base'];if(!is_numeric($base)||!is_finite((float)$base)||$base<4||$base>32)return self::error('studio.grid.base','nombre entre 4 et 32 px',$base);$p['grid']['base']=(float)$base;}
        if(isset($changes['grid']['linked']))$p['grid']['linked']=$changes['grid']['linked'];
        if(array_key_exists('settings',$theme)&&!is_array($theme['settings']))return self::error('theme.settings',__( 'settings object', 'minimal-theme-studio' ));
        if(!empty($theme['settings'])){
            $settings=$theme['settings'];if(!is_array($settings))return self::error('theme.settings',__( 'settings object', 'minimal-theme-studio' ));foreach(array_diff(array_keys($settings),array('color','layout'))as $unknown)return self::error('theme.settings.'.$unknown,__( 'unsupported setting; only color.palette and layout.contentSize/wideSize can be edited here. For fonts, use studio.defaultFont/headingFont or styles.typography.fontFamily', 'minimal-theme-studio' ));
            if(array_key_exists('layout',$settings)){
                if(!is_array($settings['layout']))return self::error('theme.settings.layout',__( 'dimensions object', 'minimal-theme-studio' ));foreach(array_diff(array_keys($settings['layout']),array('contentSize','wideSize'))as $unknown)return self::error('theme.settings.layout.'.$unknown,__( 'contentSize and wideSize only; other dimensions belong in studio.layout', 'minimal-theme-studio' ));
                foreach($settings['layout']as $field=>$v){$n=self::number($v,'grid',$p,'theme.settings.layout.'.$field);if(is_wp_error($n))return $n;if(null===$n||$n!==floor($n))return self::error('theme.settings.layout.'.$field,__( 'a length that is a whole multiple of the grid unit', 'minimal-theme-studio' ),$v);$changes['layout']['contentSize'===$field?'content':'wideMax']=(int)$n;}
            }
            if(!array_key_exists('color',$settings))$settings['color']=array();
            if(!is_array($settings['color']??null))return self::error('theme.settings.color',__( 'palette object', 'minimal-theme-studio' ));foreach(array_diff(array_keys($settings['color']),array('palette'))as $unknown)return self::error('theme.settings.color.'.$unknown,__( 'palette only; native WordPress options are not color values', 'minimal-theme-studio' ));
            $palette=array_key_exists('palette',$settings['color'])?$settings['color']['palette']:array();if(!is_array($palette)||count($palette)>24)return self::error('theme.settings.color.palette','liste de 24 couleurs maximum');
            $merged=$p['design']['palette'];$seen=array();foreach($palette as $i=>$item){
                if(!is_array($item)||array_diff(array_keys($item),array('slug','name','color'))||!is_string($item['slug']??null)||!preg_match('/^[a-z][a-z0-9-]{0,47}$/D',$item['slug'])||isset($seen[$item['slug']]))return self::error('theme.settings.color.palette.'.$i,__( 'unique slug, name, and color', 'minimal-theme-studio' ));
                $seen[$item['slug']]=true;$at=array_search($item['slug'],array_column($merged,'slug'),true);$color=self::reference($item['color']??null,'color',$p,'theme.settings.color.palette.'.$i.'.color');if(is_wp_error($color)||!is_string($color)||0!==strpos($color,'#'))return self::error('theme.settings.color.palette.'.$i.'.color','#RRGGBB');
                $item['color']=$color;if(false===$at){if(!isset($item['name']))return self::error('theme.settings.color.palette.'.$i.'.name',__( 'a new color requires a name', 'minimal-theme-studio' ));$merged[]=$item;}else{$merged[$at]=array_replace($merged[$at],$item);}
            }$changes['design']['palette']=$merged;$p['design']['palette']=$merged;
        }
        $styles=array_key_exists('styles',$theme)?$theme['styles']:array();if(!is_array($styles))return self::error('theme.styles',__( 'styles object', 'minimal-theme-studio' ));
        if(array_diff(array_keys($styles),array('typography','color','background','elements','blocks')))return self::error('theme.styles','typography, elements ou blocks uniquement');
        $elements=array_key_exists('elements',$styles)?$styles['elements']:array();$blocks=array_key_exists('blocks',$styles)?$styles['blocks']:array();$root=$styles;unset($root['elements'],$root['blocks']);
        if(isset($root['typography'])&&(!is_array($root['typography'])||array_diff(array_keys($root['typography']),array('fontFamily','fontSize','lineHeight'))))return self::error('theme.styles.typography','racine : fontFamily, fontSize ou lineHeight uniquement');
        foreach(array('color'=>array('text','background','gradient'),'background'=>array('gradient','backgroundSize','backgroundPosition','backgroundRepeat','backgroundAttachment'))as $group=>$allowed_props)if(isset($root[$group])){
            if(!is_array($root[$group]))return self::error('theme.styles.'.$group,__( 'property object', 'minimal-theme-studio' ));
            foreach($root[$group]as $property=>$v){
                if(!in_array($property,$allowed_props,true))return self::error('theme.styles.'.$group.'.'.$property,__( 'background supported; use an existing studio.siteBackground.imageId for images', 'minimal-theme-studio' ));
                $field=array('text'=>'text','background'=>'color','gradient'=>'gradient','backgroundSize'=>'size','backgroundPosition'=>'position','backgroundRepeat'=>'repeat','backgroundAttachment'=>'attachment')[$property];
                if($field==='text'){$v=self::value($v,'color',$p,'theme.styles.color.text');if(is_wp_error($v))return $v;$changes['globalStyles']['text']=$v;continue;}
                if($field==='color'){$v=self::value($v,'background',$p,'theme.styles.color.background');if(is_wp_error($v))return $v;}
                $changes['siteBackground'][$field]=$v;
            }unset($root[$group]);
        }
        foreach(self::flatten($root)as $path=>$v){
            if(!in_array($path,array('typography.fontFamily','typography.fontSize','typography.lineHeight','color.background','color.gradient','background.gradient','background.backgroundSize','background.backgroundPosition','background.backgroundRepeat','background.backgroundAttachment'),true))return self::error('theme.styles.'.$path,'racine : fontFamily, fontSize ou lineHeight uniquement');
            if(null===$v)return self::error('theme.styles.'.$path,__( 'explicit value for a global setting', 'minimal-theme-studio' ));
            $n=self::value($v,array('typography.fontFamily'=>'font','typography.fontSize'=>'rem','typography.lineHeight'=>'number')[$path],$p,'theme.styles.'.$path);if(is_wp_error($n))return $n;
            if('typography.fontFamily'===$path)$changes['defaultFont']=$n;elseif('typography.fontSize'===$path){$changes['scale']['base']=$n;$changes['typography']['body']['scaleLinked']=true;}else $changes['typography']['body']['lineHeight']=$n;
        }
        $todo=array();if(!is_array($elements)||!is_array($blocks))return self::error('theme.styles',__( 'elements and blocks must be objects', 'minimal-theme-studio' ));
        foreach($elements as $key=>$style){if(!in_array($key,array('h1','h2','h3','h4','h5','h6','button','link'),true))return self::error('theme.styles.elements.'.$key,'h1…h6, button ou link');$todo[]=array($key,$style,'theme.styles.elements.'.$key);}
        foreach($blocks as $block=>$style){if(!isset(self::blocks()[$block]))return self::error('theme.styles.blocks.'.$block,'bloc pris en charge : '.implode(', ',array_keys(self::blocks())));$todo[]=array(self::blocks()[$block],$style,'theme.styles.blocks.'.$block);}
        if(array_key_exists('elements',$studio)&&!is_array($studio['elements']))return self::error('studio.elements',__( 'targets object', 'minimal-theme-studio' ));
        foreach($studio['elements']??array()as $key=>$states){
            if(!in_array($key,self::targets($p),true)||!is_array($states))return self::error('studio.elements.'.$key,__( 'existing style or style declared in studio.createStyles, with named states; create the style before editing it', 'minimal-theme-studio' ));
            foreach($states as $state=>$style){if(!in_array($state,self::states($key),true))return self::error('studio.elements.'.$key.'.'.$state,__( 'states: ', 'minimal-theme-studio' ).implode(', ',self::states($key)));$todo[]=array($key,array($state==='normal'?'normal':':'.array('hover'=>'hover','focus'=>'focus-visible','active'=>'active','disabled'=>'disabled','readonly'=>'read-only','invalid'=>'invalid')[$state]=>$style),'studio.elements.'.$key);}
        }
        foreach($todo as $item){$r=self::style($item[0],$item[1],$p,$item[2],$changes);if(is_wp_error($r))return $r;}
        // A new button's requested normal appearance remains the hover foundation.
        // The legacy generic button hover has its own background default.
        foreach($studio['createStyles']??array()as $created)if($created['type']==='button'){
            $key='button--'.$created['slug'];$normal=$changes['design']['styles'][$key]['normal']??array();
            if($normal)$changes['design']['styles'][$key]['hover']=array_replace($normal,$changes['design']['styles'][$key]['hover']??array());
        }
        return $changes;
    }
    private static function style($key,$style,$p,$path,&$changes,$state='normal'){
        if(!is_array($style))return self::error($path,__( 'style object', 'minimal-theme-studio' ));
        $pseudo=array(':hover'=>'hover',':focus-visible'=>'focus',':active'=>'active',':disabled'=>'disabled',':read-only'=>'readonly',':invalid'=>'invalid','normal'=>'normal');
        foreach($pseudo as $name=>$next)if(array_key_exists($name,$style)){
            if($state!=='normal'||!in_array($next,self::states($key),true))return self::error($path.'.'.$name,__( 'compatible state, without nesting', 'minimal-theme-studio' ));
            $r=self::style($key,$style[$name],$p,$path.'.'.$name,$changes,$next);if(is_wp_error($r))return $r;unset($style[$name]);
        }
        $allowed_groups=array('typography'=>array('fontFamily','fontSize','lineHeight','fontWeight','letterSpacing','textDecoration','fontStyle','textTransform'),'color'=>array('text','background'),'border'=>array('color','width','style','radius'),'spacing'=>array('blockGap','padding','margin'));
        foreach($style as $group=>$values){
            if('shadow'===$group)continue;
            if(!isset($allowed_groups[$group]))return self::error($path.'.'.$group,__( 'supported property group', 'minimal-theme-studio' ));
            if(!is_array($values))return self::error($path.'.'.$group,__( 'property object', 'minimal-theme-studio' ));
            foreach(array_keys($values)as $property)if(!in_array($property,$allowed_groups[$group],true))return self::error($path.'.'.$group.'.'.$property,__( 'properties: ', 'minimal-theme-studio' ).implode(', ',$allowed_groups[$group]));
        }
        $schema=self::schema($key,$p)['styleSchema'];$valid=rest_validate_value_from_schema($style,$schema,$path);if(is_wp_error($valid))return self::error($path,$valid->get_error_message());
        $props=array();
        foreach(array('padding','margin')as $box)if(isset($style['spacing'])&&is_array($style['spacing'])&&array_key_exists($box,$style['spacing'])){
            $r=self::box($key,$box,$style['spacing'][$box],$p,$path.'.spacing.'.$box,$state);if(is_wp_error($r))return $r;$props=array_replace($props,$r);unset($style['spacing'][$box]);
        }
        if(isset($style['border'])&&array_key_exists('radius',$style['border'])){
            $radius=$style['border']['radius'];
            if(is_array($radius)){
                $corners=array();foreach($radius as $corner=>$v){$n=self::number($v,'px',$p,$path.'.border.radius.'.$corner);if(is_wp_error($n))return $n;if(null!==$n&&($n<0||$n>64))return self::error($path.'.border.radius.'.$corner,'rayon entre 0 et 64 px',$v);$corners[$corner]=$n;}
                $existing=$p['design']['styles'][$key][$state]['radiusCorners']??array();$props['radiusCorners']=array_replace($existing,$corners);$props['radiusLinked']=false;
            }else{
                $n=self::number($radius,'px',$p,$path.'.border.radius');if(is_wp_error($n))return $n;if(null!==$n&&($n<0||$n>64))return self::error($path.'.border.radius','rayon entre 0 et 64 px',$radius);
                $props['radius']=$n;$props['radiusCorners']=null;$props['radiusLinked']=true;
            }
            unset($style['border']['radius']);
        }
        foreach(self::flatten($style)as $field=>$v){
            if(!isset(self::fields()[$field]))return self::error($path.'.'.$field,__( 'supported property: ', 'minimal-theme-studio' ).implode(', ',array_keys(self::fields())),$v);
            list($prop,$kind)=self::fields()[$field];$n=self::value($v,$kind,$p,$path.'.'.$field);if(is_wp_error($n))return $n;
            if(null!==$n&&isset(MTS_Design::ranges()[$prop])){$range=MTS_Design::ranges()[$prop];if('size'===$prop&&isset($p['typography'][$key]))$range[1]=12;if($n<$range[0]||$n>$range[1])return self::error($path.'.'.$field,'valeur entre '.$range[0].' et '.$range[1].__( ' after converting to ', 'minimal-theme-studio' ).$kind,$v);}
            if(in_array($key,array('body','h1','h2','h3','h4','h5','h6'),true)&&'normal'===$state&&in_array($prop,array('size','line','font'),true)){
                if('size'===$prop){$changes['typography'][$key]['scaleLinked']=null===$n;if(null!==$n)$changes['typography'][$key]['size']=$n;}
                elseif('line'===$prop){if(null===$n)return self::error($path.'.'.$field,__( 'explicit multiplier for body text', 'minimal-theme-studio' ));$changes['typography'][$key]['lineHeight']=$n;}
                else $changes['typography'][$key]['font']=$n??'inherit';
                if(array_key_exists($prop,$p['design']['styles'][$key]['normal']??array()))$props[$prop]=null;
            }else{$props[$prop]=$n;if('size'===$prop&&'normal'===$state&&preg_match('/^(heading|body)--/',$key))$props['sizeRank']=null;}
            if('borderWidth'===$prop){$props['borderSides']=array_fill_keys(MTS_Effects::sides(),$n);$props['borderUnit']='px';$props['borderLinked']=true;}
        }
        if($props)$changes['design']['styles'][$key][$state]=array_replace($changes['design']['styles'][$key][$state]??array(),$props);
        return true;
    }
    public static function schema($element,$p){
        if(!in_array($element,self::targets($p),true))return self::error('element','cible existante : '.implode(', ',self::targets($p)),$element);
        $properties=array();foreach(self::fields()as $path=>$spec){
            list($prop,$kind)=$spec;$descriptions=array('font'=>'Available var:preset|font-family|slug, or an available family name.','color'=>'#RRGGBB/#RRGGBBAA or an available var:preset|color|slug.','background'=>'#RRGGBB/#RRGGBBAA, transparent, or an available var:preset|color|slug.','shadow'=>'none or an available var:preset|shadow|slug.','rem'=>'px/rem converted to rem; null relinks heading/body size to its rank.','px'=>'px/rem converted to reference pixels.','grid'=>'px/rem or spacing preset, converted to project grid units.','number'=>'Unitless line-height multiplier.');$entry=array('type'=>in_array($kind,array('px','rem','grid','weight'),true)?array('string','number','null'):array('string','null'),'description'=>$descriptions[$kind]??$kind);
            if('number'===$kind)$entry['type']=array('number','string','null');
            if('weight'===$kind)$entry['enum']=array(null,'300','400','500','600','700','800','900',300,400,500,600,700,800,900);
            if('decoration'===$kind)$entry['enum']=array(null,'none','underline','line-through','underline line-through');
            if('fontStyle'===$kind)$entry['enum']=array(null,'normal','italic');
            if('textTransform'===$kind)$entry['enum']=array(null,'none','uppercase','lowercase','capitalize');
            if('borderStyle'===$kind)$entry['enum']=array(null,'solid','dashed','dotted','double','none');
            if(isset(MTS_Design::ranges()[$prop])){$range=MTS_Design::ranges()[$prop];if('size'===$prop&&in_array($element,array('body','h1','h2','h3','h4','h5','h6'),true))$range[1]=12;$entry['description'].='; range after conversion '.$range[0].' to '.$range[1];}
            $bits=explode('.',$path);if(count($bits)===1){$properties[$path]=$entry;}else{$properties[$bits[0]]['type']='object';$properties[$bits[0]]['additionalProperties']=false;$properties[$bits[0]]['properties'][$bits[1]]=$entry;}
        }
        $length=array('type'=>array('string','number','null'),'description'=>'px, rem or var:preset|spacing|30/40/50/60/70; a bare number is allowed only for zero.');
        foreach(array('padding','margin')as $box){$properties['spacing']['properties'][$box]=array('type'=>array('string','number','object','null'),'properties'=>array_fill_keys(MTS_Effects::sides(),$length),'additionalProperties'=>false,'description'=>$length['description']);}
        $properties['border']['properties']['radius']=array('type'=>array('string','number','object','null'),'properties'=>array_fill_keys(array('topLeft','topRight','bottomRight','bottomLeft'),array('type'=>array('string','number','null'),'description'=>'px/rem, 0–64 reference px; null clears the corner override.')),'additionalProperties'=>false,'description'=>'Uniform px/rem radius, or independent topLeft/topRight/bottomRight/bottomLeft corners. Zero is the only bare numeric length. null clears local radius overrides.');
        if('container'===MTS_Group_Styles::part($element))unset($properties['typography']);
        elseif(MTS_Group_Styles::part($element))unset($properties['spacing']['properties']['blockGap']);
        $paths=array();foreach(self::blocks()as $block=>$key)if($key===$element)$paths[]='theme.styles.blocks.'.$block;
        if(in_array($element,array('h1','h2','h3','h4','h5','h6','button','link'),true))$paths[]='theme.styles.elements.'.$element;
        $paths[]='studio.elements.'.$element.'.normal';
        $effective=MTS_Design::effective($p,$element);$native=MTS_Design::native_style($effective,$p['grid']['base']);
        if('container'===MTS_Group_Styles::part($element)&&isset($effective['gap']))$native['spacing']['blockGap']=($effective['gap']*$p['grid']['base']/16).'rem';
        if(isset($p['typography'][$element])){$type=$p['typography'][$element];$font='inherit'!==$type['font']?$type['font']:('body'!==$element&&'inherit'!==$p['headingFont']?$p['headingFont']:$p['defaultFont']);$native['typography']=array_replace(array('fontFamily'=>'var:preset|font-family|'.$font,'fontSize'=>$type['size'].'rem','lineHeight'=>$type['lineHeight']),$native['typography']??array());}
        // Snapshot only the supported adapter vocabulary, never arbitrary CSS/custom rules.
        $current=array();foreach(self::flatten($native)as $path=>$v)if(isset(self::fields()[$path]))self::set_path($current,$path,$v);
        if(isset($native['border']['radius']))$current['border']['radius']=$native['border']['radius'];
        foreach(array('padding','margin')as $box)if(isset($native['spacing'][$box]))$current['spacing'][$box]=$native['spacing'][$box];
        $states=array();foreach(self::states($element)as $state){$states[$state]=$state==='normal'?$current:self::snapshot(MTS_Design::native_style(MTS_Design::effective($p,$element,$state),$p['grid']['base']));}
        $limits=array_intersect_key(MTS_Design::ranges(),array_flip(array_column(self::fields(),0)));if(isset($p['typography'][$element]))$limits['size'][1]=12;
        $state_paths=array();foreach(self::states($element)as $state)$state_paths[$state]='studio.elements.'.$element.'.'.$state;
        return array('element'=>$element,'statePaths'=>$state_paths,'limits'=>$limits,'paths'=>$paths,'states'=>self::states($element),'styleSchema'=>array('type'=>'object','properties'=>$properties,'additionalProperties'=>false),
            'current'=>$states,'inheritance'=>array('Missing properties remain unchanged.','null clears a local override; heading/body fontSize null relinks its scale rank.','An explicit heading/body fontSize becomes custom. lineHeight is a multiplier, snapped by Studio.','Normal styles are shared theme defaults for this target. State overrides fall back to normal.','Spacing is converted to grid multiples using the project unit; px/rem use the 16px reference root.'),
            'examples'=>array(array('studio'=>array('elements'=>array($element=>array('normal'=>array('color'=>array('text'=>'var:preset|color|accent'))))))));
    }
    private static function snapshot($native){
        $out=array();if(isset($native['border']['radius']))$out['border']['radius']=$native['border']['radius'];foreach(self::flatten($native)as $path=>$v)if(isset(self::fields()[$path]))self::set_path($out,$path,$v);
        foreach(array('padding','margin')as $box)if(isset($native['spacing'][$box]))$out['spacing'][$box]=$native['spacing'][$box];
        return $out;
    }
    private static function set_path(&$out,$path,$value){$target=&$out;foreach(explode('.',$path)as $key){if(!isset($target[$key])||!is_array($target[$key]))$target[$key]=array();$target=&$target[$key];}$target=$value;}
    public static function overview($p){
        $fonts=array();foreach(MTS_Project::fonts()as $id=>$font)$fonts[$id]=$font['label'];
        $example1=array();self::set_path($example1,'theme.styles.elements.button.spacing.padding',array('top'=>'8px','bottom'=>'8px','left'=>'16px','right'=>'16px'));
        $example2=array();self::set_path($example2,'studio.elements.tabs.active.color.background','var:preset|color|accent');self::set_path($example2,'studio.elements.tabs-panel.normal.color.background','var:preset|color|accent-2');
        $example3=array('studio'=>array(
            'createStyles'=>array(array('type'=>'button','slug'=>'dashed','name'=>'Dashed')),
            'elements'=>array('button--dashed'=>array(
                'normal'=>array('border'=>array('style'=>'dashed','width'=>'1px','color'=>'var:preset|color|accent'),'color'=>array('text'=>'var:preset|color|accent','background'=>'#ffffff')),
                'hover'=>array('color'=>array('text'=>'#000000'),'border'=>array('color'=>'#000000'))))));
        $example4=array('studio'=>array(
            'createStyles'=>array(array('type'=>'section','slug'=>'dark','name'=>'Dark')),
            'elements'=>array(
                'section--dark'=>array('normal'=>array('color'=>array('background'=>'var:preset|color|contrast','text'=>'var:preset|color|base'),'spacing'=>array('padding'=>'var:preset|spacing|60'))),
                'section-links--dark'=>array('normal'=>array('color'=>array('text'=>'var:preset|color|base'))))));
        return array('protocolVersion'=>1,'wordpressSchema'=>'https://schemas.wp.org/trunk/theme.json','notice'=>'Supported fragment only, not a complete theme.json importer. Unknown paths/units are rejected. Native fragments accept no CSS, HTML, templates or arbitrary files. Raw changes may use model-validated, scoped customCss declarations only.',
            'charts'=>array_map(static function($c){return array('name'=>$c['name'],'description'=>$c['description']);},MTS_Charts::catalogue()),'hierarchies'=>MTS_Hierarchy::catalogue(),'adaptationProfiles'=>MTS_Abilities::adaptation_profiles(),'targets'=>self::targets($p),'nativeBlocks'=>self::blocks(),'fonts'=>$fonts,'palette'=>$p['design']['palette'],'shadowPresets'=>array_map(static function($s){return array('slug'=>$s['slug'],'name'=>$s['name'],'value'=>MTS_Effects::shadow_value($s));},$p['design']['shadows']),'groupStyles'=>array('block'=>'core/group','families'=>MTS_Group_Styles::FAMILIES,'parts'=>MTS_Group_Styles::parts(),'containerTarget'=>'{family}--{slug}','partTarget'=>'{family}-{part}--{slug}','variants'=>array_intersect_key($p['design']['extraStyles'],array_fill_keys(MTS_Group_Styles::FAMILIES,true))),'styleCreationSchema'=>self::creation_schema(),'themeSettingsSchema'=>self::settings_schema(),'statePathTemplate'=>'studio.elements.<target>.<state>','rootSupportedProperties'=>array('typography.fontFamily','typography.fontSize','typography.lineHeight','color.background','color.gradient','background.gradient','background.backgroundSize','background.backgroundPosition','background.backgroundRepeat','background.backgroundAttachment'),
            'spacingPresets'=>array('30'=>$p['grid']['base'].'px','40'=>2*$p['grid']['base'].'px','50'=>3*$p['grid']['base'].'px','60'=>4*$p['grid']['base'].'px','70'=>8*$p['grid']['base'].'px'),
            'studioControlsSchema'=>MTS_Abilities::studio_schema(),'studio'=>array_intersect_key($p,array_flip(array('grid','scale','hierarchy','layout','adaptation','defaultFont','headingFont','rhythmMode','motion','siteBackground','globalStyles'))),
            'root'=>array('typography'=>array('fontFamily'=>'var:preset|font-family|'.$p['defaultFont'],'fontSize'=>$p['scale']['base'].'rem','lineHeight'=>$p['typography']['body']['lineHeight'])),
            'rules'=>array('studio.globalStyles configures shared colour roles (palette:slug, hex or null). Empty local values must leave the parent cascade intact. For a site-wide text colour use globalStyles.text, not the paragraph target. Existing component overrides remain explicit.','Create named styles via studio.createStyles [{type,slug,name}], then set studio.elements in the SAME proposal. Types: button, list, ordered-list, separator, tabs, accordion, section, card, body, h1 through h6. Heading targets use heading--slug (type h1 through h6 scopes the definition); others use type--slug. Composite styles cover the whole component; part targets such as tabs-panel--slug and accordion-panel--slug customize its parts. For sections and cards use family--slug for the container and family-{headings,text,links,buttons}--slug for its inner parts, in normal state. For example, section--dark and section-links--dark. Use existing palette roles when adapting these styles. Never recreate an existing slug: update its existing target. Definitions and preview specimens are appended automatically, preserving existing styles and default examples.','Resolve requested main/primary colors to an existing palette role, normally accent (Accent 1); never invent a preset slug. If ambiguous, ask for clarification.','Site background uses studio.siteBackground, or theme.styles.color.background/gradient and theme.styles.background placement/gradient fields. Color references in studio.siteBackground use palette:slug. Media must already be used by the project, or zero to remove; never invent media IDs or image URLs. A gradient overlays an image.','List targets are separate: list and list--slug affect ul only; ordered-list and ordered-list--slug affect ol only. Use studio.elements.ordered-list for numbered lists. Never apply unordered marker styling to ol.','studio.motion accepts cssTransitions, jsAnimations and smoothScroll booleans. Change only if motion is requested; these opt-in assets are shared by preview and theme export.','theme.settings accepts ONLY color.palette and layout.contentSize/wideSize, as defined in themeSettingsSchema. Do not return feature switches, custom, typography/fontFamilies/fontSizes, spacing, border or shadow presets under settings. Set fonts via studio.defaultFont/headingFont or theme.styles.typography.fontFamily using available fonts; set component values via styles or studio.elements. Palette role slugs come from the current palette.','studio.rhythmMode is only recommended or custom; it controls spacing recommendations, not fluid sizing. For fluid behaviour use studio.adaptation, preferably profile lecture/mixte/composition. Omit unchanged controls.','theme.settings.color.palette updates named colors by slug, preserving omitted colors. New colors require name.','theme.settings.layout.contentSize is the reading reference width; wideSize is the wide-width ceiling. Both require integer grid multiples; existing fluid behaviour and lower wide bound are preserved.','Native styles: typography, color, border, spacing and shadow subset returned by get-element-schema.','studio: grid, scale, hierarchy, layout (grid units), adaptation, rhythmMode, relations, headingGaps, defaultFont, headingFont, ranks, elements. Elements use native-style properties under normal/hover/active/focus states.','Do not invent native WordPress blocks for form fields, captions or tab buttons: use explicit studio.elements targets.','Use native preset references for available fonts/colors/shadows. Spacing presets have slugs 30,40,50,60,70. Other CSS functions and dynamic length expressions are not supported by this adapter.','Read a target schema, preview your patch, then update with the current project revision. Legacy changes remains supported but cannot be mixed with theme/studio.'),
            'examples'=>array($example1,$example2,$example3,$example4));
    }
    /** Deterministic conservative routing: unknown, broad or image requests get the whole supported catalogue. */
    public static function context($p,$request,$image=false,$selection=null){
        $groups=array('button'=>'/bouton|button|cta/iu','tabs'=>'/onglet|\btabs?\b/iu','accordion'=>'/accord[eé]on|accordion/iu','section'=>'/\bsections?\b/iu','card'=>'/\bcartes?\b|\bcards?\b/iu','text'=>'/typo|police|font|titre|heading|paragraphe|paragraph|serif|citation|quote|pr[eé]format|\bcode\b|l[eé]gende|caption/iu','list'=>'/\bliste|\blists?\b|puces/iu','separator'=>'/s[eé]parateur|separator/iu','image'=>'/\bimage|figure/iu','table'=>'/tableau|\btable\b/iu','link'=>'/\blien|\blink/iu','form'=>'/formulaire|\binput|textarea|form\b/iu','palette'=>'/palette|nuancier/iu');
        $scope=array();foreach($groups as $group=>$regex)if(preg_match($regex,$request))$scope[]=$group;
        $all=$image||!$scope||preg_match('/th[eèé]me|charte|po[eé]sie|\bblog\b|design|ensemble|\bsite\b/iu',$request);
        $primary=array('body','h1','h2','h3','h4','h5','h6','button','link','list','ordered-list','quote','quote-cite','preformatted','caption','separator','image','table','table-header','table-stripe','form','form-label','form-group','form-choice','form-help','form-error','tabs','tabs-list','tabs-container','tabs-panels','tabs-panel','accordion','accordion-container','accordion-item','accordion-panel','navigation','pagination');
        $targets=$all?array_values(array_filter(self::targets($p),static function($key)use($primary){return in_array($key,$primary,true)||null!==MTS_Group_Styles::part($key);})):array_filter(self::targets($p),static function($key)use($scope){
            foreach($scope as $group){if($group==='text'&&in_array($key,array('body','h1','h2','h3','h4','h5','h6','quote','quote-cite','caption','preformatted'),true))return true;if($group!=='palette'&&$group!=='text'&&($key===$group||($group==='list'&&strpos($key,'ordered-list')===0)||0===strpos($key,$group.'-')))return true;}return false;
        });
        if($selection&&!in_array($selection['element'],$targets,true))$targets[]=$selection['element'];
        $overview=self::overview($p);$overview['selection']=$selection;if(!$all){if(in_array('text',$scope,true))$overview['studioControlsSchema']['properties']=array_intersect_key($overview['studioControlsSchema']['properties'],array_flip(array('scale','hierarchy','ranks','headingFont','defaultFont')));else unset($overview['studioControlsSchema']);}$schemas=array();$common=self::schema('body',$p)['styleSchema'];
        foreach($targets as $key){$schema=self::schema($key,$p);unset($schema['styleSchema'],$schema['inheritance'],$schema['examples'],$schema['statePaths']);$schemas[$key]=$schema;}
        $common['properties']['typography']['properties']['fontSize']['description']='px/rem or null; size bounds in element.limits.size are rem.';
        $raw=MTS_Abilities::changes_schema();unset($raw['properties']['design']['properties']['styles']);
        $raw['properties']['design']['description'].=' For styles use design.styles.<target>.<state> with rawStyleSchema, not native CSS units.';
        $current=array_intersect_key($p,$raw['properties']);unset($current['design']['styles']);
        return array('rawCurrentProject'=>$current,'rawChangesSchema'=>$raw,'rawStyleSchema'=>MTS_Parameter_Schema::style(),'rawCurrentStyles'=>array_intersect_key($p['design']['styles'],array_flip($targets)),'knownMediaIds'=>array_values(array_unique(array_merge(array(0,$p['themeInfo']['screenshotId']??0),MTS_Images::ids($p)))),'overview'=>$overview,'scope'=>$all?'all':$scope,'sharedStyleSchema'=>$common,'elements'=>$schemas,'outputExample'=>array('summary'=>__( 'Proposal description', 'minimal-theme-studio' ),'theme'=>array('styles'=>array('elements'=>array('button'=>array('typography'=>array('fontSize'=>'1rem')))))));
    }
}
