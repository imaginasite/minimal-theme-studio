<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/projects.php */
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function project_check($ok,$label){global $n;if(!$ok){throw new RuntimeException($label);}++$n;}
$a=wp_create_user('mts-project-a-'.wp_generate_password(6,false),'test');$b=wp_create_user('mts-project-b-'.wp_generate_password(6,false),'test');
try{
 wp_set_current_user($a);$legacy=MTS_Project::defaults();$legacy['name']='Ancien thème';update_user_meta($a,'mts_project_v1',$legacy);
 $list=MTS_Projects::listing();project_check(count($list)===1&&$list[0]['id']==='legacy','Legacy migrated');project_check(count(MTS_Projects::listing())===1,'Migration idempotent');
 $x=MTS_Projects::create('Projet A');project_check(!is_wp_error($x),'Create');$id=$x['id'];
 $x['project']['grid']['base']=6;$x['project']['name']='Projet A modifié';$x['project']['design']['styles']['button']['normal']['customCss']='font-family: "A B";';
 $saved=MTS_Projects::save($id,$x['project'],1);project_check(!is_wp_error($saved),'Save');
 $opened=MTS_Projects::open($id);project_check($opened['project']['grid']['base']===6.0,'Independent grid');project_check($opened['project']['design']['styles']['button']['normal']['customCss']===$saved['project']['design']['styles']['button']['normal']['customCss'],'Quoted CSS preserved');
 project_check(is_wp_error(MTS_Projects::save($id,$x['project'],1)),'Reject stale window');
 $copy=MTS_Projects::action(array('operation'=>'duplicate','id'=>$id,'name'=>'Copie'));project_check($copy['id']!==$id&&$copy['project']['grid']['base']===6.0,'Deep copy');
 $changed=$copy['project'];$changed['grid']['base']=10;MTS_Projects::save($copy['id'],$changed,1);project_check(MTS_Projects::open($id)['project']['grid']['base']===6.0,'Copy independent');
 $rename=MTS_Projects::action(array('operation'=>'rename','id'=>$id,'name'=>'Thème renommé','revision'=>2));project_check(!is_wp_error($rename),'Rename from project list');
 $renamed=MTS_Projects::open($id);$expected=$saved['project'];$expected['name']='Thème renommé';project_check($renamed['project']===$expected&&$renamed['revision']===3,'Rename changes only name and revision');
 project_check(is_wp_error(MTS_Projects::action(array('operation'=>'rename','id'=>$id,'name'=>'Stale','revision'=>2))),'Reject stale rename');
 project_check(is_wp_error(MTS_Projects::save($id,$saved['project'],2)),'Rename invalidates stale editor');
 project_check(is_wp_error(MTS_Projects::action(array('operation'=>'rename','id'=>$id,'name'=>'','revision'=>3))),'Reject empty rename');
 project_check(is_wp_error(MTS_Projects::action(array('operation'=>'rename','id'=>$id,'name'=>str_repeat('é',81),'revision'=>3))),'Reject oversized multibyte rename');
 wp_set_current_user($b);project_check(is_wp_error(MTS_Projects::action(array('operation'=>'rename','id'=>$id,'name'=>'Private','revision'=>3))),'No other user rename');project_check(MTS_Projects::listing()===array(),'Other user empty');project_check(is_wp_error(MTS_Projects::open($id)),'No other user read');project_check(is_wp_error(MTS_Projects::action(array('operation'=>'delete','id'=>$id,'revision'=>3,'confirm'=>true))),'No other user delete');
 wp_set_current_user($a);project_check(is_wp_error(MTS_Projects::action(array('operation'=>'delete','id'=>$id))),'Confirmation required');
 project_check(is_wp_error(MTS_Projects::action(array('operation'=>'delete','id'=>$id,'revision'=>2,'confirm'=>true))),'Stale delete rejected');
 project_check(!is_wp_error(MTS_Projects::open($id)),'Stale delete preserves project');
 project_check(!is_wp_error(MTS_Projects::action(array('operation'=>'delete','id'=>$id,'revision'=>3,'confirm'=>true))),'Delete');project_check(is_wp_error(MTS_Projects::save($id,$x['project'],2)),'Deleted project cannot be recreated by stale save');
 MTS_Projects::action(array('operation'=>'delete','id'=>'legacy','revision'=>1,'confirm'=>true));project_check(count(MTS_Projects::listing())===1,'Deleted legacy not resurrected');
 project_check(is_wp_error(MTS_Projects::create('')),'Empty name rejected');project_check(is_wp_error(MTS_Projects::open('../bad')),'Bad ID rejected');
 // Bound new projects without deleting or hiding existing work.
 while(count(MTS_Projects::listing())<MTS_Projects::MAX_PROJECTS){$created=MTS_Projects::create('Limite');project_check(!is_wp_error($created),'Create under cap');}
 project_check(is_wp_error(MTS_Projects::create('Un de trop')),'Creation cap enforced');
 project_check(is_wp_error(MTS_Projects::action(array('operation'=>'duplicate','id'=>$copy['id']))),'Duplicate cap enforced');
 $r=MTS_Projects::open($copy['id']);project_check(!is_wp_error(MTS_Projects::save($copy['id'],$r['project'],$r['revision'])),'Existing project editable at cap');
 $r=MTS_Projects::open($copy['id']);MTS_Projects::action(array('operation'=>'delete','id'=>$copy['id'],'revision'=>$r['revision'],'confirm'=>true));
 project_check(!is_wp_error(MTS_Projects::create('Place libérée')),'Deleting releases capacity');
 // List transport contains summaries only, never the full project.
 foreach(MTS_Projects::listing()as $summary){project_check(!isset($summary['project'])&&isset($summary['revision']),'Lightweight list');}
 echo "$n project checks passed.\n";
}finally{require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($a);wp_delete_user($b);}
