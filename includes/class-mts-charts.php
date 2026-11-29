<?php
/** Visual starting points. They never change a project's layout, canvas or adaptation. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class MTS_Charts {
    public static function metadata( $input ) {
        if(null===$input){return array('id'=>'','signature'=>'');}
        if(!is_array($input)||array_diff(array_keys($input),array('id','signature'))||!isset($input['id'],$input['signature'])||!in_array($input['id'],array('','standard','classic-premium','atelier','editorial'),true)||!is_string($input['signature'])||(''!==$input['signature']&&!preg_match('/^[a-f0-9]{8}$/D',$input['signature']))){return new WP_Error('mts_invalid_chart',__( 'Invalid design preset.', 'minimal-theme-studio' ),array('status'=>400));}
        return $input;
    }
    /** Stable WordPress preset slugs across every chart; extra accents stay optional. */
    private static function complete_palette($s,$id) {
        $extra=array(
            'standard'=>array('#e9ecef','#084298','#146c43','#b02a37'),
            'classic-premium'=>array('#e6dccc','#4e202a','#3f654b','#a13e3a'),
            'atelier'=>array('#dde9e3','#104c46','#28724b','#b53e3e'),
            'editorial'=>array('#e1e6ee','#19358c','#26714b','#b43843'),
        );
        $old=array_column($s['palette'],'color','slug');
        $map=array('base'=>'Base','contrast'=>'Contrast','accent'=>'Accent 1','accent-2'=>'Accent 2','accent-3'=>'Accent 3','accent-7'=>'Accent 7','accent-8'=>'Accent 8','accent-9'=>'Accent 9');
        $colors=array('base'=>$old['base'],'contrast'=>$old['contrast'],'accent'=>$old['accent'],'accent-2'=>$old['accent-2'],'accent-3'=>$old['accent-4']??'#d5d9de','accent-7'=>$extra[$id][2],'accent-8'=>$extra[$id][3],'accent-9'=>'#986400');
        $s['palette']=array();foreach($map as $slug=>$name)$s['palette'][]=array('slug'=>$slug,'name'=>$name,'color'=>$colors[$slug]);
        $replace=static function($value)use(&$replace){if(is_array($value))return array_map($replace,$value);return is_string($value)?strtr($value,array('palette:accent-3'=>'palette:contrast','palette:accent-4'=>'palette:accent-3','palette:accent-5'=>'palette:accent-2','palette:accent-6'=>'palette:accent')):$value;};
        $s['styles']=$replace($s['styles']);
        foreach($s['styles']as &$states)foreach($states as &$props)if(($props['borderColor']??'')==='palette:contrast')$props['borderColor']='palette:accent-3';unset($states,$props);
        foreach(array('button','button--outline')as $key){$outline='button--outline'===$key;$s['styles'][$key]['normal']=array_replace($s['styles'][$key]['normal'],array('text'=>$outline?'palette:accent':'palette:base','background'=>$outline?'transparent':'palette:accent','borderColor'=>'palette:accent'));
            $s['styles'][$key]['hover']=array('background'=>$outline?'transparent':'palette:accent','text'=>$outline?'palette:accent':'palette:base','borderColor'=>'palette:accent');
        }
        foreach(array('tabs','accordion')as $key){$s['styles'][$key]['normal']=array_replace($s['styles'][$key]['normal'],array('text'=>'palette:contrast','background'=>'tabs'===$key?'transparent':'palette:accent-2'));$s['styles'][$key]['active']=array_replace($s['styles'][$key]['active'],array('text'=>'palette:contrast','background'=>'palette:accent-2'));}
        $s['styles']['tabs']['active']['indicatorColor']='palette:accent';
        $s['styles']['form-error']['normal']['text']='palette:accent-8';
        return $s;
    }
    public static function standard() {
        $base='palette:base';$ink='palette:contrast';$blue='palette:accent';$light='palette:accent-2';$gray='palette:accent-3';$border='palette:accent-4';
        $focus=array('outlineWidth'=>3,'outlineOffset'=>2,'outlineStyle'=>'solid','outlineColor'=>$blue);
        $plain=array('text'=>$ink,'background'=>$base,'shadow'=>'none','radius'=>0);
        $styles=array('body'=>array('normal'=>array('text'=>$ink,'weight'=>'400','letterSpacing'=>0)));
        foreach(array('h1','h2','h3','h4','h5','h6')as $tag){$styles[$tag]=array('normal'=>array('text'=>$ink,'weight'=>'700','letterSpacing'=>0,'decoration'=>'none','shadow'=>'none'));}
        $styles['link']=array('normal'=>array('text'=>$blue,'decoration'=>'underline'),'hover'=>array('text'=>$blue,'decoration'=>'underline'),'focus'=>$focus);
        $button=array('text'=>$base,'background'=>$gray,'size'=>1,'line'=>1.5,'weight'=>'400','decoration'=>'none','letterSpacing'=>0,'paddingH'=>2,'paddingV'=>1,'borderWidth'=>1,'borderColor'=>$gray,'radius'=>4,'shadow'=>'none');
        $styles['button']=array('normal'=>$button,'hover'=>array('background'=>$ink,'text'=>$base,'borderColor'=>$ink),'focus'=>$focus,'disabled'=>array('background'=>$gray,'text'=>$base));
        $styles['button--outline']=array('normal'=>array_replace($button,array('background'=>'transparent','text'=>$gray)),'hover'=>array('background'=>$gray,'text'=>$base,'borderColor'=>$gray),'focus'=>$focus);
        $styles['list']=array('normal'=>array('text'=>$ink,'size'=>1,'line'=>1.5,'indent'=>3,'gap'=>.5,'marker'=>'disc'));
        $styles['tabs']=array('normal'=>array('text'=>$blue,'background'=>$base,'size'=>1,'line'=>1.5,'weight'=>'400','decoration'=>'none','paddingH'=>2,'paddingV'=>1,'radius'=>4,'borderWidth'=>0,'shadow'=>'none'),
            'hover'=>array('text'=>$blue,'background'=>$light),'focus'=>$focus,
            'active'=>array('text'=>$ink,'background'=>$light,'borderWidth'=>0,'indicatorVisible'=>true,'indicatorHeight'=>2,'indicatorColor'=>$gray));
        $styles['tabs-container']=array('normal'=>array('gap'=>0,'shadow'=>'none'));
        $styles['tabs-list']=array('normal'=>array('gap'=>0,'justify'=>'flex-start','wrap'=>'wrap','background'=>$base,'borderSides'=>array('top'=>0,'right'=>0,'bottom'=>1,'left'=>0),'borderUnit'=>'px','borderColor'=>$border,'borderStyle'=>'solid'));
        $styles['tabs-panels']=array('normal'=>array_replace($plain,array('borderWidth'=>1,'borderColor'=>$border,'radius'=>4)));
        $styles['tabs-panel']=array('normal'=>array_replace($plain,array('padding'=>2,'size'=>1,'line'=>1.5,'borderWidth'=>0)));
        $styles['accordion-container']=array('normal'=>array('gap'=>0,'shadow'=>'none'));
        $styles['accordion-item']=array('normal'=>array_replace($plain,array('gap'=>0,'borderWidth'=>1,'borderColor'=>$border,'radius'=>4)));
        $styles['accordion']=array('normal'=>array_replace($plain,array('size'=>1,'line'=>1.5,'weight'=>'400','paddingH'=>2,'paddingV'=>1.5,'borderWidth'=>0)),'hover'=>array('background'=>$light,'text'=>$ink),'active'=>array('background'=>$light,'text'=>$ink),'focus'=>$focus);
        $styles['accordion-panel']=array('normal'=>array_replace($plain,array('padding'=>2,'size'=>1,'line'=>1.5,'borderWidth'=>0)));
        $styles['quote']=array('normal'=>array('text'=>$ink,'size'=>1.25,'line'=>1.5,'paddingH'=>2,'paddingV'=>0,'before'=>4,'after'=>4,'borderSides'=>array('top'=>0,'right'=>0,'bottom'=>0,'left'=>4),'borderUnit'=>'px','borderStyle'=>'solid','borderColor'=>$border,'shadow'=>'none'));
        $styles['preformatted']=array('normal'=>array('font'=>'mono','text'=>$ink,'background'=>$light,'size'=>.875,'line'=>1.5,'padding'=>2,'before'=>2,'after'=>2,'borderWidth'=>1,'borderColor'=>$border,'radius'=>4,'shadow'=>'none'));
        $styles['caption']=array('normal'=>array('text'=>$gray,'size'=>.875,'line'=>1.5));
        $styles['separator']=array('normal'=>array('text'=>$border,'borderWidth'=>1,'separatorMode'=>'line','separatorWidth'=>100,'before'=>2,'after'=>2));
        $styles['separator--wide']=$styles['separator'];$styles['separator--dots']=array('normal'=>array_replace($styles['separator']['normal'],array('separatorMode'=>'dots')));
        $styles['image']=array('normal'=>array('radius'=>0,'aspectRatio'=>'auto','objectFit'=>'cover','shadow'=>'none'));
        $styles['image-figure']=array('normal'=>array('padding'=>0,'shadow'=>'none'));
        $styles['table']=array('normal'=>array('text'=>$ink,'size'=>1,'line'=>1.5,'borderWidth'=>1,'borderColor'=>$border,'paddingH'=>1.5,'paddingV'=>1));
        $styles['table-header']=array('normal'=>array('background'=>$light,'text'=>$ink,'weight'=>'700'));
        $styles['table-stripe']=array('normal'=>array('background'=>$light));
        $styles['table-container']=array('normal'=>array('tableLayout'=>'auto','shadow'=>'none'));
        $styles['form']=array('normal'=>array('background'=>$base,'text'=>$ink,'size'=>1,'line'=>1.5,'weight'=>'400','borderWidth'=>1,'borderColor'=>$border,'radius'=>4,'paddingH'=>1.5,'paddingV'=>1,'shadow'=>'none'),'focus'=>$focus,'readonly'=>array('background'=>$light),'disabled'=>array('background'=>$light),'invalid'=>array());
        $styles['form-label']=array('normal'=>array('text'=>$ink,'size'=>1,'weight'=>'400','line'=>1.5,'after'=>.5));
        $styles['form-help']=array('normal'=>array('text'=>$gray,'size'=>.875,'line'=>1.5,'before'=>.5));
        $styles['form-choice']=array('normal'=>array('text'=>$blue,'size'=>1.125),'focus'=>$focus,'disabled'=>array('text'=>$gray));
        $styles['form-group']=array('normal'=>array('gap'=>2,'borderWidth'=>0,'padding'=>0,'before'=>0,'after'=>2));
        $styles['form-error']=array('normal'=>array('text'=>'#dc3545','size'=>.875,'line'=>1.5,'before'=>.5));
        return self::complete_palette(array('name'=>'Standard','description'=>__( 'Arial, white backgrounds, neutral grays, blue links, and understated components. Inspired by Bootstrap conventions without loading the framework.', 'minimal-theme-studio' ),'defaultFont'=>'arial','scale'=>array('base'=>1,'ratio'=>1.2),
            'palette'=>array(array('slug'=>'base','name'=>'Base','color'=>'#ffffff'),array('slug'=>'contrast','name'=>'Contrast','color'=>'#212529'),array('slug'=>'accent','name'=>'Accent','color'=>'#0d6efd'),array('slug'=>'accent-2','name'=>'Accent 2','color'=>'#f8f9fa'),array('slug'=>'accent-3','name'=>'Accent 3','color'=>'#6c757d'),array('slug'=>'accent-4','name'=>'Accent 4','color'=>'#dee2e6')),
            'styles'=>$styles),'standard');
    }
    public static function premium() {
        $s=self::standard();$s['name']=__( 'Classic Premium', 'minimal-theme-studio' );
        $s['description']=__( 'Libre Baskerville headings, Source Sans 3 body text, ivory paper, brown ink, and burgundy. Editorial proportions, generous spacing, and subdued bronze borders without decorative shadows.', 'minimal-theme-studio' );
        $s['scale']=array('base'=>1.0625,'ratio'=>1.25);$s['defaultFont']='source-sans-3';$s['headingFont']='libre-baskerville';$s['bodyLine']=1.6;$s['headingLine']=1.15;
        $s['palette']=array(array('slug'=>'base','name'=>'Base','color'=>'#faf7f0'),array('slug'=>'contrast','name'=>'Contrast','color'=>'#28221f'),array('slug'=>'accent','name'=>'Accent','color'=>'#702e3b'),array('slug'=>'accent-2','name'=>'Accent 2','color'=>'#f1e9dd'),array('slug'=>'accent-3','name'=>'Accent 3','color'=>'#6f6258'),array('slug'=>'accent-4','name'=>'Accent 4','color'=>'#c8b89f'));
        foreach(array('h1','h2','h3','h4','h5','h6')as $tag){$s['styles'][$tag]['normal']['weight']='400';$s['styles'][$tag]['normal']['letterSpacing']=-.3;}
        foreach(array('button','button--outline')as $key){$s['styles'][$key]['normal']=array_replace($s['styles'][$key]['normal'],array('paddingH'=>3,'paddingV'=>1.5,'radius'=>2,'weight'=>'600','letterSpacing'=>.4,'borderColor'=>'palette:accent','background'=>'button'===$key?'palette:accent':'transparent','text'=>'button'===$key?'palette:base':'palette:accent'));$s['styles'][$key]['hover']=array('background'=>'button'===$key?'palette:contrast':'palette:accent','borderColor'=>'button'===$key?'palette:contrast':'palette:accent','text'=>'palette:base');}
        $s['styles']['button']['disabled']=array('background'=>'palette:accent','text'=>'palette:base');
        $s['styles']['quote']['normal']=array_replace($s['styles']['quote']['normal'],array('font'=>'libre-baskerville','size'=>1.375,'line'=>1.5,'paddingH'=>3,'borderSides'=>array('top'=>0,'right'=>0,'bottom'=>0,'left'=>2)));
        foreach(array('caption','form-help')as $key){$s['styles'][$key]['normal']['size']=.929688;}
        $s['styles']['preformatted']['normal']['radius']=2;
        $s['styles']['tabs']['normal']=array_replace($s['styles']['tabs']['normal'],array('font'=>'libre-baskerville','size'=>1.125,'text'=>'palette:accent-3','paddingH'=>2.5,'paddingV'=>1.5,'radius'=>2));
        $s['styles']['tabs']['active']['text']='palette:accent';$s['styles']['tabs']['active']['indicatorColor']='palette:accent';
        $s['styles']['tabs-panels']['normal']['radius']=2;$s['styles']['tabs-panel']['normal']['padding']=3;
        $s['styles']['accordion']['normal']=array_replace($s['styles']['accordion']['normal'],array('font'=>'libre-baskerville','size'=>1.125,'paddingH'=>2.5,'paddingV'=>2));
        $s['styles']['accordion']['active']['text']='palette:accent';$s['styles']['accordion-item']['normal']['radius']=2;$s['styles']['accordion-panel']['normal']['padding']=3;
        $s['styles']['table']['normal']['paddingH']=2;$s['styles']['table']['normal']['paddingV']=1.5;$s['styles']['table-header']['normal']['weight']='600';
        $s['styles']['form']['normal']['radius']=2;$s['styles']['form']['normal']['paddingV']=1.5;
        $s['styles']['image']['normal']['radius']=2;
        $s['alignBodyLeading']=array('list','tabs-panel','accordion-panel','table','form','form-label');
        return self::complete_palette($s,'classic-premium');
    }
    public static function atelier() {
        $s=self::standard();$s['name']='Interface';$s['hierarchy']='airy';
        $s['description']=__( 'DM Sans, chalk white, and deep teal. Body text at 18 px, dense headings, airy paragraphs, and generous spacing between groups. Ten shared colors, rounded buttons, and soft panels. The recommended rhythm follows the grid and can be customized.', 'minimal-theme-studio' );
        $s['defaultFont']='dm-sans';$s['scale']=array('base'=>1.125,'ratio'=>1.25);$s['bodyLine']=1.6;$s['headingLine']=1.1;
        $s['palette']=array(array('slug'=>'base','name'=>'Base','color'=>'#fcfcfa'),array('slug'=>'contrast','name'=>'Contrast','color'=>'#182c30'),array('slug'=>'accent','name'=>'Accent','color'=>'#17665e'),array('slug'=>'accent-2','name'=>'Accent 2','color'=>'#edf3f0'),array('slug'=>'accent-3','name'=>'Accent 3','color'=>'#53676b'),array('slug'=>'accent-4','name'=>'Accent 4','color'=>'#cddbd6'));
        foreach(array('h1','h2','h3','h4','h5','h6')as $tag){$s['styles'][$tag]['normal']['weight']=in_array($tag,array('h1','h2'),true)?'800':'700';$s['styles'][$tag]['normal']['letterSpacing']=0;}
        foreach(array('button','button--outline')as $key){$s['styles'][$key]['normal']=array_replace($s['styles'][$key]['normal'],array('paddingH'=>2.5,'paddingV'=>1.5,'radius'=>24,'weight'=>'600','borderColor'=>'palette:accent','background'=>'button'===$key?'palette:accent':'transparent','text'=>'button'===$key?'palette:base':'palette:accent'));$s['styles'][$key]['hover']=array('background'=>'button'===$key?'palette:contrast':'palette:accent','borderColor'=>'button'===$key?'palette:contrast':'palette:accent','text'=>'palette:base');}
        $s['styles']['button']['hover']=array('background'=>'palette:accent-6','borderColor'=>'palette:accent-6','text'=>'palette:base');
        $s['styles']['button']['disabled']=array('background'=>'palette:accent-3','text'=>'palette:base');
        foreach(array('tabs-panels','accordion-item','preformatted','form','image')as $key){$s['styles'][$key]['normal']['radius']=8;}
        foreach(array('tabs','accordion')as $key){$s['styles'][$key]['normal']['weight']='600';$s['styles'][$key]['normal']['paddingV']=1.5;$s['styles'][$key]['active']['text']='palette:accent';}
        $s['styles']['tabs']['active']['indicatorColor']='palette:accent';$s['styles']['tabs']['normal']['radius']=8;
        $s['styles']['quote']['normal']['borderColor']='palette:accent';$s['styles']['quote']['normal']['weight']='500';
        $s['alignBodyLeading']=array('list','tabs-panel','accordion-panel','table','form','form-label');
        foreach(array('list','preformatted','table-container','image-figure','tabs-container','accordion-container','separator','separator--wide','separator--dots')as $key){$s['styles'][$key]['normal']['before']=4;$s['styles'][$key]['normal']['after']=4;}
        $s['styles']['list']['normal']['before']=2;$s['styles']['list']['normal']['after']=3;$s['styles']['list']['normal']['gap']=1;
        $s['styles']['quote']['normal']['before']=8;$s['styles']['quote']['normal']['after']=8;
        return self::complete_palette($s,'atelier');
    }
    public static function editorial() {
        $s=self::premium();$s['name']=__( 'Contemporary Editorial', 'minimal-theme-studio' );$s['hierarchy']='editorial';
        $s['description']=__( 'EB Garamond Regular for headings and Inter for body text (Light, Regular, Semi Bold, and Bold). Paper white, cool ink, clean blue, fine expressive headings, a 16 px base size, and crisp buttons. A contemporary editorial look with open licensed fonts.', 'minimal-theme-studio' );
        $s['defaultFont']='inter';$s['headingFont']='eb-garamond';
        $s['scale']=array('base'=>1,'ratio'=>1.25);$s['bodyLine']=1.5;$s['headingLine']=1.12;
        $s['palette']=array(array('slug'=>'base','name'=>'Base','color'=>'#fffefa'),array('slug'=>'contrast','name'=>'Contrast','color'=>'#20282f'),array('slug'=>'accent','name'=>'Accent','color'=>'#244dcc'),array('slug'=>'accent-2','name'=>'Accent 2','color'=>'#f0f2f5'),array('slug'=>'accent-3','name'=>'Accent 3','color'=>'#626c76'),array('slug'=>'accent-4','name'=>'Accent 4','color'=>'#d1d7de'));
        foreach(array('h1','h2','h3','h4','h5','h6')as $tag){$s['styles'][$tag]['normal']['letterSpacing']=-.2;$s['styles'][$tag]['normal']['weight']='400';}
        foreach(array('button','button--outline')as $key){$s['styles'][$key]['normal']['radius']=0;$s['styles'][$key]['normal']['letterSpacing']=0;$s['styles'][$key]['normal']['weight']='600';}
        $s['styles']['quote']['normal']=array_replace($s['styles']['quote']['normal'],array('font'=>'eb-garamond','size'=>1.5,'line'=>1.333333,'weight'=>'400','borderSides'=>array('top'=>0,'right'=>0,'bottom'=>0,'left'=>1),'borderColor'=>'palette:accent-4','before'=>4,'after'=>4));
        // Keep navigation labels in the reading family; only editorial headings and quotes use the serif.
        foreach(array('tabs','accordion')as $key){unset($s['styles'][$key]['normal']['font']);$s['styles'][$key]['normal']['weight']='600';$s['styles'][$key]['normal']['size']=1;$s['styles'][$key]['normal']['radius']=0;}
        foreach(array('tabs-panels','accordion-item','preformatted','form','image')as $key){$s['styles'][$key]['normal']['radius']=0;}
        foreach(array('caption','form-help')as $key){$s['styles'][$key]['normal']['size']=.875;$s['styles'][$key]['normal']['weight']='300';}
        $s['styles']['table-header']['normal']['weight']='600';
        return self::complete_palette($s,'editorial');
    }
    public static function definition($id) {
        switch($id) {
            case 'standard': return self::standard();
            case 'classic-premium': return self::premium();
            case 'atelier': return self::atelier();
            case 'editorial': return self::editorial();
            default: return null;
        }
    }
    public static function catalogue() {
        $out=array();$fonts=MTS_Project::fonts();
        foreach(array('standard','classic-premium','atelier','editorial')as $id){$s=self::definition($id);$s['styles']=array_replace(MTS_Navigation::chart_styles($s),$s['styles']);$colors=array_column($s['palette'],'color','slug');$resolve=static function($v)use($colors){return 0===strpos($v,'palette:')?$colors[substr($v,8)]:$v;};
            $out[$id]=array('reference'=>array('styles'=>$s['styles'],'defaultFont'=>$s['defaultFont'],'headingFont'=>$s['headingFont']??$s['defaultFont'],'bodyLine'=>$s['bodyLine']??1.5,'headingLine'=>$s['headingLine']??1.2,'alignBodyLeading'=>$s['alignBodyLeading']??array()),'name'=>$s['name'],'description'=>$s['description'],'palette'=>$s['palette'],'preview'=>array('fontLabel'=>str_replace(array(' · Studio',' / Helvetica'),'', $fonts[$s['headingFont']??$s['defaultFont']]['label']).(isset($s['headingFont'])?' / '.str_replace(' · Studio','',$fonts[$s['defaultFont']]['label']):''),'bodyFont'=>$fonts[$s['defaultFont']]['family'],'headingFont'=>$fonts[$s['headingFont']??$s['defaultFont']]['family'],'headingWeight'=>$s['styles']['h1']['normal']['weight'],'buttonBackground'=>$resolve($s['styles']['button']['normal']['background']),'buttonText'=>$resolve($s['styles']['button']['normal']['text']),'outlineText'=>$resolve($s['styles']['button--outline']['normal']['text']),'buttonRadius'=>$s['styles']['button']['normal']['radius'],'reference'=>$s['scale']['base']*16,'ratio'=>$s['scale']['ratio']));
        }return $out;
    }
    public static function apply( $project, $id ) {
        $s=is_string($id)?self::definition($id):null;if(!$s){return new WP_Error('mts_unknown_chart',__( 'Unknown design preset.', 'minimal-theme-studio' ),array('status'=>400));}
        $s['styles']=array_replace(MTS_Navigation::chart_styles($s),$s['styles']);
        $p=MTS_Project::validate($project);if(is_wp_error($p)){return $p;}
        $p['chart']=array('id'=>$id,'signature'=>'');
        $p['defaultFont']=$s['defaultFont'];$p['headingFont']=$s['headingFont']??'inherit';$p['scale']=$s['scale'];
        $p['hierarchy']=$s['hierarchy']??'regular';$ranks=MTS_Hierarchy::ranks($p['hierarchy']);
        foreach($ranks as $key=>$rank){$p['typography'][$key]=array('font'=>'inherit','size'=>MTS_Project::scale_size($p['scale'],$rank),'rank'=>$rank,'scaleLinked'=>true,'lineHeight'=>'body'===$key?($s['bodyLine']??1.5):($s['headingLine']??1.2));}
        foreach($s['alignBodyLeading']??array()as $key){$s['styles'][$key]['normal']['size']=$p['scale']['base'];$s['styles'][$key]['normal']['line']=round(MTS_Project::line_pixels($p['typography']['body'],$p['grid'])/($p['scale']['base']*16),6);}
        $previous_design=$p['design'];$old_palette=$previous_design['palette'];$p['design']['palette']=$s['palette'];$p=MTS_Background::rebind($p,$old_palette);
        $p['design']['styles']=$s['styles'];
        $p['design']['shadows']=$s['shadows']??MTS_Effects::defaults();
        $p['design']['textSelections']=array();
        foreach($p['design']['listStyles']as &$variant)if(empty($variant['ordered']))$variant['marker']=$s['styles']['list']['normal']['marker']??'disc';unset($variant);
        foreach($p['design']['buttonStyles']as $variant){$key='button--'.$variant['slug'];if(!isset($p['design']['styles'][$key])){$p['design']['styles'][$key]=$s['styles']['button'];unset($p['design']['styles'][$key]['disabled']);}}
        foreach($p['design']['listStyles']as $variant){$p['design']['styles'][(!empty($variant['ordered'])?'ordered-list':'list').'--'.$variant['slug']]=array('normal'=>array_replace(!empty($variant['ordered'])?array('indent'=>3,'gap'=>1):$s['styles']['list']['normal'],array('marker'=>$variant['marker'])));}
        foreach($p['design']['separatorStyles']as $variant){$key='separator--'.$variant['slug'];if(!isset($p['design']['styles'][$key])){$p['design']['styles'][$key]=$s['styles']['separator'];}}
        foreach($p['design']['extraStyles']as $family=>$variants){if(in_array($family,MTS_Group_Styles::FAMILIES,true))continue;foreach($variants as $variant){foreach(MTS_Styles::base_keys($family)as $key){$p['design']['styles'][$key.'--'.$variant['slug']]=$s['styles'][$key]??('heading'===$family?$s['styles'][$variant['level']??'h1']:array('normal'=>array('text'=>'palette:contrast','weight'=>'400')));}}}
        $p['globalStyles']=MTS_Global_Styles::defaults();$p=MTS_Global_Styles::migrate($p,true);$p=MTS_Group_Styles::rebind($p,$previous_design);
        $p=MTS_Project::apply_recommended($p);$p['chart']=array('id'=>$id,'signature'=>'');
        $p=MTS_Project::validate($p);if(is_wp_error($p)){return $p;}$p['chart']['signature']=self::signature($p);return $p;
    }
    public static function scope( $p ) {
        $keys=array('hierarchy','defaultFont','headingFont','globalStyles','scale','typography','grid','rhythmMode','relations','headingGaps','spacing');$out=array_intersect_key($p,array_flip($keys));if(($out['hierarchy']??'regular')==='regular'){unset($out['hierarchy']);}
        if(($out['headingFont']??'inherit')==='inherit'){unset($out['headingFont']);}
        $out['design']=array_intersect_key($p['design'],array_flip(array('palette','styles','buttonStyles','listStyles','separatorStyles','extraStyles')));
        foreach(MTS_Group_Styles::FAMILIES as $family)if(empty($out['design']['extraStyles'][$family]))unset($out['design']['extraStyles'][$family]);
        if(isset($p['design']['shadows'])&&!MTS_Effects::matches_default_shadows($p['design']['shadows']))$out['design']['shadows']=$p['design']['shadows'];
        if(!empty($p['design']['textSelections']))$out['design']['textSelections']=$p['design']['textSelections'];
        return $out;
    }
    public static function canonical( $v ) {
        if(!is_array($v)){return $v;}if(!$v){return null;}
        $list=array_keys($v)===range(0,count($v)-1);if(!$list){ksort($v,SORT_STRING);}
        foreach($v as &$value){$value=self::canonical($value);}unset($value);return $v;
    }
    public static function signature( $p ) { return hash('fnv1a32',wp_json_encode(self::canonical(self::scope($p)),JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)); }
    public static function theme_json( $json, $p ) {
        if(in_array($p['chart']['id']??'',array('standard','classic-premium','atelier','editorial'),true)){$json['styles']['color']=array('background'=>'var:preset|color|base','text'=>'var:preset|color|contrast');}
        return MTS_Component_Rhythm::theme_json($json,$p);
    }
}
