<?php
require getenv('WP_ROOT').'/wp-load.php';wp_set_current_user(get_user_by('login','mts-audit-83')->ID);
$n=0;function roles_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);$n++;}
foreach(array('standard','classic-premium','atelier','editorial')as $chart){
$p=MTS_Charts::apply(MTS_Project::defaults(),$chart);$q=MTS_Project::validate($p);roles_check(!is_wp_error($q),'Valid chart '.$chart);
roles_check(count($p['design']['palette'])===8,'Eight roles');
foreach(array('button'=>array('background','accent'),'button--outline'=>array('text','accent'),'form'=>array('borderColor','accent-3'),'table'=>array('borderColor','accent-3'),'table-header'=>array('background','accent-2'),'accordion'=>array('background','accent-2'),'form-error'=>array('text','accent-8'))as $key=>$rule)roles_check(MTS_Design::effective($p,$key)[$rule[0]]==='palette:'.$rule[1],$chart.' '.$key);
$p['design']['palette'][3]['color']='#11223380';$p['design']['styles']['button']['normal']['background']='#12345640';$q=MTS_Project::validate($p);roles_check(!is_wp_error($q),'Alpha project valid');roles_check($q['design']['palette'][3]['color']==='#11223380','Alpha retained');roles_check(MTS_Project::theme_json($q)['settings']['color']['palette'][3]['color']==='#11223380','Alpha in theme.json');
$zip=MTS_Exporter::archive($q);roles_check(!is_wp_error($zip),'Alpha archive');$z=new ZipArchive();$z->open($zip);roles_check(strpos($z->getFromName(MTS_Project::slug($q).'/theme.json'),'#11223380')!==false,'Alpha ZIP');$z->close();unlink($zip);
$q['design']['palette'][0]['color']='#ffffff;display:none';roles_check(is_wp_error(MTS_Project::validate($q)),'Unsafe color rejected');
}
echo "$n colour role and opacity checks passed.\n";
