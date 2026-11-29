<?php
/** Scoped inspector edits. Uses the native adapter and the existing WordPress AI client. */
if(!defined('ABSPATH'))exit;
class MTS_Commands {
    private static function error($message){return new WP_Error('mts_command',$message,array('status'=>400));}
    private static function parts(){return array_fill_keys(MTS_Group_Styles::FAMILIES,MTS_Group_Styles::parts())+array(
        'form'=>array('label'=>__( 'Fields', 'minimal-theme-studio' ),'labels'=>__( 'Labels', 'minimal-theme-studio' ),'help'=>__( 'Help', 'minimal-theme-studio' ),'placeholder'=>'Placeholder','choice'=>__( 'Checkboxes and radio buttons', 'minimal-theme-studio' ),'group'=>__( 'Group', 'minimal-theme-studio' ),'error'=>__( 'Error', 'minimal-theme-studio' ),'submit'=>__( 'Submit button', 'minimal-theme-studio' )),
        'tabs'=>array('label'=>__( 'Tab', 'minimal-theme-studio' ),'list'=>__( 'Tab bar', 'minimal-theme-studio' ),'panel'=>__( 'Panel', 'minimal-theme-studio' ),'panels'=>__( 'Panels', 'minimal-theme-studio' ),'container'=>__( 'Container', 'minimal-theme-studio' )),
        'accordion'=>array('label'=>__( 'Heading', 'minimal-theme-studio' ),'panel'=>__( 'Panel', 'minimal-theme-studio' ),'item'=>__( 'Element', 'minimal-theme-studio' ),'container'=>__( 'Container', 'minimal-theme-studio' )),
        'table'=>array('label'=>__( 'Cells', 'minimal-theme-studio' ),'header'=>__( 'Header', 'minimal-theme-studio' ),'stripe'=>__( 'Alternating rows', 'minimal-theme-studio' ),'container'=>__( 'Container', 'minimal-theme-studio' ),'caption'=>__( 'Caption', 'minimal-theme-studio' )),
        'image'=>array('label'=>'Image','figure'=>__( 'Figure', 'minimal-theme-studio' ),'caption'=>__( 'Caption', 'minimal-theme-studio' )),
        'quote'=>array('label'=>__( 'Quote', 'minimal-theme-studio' ),'signature'=>'Signature'),
        'navigation'=>array('label'=>__( 'Link', 'minimal-theme-studio' ),'submenu'=>__( 'Submenu', 'minimal-theme-studio' ),'overlay'=>__( 'Mobile menu', 'minimal-theme-studio' ),'container'=>__( 'Container', 'minimal-theme-studio' )),
        'pagination'=>array('label'=>__( 'Link', 'minimal-theme-studio' ),'current'=>__( 'Current page', 'minimal-theme-studio' ),'container'=>__( 'Container', 'minimal-theme-studio' )));
    }
    public static function selection_schema(){return array('type'=>'object','properties'=>array('type'=>array('type'=>'string','enum'=>array_merge(array('body','h1','h2','h3','h4','h5','h6'),MTS_Design::types())),'style'=>array('type'=>'string','maxLength'=>48),'part'=>array('type'=>'string','maxLength'=>24),'state'=>array('type'=>'string','enum'=>array('normal','hover','active','focus','disabled','readonly','invalid')),'flow'=>array('type'=>array('object','null'),'description'=>'Optional current preview spacing context. Omit when unavailable; default native text uses paragraph relationships.')),'required'=>array('type'),'additionalProperties'=>false);}
    public static function command_schema(){return array('type'=>'object','properties'=>array('selection'=>self::selection_schema(),'edits'=>array('type'=>'array','maxItems'=>24,'items'=>array('type'=>'object','properties'=>array('part'=>array('type'=>'string'),'state'=>array('type'=>'string'),'values'=>array('type'=>'object','maxProperties'=>64,'additionalProperties'=>true,'description'=>'Control IDs and values from get-inspector-controls. No internal paths.')),'required'=>array('part','state','values'),'additionalProperties'=>false))),'required'=>array('selection','edits'),'additionalProperties'=>false);}
    private static function target($type,$style,$part){
        if('form'===$type&&'submit'===$part)return 'button';
        if('form'===$type&&'labels'===$part)return 'form-label';
        if('caption'===$part)return 'caption';
        if('quote'===$type&&'signature'===$part)return 'quote-cite';
        $key=in_array($type,MTS_Group_Styles::FAMILIES,true)?MTS_Group_Styles::target($type,$part):('label'===$part?$type:$type.'-'.$part);
        if($style)$key=(preg_match('/^h[1-6]$/D',$type)?'heading':$key).'--'.$style;
        return $key;
    }
    public static function scope($project,$selection){
        if(!is_array($selection)||array_diff(array_keys($selection),array('type','style','part','state','flow')))return self::error(__( 'Invalid selection.', 'minimal-theme-studio' ));
        $type=$selection['type']??'';$style=$selection['style']??'';$part=$selection['part']??(in_array($type,MTS_Group_Styles::FAMILIES,true)?'container':'label');$state=$selection['state']??'normal';
        if(!is_string($type)||!in_array($type,array_merge(array('body','h1','h2','h3','h4','h5','h6'),MTS_Design::types()),true)||!is_string($style)||strlen($style)>48||!is_string($part)||!is_string($state))return self::error(__( 'Invalid selection.', 'minimal-theme-studio' ));
        $names=array('body'=>__( 'Paragraph', 'minimal-theme-studio' ),'link'=>__( 'Link', 'minimal-theme-studio' ),'button'=>__( 'Button', 'minimal-theme-studio' ),'list'=>__( 'List', 'minimal-theme-studio' ),'ordered-list'=>__( 'Numbered list', 'minimal-theme-studio' ),'separator'=>__( 'Separator', 'minimal-theme-studio' ),'preformatted'=>__( 'Preformatted text', 'minimal-theme-studio' ),'caption'=>__( 'Caption', 'minimal-theme-studio' ));
        $labels=self::parts()[$type]??array('label'=>$names[$type]??strtoupper($type));
        if(in_array($type,MTS_Group_Styles::FAMILIES,true)&&''===$style)return self::error(__( 'Add a style to customize this group.', 'minimal-theme-studio' ));
        if(!isset($labels[$part]))return self::error(__( 'Unknown part. Select the element again.', 'minimal-theme-studio' ));
        $targets=MTS_Theme_Patch::targets($project);$parts=array();
        foreach($labels as $id=>$label){$key=self::target($type,$style,$id);if(!in_array($key,$targets,true))return self::error(__( 'Unknown style. Select the element again.', 'minimal-theme-studio' ));$parts[$id]=array('target'=>$key,'label'=>$label,'states'=>MTS_Theme_Patch::states($key));}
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
        $examples=array();foreach(array('rank'=>array(__( 'rank 7', 'minimal-theme-studio' ),7),'indent'=>array(__( 'indent 24px', 'minimal-theme-studio' ),'24px'),'indicatorHeight'=>array(__( 'indicator 3px', 'minimal-theme-studio' ),'3px'),'after'=>array(__( 'after 24px', 'minimal-theme-studio' ),'24px'))as $control=>$example){
            foreach($parts as $partId=>$part)foreach($part['states']as $state=>$data)if(in_array($control,$data['controls'],true)){$examples[]=array('request'=>$control==='rank'&&$scope['type']==='body'&&!$scope['style']?__( 'rank 0', 'minimal-theme-studio' ):$example[0],'part'=>$partId,'state'=>$state,'values'=>array($control=>$control==='rank'&&$scope['type']==='body'&&!$scope['style']?0:$example[1]));continue 3;}
        }
        $selected=$parts[$scope['part']]['states'][$scope['state']]['controls'];$exampleValues=in_array('rank',$selected,true)?array('rank'=>$scope['type']==='body'&&!$scope['style']?0:7):(in_array('fontWeight',$selected,true)?array('fontWeight'=>'400'):(in_array('radius',$selected,true)?array('radius'=>'8px'):array('text'=>'#1d2327')));
        return array('protocol'=>'inspector-controls-v2','selection'=>array_intersect_key($scope,array_flip(array('type','style','part','state'))),'parts'=>$parts,'controls'=>$controls,'palette'=>$project['design']['palette'],'fonts'=>$fonts,
            'scale'=>array('referencePx'=>$project['scale']['base']*16,'ratio'=>$project['scale']['ratio'],'rankSizesPx'=>array_map(static function($rank)use($project){return MTS_Project::scale_size($project['scale'],$rank)*16;},range(0,8))),
            'shadows'=>array_map(static function($s){return array('value'=>'shadow:'.$s['slug'],'label'=>$s['name']);},$project['design']['shadows']),
            'knownMediaIds'=>array_values(array_unique(array_merge(array(0),MTS_Images::ids($project)))),
            'responseExample'=>array('summary'=>__( 'Settings applied.', 'minimal-theme-studio' ),'edits'=>array(array('part'=>$scope['part'],'state'=>$scope['state'],'values'=>$exampleValues))),
            'examples'=>$examples,
            'rules'=>array('Use ONLY {summary, edits:[{part,state,values:{controlId:value}}]}. Copy control IDs from the chosen part/state controls list. Their label, unit and limits are in controls; part/state specific definitions take precedence. No project paths, style objects, settings or new styles.','Use the selected part/state unless the request explicitly names another. rank is available on text in normal state; numeric rank keeps the scale linked, custom detaches it.','Preserve omitted controls. null clears a local value when accepted. Lengths with px/rem/u are explicit; u means the project grid unit. Bare font sizes and before/after/indent/gap numbers mean reference px. Box numbers use the displayed box unit. Never generate clamp().','before/after use the same contextual ownership as the manual fields. Read scope: shared rhythm or this style. margin is an explicit CSS box override.','Form border colour alone, with fields selected and no explicit part, uses part * and values {borderColor:...}; only existing borders change.','Shared button, caption and signature targets are marked shared. Their default styles also affect the other uses of that target.','Available font IDs, palette references, shadow values and media IDs only. CSS advanced accepts sanitized declarations only, no selector or loading code.','A clear supported request must be applied, even when phrased briefly (rank 7). For ambiguous/unavailable requests return edits [] with a short clarification. Never claim changes for empty edits.'));
    }
    public static function run($request){
        $input=$request->get_json_params();
        if(!get_current_user_id()||!current_user_can('edit_theme_options'))return self::error(__( 'Insufficient permissions.', 'minimal-theme-studio' ));
        if(!is_array($input)||array_diff(array_keys($input),array('project','prompt','selection','edits'))||strlen(wp_json_encode($input))>MTS_Limits::PROJECT_BYTES)return self::error(__( 'Invalid command or command too large.', 'minimal-theme-studio' ));
        if(!is_string($input['prompt']??null)||!trim($input['prompt'])||strlen($input['prompt'])>2000)return self::error(__( 'Enter a command of up to 2,000 bytes.', 'minimal-theme-studio' ));
        $project=MTS_Project::validate($input['project']??null);if(is_wp_error($project))return $project;
        $scope=self::scope($project,$input['selection']??null);if(is_wp_error($scope))return $scope;
        if(array_key_exists('edits',$input))return self::apply($project,$scope,$input['edits']);
        $settings=MTS_Settings::get();
        return MTS_Chat::propose(array('project'=>$project,'prompt'=>$input['prompt'],'mode'=>'element','scope'=>$input['selection'],'selection'=>array('element'=>$scope['element'],'state'=>$scope['state']),
            'provider'=>$settings['provider'],'model'=>$settings['model'],'maxTokens'=>$settings['maxTokens'],'timeout'=>$settings['timeout']));
    }
    public static function response($project,$scope,$raw){
        if(!is_string($raw)||strlen($raw)>16384)return self::error(__( 'AI response is too large or invalid.', 'minimal-theme-studio' ));
        $raw=trim($raw);if(preg_match('/^```(?:json)?\s*([\s\S]*?)\s*```$/D',$raw,$m))$raw=$m[1];
        $data=json_decode($raw,true,16);
        if(!is_array($data)||array_diff(array_keys($data),array('summary','edits'))||!is_string($data['summary']??null)||strlen($data['summary'])>1000||!array_key_exists('edits',$data))return self::error(__( 'AI returned no usable command.', 'minimal-theme-studio' ));
        foreach(is_array($data['edits'])?$data['edits']:array()as $edit)if(isset($edit['style']))return self::error(__( 'Expected an edits list with values and control IDs.', 'minimal-theme-studio' ));
        return self::apply($project,$scope,$data['edits'],sanitize_textarea_field($data['summary']));
    }
    public static function apply($project,$scope,$edits,$summary=''){
        if(!is_array($edits)||count($edits)>24||($edits&&array_keys($edits)!==range(0,count($edits)-1)))return self::error(__( 'Invalid change list.', 'minimal-theme-studio' ));
        if(!$edits)return array('project'=>$project,'changes'=>array(),'changesCount'=>0,'changesTruncated'=>false,'summary'=>$summary?__( 'No changes applied. ', 'minimal-theme-studio' ).$summary:__( 'No changes needed.', 'minimal-theme-studio' ),'selection'=>null,'source'=>'direct');
        // Compatibility for callers using the previous native-style API. Not advertised to the model.
        if(isset($edits[0]['style'])){foreach($edits as $edit)if(isset($edit['values']))return self::error(__( 'Use one command format.', 'minimal-theme-studio' ));return self::apply_legacy($project,$scope,$edits,$summary);}
        $changes=array();$working=$project;$focus=null;$names=array();$result=null;
        foreach($edits as $edit){
            if(!is_array($edit)||array_diff(array_keys($edit),array('part','state','values'))||!is_string($edit['part']??null)||!is_string($edit['state']??null)||!is_array($edit['values']??null))return self::error(__( 'Expected edit fields: part, state, values.', 'minimal-theme-studio' ));
            $part=$edit['part'];$state=$edit['state'];$values=$edit['values'];
            if($part==='*'){
                if($scope['type']!=='form'||$scope['part']!=='label'||array_keys($values)!==array('borderColor'))return self::error(__( 'Specify which part to edit.', 'minimal-theme-studio' ));
                $parts=array();foreach(array('label','choice','group','submit')as $id){$props=MTS_Design::effective($working,$scope['parts'][$id]['target']);$width=$props['borderWidth']??0;foreach($props['borderSides']??array()as $v)if(is_numeric($v))$width=max($width,$v);if($width>0&&in_array($state,$scope['parts'][$id]['states'],true))$parts[]=$id;}
            }else $parts=array($part);
            foreach($parts as $id){
                if(!isset($scope['parts'][$id])||!in_array($state,$scope['parts'][$id]['states'],true))return self::error(__( 'Part or state incompatible with the selection.', 'minimal-theme-studio' ));
                $patch=MTS_Command_Controls::changes($working,$scope,$id,$state,$values);if(is_wp_error($patch))return $patch;
                $changes=MTS_Command_Controls::merge($changes,$patch);$result=MTS_Abilities::prepare_project($project,array('changes'=>$changes));if(is_wp_error($result))return self::error($result->get_error_message());$working=$result['project'];$names[$id]=$scope['parts'][$id]['label'];if($part!=='*')$focus=array('part'=>$id,'state'=>$state);
            }
        }
        if(!$result)$result=array('project'=>$project,'changes'=>array(),'changesCount'=>0,'changesTruncated'=>false);
        $actual=$result['changesCount']?(implode(', ',array_values($names)).__( ' : settings applied.', 'minimal-theme-studio' )):__( 'No changes needed.', 'minimal-theme-studio' );
        $message=$result['changesCount']&&$summary?$summary:$actual;
        if($result['changesCount'])foreach($names as $id=>$label)if($scope['parts'][$id]['target']==='button'&&$scope['type']!=='button'){$message.=__( ' The submit button uses the shared button style.', 'minimal-theme-studio' );break;}
        return $result+array('summary'=>$message,'selection'=>$focus,'source'=>'direct');
    }
    private static function apply_legacy($project,$scope,$edits,$summary=''){
        if(!is_array($edits)||count($edits)>24||($edits&&array_keys($edits)!==range(0,count($edits)-1)))return self::error(__( 'Invalid change list.', 'minimal-theme-studio' ));
        $elements=array();$focus=null;$changed_parts=array();
        foreach($edits as $edit){
            if(!is_array($edit)||array_diff(array_keys($edit),array('part','state','style'))||!is_string($edit['part']??null)||!is_string($edit['state']??null)||!is_array($edit['style']??null))return self::error(__( 'Invalid edit.', 'minimal-theme-studio' ));
            $part=$edit['part'];$state=$edit['state'];$style=$edit['style'];
            // The wildcard is deliberately restricted to a colour-only change to existing form borders.
            if('*'===$part){
                if('form'!==$scope['type']||'label'!==$scope['part']||array_keys($style)!==array('border')||!is_array($style['border'])||array_keys($style['border'])!==array('color'))return self::error(__( 'Specify which part to edit.', 'minimal-theme-studio' ));
                $parts=array();foreach(array('label','choice','group','submit')as $candidate){$key=$scope['parts'][$candidate]['target'];$props=MTS_Design::effective($project,$key);$width=$props['borderWidth']??0;foreach(($props['borderSides']??array())as $side)if(is_numeric($side))$width=max($width,$side);if($width>0&&in_array($state,$scope['parts'][$candidate]['states'],true))$parts[]=$candidate;}
            }else{$parts=array($part);}
            foreach($parts as $id){
                if(!isset($scope['parts'][$id])||!in_array($state,$scope['parts'][$id]['states'],true))return self::error(__( 'Part or state incompatible with the selected element.', 'minimal-theme-studio' ));
                $key=$scope['parts'][$id]['target'];$valid=rest_validate_value_from_schema($style,MTS_Theme_Patch::schema($key,$project)['styleSchema'],'command.style');if(is_wp_error($valid))return self::error($valid->get_error_message());
                // State nesting would bypass the explicit scope/state envelope.
                foreach(array_keys($style)as $group)if(!in_array($group,array('typography','color','border','spacing','shadow'),true))return self::error(__( 'Unknown command property.', 'minimal-theme-studio' ));
                $elements[$key][$state]=array_replace_recursive($elements[$key][$state]??array(),$style);$changed_parts[$id]=$scope['parts'][$id]['label'];
                if('*'!==$part)$focus=array('part'=>$id,'state'=>$state);
            }
        }
        $result=MTS_Abilities::prepare_project($project,$elements?array('studio'=>array('elements'=>$elements)):array('theme'=>array()));if(is_wp_error($result))return self::error($result->get_error_message());
        if(!$summary)$summary=$result['changesCount']?(implode(', ',array_values($changed_parts)).__( ' : settings applied.', 'minimal-theme-studio' )):__( 'No changes needed.', 'minimal-theme-studio' );
        return $result+array('summary'=>$summary,'selection'=>$focus,'source'=>'direct');
    }
}
