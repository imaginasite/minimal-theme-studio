<?php
/** Shared text specimens and global form-field styles. */
if(!defined('ABSPATH')){exit;}
class MTS_Content {
    public static function types(){return array('quote','preformatted','caption','form');}
    public static function keys(){return array('quote-cite');}
    public static function defaults($key){
        if('quote-cite'===$key){return array('size'=>.875,'line'=>1.5,'weight'=>'400','before'=>1,'after'=>0);}
        if('quote'===$key){return array('paddingH'=>2,'before'=>4,'after'=>4,'borderColor'=>'palette:accent','borderSides'=>array('top'=>0,'right'=>0,'bottom'=>0,'left'=>3),'borderUnit'=>'px','borderStyle'=>'solid');}
        if('preformatted'===$key){return array('font'=>'mono','background'=>'palette:accent-2','padding'=>2,'before'=>2,'after'=>2,'line'=>1.5);}
        if('caption'===$key){return array('line'=>1.5);}
        if('form'===$key){return array('background'=>'palette:base','text'=>'palette:contrast','borderColor'=>'palette:accent-3','borderWidth'=>1,'radius'=>4,'paddingH'=>1.5,'paddingV'=>1,'line'=>1.5);}
        return array();
    }
    public static function selectors(){return array(
        'quote'=>'blockquote.wp-block-quote',
        'quote-cite'=>'blockquote.wp-block-quote > cite',
        'preformatted'=>'pre.wp-block-code, pre.wp-block-preformatted',
        'caption'=>'.wp-element-caption, figcaption',
        'form'=>'textarea, select, input:where(:not([type]),[type=text],[type=email],[type=number],[type=password],[type=search],[type=tel],[type=url],[type=date],[type=datetime-local],[type=month],[type=week],[type=time])'
    );}
    public static function submit_selector(){return 'input[type="submit"], input[type="button"], input[type="reset"], button[type="submit"], form button:not([type])';}
    public static function has_form($p){foreach(array_merge(array('form'),MTS_Forms::keys()) as $key){if(isset($p['design']['styles'][$key])){return true;}}foreach($p['design']['canvas']as $c){if('form'===$c['type']){return true;}}return false;}
    public static function theme_json($json,$p){
        foreach(array('quote'=>'core/quote','preformatted'=>'core/code')as $key=>$block){$style=MTS_Design::native_style(MTS_Design::effective($p,$key),$p['grid']['base']);$json['styles']['blocks'][$block]=$style;if('preformatted'===$key){$json['styles']['blocks']['core/preformatted']=$style;}}
        $caption=MTS_Design::native_style(MTS_Design::effective($p,'caption'),$p['grid']['base']);
        $json['styles']['elements']['caption']=array_replace_recursive($json['styles']['elements']['caption']??array(),$caption);
        if(self::has_form($p)){
            $json['$schema']='https://schemas.wp.org/wp/6.9/theme.json';
            $style=MTS_Design::native_style(MTS_Design::effective($p,'form'),$p['grid']['base']);
            $style['typography']['fontFamily']=$style['typography']['fontFamily']??'var:preset|font-family|'.MTS_Project::default_font($p);
            $style['typography']['fontSize']=$style['typography']['fontSize']??$p['typography']['body']['size'].'rem';
            $json['styles']['elements']['textInput']=$style;$json['styles']['elements']['select']=$style;
        }
        // Native properties above remain editable in WordPress. Only the missing
        // selectors (extra input types and submit controls) supplement them here.
        $json['styles']['css']=self::css($p,false,true).MTS_Forms::css($p).($json['styles']['css']??'');
        return $json;
    }
    public static function css($p,$preview=false,$form_only=false){
        $css='';$b=$p['grid']['base'];
        foreach(self::selectors()as $key=>$selector){
            if($form_only&&'form'!==$key){continue;}
            if('form'===$key&&!self::has_form($p)){continue;}
            $props=MTS_Design::effective($p,$key);
            if('quote-cite'===$key){$props['font']=$props['font']??MTS_Project::default_font($p);$css.=$selector.'{display:block;}';}
            $css.=$selector.'{'.('form'===$key?'box-sizing:border-box;max-width:100%;font-family:inherit;font-size:inherit;':'').MTS_Design::css_props($props,$b)."}\n";
            if('quote'===$key){$text=array_intersect_key($props,array_flip(array('font','text','size','line','weight','fontStyle','textTransform','decoration','letterSpacing')));$css.='blockquote.wp-block-quote > p{'.MTS_Design::css_props($text,$b)."}\n";}
            if('preformatted'===$key){$css.='pre.wp-block-code code{font:inherit;color:inherit;background:transparent;white-space:pre-wrap;}pre.wp-block-code,pre.wp-block-preformatted{overflow-wrap:anywhere;white-space:pre-wrap;}'."\n";}
        }
        if(self::has_form($p)){$css.='.mts-form-example :is(input:not([type=submit]):not([type=checkbox]):not([type=radio]),select,textarea){width:100%;}.mts-form-actions{display:flex;gap:'.(2*$b/16).'rem;flex-wrap:wrap;}'."\n";}
        // All native submit controls use the same button definition, everywhere.
        $selectors=explode(', ',self::submit_selector());
        foreach(array('normal','hover')as $state){$sels=$selectors;if('hover'===$state){$sels=array_map(static function($s){return $s.':hover';},$selectors);if($preview){foreach($selectors as $s){$sels[]=$s.'.mts-state-hover';}}}
            $css.=implode(', ',$sels).'{'.('normal'===$state?'font-family:inherit;font-size:inherit;line-height:inherit;box-sizing:border-box;cursor:pointer;border:0;':'').MTS_Design::css_props(MTS_Design::effective($p,'button',$state),$b).(MTS_Design::effective($p,'button',$state)['customCss']??'')."}\n";
        }
        return $css;
    }
    public static function specimen($type,$id='example'){
        if('quote'===$type){return '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>' . esc_html__( 'Design gives form to ideas and meaning to details.', 'minimal-theme-studio' ) . '</p><!-- /wp:paragraph --><cite>' . esc_html__( 'A quote for inspiration', 'minimal-theme-studio' ) . '</cite></blockquote><!-- /wp:quote -->';}
        if('preformatted'===$type){return '<!-- wp:code --><pre class="wp-block-code"><code>const theme = {
  name: "' . esc_html__( 'My theme', 'minimal-theme-studio' ) . '",
  rhythm: 8
};</code></pre><!-- /wp:code -->';}
        if('caption'===$type){return '<!-- wp:html --><figure class="mts-caption-example"><div style="background:#f0f0f1;min-height:6rem;display:grid;place-items:center" aria-hidden="true">' . esc_html__( 'Media preview', 'minimal-theme-studio' ) . '</div><figcaption class="wp-element-caption">' . esc_html__( 'A caption describes and adds context to the media.', 'minimal-theme-studio' ) . '</figcaption></figure><!-- /wp:html -->';}
        if('form'===$type){return MTS_Forms::specimen($id);}
        return '';
    }
}
