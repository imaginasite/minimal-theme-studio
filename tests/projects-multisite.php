<?php
/** Disposable multisite only. WP_ROOT=/path/to/network php tests/projects-multisite.php */
require getenv('WP_ROOT').'/wp-load.php';
if(!is_multisite()){fwrite(STDERR,"A disposable multisite is required.\n");exit(1);}
$n=0;function network_check($ok,$message){global $n;if(!$ok)throw new RuntimeException($message);++$n;}
add_filter('pre_wp_mail','__return_true');
$original=get_current_blog_id();$old_user=get_current_user_id();switch_to_blog(get_main_site_id());
$user=wp_create_user('mts-network-'.wp_generate_password(8,false),'temporary');wp_set_current_user($user);
$network=get_network();$sub=wpmu_create_blog($network->domain,'/mts-audit-'.strtolower(wp_generate_password(8,false,false)).'/','Audit',$user,array(),$network->id);
if(is_wp_error($sub))throw new RuntimeException($sub->get_error_message());
try{
 $p=MTS_Project::defaults();$p['name']='Ancien projet réseau';$record=array('project'=>$p,'updated'=>gmdate('c'),'revision'=>1);
 add_user_meta($user,MTS_Projects::PREFIX.'old-network',wp_slash($record),true);
 update_user_meta($user,'mts_projects_migrated',1);
 // Visiting the subsite first must not claim or copy the unscoped records.
 switch_to_blog($sub);
 network_check(MTS_Projects::listing()===array(),'No shared legacy project on subsite');
 $local=MTS_Projects::create('Projet sous-site');network_check(!is_wp_error($local),'Create subsite project');
 restore_current_blog();
 $list=MTS_Projects::listing();network_check(count($list)===1&&$list[0]['id']==='old-network','Legacy visible only on main site');
 network_check(is_wp_error(MTS_Projects::open($local['id'])),'Main site cannot open subsite project');
 $main=MTS_Projects::create('Projet principal');network_check(!is_wp_error($main),'Create main project');
 network_check(get_user_meta($user,MTS_Projects::PREFIX.'old-network',true)===$record,'Original legacy record preserved');
 switch_to_blog($sub);
 network_check(is_wp_error(MTS_Projects::open($main['id'])),'Subsite cannot open main project');
 network_check(is_wp_error(MTS_Projects::action(array('operation'=>'delete','id'=>$main['id'],'revision'=>1,'confirm'=>true))),'Subsite cannot delete main project');
 network_check(count(MTS_Projects::listing())===1,'Subsite list isolated');
 restore_current_blog();
 network_check(count(MTS_Projects::listing())===2,'Main list remains independent and migration idempotent');
 echo "$n multisite checks passed.\n";
}finally{
 while(get_current_blog_id()!==get_main_site_id()&&ms_is_switched()){restore_current_blog();}
 require_once ABSPATH.'wp-admin/includes/ms.php';wpmu_delete_blog($sub,true);wpmu_delete_user($user);restore_current_blog();wp_set_current_user($old_user);
}
