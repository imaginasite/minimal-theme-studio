<?php
/** Scoped inspector edits. Uses the native adapter and the existing WordPress AI client. */
if(!defined('ABSPATH'))exit;
class MTS_Commands {
    private static function error($message){return new WP_Error('mts_command',$message,array('status'=>400));}
    private static function parts(){return array(
        'form'=>array('label'=>'Champs','labels'=>'Libellés','help'=>'Aide','placeholder'=>'Placeholder','choice'=>'Cases et radios','group'=>'Groupe','error'=>'Erreur','submit'=>'Bouton d’envoi'),
        'tabs'=>array('label'=>'Onglet','list'=>'Barre d’onglets','panel'=>'Panneau','panels'=>'Panneaux','container'=>'Conteneur'),
        'accordion'=>array('label'=>'Titre','panel'=>'Panneau','item'=>'Élément','container'=>'Conteneur'),
        'table'=>array('label'=>'Cellules','header'=>'En-tête','stripe'=>'Lignes alternées','container'=>'Conteneur','caption'=>'Légende'),
        'image'=>array('label'=>'Image','figure'=>'Figure','caption'=>'Légende'),
        'quote'=>array('label'=>'Citation','signature'=>'Signature'),
        'navigation'=>array('label'=>'Lien','submenu'=>'Sous-menu','overlay'=>'Menu mobile','container'=>'Conteneur'),
        'pagination'=>array('label'=>'Lien','current'=>'Page courante','container'=>'Conteneur'));
    }
    public static function selection_schema(){return array('type'=>'object','properties'=>array('type'=>array('type'=>'string','enum'=>array_merge(array('body','h1','h2','h3','h4','h5','h6'),MTS_Design::types())),'style'=>array('type'=>'string','maxLength'=>48),'part'=>array('type'=>'string','maxLength'=>24),'state'=>array('type'=>'string','enum'=>array('normal','hover','active','focus','disabled','readonly','invalid')),'flow'=>array('type'=>array('object','null'),'description'=>'Optional current preview spacing context. Omit when unavailable; default native text uses paragraph relationships.')),'required'=>array('type'),'additionalProperties'=>false);}
    public static function command_schema(){return array('type'=>'object','properties'=>array('selection'=>self::selection_schema(),'edits'=>array('type'=>'array','maxItems'=>24,'items'=>array('type'=>'object','properties'=>array('part'=>array('type'=>'string'),'state'=>array('type'=>'string'),'values'=>array('type'=>'object','maxProperties'=>64,'additionalProperties'=>true,'description'=>'Control IDs and values from get-inspector-controls. No internal paths.')),'required'=>array('part','state','values'),'additionalProperties'=>false))),'required'=>array('selection','edits'),'additionalProperties'=>false);}
    private static function target($type,$style,$part){
        if('form'===$type&&'submit'===$part)return 'button';
        if('form'===$type&&'labels'===$part)return 'form-label';
        if('caption'===$part)return 'caption';
        if('quote'===$type&&'signature'===$part)return 'quote-cite';
        $key='label'===$part?$type:$type.'-'.$part;
        if($style)$key=(preg_match('/^h[1-6]$/D',$type)?'heading':$key).'--'.$style;
        return $key;
    }
    public static function scope($project,$selection){
        if(!is_array($selection)||array_diff(array_keys($selection),array('type','style','part','state','flow')))return self::error('Sélection invalide.');
        $type=$selection['type']??'';$style=$selection['style']??'';$part=$selection['part']??'label';$state=$selection['state']??'normal';
        if(!is_string($type)||!in_array($type,array_merge(array('body','h1','h2','h3','h4','h5','h6'),MTS_Design::types()),true)||!is_string($style)||strlen($style)>48||!is_string($part)||!is_string($state))return self::error('Sélection invalide.');
        $names=array('body'=>'Paragraphe','link'=>'Lien','button'=>'Bouton','list'=>'Liste','ordered-list'=>'Liste numérotée','separator'=>'Séparateur','preformatted'=>'Texte préformaté','caption'=>'Légende');
        $labels=self::parts()[$type]??array('label'=>$names[$type]??strtoupper($type));
        if(!isset($labels[$part]))return self::error('Partie inconnue. Sélectionnez de nouveau l’élément.');
        $targets=MTS_Theme_Patch::targets($project);$parts=array();
        foreach($labels as $id=>$label){$key=self::target($type,$style,$id);if(!in_array($key,$targets,true))return self::error('Style inconnu. Sélectionnez de nouveau l’élément.');$parts[$id]=array('target'=>$key,'label'=>$label,'states'=>MTS_Theme_Patch::states($key));}
        if(!in_array($state,$parts[$part]['states'],true))$state='normal';
        $flow=MTS_Command_Controls::flow($project,$selection['flow']??null,$parts[$part]['target']);if(is_wp_error($flow))return $flow;
        return array('flow'=>$flow,'type'=>$type,'style'=>$style,'part'=>$part,'state'=>$state,'parts'=>$parts,'element'=>$parts[$part]['target']);
    }
    /** The model sees one short list of labelled controls for each compatible part/state. */
    public static function context($project,$scope){
        $parts=array();$controls=MTS_Command_Controls::catalogue($project,$scope['element'],$scope['state'],$scope['type'],$scope['flow']??null);
        foreach($controls as &$definition){unset($definition['current'],$definition['local'],$definition['scope']);}unset($definition);
        foreach($scope['parts']as $id=>$part){
            $parts[$id]=array('label'=>$part['label'],'shared'=>in_array($part['target'],array('button','caption','quote-cite'),true)&&$part['target']!==$scope['type'],'states'=>array());
            foreach($part['states']as $state){$catalogue=MTS_Command_Controls::catalogue($project,$part['target'],$state,$scope['type'],$id===$scope['part']?($scope['flow']??null):null);$entry=array('controls'=>array_keys($catalogue),'current'=>array());
                foreach($catalogue as $control=>$definition){$entry['current'][$control]=$definition['current'];if(isset($definition['scope']))$entry['scope'][$control]=$definition['scope'];unset($definition['current'],$definition['local'],$definition['scope']);if(!isset($controls[$control]))$controls[$control]=$definition;elseif($controls[$control]!==$definition)$entry['specific'][$control]=$definition;}$parts[$id]['states'][$state]=$entry;
            }
        }
        $fonts=array();foreach(MTS_Project::fonts()as $id=>$font)$fonts[$id]=$font['label'];
        $examples=array();foreach(array('rank'=>array('rang 7',7),'indent'=>array('retrait 24px','24px'),'indicatorHeight'=>array('indicateur 3px','3px'),'after'=>array('après 24px','24px'))as $control=>$example){
            foreach($parts as $partId=>$part)foreach($part['states']as $state=>$data)if(in_array($control,$data['controls'],true)){$examples[]=array('request'=>$control==='rank'&&$scope['type']==='body'&&!$scope['style']?'rang 0':$example[0],'part'=>$partId,'state'=>$state,'values'=>array($control=>$control==='rank'&&$scope['type']==='body'&&!$scope['style']?0:$example[1]));continue 3;}
        }
        $selected=$parts[$scope['part']]['states'][$scope['state']]['controls'];$exampleValues=in_array('rank',$selected,true)?array('rank'=>$scope['type']==='body'&&!$scope['style']?0:7):(in_array('fontWeight',$selected,true)?array('fontWeight'=>'400'):(in_array('radius',$selected,true)?array('radius'=>'8px'):array('text'=>'#1d2327')));
        return array('protocol'=>'inspector-controls-v2','selection'=>array_intersect_key($scope,array_flip(array('type','style','part','state'))),'parts'=>$parts,'controls'=>$controls,'palette'=>$project['design']['palette'],'fonts'=>$fonts,
            'scale'=>array('referencePx'=>$project['scale']['base']*16,'ratio'=>$project['scale']['ratio'],'rankSizesPx'=>array_map(static function($rank)use($project){return MTS_Project::scale_size($project['scale'],$rank)*16;},range(0,8))),
            'shadows'=>array_map(static function($s){return array('value'=>'shadow:'.$s['slug'],'label'=>$s['name']);},$project['design']['shadows']),
            'knownMediaIds'=>array_values(array_unique(array_merge(array(0),MTS_Images::ids($project)))),
            'responseExample'=>array('summary'=>'Réglages appliqués.','edits'=>array(array('part'=>$scope['part'],'state'=>$scope['state'],'values'=>$exampleValues))),
            'examples'=>$examples,
            'rules'=>array('Use ONLY {summary, edits:[{part,state,values:{controlId:value}}]}. Copy control IDs from the chosen part/state controls list. Their label, unit and limits are in controls; part/state specific definitions take precedence. No project paths, style objects, settings or new styles.','Use the selected part/state unless the request explicitly names another. rank is available on text in normal state; numeric rank keeps the scale linked, custom detaches it.','Preserve omitted controls. null clears a local value when accepted. Lengths with px/rem/u are explicit; u means the project grid unit. Bare font sizes and before/after/indent/gap numbers mean reference px. Box numbers use the displayed box unit. Never generate clamp().','before/after use the same contextual ownership as the manual fields. Read scope: shared rhythm or this style. margin is an explicit CSS box override.','Form border colour alone, with fields selected and no explicit part, uses part * and values {borderColor:...}; only existing borders change.','Shared button, caption and signature targets are marked shared. Their default styles also affect the other uses of that target.','Available font IDs, palette references, shadow values and media IDs only. CSS advanced accepts sanitized declarations only, no selector or loading code.','A clear supported request must be applied, even when phrased briefly (rang 7). For ambiguous/unavailable requests return edits [] with a short French clarification. Never claim changes for empty edits.'));
    }
    public static function run($request){
        $input=$request->get_json_params();
        if(!get_current_user_id()||!current_user_can('edit_theme_options'))return self::error('Droits insuffisants.');
        if(!is_array($input)||array_diff(array_keys($input),array('project','prompt','selection','edits'))||strlen(wp_json_encode($input))>MTS_Limits::PROJECT_BYTES)return self::error('Commande invalide ou trop volumineuse.');
        if(!is_string($input['prompt']??null)||!trim($input['prompt'])||strlen($input['prompt'])>2000)return self::error('Indiquez une commande de 2 000 octets maximum.');
        $project=MTS_Project::validate($input['project']??null);if(is_wp_error($project))return $project;
        $scope=self::scope($project,$input['selection']??null);if(is_wp_error($scope))return $scope;
        if(array_key_exists('edits',$input))return self::apply($project,$scope,$input['edits']);
        $settings=MTS_Settings::get();
        return MTS_Chat::propose(array('project'=>$project,'prompt'=>$input['prompt'],'mode'=>'element','scope'=>$input['selection'],'selection'=>array('element'=>$scope['element'],'state'=>$scope['state']),
            'provider'=>$settings['provider'],'model'=>$settings['model'],'maxTokens'=>$settings['maxTokens'],'timeout'=>$settings['timeout']));
    }
    public static function response($project,$scope,$raw){
        if(!is_string($raw)||strlen($raw)>16384)return self::error('Réponse IA trop volumineuse ou invalide.');
        $raw=trim($raw);if(preg_match('/^```(?:json)?\s*([\s\S]*?)\s*```$/D',$raw,$m))$raw=$m[1];
        $data=json_decode($raw,true,16);
        if(!is_array($data)||array_diff(array_keys($data),array('summary','edits'))||!is_string($data['summary']??null)||strlen($data['summary'])>1000||!array_key_exists('edits',$data))return self::error('L’IA n’a pas retourné une commande exploitable.');
        foreach(is_array($data['edits'])?$data['edits']:array()as $edit)if(isset($edit['style']))return self::error('Réponse attendue : edits avec values et les identifiants du catalogue.');
        return self::apply($project,$scope,$data['edits'],sanitize_textarea_field($data['summary']));
    }
    public static function apply($project,$scope,$edits,$summary=''){
        if(!is_array($edits)||count($edits)>24||($edits&&array_keys($edits)!==range(0,count($edits)-1)))return self::error('Liste de modifications invalide.');
        if(!$edits)return array('project'=>$project,'changes'=>array(),'changesCount'=>0,'changesTruncated'=>false,'summary'=>$summary?'Aucune modification appliquée. '.$summary:'Aucune modification nécessaire.','selection'=>null,'source'=>'direct');
        // Compatibility for callers using the previous native-style API. Not advertised to the model.
        if(isset($edits[0]['style'])){foreach($edits as $edit)if(isset($edit['values']))return self::error('Utilisez un seul format de commande.');return self::apply_legacy($project,$scope,$edits,$summary);}
        $changes=array();$working=$project;$focus=null;$names=array();$result=null;
        foreach($edits as $edit){
            if(!is_array($edit)||array_diff(array_keys($edit),array('part','state','values'))||!is_string($edit['part']??null)||!is_string($edit['state']??null)||!is_array($edit['values']??null))return self::error('Modification attendue : part, state, values.');
            $part=$edit['part'];$state=$edit['state'];$values=$edit['values'];
            if($part==='*'){
                if($scope['type']!=='form'||$scope['part']!=='label'||array_keys($values)!==array('borderColor'))return self::error('Précisez la partie à modifier.');
                $parts=array();foreach(array('label','choice','group','submit')as $id){$props=MTS_Design::effective($working,$scope['parts'][$id]['target']);$width=$props['borderWidth']??0;foreach($props['borderSides']??array()as $v)if(is_numeric($v))$width=max($width,$v);if($width>0&&in_array($state,$scope['parts'][$id]['states'],true))$parts[]=$id;}
            }else $parts=array($part);
            foreach($parts as $id){
                if(!isset($scope['parts'][$id])||!in_array($state,$scope['parts'][$id]['states'],true))return self::error('Partie ou état incompatible avec la sélection.');
                $patch=MTS_Command_Controls::changes($working,$scope,$id,$state,$values);if(is_wp_error($patch))return $patch;
                $changes=MTS_Command_Controls::merge($changes,$patch);$result=MTS_Abilities::prepare_project($project,array('changes'=>$changes));if(is_wp_error($result))return self::error($result->get_error_message());$working=$result['project'];$names[$id]=$scope['parts'][$id]['label'];if($part!=='*')$focus=array('part'=>$id,'state'=>$state);
            }
        }
        if(!$result)$result=array('project'=>$project,'changes'=>array(),'changesCount'=>0,'changesTruncated'=>false);
        $actual=$result['changesCount']?(implode(', ',array_values($names)).' : réglages appliqués.'):'Aucune modification nécessaire.';
        $message=$result['changesCount']&&$summary?$summary:$actual;
        if($result['changesCount'])foreach($names as $id=>$label)if($scope['parts'][$id]['target']==='button'&&$scope['type']!=='button'){$message.=' Le bouton d’envoi utilise le style de bouton partagé.';break;}
        return $result+array('summary'=>$message,'selection'=>$focus,'source'=>'direct');
    }
    private static function apply_legacy($project,$scope,$edits,$summary=''){
        if(!is_array($edits)||count($edits)>24||($edits&&array_keys($edits)!==range(0,count($edits)-1)))return self::error('Liste de modifications invalide.');
        $elements=array();$focus=null;$changed_parts=array();
        foreach($edits as $edit){
            if(!is_array($edit)||array_diff(array_keys($edit),array('part','state','style'))||!is_string($edit['part']??null)||!is_string($edit['state']??null)||!is_array($edit['style']??null))return self::error('Modification invalide.');
            $part=$edit['part'];$state=$edit['state'];$style=$edit['style'];
            // The wildcard is deliberately restricted to a colour-only change to existing form borders.
            if('*'===$part){
                if('form'!==$scope['type']||'label'!==$scope['part']||array_keys($style)!==array('border')||!is_array($style['border'])||array_keys($style['border'])!==array('color'))return self::error('Précisez la partie à modifier.');
                $parts=array();foreach(array('label','choice','group','submit')as $candidate){$key=$scope['parts'][$candidate]['target'];$props=MTS_Design::effective($project,$key);$width=$props['borderWidth']??0;foreach(($props['borderSides']??array())as $side)if(is_numeric($side))$width=max($width,$side);if($width>0&&in_array($state,$scope['parts'][$candidate]['states'],true))$parts[]=$candidate;}
            }else{$parts=array($part);}
            foreach($parts as $id){
                if(!isset($scope['parts'][$id])||!in_array($state,$scope['parts'][$id]['states'],true))return self::error('Partie ou état incompatible avec l’élément sélectionné.');
                $key=$scope['parts'][$id]['target'];$valid=rest_validate_value_from_schema($style,MTS_Theme_Patch::schema($key,$project)['styleSchema'],'command.style');if(is_wp_error($valid))return self::error($valid->get_error_message());
                // State nesting would bypass the explicit scope/state envelope.
                foreach(array_keys($style)as $group)if(!in_array($group,array('typography','color','border','spacing','shadow'),true))return self::error('Propriété de commande inconnue.');
                $elements[$key][$state]=array_replace_recursive($elements[$key][$state]??array(),$style);$changed_parts[$id]=$scope['parts'][$id]['label'];
                if('*'!==$part)$focus=array('part'=>$id,'state'=>$state);
            }
        }
        $result=MTS_Abilities::prepare_project($project,$elements?array('studio'=>array('elements'=>$elements)):array('theme'=>array()));if(is_wp_error($result))return self::error($result->get_error_message());
        if(!$summary)$summary=$result['changesCount']?(implode(', ',array_values($changed_parts)).' : réglages appliqués.'):'Aucune modification nécessaire.';
        return $result+array('summary'=>$summary,'selection'=>$focus,'source'=>'direct');
    }
}
