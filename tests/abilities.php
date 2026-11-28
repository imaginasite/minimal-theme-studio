<?php
/** Disposable WordPress 6.9+ only. WP_ROOT=... php tests/abilities.php */
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function ability_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;echo "PASS $label\n";}
$previous=get_option(MTS_Abilities::OPTION,null);$old=get_current_user_id();$a=wp_create_user('mts-ai-a-'.wp_generate_password(8,false),'temporary');$b=wp_create_user('mts-ai-b-'.wp_generate_password(8,false),'temporary');
(new WP_User($a))->add_cap('edit_theme_options');(new WP_User($b))->add_cap('edit_theme_options');
try{
 update_option(MTS_Abilities::OPTION,false);wp_set_current_user($a);
 ability_check(is_wp_error(MTS_Abilities::execute('list-projects',array())),'Disabled access rejected');
 update_option(MTS_Abilities::OPTION,true);wp_set_current_user(0);
 ability_check(is_wp_error(MTS_Abilities::execute('get-capabilities',array())),'Anonymous rejected');
 wp_set_current_user($a);$abilities=wp_get_abilities();$count=0;foreach($abilities as $v)if(strpos($v->get_name(),MTS_Abilities::NS)===0)++$count;
 ability_check($count===11,'Eleven native abilities registered');
 $get=wp_get_ability(MTS_Abilities::NS.'get-capabilities');$caps=$get->execute(array());
 ability_check(!is_wp_error($caps)&&isset($caps['fonts'],$caps['changesSchema'],$caps['units']),'Native ability returns catalogue and units');
 $create=wp_get_ability(MTS_Abilities::NS.'create-project');$record=$create->execute(array('name'=>'AI Test','chart'=>'standard'));if(is_wp_error($record))throw new RuntimeException($record->get_error_message());
 ability_check($record['revision']===1,'Native creation');$id=$record['id'];$param=wp_get_ability(MTS_Abilities::NS.'get-parameter-schema')->execute(array('project_id'=>$id,'path'=>'layout.paddingSides.left'));ability_check(!is_wp_error($param)&&isset($param['schema']['maximum']),'Native focused parameter discovery');
 $preview=wp_get_ability(MTS_Abilities::NS.'preview-changes');$update=wp_get_ability(MTS_Abilities::NS.'update-project');
 $input=array('project_id'=>$id,'revision'=>1,'changes'=>array('scale'=>array('ratio'=>1.2),'typography'=>array('h3'=>array('size'=>2))));
 $out=$preview->execute($input);if(is_wp_error($out))throw new RuntimeException($out->get_error_message());
 ability_check(!$out['saved']&&$out['changesCount']>0,'Proposal returns diff without save');
 ability_check($out['project']['typography']['h3']['size']===2.0&&!$out['project']['typography']['h3']['scaleLinked'],'Explicit size becomes custom');
 ability_check(abs($out['project']['typography']['h1']['size']-pow(1.2,5))<.00001,'Linked headings follow new ratio');
 ability_check(MTS_Projects::open($id)['project']===$record['project'],'Proposal leaves database unchanged');
 $out=$update->execute($input);ability_check(!is_wp_error($out)&&$out['saved']&&$out['revision']===2,'Atomic update saves and increments revision');
 ability_check(is_wp_error($update->execute($input)),'Stale update rejected');
 $input['revision']=2;$input['changes']=array('name'=>'Should not persist','grid'=>array('base'=>999));ability_check(is_wp_error($update->execute($input)),'Invalid grouped update rejected');
 ability_check(MTS_Projects::open($id)['project']['name']==='AI Test','No partial write on invalid update');
 foreach(array(array('user_id'=>$b),array('scale'=>array('bogus'=>2)),array('grid'=>array('linked'=>'false')),array('typography'=>array('h9'=>array('size'=>1))))as $bad){$input['changes']=$bad;ability_check(is_wp_error($preview->execute($input)),'Unknown or wrongly typed change rejected');}
 $input['changes']=array('design'=>array('styles'=>array('button'=>array('normal'=>array('customCss'=>'color:red;</style><script>1</script>')))));ability_check(is_wp_error($preview->execute($input)),'Unsafe CSS rejected');
 $input['changes']=array('headingGaps'=>array('h3'=>array('before'=>null,'after'=>3)));$r=$preview->execute($input);ability_check(!is_wp_error($r)&&$r['project']['rhythmMode']==='custom'&&$r['project']['headingGaps']['h3']['after']===3.0,'Explicit spacing uses custom rhythm and accepts null');
 $input['changes']=array('hierarchy'=>'compact');$r=$preview->execute($input);ability_check(!is_wp_error($r)&&$r['project']['typography']['h1']['rank']===3,'Hierarchy updates ranks');
 $input['changes']=array('spacing'=>array('body'=>array('after'=>4)));$r=$preview->execute($input);ability_check(!is_wp_error($r)&&$r['project']['spacing']['body']['after']===4.0&&$r['project']['spacing']['body']['override'],'Local spacing keeps explicit value');
 $input['changes']=array('design'=>array('styles'=>array('button'=>array('normal'=>array('weight'=>null)))));$r=$preview->execute($input);ability_check(!is_wp_error($r)&&array_key_exists('weight',$r['project']['design']['styles']['button']['normal'])&&$r['project']['design']['styles']['button']['normal']['weight']===null,'Style null clears override');
 $input['changes']=array();$input['chart']='editorial';$r=$preview->execute($input);ability_check(!is_wp_error($r)&&$r['project']['chart']['id']==='editorial','Chart proposal uses existing engine without saving');unset($input['chart']);
 $input['changes']=array('adaptation'=>array('profile'=>'lecture'));$r=$preview->execute($input);ability_check(!is_wp_error($r)&&$r['project']['adaptation']['typography']==='all'&&$r['project']['adaptation']['linkContentTypography'],'Profile applies complete defaults');
 $input['changes']=array('adaptation'=>array('linkContentTypography'=>true));$r=$preview->execute($input);ability_check(!is_wp_error($r)&&$r['project']['adaptation']['typography']==='all'&&$r['project']['adaptation']['content']==='follow','Link enables compatible targets');
 $input['changes']=array('adaptation'=>array('profile'=>'lecture','typography'=>'all','content'=>'follow','linkContentTypography'=>true,'maxScale'=>1.3));$r=$preview->execute($input);ability_check(!is_wp_error($r)&&$r['project']['adaptation']['contentMaxScale']===1.3,'Linked responsive factors synchronize');
 $input['changes']['adaptation']['contentMaxScale']=1.4;ability_check(is_wp_error($preview->execute($input)),'Contradictory explicit linked factors rejected');
 $controls=wp_get_ability(MTS_Abilities::NS.'get-inspector-controls')->execute(array('project_id'=>$id,'selection'=>array('type'=>'h1')));ability_check(!is_wp_error($controls)&&$controls['protocol']==='inspector-controls-v2'&&isset($controls['controls']['rank']['label']),'External assistant reads the same labelled inspector catalogue');
 $command=array('project_id'=>$id,'revision'=>2,'command'=>array('selection'=>array('type'=>'h1'),'edits'=>array(array('part'=>'label','state'=>'normal','values'=>array('rank'=>7)))));$r=$preview->execute($command);ability_check(!is_wp_error($r)&&$r['project']['typography']['h1']['rank']===7&&!$r['saved'],'External inspector command is previewed without saving');
 $mixed=$command;$mixed['changes']=array('name'=>'bad');ability_check(is_wp_error($preview->execute($mixed)),'Inspector commands cannot be mixed with other proposal formats');
 $dup=wp_get_ability(MTS_Abilities::NS.'duplicate-project')->execute(array('project_id'=>$id,'revision'=>2,'name'=>'Copy'));ability_check(!is_wp_error($dup)&&$dup['id']!==$id,'Duplicate independent snapshot');
 $command['project_id']=$dup['id'];$command['revision']=1;$savedCommand=$update->execute($command);ability_check(!is_wp_error($savedCommand)&&$savedCommand['saved']&&$savedCommand['revision']===2&&MTS_Projects::open($dup['id'])['project']['typography']['h1']['rank']===7,'External inspector command saves the selected project with its new revision');ability_check(is_wp_error($update->execute($command)),'Inspector command rejects a stale saved revision');
 $current=MTS_Projects::open($id);$same=$update->execute(array('project_id'=>$id,'revision'=>2,'changes'=>array()));ability_check(!is_wp_error($same)&&$same['revision']===2,'No-op keeps revision');
 wp_set_current_user($b);ability_check(is_wp_error(wp_get_ability(MTS_Abilities::NS.'get-project')->execute(array('project_id'=>$id))),'Other account cannot read');
 ability_check(MTS_Abilities::execute('list-projects',array())['projects']===array(),'Other account has separate list');
 (new WP_User($b))->remove_cap('edit_theme_options');wp_set_current_user(0);wp_set_current_user($b);ability_check(is_wp_error($get->execute(array())),'Insufficient capabilities rejected');
 wp_set_current_user($a);$huge=array('changes'=>array('name'=>str_repeat('x',MTS_Limits::PROJECT_BYTES)));ability_check(is_wp_error(MTS_Abilities::permission($huge)),'Ability body budget');
 ability_check(is_wp_error(MTS_Abilities::execute('delete-project',array())),'No deletion ability');
 update_option(MTS_Abilities::OPTION,false);ability_check(is_wp_error($get->execute(array())),'Disabling immediately blocks cached ability object');
 echo "$n ability checks passed.\n";
}finally{
 if(null===$previous)delete_option(MTS_Abilities::OPTION);else update_option(MTS_Abilities::OPTION,$previous);
 require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($a);wp_delete_user($b);wp_set_current_user($old);
}
