<?php
/** Images, tables and keyboard-focus styles, independent of the editor UI. */
if(!defined('ABSPATH')){exit;}
class MTS_Elements {
    public static function keys(){return array('image','image-figure','table','table-header','table-stripe','table-container');}
    public static function properties(){return array('imageAlt','aspectRatio','objectFit','tableLayout','outlineWidth','outlineOffset','outlineStyle','outlineColor');}
    public static function focus_key($key){return in_array($key,array('link','button','form','form-choice','tabs','accordion','navigation','pagination'),true)||preg_match('/^(button|tabs|accordion)--/',$key);}
    public static function focus_defaults(){return array('outlineWidth'=>2,'outlineOffset'=>3,'outlineStyle'=>'solid','outlineColor'=>'palette:accent');}
    public static function defaults($key){
        if('image'===$key){return array('radius'=>0,'aspectRatio'=>'auto','objectFit'=>'cover');}
        if('table'===$key){return array('borderWidth'=>1,'borderColor'=>'palette:accent-3','paddingH'=>1.5,'paddingV'=>1);}
        if('table-header'===$key){return array('weight'=>'600','background'=>'palette:accent-2');}
        if('table-stripe'===$key){return array('background'=>'palette:accent-2');}
        return array();
    }
    public static function validate_property($prop,$v,$palette){
        if(null===$v)return null;
        if('imageAlt'===$prop&&is_string($v)&&strlen($v)<=800)return sanitize_text_field($v);
        $enums=array('aspectRatio'=>array('auto','1/1','4/3','3/2','16/9','9/16'),'objectFit'=>array('cover','contain','fill'),'tableLayout'=>array('auto','fixed'),'outlineStyle'=>array('solid','dashed','dotted','double'));
        if(isset($enums[$prop])&&in_array($v,$enums[$prop],true))return $v;
        if(in_array($prop,array('outlineWidth','outlineOffset'),true)&&is_numeric($v)&&is_finite((float)$v)&&$v>=('outlineWidth'===$prop?1:0)&&$v<=16)return round((float)$v,3);
        if('outlineColor'===$prop&&is_string($v)&&(preg_match('/^#[a-f0-9]{6}(?:[0-9a-fA-F]{2})?$/iD',$v)||(0===strpos($v,'palette:')&&in_array(substr($v,8),array_column($palette,'slug'),true))))return $v;
        return new WP_Error('mts_invalid_element',__( 'Invalid image, table, or focus property.', 'minimal-theme-studio' ),array('status'=>400));
    }
    public static function extra_props($p){
        $ratio = $p['aspectRatio'] ?? 'auto';
        // Keep the browser's native image ratio fallback when WordPress adds sizes="auto".
        $out = 'auto' === $ratio ? '' : 'width:100%;aspect-ratio:' . $ratio . ';';
        foreach(array('objectFit'=>'object-fit','tableLayout'=>'table-layout','outlineWidth'=>'outline-width','outlineOffset'=>'outline-offset','outlineStyle'=>'outline-style','outlineColor'=>'outline-color')as $k=>$css){if(isset($p[$k]))$out.=$css.':'.('outlineColor'===$k?MTS_Design::reference($p[$k],true):$p[$k]).(in_array($k,array('outlineWidth','outlineOffset'),true)?'px':'').';';}return $out;
    }
    public static function selectors(){return array('image'=>'.wp-block-image img','image-figure'=>'.wp-block-image','table'=>'.wp-block-table :is(td,th)','table-header'=>'.wp-block-table thead th','table-stripe'=>'.wp-block-table tbody tr:nth-child(even)>td','table-container'=>'.wp-block-table');}
    public static function focus_selectors($p){$out=array('tabs'=>'.wp-block-tab-list button','accordion'=>'.wp-block-accordion-heading__toggle','form-choice'=>MTS_Forms::selectors()['form-choice'],'link'=>'a:where(:not(.wp-element-button))','button'=>'.wp-element-button, .wp-block-button__link','form'=>MTS_Content::selectors()['form']);foreach($p['design']['buttonStyles']as $s)$out['button--'.$s['slug']]=MTS_Design::button_selector($s['slug']);foreach(array('tabs','accordion')as $family){foreach($p['design']['extraStyles'][$family]??array()as $s){$out[$family.'--'.$s['slug']]=MTS_Styles::selector($family,$family,$s['slug']);}}return $out;}
    public static function has_focus($p){foreach($p['design']['styles']as $key=>$states){if(self::focus_key($key)&&isset($states['focus']))return true;}return false;}
    public static function focus_css($p,$preview=false){
        $css='';$b=$p['grid']['base'];$selectors=self::focus_selectors($p);$selectors['button'].=', '.MTS_Content::submit_selector();
        foreach($selectors as $key=>$selector){$sels=array();foreach(explode(', ',$selector)as $sel){$sels[]=$sel.':focus-visible';if($preview)$sels[]=$sel.'.mts-state-focus';}
            $props=MTS_Design::effective($p,$key,'focus');$css.=implode(', ',$sels).'{'.MTS_Design::css_props($props,$b).($props['customCss']??'')."}\n";
        }return $css;
    }
    public static function css($p,$preview=false){
        $css='';$b=$p['grid']['base'];
        foreach(self::selectors()as $key=>$selector){$css.=$selector.'{'.MTS_Design::css_props(MTS_Design::effective($p,$key),$b)."}\n";}
        $css.='.wp-block-image img{display:block;max-width:100%;height:auto;}.wp-block-table{max-width:100%;overflow-x:auto;}.wp-block-table table{width:100%;min-width:24rem;border-collapse:collapse;}.wp-block-table :is(th,td){text-align:inherit;overflow-wrap:anywhere;}';
        return $css.' .wp-block-table table{table-layout:'.(MTS_Design::effective($p,'table-container')['tableLayout']??'auto').';}'."\n";
    }
    public static function theme_json($j,$p){
        $b=$p['grid']['base'];$j['styles']['blocks']['core/image']=array_intersect_key(MTS_Design::native_style(MTS_Design::effective($p,'image'),$b),array('border'=>true));
        $j['styles']['blocks']['core/image']['css']='&{'.MTS_Design::css_props(MTS_Design::effective($p,'image-figure'),$b).'}& img{'.MTS_Design::css_props(MTS_Design::effective($p,'image'),$b).'}';
        $j['styles']['blocks']['core/table']=array();
        $rules='&{'.MTS_Design::css_props(MTS_Design::effective($p,'table-container'),$b).'}';foreach(array('table'=>'& :is(td,th)','table-header'=>'& thead th','table-stripe'=>'& tbody tr:nth-child(even)>td')as $key=>$sel)$rules.=$sel.'{'.MTS_Design::css_props(MTS_Design::effective($p,$key),$b).'}';
        $j['styles']['blocks']['core/table']['css']=$rules.'& table{table-layout:'.(MTS_Design::effective($p,'table-container')['tableLayout']??'auto').';}';
        $j['styles']['css']=($j['styles']['css']??'').self::css($p,false).self::focus_css($p,false);
        if(self::has_focus($p)){
            $j['$schema']='https://schemas.wp.org/wp/6.9/theme.json';
            foreach(array('link','button')as $key){$props=MTS_Design::effective($p,$key,'focus');$style=MTS_Design::native_style($props,$b);$style['outline']=array();foreach(array('outlineWidth'=>'width','outlineOffset'=>'offset','outlineStyle'=>'style','outlineColor'=>'color')as $prop=>$field)if(isset($props[$prop]))$style['outline'][$field]=$field==='color'?MTS_Design::reference($props[$prop]):(in_array($field,array('width','offset'),true)?$props[$prop].'px':$props[$prop]);$j['styles']['elements'][$key][':focus-visible']=$style;}
        }return $j;
    }
    public static function image_data($p,$assets=null){
        if('export'===($assets['mode']??''))return '';
        $id=MTS_Design::effective($p,'image')['imageId']??0;
        if($id){if(null===$assets)$assets=MTS_Images::prepare($p);if(!is_wp_error($assets)&&isset($assets['htmlUrls'][$id]))return $assets['htmlUrls'][$id];}
        if(null===$assets)$assets=MTS_Images::prepare($p);if(!is_wp_error($assets)&&isset($assets['chartImage']))return $assets['chartImage'];
        $svg='<svg xmlns="http://www.w3.org/2000/svg" width="960" height="600" viewBox="0 0 960 600"><rect width="960" height="600" fill="#e8edf0"/><circle cx="710" cy="160" r="64" fill="#b9ced4"/><path d="M0 490 280 190 610 600H0Z" fill="#8aabb4"/><path d="M340 600 700 280 960 520V600Z" fill="#b2c7cd"/></svg>';
        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
    /** Canonical empty core/image markup: Gutenberg still saves a figure without a source URL. */
    public static function image_placeholder(){return '<!-- wp:image -->'."\n".'<figure class="wp-block-image"><img alt=""/></figure>'."\n".'<!-- /wp:image -->';}
    public static function specimen($type,$p,$assets=null){
        if('image'===$type&&'export'===($assets['mode']??''))return self::image_placeholder();
        if('image'===$type){$src=esc_attr(self::image_data($p,$assets));return '<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="'.$src.'" alt="'.esc_attr(MTS_Design::effective($p,'image')['imageAlt']??(MTS_Context::id($p)?MTS_Context::data($p)['alt']:__( 'Demo image', 'minimal-theme-studio' ))).'"/><figcaption class="wp-element-caption">' . esc_html__( 'An image and its caption.', 'minimal-theme-studio' ) . '</figcaption></figure><!-- /wp:image -->';}
        if('table'===$type){return '<!-- wp:table --><figure class="wp-block-table"><table><thead><tr><th>' . esc_html__( 'Element', 'minimal-theme-studio' ) . '</th><th>' . esc_html__( 'Use', 'minimal-theme-studio' ) . '</th><th>' . esc_html__( 'Rhythm', 'minimal-theme-studio' ) . '</th></tr></thead><tbody><tr><td>' . esc_html__( 'Heading', 'minimal-theme-studio' ) . '</td><td>Structurer la lecture</td><td>' . esc_html__( 'Scale', 'minimal-theme-studio' ) . '</td></tr><tr><td>' . esc_html__( 'Paragraph', 'minimal-theme-studio' ) . '</td><td>' . esc_html__( 'Develop an idea', 'minimal-theme-studio' ) . '</td><td>' . esc_html__( 'Grid', 'minimal-theme-studio' ) . '</td></tr><tr><td>' . esc_html__( 'Caption', 'minimal-theme-studio' ) . '</td><td>' . esc_html__( 'Describe the media', 'minimal-theme-studio' ) . '</td><td>' . esc_html__( 'Small', 'minimal-theme-studio' ) . '</td></tr></tbody></table><figcaption class="wp-element-caption">' . esc_html__( 'A table for comparing styles.', 'minimal-theme-studio' ) . '</figcaption></figure><!-- /wp:table -->';}
        return '';
    }
}
