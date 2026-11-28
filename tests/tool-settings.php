<?php
require getenv('WP_ROOT').'/wp-load.php';require __DIR__.'/chat-provider-fixture.php';
$n=0;function settings_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);$n++;echo "PASS $label\n";}
$old=get_option(MTS_Settings::OPTION,null);$user=get_current_user_id();$id=wp_create_user('mts-settings-'.wp_generate_password(8,false),'temporary');$admin=wp_create_user('mts-settings-admin-'.wp_generate_password(8,false),'temporary');(new WP_User($admin))->set_role('administrator');
try{
 $req=new WP_REST_Request('POST','/minimal-theme-studio/v1/tool-settings');$req->set_header('Content-Type','application/json');$value=array('provider'=>'mts-test-text','model'=>'test-model','maxTokens'=>4096,'timeout'=>60);$req->set_body(wp_json_encode($value));
 wp_set_current_user(0);settings_check(rest_do_request($req)->get_status()>=400,'Anonymous settings write denied');
 wp_set_current_user($id);(new WP_User($id))->add_cap('edit_theme_options');settings_check(rest_do_request($req)->get_status()===403,'Theme editor cannot configure site settings');
 wp_set_current_user($admin);$r=rest_do_request($req);settings_check($r->get_status()===200&&MTS_Settings::get()===$value,'Admin saves site preferences');settings_check(MTS_Chat::status()['defaults']===$value,'Chat discovers saved preferences');settings_check(!isset(MTS_Project::defaults()['maxTokens']),'Preferences excluded from theme project');
 foreach(array(array('maxTokens',99999),array('timeout',999),array('provider','missing'),array('model',array()))as $bad){$v=$value;$v[$bad[0]]=$bad[1];$req->set_body(wp_json_encode($v));settings_check(rest_do_request($req)->get_status()===400,'Invalid preferences rejected');}
 settings_check(MTS_Settings::get()===$value,'Invalid writes preserve settings');echo "$n tool settings checks passed.\n";
}finally{if(null===$old)delete_option(MTS_Settings::OPTION);else update_option(MTS_Settings::OPTION,$old);require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($id);wp_delete_user($admin);wp_set_current_user($user);}
