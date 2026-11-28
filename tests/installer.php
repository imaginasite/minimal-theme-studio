<?php
/** Disposable WP only; creates and removes a uniquely named test theme and test user. */
require getenv('WP_ROOT').'/wp-load.php';require_once ABSPATH.'wp-admin/includes/file.php';
$n=0;function install_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;echo "PASS $label\n";}
add_filter('pre_http_request',static function(){return new WP_Error('test_offline','Offline test');});
$admin=get_users(array('role'=>'administrator','number'=>1))[0]->ID;$old_user=get_current_user_id();$old_theme=get_stylesheet();$slug='';$other=0;$global_id=0;
try{
 $p=MTS_Project::defaults();$p['name']='MTS Installer '.substr(wp_generate_uuid4(),0,8);$slug=MTS_Project::slug($p);
 wp_set_current_user(0);install_check(is_wp_error(MTS_Installer::dispatch(array('operation'=>'inspect','project'=>$p))),'Anonymous cannot install');
 $other=wp_insert_user(array('user_login'=>'mts_install_'.wp_generate_password(8,false),'user_pass'=>wp_generate_password(30),'role'=>'subscriber'));$u=new WP_User($other);$u->add_cap('edit_theme_options');wp_set_current_user($other);install_check(is_wp_error(MTS_Installer::dispatch(array('operation'=>'inspect','project'=>$p))),'Theme editing permission alone cannot install');
 wp_set_current_user($admin);$inspect=MTS_Installer::dispatch(array('operation'=>'inspect','project'=>$p));install_check(!is_wp_error($inspect)&&!$inspect['target']['exists'],'Inspect new theme');$token=$inspect['token'];
 install_check(is_wp_error(MTS_Installer::dispatch(array('operation'=>'install','project'=>$p,'token'=>'not-a-token'))),'Reject forged plan');
 $different=$p;$different['name'].=' Changed';install_check(is_wp_error(MTS_Installer::dispatch(array('operation'=>'install','project'=>$different,'token'=>$token))),'Plan bound to exact project');
 $installed=MTS_Installer::dispatch(array('operation'=>'install','project'=>$p,'token'=>$token));if(is_wp_error($installed))throw new RuntimeException($installed->get_error_message());install_check(wp_get_theme($slug)->exists(),'Native installer created theme');install_check(get_stylesheet()===$old_theme&&!$installed['active'],'Installation does not activate theme');install_check(is_file(get_theme_root().'/'.$slug.'/theme.json'),'JSON installed');
 install_check(is_wp_error(MTS_Installer::dispatch(array('operation'=>'install','project'=>$p,'token'=>$token))),'Successful plan cannot be replayed');
 $replacement=MTS_Installer::dispatch(array('operation'=>'inspect','project'=>$p));install_check($replacement['target']['exists'],'Existing theme detected');
 install_check(is_wp_error(MTS_Installer::dispatch(array('operation'=>'install','project'=>$p,'token'=>$replacement['token']))),'Replacement requires explicit confirmation');
 $sentinel=get_theme_root().'/'.$slug.'/audit-preserve.txt';file_put_contents($sentinel,'old theme file');install_check(is_wp_error(MTS_Installer::dispatch(array('operation'=>'install','project'=>$p,'token'=>$replacement['token'],'confirmReplace'=>true))),'Detect destination change after inspection');
 $replacement=MTS_Installer::dispatch(array('operation'=>'inspect','project'=>$p));$before=hash_file('sha256',get_theme_root().'/'.$slug.'/theme.json');
 $fail=static function($result){return new WP_Error('test_failure','Deliberate installation failure');};add_filter('upgrader_install_package_result',$fail);
 try{$failed=MTS_Installer::dispatch(array('operation'=>'install','project'=>$p,'token'=>$replacement['token'],'confirmReplace'=>true));}finally{remove_filter('upgrader_install_package_result',$fail);}
 install_check(is_wp_error($failed),'Installation failure reported');install_check(is_file($sentinel)&&hash_file('sha256',get_theme_root().'/'.$slug.'/theme.json')===$before,'Native temporary backup restores original files');
 $throw=static function(){throw new RuntimeException('Deliberate test exception');};add_filter('upgrader_install_package_result',$throw);try{$failed=MTS_Installer::dispatch(array('operation'=>'install','project'=>$p,'token'=>$replacement['token'],'confirmReplace'=>true));}finally{remove_filter('upgrader_install_package_result',$throw);}install_check(is_wp_error($failed)&&is_file($sentinel),'Unexpected exception also restores original theme');
 $replacement=MTS_Installer::dispatch(array('operation'=>'inspect','project'=>$p));$updated=MTS_Installer::dispatch(array('operation'=>'install','project'=>$p,'token'=>$replacement['token'],'confirmReplace'=>true));if(is_wp_error($updated))throw new RuntimeException($updated->get_error_message());install_check(!is_file($sentinel),'Confirmed replacement replaces theme files');
 $active=MTS_Installer::dispatch(array('operation'=>'activate','receipt'=>$updated['receipt']));if(is_wp_error($active))throw new RuntimeException($active->get_error_message());install_check(get_stylesheet()===$slug&&$active['active']&&strpos($active['editorUrl'],'site-editor.php')!==false,'Separate activation and editor link');
 $global_id=WP_Theme_JSON_Resolver::get_user_global_styles_post_id();$content=wp_json_encode(array('version'=>3,'isGlobalStylesUserThemeJSON'=>true,'styles'=>array('color'=>array('text'=>'#123456'))));wp_update_post(array('ID'=>$global_id,'post_content'=>wp_slash($content)));
 $replacement=MTS_Installer::dispatch(array('operation'=>'inspect','project'=>$p));install_check($replacement['target']['inUse'],'Active theme warning');
 $updated=MTS_Installer::dispatch(array('operation'=>'install','project'=>$p,'token'=>$replacement['token'],'confirmReplace'=>true));install_check(!is_wp_error($updated)&&get_post($global_id)->post_content===$content,'Replacing active theme preserves Gutenberg styles');
 $u=new WP_User($other);$u->set_role('administrator');wp_set_current_user($other);install_check(is_wp_error(MTS_Installer::dispatch(array('operation'=>'activate','receipt'=>$updated['receipt']))),'Another account cannot use activation receipt');wp_set_current_user($admin);
 $symlink_slug=$slug.'-link';$target=get_theme_root().'/'.$symlink_slug;if(function_exists('symlink')&&symlink(get_theme_root().'/'.$slug,$target)){$q=$p;$q['name']=$symlink_slug;install_check(is_wp_error(MTS_Installer::dispatch(array('operation'=>'inspect','project'=>$q))),'Reject symlink destination');unlink($target);}
}finally{
 wp_set_current_user($admin);if(get_stylesheet()!==$old_theme)switch_theme($old_theme);if($global_id)wp_delete_post($global_id,true);if($slug&&is_dir(get_theme_root().'/'.$slug)){WP_Filesystem();global $wp_filesystem;$wp_filesystem->delete(get_theme_root().'/'.$slug,true);}if($other){require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($other);}wp_clean_themes_cache();wp_set_current_user($old_user);
}
echo "$n installer checks passed.\n";
