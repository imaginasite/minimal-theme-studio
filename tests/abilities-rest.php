<?php
/** Disposable WP 6.9+ only: native REST ability execution and settings permissions. */
require getenv('WP_ROOT').'/wp-load.php';
$previous=get_option(MTS_Abilities::OPTION,null);$old=get_current_user_id();$id=wp_create_user('mts-ai-rest-'.wp_generate_password(8,false),'temporary');(new WP_User($id))->add_cap('edit_theme_options');$n=0;
function rest_ai_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;echo "PASS $label\n";}
function ai_request($name,$input,$method='GET'){
 $r=new WP_REST_Request($method,'/wp-abilities/v1/abilities/minimal-theme-studio/'.$name.'/run');
 if($method==='GET')$r->set_query_params(array('input'=>$input));else{$r->set_header('Content-Type','application/json');$r->set_body(wp_json_encode(array('input'=>$input)));}
 return rest_do_request($r);
}
try{
 update_option(MTS_Abilities::OPTION,true);wp_set_current_user($id);
 $r=ai_request('get-capabilities',array());rest_ai_check($r->get_status()===200&&isset($r->get_data()['units']),'Native REST catalogue');
 $r=ai_request('create-project',array('name'=>'REST draft'),'POST');rest_ai_check($r->get_status()===200,'Native REST creates draft');$record=$r->get_data();
 $detail=ai_request('get-parameter-schema',array('project_id'=>$record['id'],'path'=>'design.styles.list.normal.indent'));rest_ai_check($detail->get_status()===200&&$detail->get_data()['schema']['maximum']===8,'Native REST focused parameter schema');
 $input=array('project_id'=>$record['id'],'revision'=>1,'changes'=>array('scale'=>array('ratio'=>1.125)));
 $r=ai_request('preview-changes',$input);rest_ai_check($r->get_status()===200&&!$r->get_data()['saved'],'Native REST proposal is read-only');
 $r=ai_request('update-project',$input,'POST');rest_ai_check($r->get_status()===200&&$r->get_data()['revision']===2,'Native REST saves draft');
 $r=ai_request('update-project',$input,'POST');rest_ai_check($r->get_status()===409,'Native REST stale revision conflict');
 $r=ai_request('update-project',$input,'GET');rest_ai_check($r->get_status()===405,'GET cannot perform writes');
 $r=new WP_REST_Request('POST','/minimal-theme-studio/v1/ai-settings');$r->set_header('Content-Type','application/json');$r->set_body('{"enabled":false}');
 rest_ai_check(rest_do_request($r)->get_status()===403,'Theme editor cannot change site-wide exposure');
 wp_set_current_user(get_users(array('role'=>'administrator','number'=>1))[0]->ID);rest_ai_check(rest_do_request($r)->get_status()===200,'Administrator can disable exposure');
 wp_set_current_user($id);rest_ai_check(ai_request('get-capabilities',array())->get_status()===403,'Existing endpoint denies access after disable');
 wp_set_current_user(0);rest_ai_check(ai_request('get-capabilities',array())->get_status()>=400,'Anonymous REST denied');
 echo "$n REST ability checks passed.\n";
}finally{if(null===$previous)delete_option(MTS_Abilities::OPTION);else update_option(MTS_Abilities::OPTION,$previous);require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($id);wp_set_current_user($old);}
