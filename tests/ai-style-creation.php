<?php
/** Shared AI/Abilities path: creation, states, preview specimens and portable export. */
require getenv('WP_ROOT').'/wp-load.php';$n=0;
function creation_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);$n++;echo "PASS $label\n";}
function creation($p,$studio){return MTS_Chat::response($p,wp_json_encode(array('summary'=>'Nouveaux styles','studio'=>$studio)));}
$p=MTS_Project::defaults();$overview=MTS_Theme_Patch::context($p,'ajoute un style de bouton Dashed');
creation_check(isset($overview['overview']['styleCreationSchema']), 'Creation contract sent in scoped button context');
$r=creation($p,$overview['overview']['examples'][2]['studio']);creation_check(!is_wp_error($r),'Dashed creation and hover accepted in one proposal');$q=$r['project'];
creation_check(array_column($q['design']['buttonStyles'],'slug')===array('outline','dashed'),'Existing outline retained and Dashed appended');
creation_check($q['design']['styles']['button--dashed']['normal']['borderWidth']===1.0&&$q['design']['styles']['button--dashed']['normal']['text']==='palette:accent','Dashed border and linked primary color');
creation_check($q['design']['styles']['button--dashed']['hover']['text']==='#000000'&&$q['design']['styles']['button--dashed']['hover']['borderColor']==='#000000','Independent black text and border on hover');
creation_check(($q['design']['styles']['button']??null)===($p['design']['styles']['button']??null),'Default button untouched');
creation_check(count($q['design']['canvas'])===count($p['design']['canvas'])+1&&end($q['design']['canvas'])['style']==='dashed','Styled preview specimen appended');
creation_check(MTS_Project::validate($q)===$q,'Created styles survive save validation');
$f=MTS_Exporter::files($q);creation_check(!is_wp_error($f)&&strpos($f['functions.php'],"'dashed'")!==false,'Style registered in independent theme');$css=implode("\n",array_filter($f,'is_string'));creation_check(strpos($css,'is-style-dashed')!==false&&preg_match('/border-(?:top-)?style:\s*dashed/',$css),'Portable export includes dashed CSS and selector');
$types=array('list','ordered-list','separator','tabs','accordion','body','h1','h2','h3','h4','h5','h6');$create=array();$elements=array();foreach($types as $type){$slug='custom-'.$type;$create[]=array('type'=>$type,'slug'=>$slug,'name'=>'Custom '.$type);$family=preg_match('/^h[1-6]$/',$type)?'heading':$type;$elements[$family.'--'.$slug]=array('normal'=>array('color'=>array('text'=>'#123456')));}
$elements['tabs-panel--custom-tabs']=array('normal'=>array('color'=>array('background'=>'#abcdef')));$elements['accordion-panel--custom-accordion']=array('normal'=>array('spacing'=>array('padding'=>'16px')));
$r=creation($q,array('createStyles'=>$create,'elements'=>$elements));creation_check(!is_wp_error($r),'All 12 remaining types and composite parts created together');$all=$r['project'];
creation_check(count($all['design']['textExamples'])===7&&count($all['design']['canvas'])===count($q['design']['canvas'])+5,'All new styles have examples in matching previews');
creation_check($all['design']['extraStyles']['heading'][2]['level']==='h3','Heading definition scoped to H3');
creation_check($all['design']['styles']['tabs-panel--custom-tabs']['normal']['background']==='#abcdef','Composite panel belongs to new component style');
creation_check($all['design']['listStyles'][1]['ordered']===true,'UL and OL remain independent');
$changed=creation($q,array('elements'=>array('button--dashed'=>array('hover'=>array('border'=>array('color'=>'#654321'))))));creation_check(!is_wp_error($changed)&&count($changed['project']['design']['canvas'])===count($q['design']['canvas']),'Existing style refinement creates no duplicate');
foreach(array(
 array('createStyles'=>array(array('type'=>'button','slug'=>'dashed','name'=>'Duplicate'))),
 array('createStyles'=>array(array('type'=>'button','slug'=>'bad slug','name'=>'Bad'))),
 array('createStyles'=>array(array('type'=>'unknown','slug'=>'new','name'=>'Bad'))),
 array('createStyles'=>array(array('type'=>'h1','slug'=>'new','name'=>' '))),
 array('createStyles'=>array(array('type'=>'button','slug'=>'new','name'=>'New','css'=>'bad'))),
 array('createStyles'=>array(array('type'=>'button','slug'=>'new','name'=>'New')),'elements'=>array('button--new'=>array('normal'=>array('typography'=>array('fontFamily'=>'Nonexistent font'))))),
 array('elements'=>array('button--missing'=>array('normal'=>array()))),
 array('createStyles'=>array(array('type'=>'button','slug'=>'new','name'=>'New')),'elements'=>array('button--new'=>array('active'=>array())))
)as $bad)creation_check(is_wp_error(creation($q,$bad)),'Invalid creation/target/font/state rejected atomically');
$full=$p;for($i=0;$i<15;$i++)$full['design']['buttonStyles'][]=array('slug'=>'old-'.$i,'name'=>'Old '.$i);creation_check(is_wp_error(creation($full,array('createStyles'=>array(array('type'=>'button','slug'=>'new','name'=>'New'))))),'Existing family limits enforced');
creation_check($p===MTS_Project::defaults(),'Original project never mutated on generation or rejection');
require __DIR__.'/chat-provider-fixture.php';$user=get_user_by('login','mts-audit-83')?:get_user_by('login','mts-ai-style-fixture');$old=get_current_user_id();
if(!$user){$id=wp_create_user('mts-ai-style-fixture',wp_generate_password());$user=new WP_User($id);$user->add_cap('edit_theme_options');}
wp_set_current_user($user->ID);$GLOBALS['mts_test_chat_reply']=wp_json_encode(array('summary'=>'Dashed','studio'=>$overview['overview']['examples'][2]['studio']));
$sdk=MTS_Chat::propose(array('project'=>$p,'prompt'=>'Ajoute le style de bouton Dashed','provider'=>'mts-test-text'));
creation_check(!is_wp_error($sdk)&&end($sdk['project']['design']['buttonStyles'])['slug']==='dashed','Real WordPress SDK with local fixture returns created style');
creation_check(strpos($GLOBALS['mts_test_chat_capture']['system'],'studio.createStyles')!==false,'Provider receives creation instructions');
wp_set_current_user($old);unset($GLOBALS['mts_test_chat_reply']);
file_put_contents(getenv('WP_ROOT').'/../style119.json',wp_json_encode(array('button'=>$q,'all'=>$all,'proposal'=>creation($p,$overview['overview']['examples'][2]['studio']))));echo "$n style creation checks passed.\n";
