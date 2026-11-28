<?php
/** Shared, single-owner spacing between native flow blocks. */
if(!defined('ABSPATH')){exit;}
class MTS_Component_Rhythm {
    public static function defaults($key){
        $key=explode('--',$key)[0];
        if('quote'===$key)return array('before'=>4,'after'=>4);
        if(in_array($key,array('list','ordered-list'),true))return array('before'=>1,'after'=>2);
        if(in_array($key,array('image-figure','table-container','preformatted','separator','tabs-container','accordion-container'),true))return array('before'=>2,'after'=>2);
        return array();
    }
    public static function normalize($key,$props){
        $d=self::defaults($key);foreach($d as $side=>$value){if(!isset($props[$side]))$props[$side]=$value;elseif('quote'===$key&&in_array((float)$props[$side],array(2.0,3.0),true))$props[$side]=$value;}return $props;
    }
    public static function space($p,$units,$role='space'){
        if(0.0===(float)$units)return '0px';
        if('space'===$role&&in_array((float)$units,array(1.0,2.0,3.0,4.0,8.0),true))return 'var(--wp--preset--spacing--'.MTS_Layout::spacing_slug((int)$units).')';
        return MTS_Adaptation::length($units*$p['grid']['base']/16,$p,$role);
    }
    private static function side($p,$key,$side,$fallback){
        $props=MTS_Design::effective($p,$key);$raw=$p['design']['styles'][$key]['normal']??array();$basekey=explode('--',$key)[0];
        if(strpos($key,'--')!==false){
            $own=$raw;$base=MTS_Design::effective($p,$basekey);$raw=array_replace($p['design']['styles'][$basekey]['normal']??array(),array_filter($own,static function($v){return null!==$v;}));
            foreach(array('before','after','marginUnit')as $prop)$props[$prop]=$own[$prop]??$base[$prop]??$props[$prop]??null;
            $props['marginSides']=array_replace($base['marginSides']??array(),array_filter($own['marginSides']??array(),static function($v){return null!==$v;}));
        }
        $physical='before'===$side?'top':'bottom';
        if(!empty($raw['customCss'])){$custom=preg_replace('~/\*.*?\*/~s','',$raw['customCss']);$custom=preg_replace(array('/(^|;)\s*margin-block-start\s*:/i','/(^|;)\s*margin-block-end\s*:/i'),array('$1margin-top:','$1margin-bottom:'),$custom);$native=MTS_CSS::native(array(),$custom);$v=$native['spacing']['margin'][$physical]??null;if(null!==$v){$v=preg_replace('/\s*!important\s*$/i','',$v);return array(MTS_Adaptation::dimension($v,$p,'space'),true);}}
        if(isset($props['marginSides'][$physical]))return array(MTS_Adaptation::dimension(MTS_Effects::dimension($props['marginSides'][$physical],$props['marginUnit']??'grid',$p['grid']['base']),$p,'space'),true);
        $value=$props[$side]??$fallback;$explicit=array_key_exists($side,$raw)&&null!==$raw[$side];
        static $charts=array();$chartId=$p['chart']['id']??'';if(!array_key_exists($chartId,$charts))$charts[$chartId]=MTS_Charts::definition($chartId);$chart=$charts[$chartId];$chartvalue=$chart['styles'][$key]['normal'][$side]??$chart['styles'][$basekey]['normal'][$side]??null;
        if(isset($raw[$side])&&null!==$chartvalue&&(float)$raw[$side]===(float)$chartvalue)$explicit=false;
        if('quote'===$basekey&&in_array((float)($raw[$side]??$value),array(2.0,3.0,4.0),true))$explicit=false;
        return array(self::space($p,$value),$explicit);
    }
    private static function entries($p){
        $g=MTS_Layout::value($p)['gutter'];if(($p['chart']['id']??'')==='atelier'&&($p['hierarchy']??'regular')==='airy')$g=max($g,$p['headingGaps']['h2']['before']??$p['relations']['body_heading']);$out=array(
            array('ul.wp-block-list','list',1,2),array('ol.wp-block-list','ordered-list',1,2),array('blockquote.wp-block-quote','quote',4,4),array('pre.wp-block-code,pre.wp-block-preformatted','preformatted',2,2),
            array('figure.wp-block-image','image-figure',2,2),array('figure.wp-block-table','table-container',2,2),array('hr.wp-block-separator','separator',2,2),
            array('.wp-block-tabs','tabs-container',2,2),array('.wp-block-accordion','accordion-container',2,2),array('.wp-block-buttons','',2,2),array(':is(form,.wp-block-form)','',$g,$g),array('.wp-block-columns','',$g,$g),array('.wp-block-group','',$g,$g));
        foreach(array('list','ordered-list','separator','tabs','accordion')as $family){$variants=in_array($family,array('list','ordered-list'),true)?array_filter($p['design']['listStyles'],static function($s)use($family){return !empty($s['ordered'])===('ordered-list'===$family);}):('separator'===$family?$p['design']['separatorStyles']:($p['design']['extraStyles'][$family]??array()));foreach($variants as $variant){$root=array('list'=>'ul.wp-block-list','ordered-list'=>'ol.wp-block-list','separator'=>'hr.wp-block-separator','tabs'=>'.wp-block-tabs','accordion'=>'.wp-block-accordion')[$family];$key=$family.(in_array($family,array('tabs','accordion'),true)?'-container':'').'--'.$variant['slug'];$out[]=array($root.'.is-style-'.$variant['slug'],$key,in_array($family,array('list','ordered-list'),true)?1:2,2);}}
        return $out;
    }
    /** Only explicit native-text edges enter the contextual cascade; blanks keep the base rhythm. */
    private static function text_side($p,$key,$side,$role){
        $raw=$p['design']['styles'][$key]['normal']??array();$physical='before'===$side?'top':'bottom';
        if(!empty($raw['customCss'])){
            $custom=preg_replace('~/\*.*?\*/~s','',$raw['customCss']);$custom=preg_replace(array('/(^|;)\s*margin-block-start\s*:/i','/(^|;)\s*margin-block-end\s*:/i'),array('$1margin-top:','$1margin-bottom:'),$custom);
            $native=MTS_CSS::native(array(),$custom);$value=$native['spacing']['margin'][$physical]??null;
            if(null!==$value)return MTS_Adaptation::dimension(preg_replace('/\s*!important\s*$/i','',$value),$p,$role);
        }
        if(isset($raw['marginSides'][$physical]))return MTS_Adaptation::dimension(MTS_Effects::dimension($raw['marginSides'][$physical],$raw['marginUnit']??'grid',$p['grid']['base']),$p,$role);
        return isset($raw[$side])?self::space($p,$raw[$side],$role):null;
    }
    private static function text_overrides($p,$scope,$all,$components){
        $entries=array();foreach(array('body','h1','h2','h3','h4','h5','h6')as $key)$entries[]=array($key,'body'===$key?'p':$key,'body'===$key?'space':'heading-space');
        foreach(array('body','heading')as $family)foreach($p['design']['extraStyles'][$family]??array()as $variant)$entries[]=array($family.'--'.$variant['slug'],MTS_Styles::selector($family,$family,$variant['slug'],$variant['level']??''),'body'===$family?'space':'heading-space');
        $css='';$has=false;
        foreach($entries as $entry){list($key,$selector,$role)=$entry;$a=self::text_side($p,$key,'before',$role);$b=self::text_side($p,$key,'after',$role);if(null===$a&&null===$b)continue;$has=true;
            if(null!==$a){$css.=$scope.'>'.$selector.'{--mts-flow-before:'.$a.';}';$css.='body .wp-site-blocks :where(.is-layout-flow,.is-layout-constrained,.wp-block-group,.wp-block-column,.wp-block-post-content)>'.$selector.','.$scope.'>'.$selector.':first-child{margin-block-start:var(--mts-flow-before);}';}
            if(null!==$b){$css.=$scope.'>'.$selector.'+'.$all.'{--mts-prev-after:'.$b.';--mts-prev-explicit:'.$b.';}';$css.=$scope.'>'.$selector.':not(:last-child){margin-block-end:0px;}';$css.='body .wp-site-blocks :where(.is-layout-flow,.is-layout-constrained,.wp-block-group,.wp-block-column,.wp-block-post-content)>'.$selector.':last-child,'.$scope.'>'.$selector.':last-child{margin-block-end:'.$b.';}';}
        }
        if($has){$text=':is(h1,h2,h3,h4,h5,h6,p)';$start='var(--mts-flow-before,var(--mts-prev-explicit,var(--mts-text-space,0px)))';
            $css.='body .wp-site-blocks '.$text.'+'.$text.',body '.$text.'+'.$text.'{margin-block-start:'.$start.';}';
            $css.=$scope.'>'.$components.'+'.$text.'{margin-block-start:'.$start.';}';
        }
        return $css;
    }
    public static function css($p){
        $scope='body :where(.wp-site-blocks,.wp-block-group,.wp-block-column,.wp-block-post-content,.is-layout-flow,.is-layout-constrained)';$entries=self::entries($p);
        $components=':is(ul.wp-block-list,ol.wp-block-list,.wp-block-quote,.wp-block-code,.wp-block-preformatted,.wp-block-image,.wp-block-table,.wp-block-separator,.wp-block-tabs,.wp-block-accordion,.wp-block-buttons,form,.wp-block-columns,.wp-block-group)';
        $texts=':is(h1,h2,h3,h4,h5,h6,p)';$all=':is(h1,h2,h3,h4,h5,h6,p,'.$components.')';$css="/* Native component rhythm: the next block owns the interval. */\n";
        $css.=$scope.'>'.$all.'{--mts-prev-after:0px;--mts-prev-explicit:initial;--mts-context-before:initial;--mts-context-gap:0px;}';
        $css.=$scope.'>:where(h1,h2,h3,h4,h5,h6,p){--mts-flow-before:initial;}';
        foreach($entries as $entry){list($selectors,$key,$before,$after)=$entry;list($a,$explicitA)=$key?self::side($p,$key,'before',$before):array(self::space($p,$before),false);list($b,$explicitB)=$key?self::side($p,$key,'after',$after):array(self::space($p,$after),false);
            foreach(MTS_CSS::selectors($selectors)as $selector){
                $start=$explicitA?$a:'var(--mts-prev-explicit,max(var(--mts-context-before,'.$a.'),var(--mts-prev-after),var(--mts-context-gap)))';
                if('quote'===$key&&!$explicitA)$start='var(--mts-prev-explicit,max('.$a.',var(--mts-context-before,0px),var(--mts-prev-after),var(--mts-context-gap)))';
                $css.=$scope.'>'.$selector.'{--mts-component-space:'.$start.';--mts-component-end:0px;margin-block-start:var(--mts-component-space);margin-block-end:0px;}';
                if(!$explicitA)$css.=$scope.'>'.$selector.':first-child{--mts-component-space:0px;margin-block-start:0px;}';
                if($explicitB)$css.=$scope.'>'.$selector.':last-child{--mts-component-end:'.$b.';margin-block-end:var(--mts-component-end);}';
                $css.=$scope.'>'.$selector.'+'.$all.'{--mts-prev-after:'.$b.';--mts-prev-explicit:'.($explicitB?$b:'initial').';}';
            }
        }
        $css.=$scope.'>'.$components.'+'.$components.'{--mts-context-gap:'.self::space($p,MTS_Layout::value($p)['gutter']).';}';
        $css.=$scope.'>'.$components.'+p{--mts-text-space:var(--mts-prev-after);margin-block-start:var(--mts-text-space);margin-block-end:0px;}';
        // The same per-heading rhythm used by text/text relationships extends to components.
        foreach(range(1,6)as $i){$tag='h'.$i;$after=$p['spacing'][$tag]['override']?$p['spacing'][$tag]['after']:($p['headingGaps'][$tag]['after']??$p['relations']['heading_body']);$before=$p['headingGaps'][$tag]['before']??$p['relations']['body_heading'];
            $css.=$scope.'>'.$tag.'+'.$components.'{--mts-context-before:'.self::space($p,$after,'heading-space').';}';
            $css.=$scope.'>'.$components.'+'.$tag.'{--mts-text-space:var(--mts-prev-explicit,max('.self::space($p,$before,'heading-space').',var(--mts-prev-after)));margin-block-start:var(--mts-text-space);}';
        }
        if($p['spacing']['body']['override'])$css.=$scope.'>p+'.$components.'{--mts-prev-explicit:'.self::space($p,$p['spacing']['body']['after']).';}';
        $css.=self::text_overrides($p,$scope,$all,$components);
        return $css."\n";
    }
    public static function theme_json($j,$p){
        $j['styles']['blocks']['core/columns']['spacing']['blockGap']='var:preset|spacing|'.MTS_Layout::spacing_slug(MTS_Layout::value($p)['gutter']);
        foreach(array('quote'=>'core/quote','preformatted'=>'core/code','image-figure'=>'core/image','table-container'=>'core/table','separator'=>'core/separator')as $key=>$block){$d=self::defaults($key);list($a,$explicit)=self::side($p,$key,'before',$d['before']);if(!$explicit)$j['styles']['blocks'][$block]['spacing']['margin']['top']='var(--mts-component-space,'.$a.')';list($end,$explicitEnd)=self::side($p,$key,'after',$d['after']);$j['styles']['blocks'][$block]['spacing']['margin']['bottom']='var(--mts-component-end,'.($explicitEnd?$end:'0px').')';}
        foreach(array('core/group','core/columns')as $block)$j['styles']['blocks'][$block]['spacing']['margin']['top']='var(--mts-component-space,0px)';
        if(!self::side($p,'body','before',0)[1])$j['styles']['blocks']['core/paragraph']['spacing']['margin']['top']='var(--mts-text-space,0px)';
        foreach(range(1,6)as $i)if(!self::side($p,'h'.$i,'before',0)[1])$j['styles']['elements']['h'.$i]['spacing']['margin']['top']='var(--mts-text-space,0px)';
        $j['styles']['css']=($j['styles']['css']??'').self::css($p);return $j;
    }
}
