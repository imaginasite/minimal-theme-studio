<?php
/** Optional, authenticated project tools. No installation, activation or deletion abilities. */
if(!defined('ABSPATH')){exit;}
class MTS_Abilities {
    const OPTION='mts_ai_enabled';
    const NS='minimal-theme-studio/';
    public static function boot(){
        add_action('wp_abilities_api_categories_init',array(__CLASS__,'category'));
        add_action('wp_abilities_api_init',array(__CLASS__,'register'));
    }
    public static function enabled(){return (bool)get_option(self::OPTION,false);}
    public static function status(){
        return array('available'=>function_exists('wp_register_ability'),'enabled'=>self::enabled(),'mcp'=>class_exists('WP\\MCP\\Core\\McpAdapter'),'endpoint'=>rest_url('mcp/mcp-adapter-default-server'),'canConfigure'=>current_user_can('manage_options'),'abilities'=>array_keys(self::definitions()));
    }
    public static function settings($request){
        if(!current_user_can('manage_options'))return self::error(__( 'Insufficient permissions.', 'minimal-theme-studio' ),403);
        $input=$request->get_json_params();
        if(!is_array($input)||array_keys($input)!==array('enabled')||!is_bool($input['enabled']))return self::error(__( 'Invalid connection setting.', 'minimal-theme-studio' ));
        update_option(self::OPTION,$input['enabled'],false);return self::status();
    }
    private static function error($message,$status=400){return new WP_Error('mts_ability',$message,array('status'=>$status));}
    public static function category(){
        if(function_exists('wp_register_ability_category')){
            wp_register_ability_category('minimal-theme-studio',array('label'=>'Minimal Theme Studio','description'=>__( 'Design and validate block theme projects.', 'minimal-theme-studio' )));
        }
    }
    private static function object_schema($properties=array(),$required=array()){
        return array('type'=>$properties?'object':array('object','null'),'properties'=>$properties,'required'=>$required,'additionalProperties'=>false);
    }
    private static function value_schema($value){
        if(is_array($value)){
            $properties=array();foreach($value as $key=>$child){$properties[$key]=self::value_schema($child);}
            return array('type'=>'object','properties'=>$properties,'additionalProperties'=>false);
        }
        if(null===$value)return array('type'=>array('number','null'));
        return array('type'=>is_bool($value)?'boolean':(is_numeric($value)&&!is_string($value)?'number':'string'));
    }
    private static function profiles(){return array(
        'composition'=>array('typography'=>'stable','spacing'=>'stable','content'=>'stable','linkContentTypography'=>false),
        'lecture'=>array('typography'=>'all','spacing'=>'follow','content'=>'follow','linkContentTypography'=>true),
        'mixte'=>array('typography'=>'titles','spacing'=>'follow','content'=>'stable','linkContentTypography'=>false));}
    private static function definitions(){
        $id=array('type'=>'string','pattern'=>'^[a-z0-9-]{1,48}$','description'=>__( 'ID returned by list-projects. Only projects for the current account and site.', 'minimal-theme-studio' ));
        $revision=array('type'=>'integer','minimum'=>1,'description'=>__( 'Exact revision returned by get-project. Read again after a conflict.', 'minimal-theme-studio' ));
        $name=array('type'=>'string','minLength'=>1,'maxLength'=>160,'description'=>__( 'Theme name (up to 160 bytes).', 'minimal-theme-studio' ));
        $chart=array('type'=>'string','enum'=>array_keys(MTS_Charts::catalogue()),'description'=>__( 'Optional: apply this preset before the changes. Resets styles as in Studio.', 'minimal-theme-studio' ));
        $properties=array();$defaults=MTS_Project::defaults();
        $units=array('scale'=>__( 'base in rem (1 = 16 px), unitless ratio. Recalculates linked sizes.', 'minimal-theme-studio' ), 'typography'=>__( 'body, h1…h6: size in rem, lineHeight multiplier, integer rank 0–8, scaleLinked boolean, font ID. A size on its own becomes custom.', 'minimal-theme-studio' ), 'grid'=>__( 'base in px (4–32), linked is a boolean.', 'minimal-theme-studio' ), 'layout'=>__( 'Dimensions use grid units. See get-capabilities and get-project.', 'minimal-theme-studio' ), 'design'=>__( 'Palette and styles. Arrays are replaced in full and objects are merged. Use keys and units from get-project.', 'minimal-theme-studio' ), 'adaptation'=>__( 'Bounds in px, numeric factors (1.25 = 125%). Linking synchronizes the text and content factors.', 'minimal-theme-studio' ), 'spacing'=>__( 'Spacing in grid units.', 'minimal-theme-studio' ), 'headingGaps'=>__( 'Before and after spacing in grid units. null restores the global rhythm.', 'minimal-theme-studio' ), 'relations'=>__( 'Relational spacing in grid units.', 'minimal-theme-studio' ));
        foreach(array('name','defaultFont','headingFont','hierarchy','rhythmMode','scale','typography','grid','layout','design','adaptation','spacing','headingGaps','relations','editorOptions','motion','siteBackground','globalStyles')as $key){
            $properties[$key]=self::value_schema($defaults[$key]);$properties[$key]['description']=$units[$key]??__( 'Project value. See get-project and get-capabilities.', 'minimal-theme-studio' );
        }
        $properties['siteBackground']=MTS_Background::schema();$properties['globalStyles']=MTS_Global_Styles::schema();
        $properties['adaptation']['properties']['profile']['enum']=array_keys(self::profiles());
        $properties['rhythmMode']['enum']=array('recommended','custom');
        $properties['rhythmMode']['description']='Spacing rhythm only: recommended computes suggested gaps; custom keeps explicit gaps. Responsive behaviour belongs to adaptation, never rhythmMode.';
        foreach(array('typography'=>array('stable','titles','all'),'spacing'=>array('stable','follow'),'content'=>array('stable','follow'))as $field=>$choices)$properties['adaptation']['properties'][$field]['enum']=$choices;
        foreach(array('minViewport'=>array(240,2400),'maxViewport'=>array(400,4000),'minScale'=>array(.75,1),'maxScale'=>array(1,1.5),'contentMinScale'=>array(.75,1),'contentMaxScale'=>array(1,1.5))as $field=>$range){$properties['adaptation']['properties'][$field]['minimum']=$range[0];$properties['adaptation']['properties'][$field]['maximum']=$range[1];}

        $properties['adaptation']['properties']['profile']['description']=__( 'Apply the profile as in Studio, then apply the other explicit fields. Resets the bounds to the profile values.', 'minimal-theme-studio' );
        foreach($properties['headingGaps']['properties']as &$gap_schema){foreach(array('before','after')as $side)$gap_schema['properties'][$side]=array('type'=>array('number','null'));}unset($gap_schema);
        $design_properties=array();foreach($defaults['design']as $key=>$v){$design_properties[$key]=array('type'=>in_array($key,array('palette','shadows','listStyles','buttonStyles','separatorStyles','canvas','textExamples','articleOrder'),true)?'array':'object');}
        $properties['design']=array('type'=>'object','properties'=>$design_properties,'additionalProperties'=>false,'description'=>$units['design']);
        $properties=MTS_Parameter_Schema::extend($properties);
        $changes=array('type'=>'object','properties'=>$properties,'additionalProperties'=>false,'description'=>__( 'Partial update. Objects merge recursively, arrays are replaced, and null is kept where supported. Missing fields are preserved. Arbitrary PHP and CSS selectors are unsupported.', 'minimal-theme-studio' ));
        $edit=self::object_schema(array('project_id'=>$id,'revision'=>$revision,'changes'=>$changes,'theme'=>array('type'=>'object','description'=>'Supported native theme.json fragment. Discover via get-design-overview and get-element-schema.'),'studio'=>array('type'=>'object','description'=>'Studio-only grid, scale, adaptation and explicit element states. Never mix with changes.'),'chart'=>$chart,'command'=>MTS_Commands::command_schema()),array('project_id','revision'));
        $edit['anyOf']=array(array('required'=>array('changes')),array('required'=>array('theme')),array('required'=>array('studio')),array('required'=>array('command')));
        return array(
            'get-inspector-controls'=>array(__( 'Read inspector controls', 'minimal-theme-studio' ),__( 'To edit an element, read its control labels, values, units, and limits, then use command in preview-changes or update-project. Use the control IDs directly.', 'minimal-theme-studio' ),self::object_schema(array('project_id'=>$id,'selection'=>MTS_Commands::selection_schema()),array('project_id','selection')),true),
            'get-design-overview'=>array(__( 'Explore the design', 'minimal-theme-studio' ),__( 'Read a compact summary and the WordPress project protocol before requesting an element schema.', 'minimal-theme-studio' ),self::object_schema(array('project_id'=>$id),array('project_id')),true),
            'get-parameter-schema'=>array(__( 'Describe a parameter', 'minimal-theme-studio' ),__( 'Targeted schema and current value for any design setting, including effects, variants, and media.', 'minimal-theme-studio' ),self::object_schema(array('project_id'=>$id,'path'=>array('type'=>'string','maxLength'=>200)),array('project_id','path')),true),
            'get-element-schema'=>array(__( 'Describe an element', 'minimal-theme-studio' ),__( 'Supported properties, units, states, current values, and an example for a Studio target. See get-design-overview for targets.', 'minimal-theme-studio' ),self::object_schema(array('project_id'=>$id,'element'=>array('type'=>'string','maxLength'=>100)),array('project_id','element')),true),
            'get-capabilities'=>array(__( 'Read Studio capabilities', 'minimal-theme-studio' ),__( 'Read the presets, fonts, units, and limits before preparing a project.', 'minimal-theme-studio' ),self::object_schema(),true),
            'list-projects'=>array(__( 'List projects', 'minimal-theme-studio' ),__( 'List projects available to the connected account on this site.', 'minimal-theme-studio' ),self::object_schema(),true),
            'get-project'=>array(__( 'Read a project', 'minimal-theme-studio' ),__( 'Read its full settings and revision before suggesting changes.', 'minimal-theme-studio' ),self::object_schema(array('project_id'=>$id),array('project_id')),true),
            'create-project'=>array(__( 'Create a project', 'minimal-theme-studio' ),__( 'Create an independent project. The active theme is unchanged.', 'minimal-theme-studio' ),self::object_schema(array('name'=>$name,'chart'=>$chart),array('name')),false),
            'duplicate-project'=>array(__( 'Duplicate a project', 'minimal-theme-studio' ),__( 'Create an independent copy of the project at the requested revision.', 'minimal-theme-studio' ),self::object_schema(array('project_id'=>$id,'revision'=>$revision,'name'=>$name),array('project_id','revision','name')),false),
            'preview-changes'=>array(__( 'Prepare changes', 'minimal-theme-studio' ),__( 'Validate a proposal and summarize the differences without saving. The result contains settings only.', 'minimal-theme-studio' ), $edit,true),
            'update-project'=>array(__( 'Save changes', 'minimal-theme-studio' ),__( 'Validate and save all project changes in one operation. Only use this when the user requests changes. Read the revision again after each save.', 'minimal-theme-studio' ), $edit,false),
        );
    }
    public static function register(){
        if(!function_exists('wp_register_ability')){return;}
        foreach(self::definitions()as $name=>$d){
            wp_register_ability(self::NS.$name,array('label'=>$d[0],'description'=>$d[1],'category'=>'minimal-theme-studio','input_schema'=>$d[2],
                'output_schema'=>array('type'=>'object','additionalProperties'=>true),
                'permission_callback'=>array(__CLASS__,'permission'),
                'execute_callback'=>static function($input=array())use($name){return self::execute($name,$input);},
                'meta'=>array('public'=>self::enabled(),'show_in_rest'=>self::enabled(),'mcp'=>array('public'=>self::enabled()),'annotations'=>array('readonly'=>$d[3],'destructive'=>'update-project'===$name,'idempotent'=>$d[3]))));
        }
    }
    public static function permission($input=array()){
        if(!self::enabled()||!get_current_user_id()||!current_user_can('edit_theme_options'))return self::error(__( 'AI connection disabled or insufficient permissions.', 'minimal-theme-studio' ),403);
        if(strlen(wp_json_encode($input))>MTS_Limits::PROJECT_BYTES)return MTS_Limits::error(__( 'Request too large. The limit is 1 MB.', 'minimal-theme-studio' ));
        return true;
    }
    public static function execute($name,$input=array()){
        $allowed=self::permission($input);if(is_wp_error($allowed))return $allowed;
        $definitions=self::definitions();if(!isset($definitions[$name]))return self::error(__( 'Unknown action.', 'minimal-theme-studio' ));
        $valid=rest_validate_value_from_schema($input,$definitions[$name][2],'input');if(is_wp_error($valid))return $valid;
        if('get-capabilities'===$name)return self::capabilities();
        if('list-projects'===$name)return array('projects'=>MTS_Projects::listing());
        if('create-project'===$name){
            $p=MTS_Charts::apply(MTS_Project::defaults(),$input['chart']??'standard');if(is_wp_error($p))return $p;
            return MTS_Projects::create($input['name'],$p);
        }
        $record=MTS_Projects::open($input['project_id']);if(is_wp_error($record))return $record;
        if('get-project'===$name)return $record;
        if('get-design-overview'===$name)return array('id'=>$record['id'],'revision'=>$record['revision'])+MTS_Theme_Patch::overview($record['project']);
        if('get-parameter-schema'===$name)return MTS_Parameter_Schema::read($record['project'],$input['path'],self::changes_schema());
        if('get-inspector-controls'===$name){$scope=MTS_Commands::scope($record['project'],$input['selection']);if(is_wp_error($scope))return $scope;$catalogue=MTS_Commands::context($record['project'],$scope);return array('id'=>$record['id'],'revision'=>$record['revision'])+$catalogue+array('previewExample'=>array('project_id'=>$record['id'],'revision'=>$record['revision'],'command'=>array('selection'=>$input['selection'],'edits'=>$catalogue['responseExample']['edits'])));}
        if('get-element-schema'===$name)return MTS_Theme_Patch::schema($input['element'],$record['project']);
        if($record['revision']!==$input['revision'])return self::error(__( 'This project has changed. Read it again before continuing.', 'minimal-theme-studio' ),409);
        if('duplicate-project'===$name)return MTS_Projects::create($input['name'],$record['project']);
        $project=self::propose($record['project'],$input);if(is_wp_error($project))return $project;
        $diff=array();self::diff($record['project'],$project,'',$diff);
        $result=array('id'=>$record['id'],'revision'=>$record['revision'],'project'=>$project,'changes'=>array_slice($diff,0,200),'changesCount'=>count($diff),'changesTruncated'=>count($diff)>200,'saved'=>false);
        if('preview-changes'===$name)return $result;
        if(!$diff){$result['saved']=true;return $result;}
        $saved=MTS_Projects::save($record['id'],$project,$record['revision']);if(is_wp_error($saved))return $saved;
        return array_replace($result,$saved,array('saved'=>true));
    }
    public static function adaptation_profiles(){return self::profiles();}
    public static function changes_schema(){return self::definitions()['update-project'][2]['properties']['changes'];}
    public static function studio_schema(){
        $properties=self::definitions()['update-project'][2]['properties']['changes']['properties'];
        $properties=array_intersect_key($properties,array_flip(array('grid','scale','hierarchy','layout','adaptation','rhythmMode','relations','headingGaps','defaultFont','headingFont','motion','siteBackground','globalStyles')));
        $ranks=array();foreach(MTS_Hierarchy::ranks()as $tag=>$unused)$ranks[$tag]=array('type'=>'integer','minimum'=>0,'maximum'=>'body'===$tag?0:8);$properties['ranks']=array('type'=>'object','properties'=>$ranks,'additionalProperties'=>false,'description'=>'Assign scale ranks to body or h1…h6. Studio computes sizes; body rank is always zero.');
        $fonts=array_keys(MTS_Project::fonts());
        $properties['defaultFont']['enum']=$fonts;$properties['headingFont']['enum']=array_merge(array('inherit'),$fonts);
        $properties['defaultFont']['description']='Theme default font: choose an exact key from overview.fonts, not a display label. Only locally available families; no font downloads.';
        $properties['headingFont']['description']='Heading default font: exact key from overview.fonts, or inherit to follow defaultFont. Individual heading overrides remain in effect.';
        $properties['hierarchy']['enum']=array_keys(MTS_Hierarchy::catalogue());$properties['rhythmMode']['enum']=array('recommended','custom');
        $properties['createStyles']=MTS_Theme_Patch::creation_schema();
        return array('type'=>'object','properties'=>$properties,'additionalProperties'=>false);
    }
    public static function capabilities(){
        return array('scope'=>array('editable'=>'All persisted project design parameters.','previewOnly'=>array('viewport','guide visibility and offset','selection','inspector tabs','undo history'),'excluded'=>'AI provider credentials, permissions, theme activation and destructive site operations are not project parameters.'),'version'=>MTS_VERSION,'charts'=>MTS_Charts::catalogue(),'fonts'=>MTS_Project::fonts(),'hierarchies'=>MTS_Hierarchy::catalogue(),'adaptationProfiles'=>self::profiles(),'defaults'=>MTS_Project::defaults(),'changesSchema'=>self::definitions()['update-project'][2]['properties']['changes'],
            'styleProperties'=>array('ranges'=>MTS_Design::ranges(),'effects'=>MTS_Effects::properties(),'images'=>MTS_Images::properties(),'elements'=>MTS_Elements::properties(),'colorReference'=>'palette:slug, or a custom color accepted by the project model','states'=>array('normal','hover','active','focus','disabled','readonly','invalid'),'null'=>'Clear a supported local style property to use its fallback.'),
            'limits'=>array('projectBytes'=>MTS_Limits::PROJECT_BYTES,'cssBytes'=>MTS_Limits::CSS_BYTES,'projects'=>MTS_Projects::MAX_PROJECTS),
            'units'=>array('referenceRootPx'=>16,'scale.base'=>'rem','typography.size'=>'rem','typography.lineHeight'=>'multiplier','grid.base'=>'px','layout'=>'grid units (value × grid.base px)','spacing'=>'grid units','design'=>'Read per-property unit fields in project; letterSpacing is px.','adaptation.scales'=>'factors, 1.25 = 125 %'),
            'designDiscovery'=>array('overview'=>self::NS.'get-design-overview','element'=>self::NS.'get-element-schema','parameter'=>self::NS.'get-parameter-schema','inspector'=>self::NS.'get-inspector-controls','proposalFormats'=>array('inspector command (preferred for selected elements)','legacy changes','native theme + studio')),'workflow'=>array('Read get-project and retain revision.','Use preview-changes to inspect normalized changes.','update-project persists only the draft, never the live theme.','Objects merge, lists replace, null is explicit. No arbitrary deletion of keys.','A separate WordPress account has separate projects. Reopen Studio after an external save; stale UI saves are rejected.'));
    }
    /** Shared proposal engine for the local chat; external exposure stays independently gated. */
    public static function prepare_project($project,$input){
        $project=MTS_Project::validate($project);if(is_wp_error($project))return $project;
        $schema=self::definitions()['preview-changes'][2];unset($schema['properties']['project_id'],$schema['properties']['revision']);$schema['required']=array();
        $valid=rest_validate_value_from_schema($input,$schema,'proposal');if(is_wp_error($valid))return $valid;
        $next=self::propose($project,$input);if(is_wp_error($next))return $next;
        $diff=array();self::diff($project,$next,'',$diff);
        return array('project'=>$next,'changes'=>array_slice($diff,0,200),'changesCount'=>count($diff),'changesTruncated'=>count($diff)>200);
    }
    private static function is_list($value){return is_array($value)&&(!$value||array_keys($value)===range(0,count($value)-1));}
    private static function merge($base,$patch,$depth=0){
        if($depth>24)return self::error(__( 'Changes are nested too deeply.', 'minimal-theme-studio' ));
        foreach($patch as $key=>$value){
            if(in_array((string)$key,array('__proto__','constructor','prototype'),true))return self::error(__( 'Change key is not allowed.', 'minimal-theme-studio' ));
            if($key==='textSelections'&&is_array($value)&&isset($base[$key])&&is_array($base[$key])){$base[$key]=array_replace($base[$key],$value);continue;}
            if(is_array($value)&&(!self::is_list($value)||!$value)&&isset($base[$key])&&is_array($base[$key])&&!self::is_list($base[$key])){
                $next=self::merge($base[$key],$value,$depth+1);if(is_wp_error($next))return $next;$base[$key]=$next;
            }else{$base[$key]=$value;}
        }return $base;
    }
    private static function propose($original,$input){
        if(array_key_exists('command',$input)){
            foreach(array('changes','theme','studio','chart')as $field)if(array_key_exists($field,$input))return self::error(__( 'Keep command separate from other proposal formats.', 'minimal-theme-studio' ));
            $scope=MTS_Commands::scope($original,$input['command']['selection']);if(is_wp_error($scope))return $scope;$result=MTS_Commands::apply($original,$scope,$input['command']['edits']);return is_wp_error($result)?$result:$result['project'];
        }
        $base=isset($input['chart'])?MTS_Charts::apply($original,$input['chart']):$original;if(is_wp_error($base))return $base;
        if(array_key_exists('changes',$input)&&(array_key_exists('theme',$input)||array_key_exists('studio',$input)))return self::error(__( 'Keep changes separate from theme/studio.', 'minimal-theme-studio' ));
        $changes=$input['changes']??MTS_Theme_Patch::translate($base,$input['theme']??array(),$input['studio']??array());if(is_wp_error($changes))return $changes;
        if(isset($changes['adaptation']['profile'])){
            $profile=$changes['adaptation']['profile'];
            $base['adaptation']=array_replace(MTS_Adaptation::defaults(),self::profiles()[$profile],array('profile'=>$profile,'forceWordPressTypography'=>MTS_Adaptation::value($base)['forceWordPressTypography']));$base['layout']['fluid']=true;
        }
        $p=self::merge($base,$changes);if(is_wp_error($p))return $p;
        foreach($changes['typography']??array()as $tag=>$change){
            if(array_key_exists('size',$change)&&!array_key_exists('scaleLinked',$change))$p['typography'][$tag]['scaleLinked']=false;
        }
        foreach($changes['spacing']??array()as $tag=>$change)if(array_key_exists('after',$change)&&!array_key_exists('override',$change))$p['spacing'][$tag]['override']=true;
        $a=$p['adaptation'];$ac=$changes['adaptation']??array();
        if(isset($ac['typography'])&&!isset($ac['spacing']))$a['spacing']='stable'===$ac['typography']?'stable':'follow';
        if(true===($ac['linkContentTypography']??null)){
            if(!isset($ac['content']))$a['content']='follow';
            if(!isset($ac['typography'])&&'stable'===$a['typography']){$a['typography']='all';if(!isset($ac['spacing']))$a['spacing']='follow';}
        }elseif('stable'===$a['typography']||'stable'===$a['content'])$a['linkContentTypography']=false;
        if($a['linkContentTypography'])foreach(array('minScale'=>'contentMinScale','maxScale'=>'contentMaxScale')as $text=>$content){
            if(array_key_exists($content,$ac)&&!array_key_exists($text,$ac))$a[$text]=$a[$content];
            elseif(!array_key_exists($content,$ac))$a[$content]=$a[$text];
        }
        $p['adaptation']=$a;
        if(isset($changes['relations'])||isset($changes['headingGaps'])||isset($changes['spacing']))$p['rhythmMode']='custom';
        // Validate types/ranges before invoking dependent calculators.
        $p=MTS_Project::validate($p);if(is_wp_error($p))return $p;
        if(isset($changes['hierarchy'])){
            $p=MTS_Hierarchy::apply($p,$p['hierarchy']);if(is_wp_error($p))return $p;
            // Explicit per-element choices in the same proposal take precedence.
            if(!empty($changes['typography'])){$p=self::merge($p,array('typography'=>$changes['typography']));if(is_wp_error($p))return $p;}
            foreach($changes['typography']??array()as $tag=>$change)if(array_key_exists('size',$change)&&!array_key_exists('scaleLinked',$change))$p['typography'][$tag]['scaleLinked']=false;
            $p=MTS_Project::validate($p);if(is_wp_error($p))return $p;
        }
        foreach($p['typography']as &$type){if($type['scaleLinked'])$type['size']=MTS_Project::scale_size($p['scale'],$type['rank']);}unset($type);
        if('recommended'===$p['rhythmMode']&&!isset($changes['relations'])&&!isset($changes['headingGaps']))$p=MTS_Project::apply_recommended($p);
        if(isset($changes['relations'])||isset($changes['headingGaps'])||isset($changes['spacing']))$p['rhythmMode']='custom';
        $p=MTS_Project::validate($p);if(is_wp_error($p))return $p;
        $fonts=MTS_Fonts::prepare($p,'export');if(is_wp_error($fonts))return $fonts;
        $images=MTS_Images::prepare($p,'export');if(is_wp_error($images))return $images;
        return $p;
    }
    private static function diff($before,$after,$path,&$out){
        if($before===$after)return;
        if(is_array($before)&&is_array($after)){
            foreach(array_unique(array_merge(array_keys($before),array_keys($after)))as $key){self::diff($before[$key]??null,$after[$key]??null,$path===''?(string)$key:$path.'.'.$key,$out);}return;
        }
        $out[]=array('path'=>$path,'before'=>is_string($before)&&strlen($before)>500?substr($before,0,500).'…':$before,'after'=>is_string($after)&&strlen($after)>500?substr($after,0,500).'…':$after);
    }
}
