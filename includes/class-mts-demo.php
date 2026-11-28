<?php
/** Editor-only compositions. Their content and controls never enter theme exports. */
if(!defined('ABSPATH')){exit;}
class MTS_Demo {
    public static function landing_data(){
        static $data=null;if(null===$data)$data=json_decode(file_get_contents(__DIR__.'/landing-page.json'),true);return $data;
    }
    public static function text_types(){return array('list','ordered-list','quote','preformatted','caption');}
    public static function text_items(){return array_map(static function($type){return array('id'=>'demo-type-'.$type,'type'=>$type,'style'=>'');},self::text_types());}
    public static function items($p){return array_merge(self::landing_data()['items'],array_merge(self::text_items(),array(array('id'=>'demo-type-separator','type'=>'separator','style'=>''))));}
    public static function text($tag,$text,$p,$index){
        $slug=$p['design']['textSelections'][$index]??'';
        $class=('p'===$tag?'':'wp-block-heading').($slug?' is-style-'.$slug:'');
        return '<'.$tag.' class="'.esc_attr(trim($class)).'" data-mts-text-index="'.(int)$index.'">'.$text.'</'.$tag.'>';
    }
    private static function component($name,$p,$assets){
        foreach(self::items($p)as $item){if('demo-'.$name!==$item['id'])continue;
            $sample=$p;$sample['design']['canvas']=array($item);$html=MTS_Design::specimen($sample,$assets);
            if('form'===$name){$html=preg_replace('/<div class="mts-form-field"><label for="[^"]+-subject">.*?<\/div>/s','',$html);$html=preg_replace('/<label><input type="radio"[^>]*>[^<]*<\/label>/','',$html);}
            $blocks=parse_blocks($html);if('navigation'===$item['type']&&isset($blocks[0]['innerBlocks'][0]))$blocks[0]['innerBlocks'][0]['attrs']['className']=trim(($blocks[0]['innerBlocks'][0]['attrs']['className']??'').' mts-sample-'.$item['id']);$inner=serialize_blocks($blocks[0]['innerBlocks']??array());
            if($inner){$tags=new WP_HTML_Tag_Processor($inner);if($tags->next_tag())$tags->add_class('mts-sample-'.$item['id']);$html=$tags->get_updated_html();}
            return $html;
        }return '';
    }
    private static function column($html){return '<!-- wp:column --><div class="wp-block-column">'.$html.'</div><!-- /wp:column -->';}
    private static function columns($html,$count,$p){
        $gap='var:preset|spacing|'.MTS_Layout::spacing_slug(MTS_Layout::value($p)['gutter']);$attrs=array('className'=>'mts-demo-columns','style'=>array('spacing'=>array('blockGap'=>$gap)));
        return '<!-- wp:columns '.wp_json_encode($attrs).' --><div class="wp-block-columns mts-demo-columns" data-mts-columns="'.$count.'">'.$html.'</div><!-- /wp:columns -->';
    }
    public static function html($p,$assets){
        $html=file_get_contents(__DIR__.'/landing-page.html');
        $copy=MTS_Context::data($p);
        $copy['form'] = array(
            'name' => __( 'Name', 'minimal-theme-studio' ),
            'email' => __( 'Email', 'minimal-theme-studio' ),
            'chooseSubject' => __( 'Choose a topic', 'minimal-theme-studio' ),
            'consent' => __( 'I understand that this form is a demonstration.', 'minimal-theme-studio' ),
        );
        $resolve=static function($key)use($copy){$value=$copy;foreach(explode('.',$key)as $part){$value=is_array($value)&&array_key_exists($part,$value)?$value[$part]:'';}return is_string($value)?$value:'';};
        // Navigation labels live in block JSON; escape them for JSON before HTML text.
        $html=preg_replace_callback('/<!-- wp:[^>]*-->/s',static function($comment)use($resolve){return preg_replace_callback('/\{\{copy:([a-zA-Z0-9.]+)\}\}/',static function($m)use($resolve){return substr(wp_json_encode($resolve($m[1]),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT),1,-1);},$comment[0]);},$html);
        $html=preg_replace_callback('/\{\{copy:([a-zA-Z0-9.]+)\}\}/',static function($m)use($resolve){return esc_html($resolve($m[1]));},$html);
        $custom=MTS_Design::effective($p,'image');
        $src=MTS_Elements::image_data($p,$assets);
        $alt=$custom['imageAlt']??$copy['alt'];
        $html=str_replace(array('{{image:hero}}','{{alt:hero}}'),array(esc_attr($src),esc_attr($alt)),$html);
        return preg_replace_callback('/<(h[1-6]|p)\b[^>]*data-mts-text-index="(\d+)"[^>]*>/',static function($m)use($p){
            $slug=$p['design']['textSelections'][(int)$m[2]]??'';if(!$slug)return $m[0];
            $tags=new WP_HTML_Tag_Processor($m[0]);if($tags->next_tag())$tags->add_class('is-style-'.$slug);return $tags->get_updated_html();
        },$html);
    }
    private static function preview_label($label,$detail='') {
        return '<div class="mts-preview-label"><span>'.esc_html($label).'</span>'.($detail?'<span class="mts-preview-label-detail">'.esc_html($detail).'</span>':'').'</div>';
    }
    private static function text_sample($p,$item,$assets){
        $sample=$p;$sample['design']['canvas']=array($item);$blocks=parse_blocks(MTS_Design::specimen($sample,$assets));
        $inner=serialize_blocks($blocks[0]['innerBlocks']??array());
        if('caption'===$item['type'])$inner=preg_replace('~<div\b[^>]*aria-hidden="true"[^>]*>.*?</div>~s','',$inner);
        $tags=new WP_HTML_Tag_Processor($inner);if($tags->next_tag()){$tags->add_class('mts-sample-'.$item['id']);if('caption'===$item['type'])$tags->add_class('wp-block-image');}return $tags->get_updated_html();
    }
    /** Natural reading flow uses the theme's own text/component rhythm, without specimen furniture between blocks. */
    private static function article($p,$assets,$headings){
        $d=MTS_Context::data($p);$items=array_column(self::text_items(),null,'type');
        $text=static function($tag,$copy,$index)use($p){return self::text($tag,esc_html($copy),$p,$index);};
        $component=static function($type)use($p,$assets,$items){return self::text_sample($p,$items[$type],$assets);};
        $blocks=array(
            'text-0'=>$text('h1',$headings[0],0),'text-1'=>$text('p',$d['lead'],1),'text-2'=>$text('p',$d['intro'][0],2),
            'text-3'=>$text('h2',$headings[1],3),'text-4'=>$text('p',$d['intro'][1],4),'component-list'=>$component('list'),
            'text-9'=>$text('p',$d['tableText'],9),'text-5'=>$text('h3',$headings[2],5),'text-10'=>$text('p',$d['imageText'][0],10),
            'component-ordered-list'=>$component('ordered-list'),'text-11'=>$text('p',$d['imageText'][1],11),
            'component-quote'=>$component('quote'),'component-preformatted'=>$component('preformatted'),'component-caption'=>$component('caption')
        );
        $order=$p['design']['articleOrder']??array();if(!$order)$order=MTS_Styles::article_keys();$html='';
        foreach($order as $key){if(!isset($blocks[$key]))continue;$tags=new WP_HTML_Tag_Processor($blocks[$key]);if($tags->next_tag())$tags->set_attribute('data-mts-article-block',$key);$html.=$tags->get_updated_html();}
        return '<section class="mts-preview-section mts-preview-article" aria-label="' . esc_attr__( 'Typography article', 'minimal-theme-studio' ) . '">'.self::preview_label('Article',__( 'Reading and rhythm', 'minimal-theme-studio' )).'<article class="is-layout-flow mts-preview-rhythm mts-typography-article">'.$html.'</article></section>';
    }
    public static function comparison($p,$assets=null){
        $sample=$p;$sample['design']['canvas']=array();$blocks=parse_blocks(MTS_Project::specimen($sample));$headings=array();$paragraph='';
        foreach($blocks as $block){
            if('core/heading'===$block['blockName'])$headings[]=wp_strip_all_tags($block['innerHTML']);
            if('core/paragraph'===$block['blockName']&&!$paragraph)$paragraph=wp_strip_all_tags($block['innerHTML']);
        }
        $reference='';foreach($headings as $index=>$text){$tag='h'.($index+1);$reference.='<div class="mts-preview-isolated" data-mts-isolated>'.self::preview_label(strtoupper($tag)).'<div class="mts-preview-isolated-body">'.self::text($tag,esc_html($text),$p,27+$index).'</div></div>';}
        $reference='<section class="mts-preview-section mts-preview-headings" aria-label="' . esc_attr__( 'Heading hierarchy', 'minimal-theme-studio' ) . '">'.self::preview_label(__( 'Heading hierarchy', 'minimal-theme-studio' ),__( 'Size reference', 'minimal-theme-studio' )).$reference.'</section>';
        $ordered=array();foreach($p['design']['textExamples']??array()as $item){$tag=$item['type'];$slug=$p['design']['textSelections'][$item['index']]??'';$family='body'===$tag?'body':'heading';$name=__( 'Default', 'minimal-theme-studio' );foreach($p['design']['extraStyles'][$family]as $style)if($style['slug']===$slug)$name=$style['name'];$text='body'===$tag?$paragraph:($headings[(int)substr($tag,1)-1]??__( 'A heading for comparison', 'minimal-theme-studio' ));
            $one='<div class="mts-preview-isolated mts-extra-text-example" data-mts-isolated><div class="mts-preview-label"><span>'.esc_html(('body'===$tag?__( 'Paragraph', 'minimal-theme-studio' ):strtoupper($tag)).' · '.$name).'</span><button type="button" class="mts-remove-text-example" data-mts-remove-text="'.(int)$item['index'].'" aria-label="' . esc_attr__( 'Remove this example from the grid', 'minimal-theme-studio' ) . '">' . esc_html__( '× Remove example', 'minimal-theme-studio' ) . '</button></div><div class="mts-preview-isolated-body">'.self::text('body'===$tag?'p':$tag,esc_html($text),$p,$item['index']).'</div></div>';
            $ordered[]=array('order'=>$item['order']??count($ordered),'html'=>$one);
        }
        foreach($p['design']['canvas']as $item)if(in_array($item['type'],self::text_types(),true))$ordered[]=array('order'=>$item['order']??count($ordered),'html'=>self::text_sample($p,$item,$assets));
        usort($ordered,static function($a,$b){return $a['order']<=>$b['order'];});
        $extra=implode('',array_column($ordered,'html'));$extras='<section class="mts-preview-section mts-extra-text-examples is-layout-flow" aria-label="' . esc_attr__( 'Additional examples', 'minimal-theme-studio' ) . '">'.($extra?self::preview_label(__( 'Additional examples', 'minimal-theme-studio' )).$extra:'').'</section>';
        return '<div class="mts-hierarchy-comparison">'.self::article($p,$assets,$headings).$reference.$extras.'</div>';
    }
}
