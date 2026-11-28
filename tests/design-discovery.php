<?php
require getenv('WP_ROOT').'/wp-load.php';$n=0;function discovery_check($ok,$msg){global $n;if(!$ok)throw new RuntimeException($msg);++$n;}
$old=get_current_user_id();$old_enabled=get_option(MTS_Abilities::OPTION,null);$user=wp_create_user('mts-discover-'.wp_generate_password(8,false),'temporary');(new WP_User($user))->add_cap('edit_theme_options');
try{
 wp_set_current_user($user);update_option(MTS_Abilities::OPTION,true);
 $record=MTS_Projects::create('Discovery');$id=$record['id'];
 $overview=wp_get_ability('minimal-theme-studio/get-design-overview')->execute(array('project_id'=>$id));
 discovery_check(!is_wp_error($overview)&&isset($overview['targets'],$overview['studioControlsSchema'])&&$overview['revision']===1,'Native overview ability');
 $schema=wp_get_ability('minimal-theme-studio/get-element-schema')->execute(array('project_id'=>$id,'element'=>'tabs-panel'));
 discovery_check(!is_wp_error($schema)&&$schema['states']===array('normal'),'Native per-element schema');
 $data=json_decode('{"project_id":"","revision":1,"theme":{"styles":{"elements":{"button":{"typography":{"fontSize":"14px"}}}}}}',true);$data['project_id']=$id;
 $preview=wp_get_ability('minimal-theme-studio/preview-changes')->execute($data);discovery_check(!is_wp_error($preview)&&!$preview['saved'],'Existing ability accepts native protocol');
 discovery_check(MTS_Projects::open($id)['revision']===1,'Preview did not write');
 $saved=wp_get_ability('minimal-theme-studio/update-project')->execute($data);discovery_check(!is_wp_error($saved)&&$saved['revision']===2,'Existing update ability persists native protocol');
 discovery_check(is_wp_error(wp_get_ability('minimal-theme-studio/update-project')->execute($data)),'Native protocol retains revision protection');
 $data['revision']=2;$data['changes']=array();discovery_check(is_wp_error(wp_get_ability('minimal-theme-studio/preview-changes')->execute($data)),'Mixed native/legacy protocol rejected');
 $project=MTS_Projects::open($id)['project'];
 $r=MTS_Chat::response($project,'{"summary":"Petits boutons","theme":{"styles":{"elements":{"button":{"spacing":{"padding":"8px"}}}}}}');
 discovery_check(!is_wp_error($r)&&$r['changesCount']>0,'Chat consumes native protocol');
 $r=MTS_Chat::response($project,'{"summary":"Quel fond ?","theme":{}}');discovery_check(!is_wp_error($r)&&$r['changesCount']===0,'Native clarification supported');
 $r=MTS_Chat::response($project,'{"summary":"Ancien client","changes":{}}');discovery_check(!is_wp_error($r),'Legacy chat proposal preserved');
 $request=new WP_REST_Request('GET','/wp-abilities/v1/abilities/minimal-theme-studio/get-element-schema/run');$request->set_query_params(array('input'=>array('project_id'=>$id,'element'=>'button')));
 discovery_check(rest_do_request($request)->get_status()===200,'Native schema REST discovery');
 echo "$n discovery checks passed.\n";
}finally{if(null===$old_enabled)delete_option(MTS_Abilities::OPTION);else update_option(MTS_Abilities::OPTION,$old_enabled);require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($user);wp_set_current_user($old);}
