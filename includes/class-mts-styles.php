<?php
/** Native block style families beyond the original button/list/separator controls. */
if(!defined('ABSPATH')){exit;}
class MTS_Styles {
    /** Preview-only article order. Stable IDs keep selections valid after a move. */
    public static function article_keys(){return array('text-0','text-1','text-2','text-3','text-4','component-list','text-9','text-5','text-10','component-ordered-list','text-11','component-quote','component-preformatted','component-caption');}
    public static function validate_article_order($input){
        if(null===$input||array()===$input)return array();
        if(!is_array($input)||array_values($input)!==$input||count($input)!==count(self::article_keys()))return self::error();
        foreach($input as $key)if(!is_string($key))return self::error();
        $sorted=$input;$expected=self::article_keys();sort($sorted);sort($expected);
        return $sorted===$expected?$input:self::error();
    }
    public static function families(){return array('heading'=>'core/heading','body'=>'core/paragraph','tabs'=>'core/tabs','accordion'=>'core/accordion')+array_fill_keys(MTS_Group_Styles::FAMILIES,'core/group');}
    /** Upgrade formerly shared styles without losing any saved specimen assignment. */
    public static function scope_headings($input){
        $d=$input['design']??null;$old=$d['extraStyles']['heading']??null;
        if(!is_array($d)||!is_array($old)||count($old)>96||!is_array($d['styles']??array())||!is_array($d['textSelections']??array()))return $input;
        $reserved=array();foreach($old as $style){if(!is_array($style)||!isset($style['slug'],$style['name'])||!is_string($style['slug'])||!preg_match('/^[a-z][a-z0-9-]{0,47}$/D',$style['slug']))return $input;$reserved[$style['slug']]=true;}
        $out=array();$tags=self::text_tags();
        foreach($old as $style){
            if(isset($style['level'])){$out[]=$style;continue;}
            $levels=array();foreach($d['textSelections']??array()as $index=>$slug){$tag=$tags[$index]??'';if($slug===$style['slug']&&preg_match('/^h[1-6]$/D',$tag))$levels[$tag]=true;}
            // Unassigned legacy definitions remain available, as independent copies.
            $levels=$levels?array_keys($levels):array('h1','h2','h3','h4','h5','h6');sort($levels);$map=array();
            foreach($levels as $i=>$level){$slug=$style['slug'];if($i){$base=substr($slug,0,39).'-'.$level;$slug=$base;$n=1;while(isset($reserved[$slug]))$slug=$base.'-'.(++$n);$reserved[$slug]=true;}
                $map[$level]=$slug;$out[]=array('slug'=>$slug,'name'=>$style['name'],'level'=>$level);
                if($slug!==$style['slug']&&isset($d['styles']['heading--'.$style['slug']]))$d['styles']['heading--'.$slug]=$d['styles']['heading--'.$style['slug']];
            }
            foreach($d['textSelections']??array()as $index=>$slug){if($slug===$style['slug']&&isset($map[$tags[$index]??'']))$d['textSelections'][$index]=$map[$tags[$index]];}
        }
        $d['extraStyles']['heading']=$out;$input['design']=$d;return $input;
    }
    public static function text_tags(){
        // Stable specimen IDs: retain the original ten, then distinct page/character examples.
        $tags=array('h1','body','body','h2','body','h3','h4','h5','h6','body',
            'body','body','h3','body','h3','body','h3','body','body','h2','body',
            'h3','body','body','h3','body','body',
            'h1','h2','h3','h4','h5','h6','body',
            'body','body','h1','body','h3','body','h3','body','body','body');
        foreach(array('h1','h2','h3','h4','h5','h6','body')as $tag)foreach(range(0,39)as $slot)$tags[]=$tag;
        // New fixed page IDs follow the reserved user-example range (44–323).
        static $landing=null;if(null===$landing)$landing=json_decode(file_get_contents(__DIR__.'/landing-page.json'),true)['tags'];
        return array_merge($tags,$landing);
    }
    public static function example_index($tag,$slot){$types=array('h1','h2','h3','h4','h5','h6','body');$rank=array_search($tag,$types,true);return false===$rank?null:44+$rank*40+$slot;}
    public static function validate_examples($input){
        if(null===$input)return array();if(!is_array($input)||count($input)>40)return self::error();$out=array();$seen=array();$tags=self::text_tags();
        foreach($input as $item){if(!is_array($item)||array_diff(array_keys($item),array('index','type','order'))||!isset($item['index'],$item['type'])||!is_int($item['index'])||$item['index']<44||$item['index']>=324||!is_string($item['type'])||($tags[$item['index']]??'')!==$item['type']||isset($seen[$item['index']]))return self::error();if(isset($item['order'])&&(!is_int($item['order'])||$item['order']<0||$item['order']>9999999999999))return self::error();$out[]=$item;$seen[$item['index']]=true;}return $out;
    }
    public static function scope_examples($input){
        $d=$input['design']??null;if(!is_array($d)||!is_array($d['textSelections']??array())||!is_array($d['textExamples']??array()))return $input;
        $examples=$d['textExamples']??array();if(count($examples)>40)return $input;$tags=self::text_tags();
        foreach(range(27,33)as $index){$slug=$d['textSelections'][$index]??'';if(!is_string($slug)||!$slug)continue;if(count($examples)>=40)return self::error();$tag=$tags[$index];$used=array_column($examples,'index');$slot=0;while(in_array(self::example_index($tag,$slot),$used,true))$slot++;$new=self::example_index($tag,$slot);$examples[]=array('index'=>$new,'type'=>$tag);$d['textSelections'][$new]=$slug;unset($d['textSelections'][$index]);}
        $d['textExamples']=$examples;$input['design']=$d;return $input;
    }
    private static function error(){return new WP_Error('mts_invalid_styles',__( 'Invalid block styles or text selection.', 'minimal-theme-studio' ),array('status'=>400));}
    public static function validate($input){
        $out=array_fill_keys(array_keys(self::families()),array());if(null===$input){return $out;}
        if(!is_array($input)||array_diff(array_keys($input),array_keys($out))){return self::error();}
        foreach($input as $family=>$styles){
            if(!is_array($styles)||count($styles)>('heading'===$family?96:16)){return self::error();}$seen=array();
            foreach($styles as $style){
                if(!is_array($style)||!isset($style['slug'],$style['name'])||!is_string($style['slug'])||!preg_match('/^[a-z][a-z0-9-]{0,47}$/D',$style['slug'])||isset($seen[$style['slug']])||!is_string($style['name'])||!trim($style['name'])||strlen($style['name'])>100){return self::error();}
                $clean=array('slug'=>$style['slug'],'name'=>sanitize_text_field($style['name']));
                if(in_array($family,MTS_Group_Styles::FAMILIES,true)&&(''===$clean['name']||false!==strpos($clean['slug'],'--')||'-'===substr($clean['slug'],-1)))return self::error();
                if(isset($style['level'])){if('heading'!==$family||!is_string($style['level'])||!preg_match('/^h[1-6]$/D',$style['level']))return self::error();$clean['level']=$style['level'];}
                $out[$family][]=$clean;$seen[$style['slug']]=true;
            }
        }$counts=array();foreach($out['heading']as $style){$level=$style['level']??'legacy';$counts[$level]=($counts[$level]??0)+1;if($counts[$level]>16)return self::error();}return $out;
    }
    public static function base_keys($family){
        if(in_array($family,MTS_Group_Styles::FAMILIES,true)){
            return array_map(static function($part)use($family){return MTS_Group_Styles::target($family,$part);},array_keys(MTS_Group_Styles::parts()));
        }
        $keys=array($family);
        if(in_array($family,array('tabs','accordion'),true)){foreach(array_keys(MTS_Design::part_blocks())as $part){if(0===strpos($part,$family.'-')){$keys[]=$part;}}}
        return $keys;
    }
    public static function keys($extra){
        $keys=array();foreach($extra as $family=>$styles){foreach($styles as $s){foreach(self::base_keys($family)as $base){$keys[]=$base.'--'.$s['slug'];}}}return $keys;
    }
    public static function resolve($p,$key,$state){
        foreach($p['design']['extraStyles']??array()as $family=>$styles){foreach($styles as $s){foreach(self::base_keys($family)as $base){
            if($key===$base.'--'.$s['slug']){if(in_array($family,MTS_Group_Styles::FAMILIES,true))return $p['design']['styles'][$key][$state]??array();$props=array_replace(MTS_Design::effective($p,'heading'===$family?($s['level']??$base):$base,$state),$p['design']['styles'][$key][$state]??array());if(isset($props['sizeRank']))$props['size']=min(6,MTS_Project::scale_size($p['scale'],(int)$props['sizeRank']));return $props;}
        }}}return null;
    }
    public static function validate_selections($input,$extra,$examples=array()){
        if(null===$input){return array();}if(!is_array($input)){return self::error();}$out=array();$tags=self::text_tags();
        foreach($input as $index=>$slug){
            if(!ctype_digit((string)$index)||!isset($tags[(int)$index])||((int)$index>=44&&(int)$index<324&&!in_array((int)$index,array_column($examples,'index'),true))||!is_string($slug)){return self::error();}
            $family='body'===$tags[(int)$index]?'body':'heading';
            if(''===$slug){continue;}if(!in_array($slug,array_column(array_filter($extra[$family],static function($style)use($family,$tags,$index){return 'heading'!==$family||!isset($style['level'])||$style['level']===$tags[(int)$index];}),'slug'),true)){return self::error();}
            $out[(int)$index]=$slug;
        }return $out;
    }
    public static function text_html($html,$p){
        $selected=$p['design']['textSelections']??array();if(!$selected){return $html;}$blocks=parse_blocks($html);$index=0;
        foreach($blocks as &$block){
            if(!in_array($block['blockName'],array('core/heading','core/paragraph'),true)){continue;}
            $slug=$selected[$index++]??'';if(!$slug){continue;}
            $class='is-style-'.$slug;$block['attrs']['className']=$class;
            $processor=new WP_HTML_Tag_Processor($block['innerHTML']);if($processor->next_tag()){$processor->add_class($class);}
            $block['innerHTML']=$processor->get_updated_html();$block['innerContent']=array($block['innerHTML']);
        }unset($block);return serialize_blocks($blocks);
    }
    public static function theme_json($json,$p){
        foreach($p['design']['extraStyles']??array()as $family=>$styles){foreach($styles as $s){
            if(in_array($family,MTS_Group_Styles::FAMILIES,true))continue;
            if('heading'===$family&&!empty($s['level'])){
                $props=MTS_Design::effective($p,'heading--'.$s['slug']);
                $rule=MTS_Design::css_props($props,$p['grid']['base']).($props['customCss']??'');
                if($rule)$json['styles']['blocks']['core/heading']['variations'][$s['slug']]=array('css'=>'&:where('.$s['level'].'){'.$rule.'}');
                continue;
            }
            $base=in_array($family,array('tabs','accordion'),true)?$family.'-container':$family;
            $props=MTS_Design::effective($p,$base.'--'.$s['slug']);
            $native=MTS_Design::native_style($props,$p['grid']['base']);
            if(isset($props['gap'])){$native['spacing']['blockGap']=($props['gap']*$p['grid']['base']/16).'rem';}
            if($native){$json['styles']['blocks'][self::families()[$family]]['variations'][$s['slug']]=$native;}
        }}return $json;
    }
    public static function selector($family,$base,$slug,$level=''){
        if('heading'===$family){return $level.'.wp-block-heading.is-style-'.$slug;}
        if('body'===$family){return 'p.is-style-'.$slug;}
        $root='.wp-block-'.$family.'.is-style-'.$slug;
        if($base===$family.'-container'){return $root;}
        if($base===$family){return $root.('tabs'===$family?' .wp-block-tab-list button':' .wp-block-accordion-heading__toggle');}
        return $root.' .wp-block-'.array('tabs-list'=>'tab-list','tabs-panels'=>'tab-panels','tabs-panel'=>'tab-panel','accordion-item'=>'accordion-item','accordion-panel'=>'accordion-panel')[$base];
    }
    public static function css($p,$preview=false,$advanced=false){
        $css='';$b=$p['grid']['base'];
        foreach($p['design']['extraStyles']??array()as $family=>$styles){foreach($styles as $s){foreach(self::base_keys($family)as $base){
            if(in_array($family,MTS_Group_Styles::FAMILIES,true))continue;
            $key=$base.'--'.$s['slug'];$selector=self::selector($family,$base,$s['slug'],$s['level']??'');
            $states=array('normal');if($base===$family&&in_array($family,array('tabs','accordion'),true)){$states=array('normal','hover','active');}
            foreach($states as $state){
                $props=MTS_Design::effective($p,$key,$state);$sels=array($selector);
                if('normal'!==$state){$suffix='hover'===$state?':hover':('tabs'===$family?'[aria-selected="true"]':'[aria-expanded="true"]');$sels=array($selector.$suffix);if($preview){$sels[]=$selector.'.mts-state-'.$state;}}
                if($advanced){if(!empty($props['customCss'])){$css.=implode(',',$sels).'{'.$props['customCss']."}\n";}continue;}
                $rule=MTS_Design::css_props($props,$b);
                foreach(array('gap'=>'gap','justify'=>'justify-content','wrap'=>'flex-wrap')as $prop=>$cssprop){if(isset($props[$prop])){$rule.=$cssprop.':'.('gap'===$prop?($props[$prop]*$b/16).'rem':$props[$prop]).';';}}
                $css.=implode(',',$sels).'{'.$rule."}\n";
                if('tabs'===$base && 'active'===$state){$css.=MTS_Design::indicator_css($sels,$props);}
                if('normal'===$state&&in_array($base,array('tabs-panel','accordion-panel'),true)){
                    $text=array_intersect_key($props,array_flip(array('text','size','line','weight','fontStyle','textTransform','decoration','letterSpacing')));
                    $css.=$selector.' :where(p,li){'.MTS_Design::css_props($text,$b)."}\n";
                }
                if('normal'===$state&&isset($props['gap'])&&in_array($base,array('tabs-container','accordion-container','accordion-item'),true)){$css.=$selector.'>:where(*+*){margin-block-start:'.($props['gap']*$b/16)."rem;}\n";}
            }
        }}}return $css;
    }
    public static function editor_files($p){
        $styles=array();foreach($p['design']['extraStyles']['heading']??array()as $style)if(!empty($style['level']))$styles[]=array('name'=>$style['slug'],'label'=>$style['name'].' · '.strtoupper($style['level']),'level'=>(int)substr($style['level'],1));
        if(!$styles)return array();
        $json=wp_json_encode($styles,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT);
        $script=<<<'JS'
/* Editor-only catalogue. CSS and saved block classes remain independent of this UI filter. */
(function(styles){
    'use strict';
    wp.domReady(function(){
        let current=null,pending=false;
        function refresh(){
            pending=false;const store=wp.data.select('core/block-editor');if(!store)return;
            const block=store.getSelectedBlock(),level=block?.name==='core/heading'?Number(block.attributes.level||2):0;
            if(level===current)return;current=level;
            const existing=wp.data.select('core/blocks').getBlockStyles('core/heading')||[];
            for(const style of styles){
                const visible=!level||level===style.level,registered=existing.some(s=>s.name===style.name);
                if(!visible&&registered)wp.blocks.unregisterBlockStyle('core/heading',style.name);
                else if(visible&&!registered)wp.blocks.registerBlockStyle('core/heading',{name:style.name,label:style.label});
            }
        }
        wp.data.subscribe(function(){if(!pending){pending=true;requestAnimationFrame(refresh);}});refresh();
    });
})(MTS_SCOPED_STYLES);
JS;
        return array('assets/editor-heading-styles.js'=>str_replace('MTS_SCOPED_STYLES',$json,$script));
    }
    public static function setup($p){
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_var_export -- Serialize the style slug and label as PHP literals in the exported theme's functions.php.
        $code='';foreach($p['design']['extraStyles']??array()as $family=>$styles){foreach($styles as $s){if(in_array($family,MTS_Group_Styles::FAMILIES,true))continue;$code.="    register_block_style( '".self::families()[$family]."', ".var_export(array('name'=>$s['slug'],'label'=>$s['name'].('heading'===$family&&!empty($s['level'])?' · '.strtoupper($s['level']):'')),true)." );\n";}}
        $out=$code?"add_action( 'init', function () {\n".$code."} );\n":'';
        if(self::editor_files($p))$out.="add_action( 'enqueue_block_editor_assets', function () {\n    wp_enqueue_script( 'mts-heading-styles', get_theme_file_uri( 'assets/editor-heading-styles.js' ), array( 'wp-blocks', 'wp-data', 'wp-dom-ready' ), hash_file( 'sha256', get_theme_file_path( 'assets/editor-heading-styles.js' ) ), true );\n} );\n";
        return $out;
    }
}
