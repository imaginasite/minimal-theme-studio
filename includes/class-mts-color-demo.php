<?php
/** Preview-only uses of the shared native palette; no independent theme settings. */
if(!defined('ABSPATH')){exit;}
class MTS_Color_Demo {
    public static function roles(){return array('base'=>'Fond','contrast'=>'Texte','accent'=>'Action','accent-2'=>'Surface','accent-3'=>'Bordure','accent-7'=>'Succès','accent-8'=>'Erreur','accent-9'=>'Avertissement');}
    public static function role_value($p,$role,$fallback='inherit'){$value=$p['globalStyles'][$role]??null;return $value===null?$fallback:MTS_Design::reference($value,true);}
    public static function role_name($p,$role){$value=$p['globalStyles'][$role]??null;return $value===null?'':(strpos($value,'palette:')===0?self::label($p,substr($value,8)):$value);}
    public static function palette_role($p,$slug){$labels=array('text'=>'Texte','heading'=>'Titres','link'=>'Liens','linkHover'=>'Liens au survol','buttonText'=>'Texte des boutons','buttonBackground'=>'Boutons','surface'=>'Surface','fieldBackground'=>'Champs et panneaux','border'=>'Bordure','focus'=>'Focus','success'=>'Succès','error'=>'Erreur','warning'=>'Avertissement');$out=array();foreach($p['globalStyles']??MTS_Global_Styles::defaults()as $role=>$value)if($value==='palette:'.$slug)$out[]=$labels[$role];if((array_key_exists('color',$p['siteBackground']??array())?$p['siteBackground']['color']:'palette:base')==='palette:'.$slug)$out[]='Fond';return $out?implode(', ',$out):'Usage libre';}
    public static function color($p,$slug,$fallback='contrast'){
        $palette=array_column($p['design']['palette'],'color','slug');
        return isset($palette[$slug])?'var(--wp--preset--color--'.esc_attr($slug).')':($palette[$fallback]??('#ffffff'===$fallback?'#ffffff':'#212529'));
    }
    public static function target($p,$slug){return in_array($slug,array_column($p['design']['palette'],'slug'),true)?' data-mts-color="'.esc_attr($slug).'"':'';}
    public static function label($p,$slug){foreach($p['design']['palette']as $color)if($color['slug']===$slug)return MTS_Design::palette_name($color['slug'],$color['name']);return 'Couleur de remplacement';}
    public static function surface($p,$slug,$html,$class=''){
        return '<div class="wp-block-group is-layout-flow mts-color-surface '.esc_attr($class).'" style="background:'.($slug==='accent-2'?self::role_value($p,'surface','transparent'):self::color($p,$slug,'base')).';color:'.self::role_value($p,'text').';border-color:'.self::role_value($p,'border','currentColor').'"'.self::target($p,$slug).'>'.$html.'</div>';
    }
    public static function messages($p){
        $out='<div class="mts-color-messages">';foreach(array('accent-7'=>array('✓','Succès : votre demande a bien été reçue.'),'accent-9'=>array('!','Avertissement : vérifiez ces informations.'),'accent-8'=>array('!','Erreur : vérifiez les informations saisies.'))as $slug=>$message){$role=array('accent-7'=>'success','accent-8'=>'error','accent-9'=>'warning')[$slug];$out.='<div class="mts-color-message" style="color:'.self::role_value($p,'text').';border:1px solid '.self::role_value($p,$role,'currentColor').';border-left-width:4px;padding:1rem;background:color-mix(in srgb, '.self::role_value($p,$role,'currentColor').' 8%, '.self::color($p,'base').')"'.self::target($p,$slug).'><span aria-hidden="true">'.esc_html($message[0]).'</span><span>'.esc_html($message[1]).'</span></div>';}
        return $out.'</div>';
    }
    public static function items($p){$outline=in_array('outline',array_column($p['design']['buttonStyles'],'slug'),true)?'outline':'';return array(array('id'=>'demo-color-button','type'=>'button','style'=>''),array('id'=>'demo-color-outline','type'=>'button','style'=>$outline),array('id'=>'demo-color-link','type'=>'link','style'=>''),array('id'=>'demo-color-form','type'=>'form','style'=>''),array('id'=>'demo-color-table','type'=>'table','style'=>''),array('id'=>'demo-color-tabs','type'=>'tabs','style'=>''),array('id'=>'demo-color-accordion','type'=>'accordion','style'=>''));}
    private static function references($p,$key,$state='normal'){
        $props=array_replace(MTS_Design::effective($p,$key),MTS_Design::effective($p,$key,$state));$parts=array();
        foreach(array('background'=>'Fond','text'=>'Texte','borderColor'=>'Bordure')as $property=>$label){if(!isset($props[$property]))continue;$value=$props[$property];$name=0===strpos($value,'palette:')?self::label($p,substr($value,8)):('transparent'===$value?'Transparent':$value);$parts[]=(('link'===$key&&'text'===$property)?'Lien':$label).' : '.$name;}
        return implode(' · ',$parts);
    }
    private static function component($p,$id,$assets){foreach(self::items($p)as $item){if($item['id']!==$id)continue;$copy=$p;$copy['design']['canvas']=array($item);$html=MTS_Design::specimen($copy,$assets);if('form'===$item['type']){$html=preg_replace('/(<input[^>]*type="email"[^>]*)(>)/','$1 data-mts-invalid-example aria-invalid="true" aria-describedby="mts-color-email-error"$2<small class="field-error" id="mts-color-email-error">Exemple : saisissez une adresse e-mail valide.</small>',$html); }$key=$item['type'].($item['style']?'--'.$item['style']:'');$description=self::references($p,$key);if('table'===$item['type'])$description.=' · En-tête : '.self::references($p,'table-header').' · Lignes alternées : '.self::references($p,'table-stripe');if(in_array($item['type'],array('button','link'),true))$description.=' / Survol : '.self::references($p,$key,'hover');return '<div class="mts-color-case-caption">'.esc_html($description).'</div>'.$html;}return '';}
    private static function section($label,$html){return '<section class="mts-preview-section"><div class="mts-preview-label"><span>'.esc_html($label).'</span></div>'.$html.'</section>';}
    public static function html($p,$assets){
        $t=static function($tag,$text,$id)use($p){return MTS_Demo::text($tag,esc_html($text),$p,$id);};$palette='';
        foreach($p['design']['palette']as $color){$role=self::palette_role($p,$color['slug']);$palette.='<button type="button" class="mts-color-reference" data-mts-color="'.esc_attr($color['slug']).'"><span class="mts-color-reference-dot" style="background:'.esc_attr($color['color']).'"></span><strong>'.esc_html(MTS_Design::palette_name($color['slug'],$color['name'])).'</strong><span>'.esc_html($role).'</span><code>'.esc_html($color['color']).'</code></button>';}
        $out=self::section('Palette · cliquer pour modifier','<div class="mts-color-reference-grid">'.$palette.'</div>');
        $text='<span class="mts-color-eyebrow" style="color:'.self::role_value($p,'link').'"'.self::target($p,'accent').'>Une identité partagée</span>'.$t('h1','Une palette, plusieurs usages',36).$t('p','Le fond principal et le texte créent le contraste de lecture. Les liens et les actions apportent la couleur.',37).'<small class="mts-color-secondary" style="color:'.self::role_value($p,'text').'"'.self::target($p,'contrast').'>Texte : '.esc_html(self::role_name($p,'text')).'</small>'.self::component($p,'demo-color-link',$assets);
        $out.=self::section('Texte, fond et lien',self::surface($p,'base',$text));
        $out.=self::section('Surface et bordure',self::surface($p,'accent-2','<small>Fond : '.esc_html(self::role_name($p,'surface')).' · Texte : '.esc_html(self::role_name($p,'text')).' · Bordure : '.esc_html(self::role_name($p,'border')).'</small>'.$t('h3','Une carte pour vos contenus',38).$t('p','Les composants partagent les mêmes couleurs par défaut.',39)));
        $out.=self::section('Boutons',self::component($p,'demo-color-button',$assets).self::component($p,'demo-color-outline',$assets));
        $out.=self::section('Tableau',self::component($p,'demo-color-table',$assets));
        if(WP_Block_Type_Registry::get_instance()->is_registered('core/tabs'))$out.=self::section('Onglets',self::component($p,'demo-color-tabs',$assets));
        if(WP_Block_Type_Registry::get_instance()->is_registered('core/accordion'))$out.=self::section('Accordéon',self::component($p,'demo-color-accordion',$assets));
        $out.=self::section('Informations · la couleur accompagne toujours un texte',self::messages($p));
        $out.=self::section('Formulaire · bordures, aide et erreur',self::component($p,'demo-color-form',$assets));
        return '<div class="mts-color-demo">'.$out.'</div>';
    }
}
