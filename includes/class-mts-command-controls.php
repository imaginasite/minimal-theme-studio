<?php
/** Human-labelled inspector controls, scoped values and contextual spacing. */
if(!defined('ABSPATH'))exit;
class MTS_Command_Controls {
    private static function error($message){return new WP_Error('mts_command_controls',$message,array('status'=>400));}
    public static function native_map(){return array('fontFamily'=>'typography.fontFamily','fontSize'=>'typography.fontSize','lineHeight'=>'typography.lineHeight','fontWeight'=>'typography.fontWeight','letterSpacing'=>'typography.letterSpacing','fontStyle'=>'typography.fontStyle','textTransform'=>'typography.textTransform','textDecoration'=>'typography.textDecoration','text'=>'color.text','background'=>'color.background','borderColor'=>'border.color','borderWidth'=>'border.width','borderStyle'=>'border.style','radius'=>'border.radius','shadow'=>'shadow');}
    private static function native($key){return (bool)preg_match('/^(body|h[1-6])$/D',$key);}
    private static function variant($key){return (bool)preg_match('/^(body|heading)--/',$key);}
    public static function flow($p,$input,$key){
        if(null===$input)return null;
        if(!is_array($input)||array_diff(array_keys($input),array('key','tag','sourceIndex','internal','isolated','before','after','articleId','metrics','gaps'))||($input['key']??null)!==$key)return self::error('Contexte d’espacement invalide. Sélectionnez de nouveau l’élément.');
        $tags=MTS_Styles::text_tags();$targets=MTS_Theme_Patch::targets($p);
        foreach(array('internal','isolated')as $field)if(isset($input[$field])&&!is_bool($input[$field]))return self::error('Contexte d’espacement invalide.');
        foreach(array('before','after')as $side){$n=$input[$side]??null;if(null===$n)continue;if(!is_array($n)||array_diff(array_keys($n),array('key','tag','sourceIndex'))||!is_string($n['key']??null)||!is_string($n['tag']??null)||($n['key']!==''&&!in_array($n['key'],$targets,true)))return self::error('Bloc voisin invalide.');if(isset($n['sourceIndex'])&&(!is_int($n['sourceIndex'])||($tags[$n['sourceIndex']]??null)!==$n['tag']))return self::error('Bloc voisin obsolète.');}
        foreach(array('metrics'=>array('font','width'),'gaps'=>array('before','after'))as $group=>$fields){if(!isset($input[$group]))continue;if(!is_array($input[$group])||array_diff(array_keys($input[$group]),$fields))return self::error('Mesure d’espacement invalide.');foreach($input[$group]as $value)if(!is_numeric($value)||!is_finite((float)$value)||$value<0||$value>100000)return self::error('Mesure d’espacement invalide.');}
        if(isset($input['sourceIndex'])&&(!is_int($input['sourceIndex'])||!isset($tags[$input['sourceIndex']])||$tags[$input['sourceIndex']]!==($input['tag']??null)))return self::error('Sélection de texte obsolète.');
        return $input;
    }
    private static function side($p,$key,$state,$side,$source=null){
        $props=$p['design']['styles'][$key][$state]??array();$physical=$side==='before'?'top':'bottom';
        if(isset($props['marginSides'][$physical]))return $props['marginSides'][$physical];
        if(isset($props[$side]))return $props[$side];
        if(strpos($key,'--')!==false){$base=explode('--',$key)[0];return self::side($p,$base==='heading'?$source:$base,$state,$side);}
        return null;
    }
    public static function spacing($p,$key,$state,$source,$flow,$side){
        $context=$flow&&empty($flow['internal'])&&empty($flow['isolated'])?$flow:null;
        $neighbor=$context?($context[$side]??null):array('key'=>'body','tag'=>'body');$physical=$side==='before'?'top':'bottom';$raw=$p['design']['styles'][$key][$state]??array();
        $own=isset($raw['marginSides'][$physical])||isset($raw[$side]);$other=$neighbor&&null!==self::side($p,$neighbor['key'],'normal',$side==='before'?'after':'before',$neighbor['tag']);
        if('normal'===$state&&self::native($key)&&!$own&&!$other&&$neighbor&&self::native($neighbor['tag'])&&$neighbor['key']===$neighbor['tag']){
            $a=$side==='before'?$neighbor['tag']:$source;$b=$side==='before'?$source:$neighbor['tag'];return array('kind'=>'shared','previous'=>$a,'next'=>$b,'scope'=>('body'===$a?'Paragraphe':strtoupper($a)).' → '.('body'===$b?'paragraphe':strtoupper($b)).' · rythme partagé');
        }
        return array('kind'=>'local','blocked'=>$side==='after'&&$context&&$other,'scope'=>!empty($flow['internal'])?'Partie du composant':(strpos($key,'--')!==false?'Ce style':'Cet élément'));
    }
    private static function gap($p,$a,$b){$rule=($a==='body'?'body':'heading').'_'.($b==='body'?'body':'heading');if($p['spacing'][$a]['override'])return $p['spacing'][$a]['after'];if($rule==='heading_body'&&isset($p['headingGaps'][$a]['after']))return $p['headingGaps'][$a]['after'];if($rule==='body_heading'&&isset($p['headingGaps'][$b]['before']))return $p['headingGaps'][$b]['before'];return $p['relations'][$rule];}
    private static function box_unit($values,$raw,$box){$key=$box.'Unit';$default=$box==='border'?'px':'grid';return array_key_exists($key,$values)?($values[$key]??$default):($raw[$key]??$default);}
    private static function factor($p,$unit,$flow=array(),$font=16){return 'grid'===$unit?$p['grid']['base']:('rem'===$unit?16:('em'===$unit?($flow['metrics']['font']??$font):('%'===$unit?($flow['metrics']['width']??0)/100:1)));}
    private static function length($v,$unit,$p,$flow=null,$font=16){
        if(null===$v||'auto'===$v)return $v;
        if(is_numeric($v))return is_finite((float)$v)?(float)$v:self::error('Longueur invalide.');
        if(!is_string($v)||!preg_match('/^(-?(?:\d+(?:\.\d+)?|\.\d+))\s*(px|rem|em|%|u|grid)$/D',trim($v),$m))return self::error('Longueur attendue : px, rem, em, %, ou u pour l’unité de grille.');
        $from=in_array($m[2],array('u','grid'),true)?'grid':$m[2];$a=self::factor($p,$from,$flow??array(),$font);$b=self::factor($p,$unit,$flow??array(),$font);
        if(!$a||!$b)return self::error('Cette conversion nécessite un élément visible dans l’aperçu.');
        return round((float)$m[1]*$a/$b,6);
    }
    /** Same visible vocabulary, filtered by target and state rather than a generic project schema. */
    public static function catalogue($p,$key,$state,$source='body',$flow=null){
        $base=explode('--',$key)[0];$native=self::native($key);$variant=self::variant($key);$props=MTS_Design::effective($p,$key,$state);if($state!=='normal')$props=array_replace(MTS_Design::effective($p,$key),array_filter($props,static function($v){return null!==$v;}));$raw=$p['design']['styles'][$key][$state]??array();$spec=MTS_Parameter_Schema::style()['properties'];$out=array();
        $add=static function($id,$label,$unit=null,$schema=null,$value=null,$scope=null)use(&$out,$spec,$props,$raw){$entry=array('label'=>$label,'current'=>$value??($props[$id]??null),'local'=>isset($raw[$id]));if($unit)$entry['unit']=$unit;if($schema)$entry['accepts']=$schema;elseif(isset($spec[$id])){$entry['accepts']=array_intersect_key($spec[$id],array_flip(array('type','enum','minimum','maximum','properties','items','additionalProperties','maxLength')));}if($scope)$entry['scope']=$scope;$out[$id]=$entry;};
        $typo=!in_array($base,array('separator','image','image-figure','table-container','tabs-container','tabs-list','tabs-panels','accordion-container','accordion-item','navigation-container','pagination-container','form-choice','table-stripe'),true);
        if($typo){
            $font=$native?$p['typography'][$key]['font']:($props['font']??null);$size=$native?$p['typography'][$key]['size']:($props['size']??$p['typography'][$source]['size']??$p['typography']['body']['size']);
            $add('fontFamily','Font-family',null,array('type'=>array('string','null'),'enum'=>array_merge(array(null,'inherit'),array_keys(MTS_Project::fonts()))),$font);
            $add('fontSize','Taille de référence','px',array('type'=>array('number','string','null'),'minimum'=>8,'maximum'=>$native?192:96),$size*16);
            $add('lineHeight','Interligne','multiplicateur',array('type'=>$native?'number':array('number','null'),'minimum'=>.8,'maximum'=>3),$native?$p['typography'][$key]['lineHeight']:($props['line']??null));
            foreach(array('fontWeight'=>array('Font-weight','weight'),'letterSpacing'=>array('Letter-spacing','letterSpacing'),'fontStyle'=>array('Italique','fontStyle'),'textTransform'=>array('Casse du texte','textTransform'),'textDecoration'=>array('Souligné / barré','decoration'))as $id=>$item)$add($id,$item[0],$id==='letterSpacing'?'px':null,array_intersect_key($spec[$item[1]],array_flip(array('type','enum','minimum','maximum'))),$props[$item[1]]??($id==='fontWeight'?((self::native($key)&&$key!=='body'||self::variant($key)&&$source!=='body')?($p['design']['styles'][$source]['normal']['weight']??'700'):($p['design']['styles']['body']['normal']['weight']??'400')):null));
            if('normal'===$state&&($native||$variant)){$rank=$native?($p['typography'][$key]['scaleLinked']?$p['typography'][$key]['rank']:'custom'):($raw['sizeRank']??'custom');$add('rank','Rang dans l’échelle',null,array('enum'=>array_merge($key==='body'?array(0):range(0,8),array('custom'))),$rank,'Ce texte ; rang numérique = taille liée à l’échelle');}
        }
        foreach(array('text'=>'Couleur du texte','background'=>'Arrière-plan')as $id=>$label)if($base!=='image'&&($id!=='background'||!in_array($base,array('separator','form-choice'),true))&&($id!=='text'||!in_array($base,array('tabs-container','tabs-list','tabs-panels','accordion-container','accordion-item','image-figure','table-container','navigation-container','pagination-container','form-group'),true)))$add($id,$label,'palette:slug ou #RRGGBB[AA]');
        if(!in_array($base,array('table-stripe','form-choice'),true)){
            foreach(array('borderWidth'=>'Épaisseur de bordure','borderStyle'=>'Style de bordure','borderColor'=>'Couleur de bordure','radius'=>'Border-radius')as $id=>$label)$add($id,$label,in_array($id,array('borderWidth','radius'),true)?'px':null);
            $out['radius']['accepts']=array('type'=>array('number','string','object','null'),'corners'=>array('topLeft','topRight','bottomRight','bottomLeft'),'minimum'=>0,'maximum'=>64,'values'=>'px/rem ; nombre = px ; null efface le rayon local');
            foreach(array('padding'=>'Padding','margin'=>'Marges détaillées','border'=>'Épaisseurs par côté')as $box=>$label){$unit=$props[$box.'Unit']??($box==='border'?'px':'grid');$accepts=array('type'=>array('object','number','string','null'),'sides'=>MTS_Effects::sides(),'values'=>'nombre dans l’unité courante, longueur avec unité, ou null');$currentSides=$props[$box.'Sides']??array();if(!$currentSides)foreach(MTS_Effects::sides()as $side){$currentSides[$side]=$box==='padding'?($props[in_array($side,array('top','bottom'),true)?'paddingV':'paddingH']??$props['padding']??null):($box==='margin'?($props[$side==='top'?'before':($side==='bottom'?'after':'no-margin')]??null):($props['borderWidth']??null));}$add($box==='border'?'borderSides':$box,$label,$unit,$accepts,$currentSides);$add($box.'Unit','Unité '.$box,null);$add($box.'Linked','Côtés liés · '.$box,null);}
            $add('radiusLinked','Rayons liés');
            foreach(array('before'=>'Avant','after'=>'Après')as $side=>$label){$target=self::spacing($p,$key,$state,$source,$flow,$side);$unit=$raw['marginUnit']??'grid';$factor=self::factor($p,$unit,$flow??array());$physical=$side==='before'?'top':'bottom';$current=$target['kind']==='shared'?self::gap($p,$target['previous'],$target['next'])*$p['grid']['base']:(isset($raw['marginSides'][$physical])?($raw['marginSides'][$physical]==='auto'?'auto':$raw['marginSides'][$physical]*$factor):(isset($raw[$side])?$raw[$side]*$p['grid']['base']:($flow['gaps'][$side]??null)));$add($side,$label,'px ; accepte px/rem/u, nombre = px',array('type'=>array('number','string','null'),'minimum'=>$target['kind']==='shared'?0:-256*$factor,'maximum'=>$target['kind']==='shared'?32*$p['grid']['base']:256*$factor),$current,$target['scope'].(!empty($target['blocked'])?' ; l’espace avant du bloc suivant est prioritaire':''));}
            $add('shadow','Ombre prédéfinie',null,array('enum'=>array_merge(array(null,'none','custom'),array_map(static function($s){return 'shadow:'.$s['slug'];},$p['design']['shadows']))));$add('shadowType','Type d’ombre');$add('shadowCustom','Ombre personnalisée');$add('customCss','CSS avancé · déclarations uniquement');
        }else $add('customCss','CSS avancé · déclarations uniquement');
        if(in_array($base,array('list','ordered-list'),true)){$add('marker',$base==='list'?'Puces':'Numérotation',null,array('enum'=>$base==='list'?array_values(array_diff(MTS_Design::markers(),array_diff(MTS_Design::ordered_markers(),array('decimal','none')))):MTS_Design::ordered_markers()));$add('indent','Retrait','px ; accepte px/rem/u',array('type'=>array('number','string','null'),'minimum'=>0,'maximum'=>8*$p['grid']['base']),($props['indent']??0)*$p['grid']['base']);$add('gap','Entre les éléments de liste','px ; accepte px/rem/u',array('type'=>array('number','string','null'),'minimum'=>0,'maximum'=>8*$p['grid']['base']),($props['gap']??0)*$p['grid']['base']);}
        $gaps=array('tabs-list'=>'Entre les onglets','tabs-container'=>'Barre → panneaux','accordion-container'=>'Entre les éléments','accordion-item'=>'Titre → panneau','form-group'=>'Entre les champs','navigation-container'=>'Entre les liens','pagination-container'=>'Entre les liens');if(isset($gaps[$base]))$add('gap',$gaps[$base],'px ; accepte px/rem/u',array('type'=>array('number','string','null'),'minimum'=>0,'maximum'=>8*$p['grid']['base']),($props['gap']??0)*$p['grid']['base']);
        if($base==='tabs-list'){$add('justify','Alignement des onglets');$add('wrap','Retour à la ligne');}
        if($base==='tabs'&&$state==='active')foreach(array('indicatorVisible'=>'Afficher l’indicateur actif','indicatorHeight'=>'Épaisseur de l’indicateur','indicatorColor'=>'Couleur de l’indicateur')as $id=>$label)$add($id,$label,$id==='indicatorHeight'?'px':null);
        if($state==='focus'&&MTS_Elements::focus_key($key))foreach(array('outlineWidth'=>'Épaisseur du contour de focus','outlineOffset'=>'Décalage du contour de focus','outlineStyle'=>'Style du contour de focus','outlineColor'=>'Couleur du contour de focus')as $id=>$label)$add($id,$label,in_array($id,array('outlineWidth','outlineOffset'),true)?'px':null);
        if($base==='image')foreach(array('imageId'=>'Image de démonstration · aperçu uniquement','imageAlt'=>'Texte alternatif','aspectRatio'=>'Aspect-ratio','objectFit'=>'Object-fit')as $id=>$label)$add($id,$label);
        if($base==='table-container')$add('tableLayout','Disposition du tableau');
        if($base==='form-choice')$add('fontSize','Taille des cases et radios','px',array('type'=>array('number','string','null'),'minimum'=>8,'maximum'=>48),($props['size']??1.125)*16);
        $decorative=preg_match('/^(body|h[1-6]|heading|button|link|tabs|accordion|list|separator)(--|$)/',$key);
        if($decorative){foreach(array('imageId'=>'Image décorative existante','imageSize'=>'Taille de l’image','imageGap'=>'Espace texte → image','imageOffset'=>'Décalage de l’image','imagePosition'=>'Position de l’image','imageFit'=>'Ajustement de l’image')as $id=>$label)$add($id,$label,in_array($id,array('imageSize','imageOffset'),true)?'px':($id==='imageGap'?'u':null));}
        if($base==='separator')foreach(array('separatorMode'=>'Type de séparateur','separatorWidth'=>'Largeur du séparateur','separatorHeight'=>'Hauteur du séparateur')as $id=>$label)$add($id,$label,$id==='separatorWidth'?'%':($id==='separatorHeight'?'u':null));
        return $out;
    }
    private static function path(&$out,$path,$value){$ref=&$out;foreach(explode('.',$path)as $key)$ref=&$ref[$key];$ref=$value;}
    public static function merge($a,$b){foreach($b as $key=>$value){if(is_array($value)&&$value&&array_keys($value)!==range(0,count($value)-1)&&is_array($a[$key]??null))$a[$key]=self::merge($a[$key],$value);else $a[$key]=$value;}return $a;}
    /** Translate control values to a model patch. Never accepts a target/path from the model. */
    public static function changes($p,$scope,$part,$state,$values){
        $key=$scope['parts'][$part]['target'];$source=$scope['type'];$flow=$part===$scope['part']?($scope['flow']??null):null;$allowed=self::catalogue($p,$key,$state,$source,$flow);$raw=$p['design']['styles'][$key][$state]??array();$native=array();$changes=array();$props=array();
        if(!is_array($values)||!$values||count($values)>64)return self::error('Indiquez des réglages de cet élément.');
        foreach($values as $id=>$v)if(!isset($allowed[$id]))return self::error('Réglage « '.$id.' » indisponible pour '.$scope['parts'][$part]['label'].' · '.$state.'.');
        if(isset($values['rank'])&&is_numeric($values['rank'])&&array_key_exists('fontSize',$values))return self::error('Choisissez un rang ou une taille personnalisée dans la même commande.');
        // Units change without resizing explicit sides. A side supplied afterwards uses the new unit.
        foreach(array('padding','margin','border')as $box){$u=$box.'Unit';$unit=self::box_unit($values,$raw,$box);if(array_key_exists($u,$values)){
            $valid=rest_validate_value_from_schema($values[$u],MTS_Parameter_Schema::style()['properties'][$u],$allowed[$u]['label']);if(is_wp_error($valid))return self::error($valid->get_error_message());
            $source=$raw;if(!self::native($key)&&!self::variant($key))$source=array_replace(MTS_Design::effective($p,$key),array_filter(MTS_Design::effective($p,$key,$state),static function($v){return null!==$v;}));
            $items=$source[$box.'Sides']??array();$oldUnit=$raw[$u]??($box==='border'?'px':'grid');
            if(!$items){$oldUnit=$box==='border'?'px':'grid';foreach(MTS_Effects::sides()as $side){$value=$box==='padding'?($source[in_array($side,array('top','bottom'),true)?'paddingV':'paddingH']??$source['padding']??null):($box==='margin'?($source[$side==='top'?'before':($side==='bottom'?'after':'no-margin')]??null):($source['borderWidth']??null));$items[$side]=$value;}}
            foreach($items as $side=>$value){$converted=self::length(null===$value||'auto'===$value?$value:$value.($oldUnit==='grid'?'u':$oldUnit),$unit,$p,$flow);if(is_wp_error($converted))return $converted;$props[$box.'Sides'][$side]=$converted;}$props[$u]=$values[$u];
        }}
        foreach($values as $id=>$v){
            if($id==='rank'){
                if($v!=='custom'&&is_numeric($v)&&is_finite((float)$v)&&(float)$v===floor((float)$v))$v=(int)$v;
                if(!in_array($v,$allowed[$id]['accepts']['enum'],true))return self::error('Rang attendu : 0 à 8, ou custom pour une taille personnalisée.');
                if(self::native($key)){$changes['typography'][$key]=array('scaleLinked'=>$v!=='custom');if($v!=='custom')$changes['typography'][$key]['rank']=$v;foreach(array('size','sizeRank')as $prop)if(array_key_exists($prop,$raw))$props[$prop]=null;}
                else{$props['sizeRank']=$v==='custom'?null:$v;if($v==='custom')$props['size']=MTS_Design::effective($p,$key)['size']??$p['typography'][$source]['size'];}continue;
            }
            if(in_array($id,array('before','after'),true)){
                $t=self::spacing($p,$key,$state,$source,$flow,$id);$unit=$t['kind']==='shared'?'grid':self::box_unit($values,$raw,'margin');$n=self::length(is_numeric($v)?$v.'px':$v,$unit,$p,$flow);if(is_wp_error($n))return $n;
                if($t['kind']==='shared'){
                    $a=$t['previous'];$b=$t['next'];$rule=($a==='body'?'body':'heading').'_'.($b==='body'?'body':'heading');if($n===null){$suggested=MTS_Project::apply_recommended($p);$n=$suggested['spacing'][$a]['override']?$suggested['spacing'][$a]['after']:($rule==='heading_body'?$suggested['headingGaps'][$a]['after']:($rule==='body_heading'?$suggested['headingGaps'][$b]['before']:$suggested['relations'][$rule]));}
                    if(!is_numeric($n)||$n<0||$n>32)return self::error('Espacement partagé attendu entre 0 et 32 unités.');
                    if($p['spacing'][$a]['override'])$changes['spacing'][$a]['after']=$n;elseif($rule==='heading_body')$changes['headingGaps'][$a]['after']=$n;elseif($rule==='body_heading')$changes['headingGaps'][$b]['before']=$n;else $changes['relations'][$rule]=$n;
                }else{$props['marginSides'][$id==='before'?'top':'bottom']=$n;$props['marginLinked']=false;$props[$id]=null;}continue;
            }
            if(in_array($id,array('padding','margin','borderSides'),true)){
                $box=$id==='borderSides'?'border':$id;$u=self::box_unit($values,$raw,$box);$items=is_array($v)?$v:array_fill_keys(MTS_Effects::sides(),$v);if(array_diff(array_keys($items),MTS_Effects::sides()))return self::error('Côtés attendus : top, right, bottom, left.');
                $sides=$props[$box.'Sides']??$raw[$box.'Sides']??array();foreach($items as $side=>$value){$n=self::length($value,$u,$p,$flow);if(is_wp_error($n))return $n;$sides[$side]=$n;if($box==='margin'&&in_array($side,array('top','bottom'),true))$props[$side==='top'?'before':'after']=null;}$props[$box.'Sides']=$sides;$props[$box.'Unit']=$u;$props[$box.'Linked']=!is_array($v);continue;
            }
            if(isset(self::native_map()[$id])){
                if($id==='fontFamily'&&$v==='inherit')$v=null;
                if(in_array($id,array('fontSize','borderWidth','letterSpacing','radius'),true)&&is_numeric($v))$v=$v.'px';
                if($id==='radius'&&is_array($v))foreach($v as &$corner)if(is_numeric($corner))$corner=$corner.'px';unset($corner);
                if($id==='fontSize'&&null!==$v&&(!is_string($v)||!preg_match('/^(?:\d+(?:\.\d+)?|\.\d+)\s*(?:px|rem)$/D',trim($v))))return self::error('La taille de référence doit être exprimée en px ou rem.');
                if($id==='fontWeight'&&is_numeric($v))$v=(string)$v;
                if($id==='fontSize'&&null!==$v&&!empty($allowed[$id]['accepts']['maximum'])){$size=self::length($v,'px',$p,$flow);if(is_wp_error($size)||!is_numeric($size)||$size<8||$size>$allowed[$id]['accepts']['maximum'])return self::error('Taille hors des limites du champ.');$v=$size.'px';}
                if($id==='fontFamily'&&$v!==null&&isset(MTS_Project::fonts()[$v]))$v='var:preset|font-family|'.$v;
                if(in_array($id,array('text','background','borderColor'),true)&&is_string($v)&&strpos($v,'palette:')===0)$v='var:preset|color|'.substr($v,8);
                if($id==='shadow'&&is_string($v)&&strpos($v,'shadow:')===0)$v='var:preset|shadow|'.substr($v,7);
                if($id==='shadow'&&$v==='custom'){$props['shadow']='custom';continue;}
                self::path($native,self::native_map()[$id],$v);continue;
            }
            if(in_array($id,array('gap','indent'),true)){$v=self::length(is_numeric($v)?$v.'px':$v,'grid',$p,$flow);if(is_wp_error($v))return $v;}
            if(in_array($id,array('imageGap','separatorHeight'),true)&&is_string($v)){$v=self::length($v,'grid',$p,$flow);if(is_wp_error($v))return $v;}
            if($id==='separatorWidth'&&is_string($v)&&preg_match('/^(\d+(?:\.\d+)?)%$/D',$v,$m))$v=(float)$m[1];
            if(in_array($id,array('indicatorColor','outlineColor'),true)&&is_string($v)&&strpos($v,'var:preset|color|')===0)$v='palette:'.substr($v,17);
            if(in_array($id,array('indicatorHeight','outlineWidth','outlineOffset','imageSize','imageOffset'),true)&&is_string($v)){$v=self::length($v,'px',$p,$flow);if(is_wp_error($v))return $v;}
            if($id==='shadowCustom'&&is_array($v)){$base=$raw['shadowCustom']??MTS_Effects::defaults()[0];unset($base['slug'],$base['name']);$v=self::merge($base,$v);if(!array_key_exists('shadow',$values))$props['shadow']='custom';}
            if($id==='imageId'&&$v!==null&&!in_array($v,array_merge(array(0),MTS_Images::ids($p)),true))return self::error('Choisissez une image déjà présente dans ce projet ; aucun identifiant ne doit être inventé.');
            $props[$id]=$v;
        }
        foreach(array('padding','margin','border')as $box)if(($values[$box.'Linked']??false)===true){$sideValues=$props[$box.'Sides']??$raw[$box.'Sides']??array();$first=null;foreach($sideValues as $n)if(null!==$n){$first=$n;break;}if(null!==$first)$props[$box.'Sides']=array_fill_keys(MTS_Effects::sides(),$first);}
        if(($values['radiusLinked']??false)===true){$corners=is_array($values['radius']??null)?$values['radius']:($raw['radiusCorners']??array());foreach($corners as &$corner){$corner=self::length($corner,'px',$p,$flow);if(is_wp_error($corner))return $corner;}unset($corner);$first=$raw['radius']??null;foreach($corners as $n)if(null!==$n){$first=$n;break;}if(null!==$first)$props['radiusCorners']=array_fill_keys(array('topLeft','topRight','bottomRight','bottomLeft'),$first);}
        if($native){$translated=MTS_Theme_Patch::translate($p,array(),array('elements'=>array($key=>array($state=>$native))));if(is_wp_error($translated))return self::error($translated->get_error_message());$changes=self::merge($changes,$translated);}
        if($props)$changes['design']['styles'][$key][$state]=self::merge($changes['design']['styles'][$key][$state]??array(),$props);
        return $changes;
    }
}
