<?php
/** Disposable WordPress; deterministic SDK provider, no paid request or saved project. */
require getenv('WP_ROOT').'/wp-load.php';require __DIR__.'/chat-provider-fixture.php';
$n=0;function command_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;echo "PASS $label\n";}
function command_apply($p,$selection,$edits){$s=MTS_Commands::scope($p,$selection);if(is_wp_error($s))throw new RuntimeException($s->get_error_message());$r=MTS_Commands::apply($p,$s,$edits);if(is_wp_error($r))throw new RuntimeException($r->get_error_message());return $r;}
$p=MTS_Project::validate(MTS_Project::defaults());$h=array('type'=>'h3','part'=>'label','state'=>'normal','style'=>'');$form=array('type'=>'form','part'=>'label','state'=>'normal','style'=>'');
$r=command_apply($p,$h,array(array('part'=>'label','state'=>'normal','style'=>array('typography'=>array('fontSize'=>'33px','fontWeight'=>'400','fontStyle'=>'italic'),'color'=>array('text'=>'#456577')))));
command_check($r['project']['typography']['h3']['size']===2.0625&&!$r['project']['typography']['h3']['scaleLinked'],'Native H3 size updates the manual reference field and detaches its rank');
command_check($r['project']['design']['styles']['h3']['normal']['fontStyle']==='italic'&&$r['project']['design']['styles']['h3']['normal']['weight']==='400','Typography styles reach the existing manual controls');
command_check($r['project']['adaptation']===$p['adaptation']&&$r['project']['typography']['h2']===$p['typography']['h2'],'Fluid settings and other text sizes unchanged');
$q=$r['project'];$q['adaptation']['typography']='all';$q=MTS_Project::validate($q);$theme=MTS_Project::theme_json($q);command_check(!is_wp_error($theme)&&strpos($theme['styles']['elements']['h3']['typography']['fontSize'],'2.0625 * var(--wp--custom--adaptation--heading-unit)')!==false&&strpos($theme['settings']['custom']['adaptation']['heading-unit'],'clamp(')!==false&&$theme['styles']['elements']['h3']['typography']['fontStyle']==='italic','Commanded H3 size and italic export as native fluid theme styles');
$r=command_apply($p,$form,array(array('part'=>'placeholder','state'=>'normal','style'=>array('typography'=>array('fontStyle'=>'italic')))));
command_check($r['project']['design']['styles']['form-placeholder']['normal']['fontStyle']==='italic'&&$r['selection']['part']==='placeholder','Explicit placeholder targets and focuses the placeholder');
command_check(!isset($r['project']['design']['styles']['form']['normal']['fontStyle']),'Placeholder does not italicize fields');
$files=MTS_Exporter::files($r['project']);$theme=json_decode($files['theme.json'],true);command_check(strpos($theme['styles']['css'],'::placeholder{font-style:italic;')!==false,'Placeholder command exports through the native Additional CSS base');
$b=$p;$b['design']['styles']['button']['normal']=array('borderWidth'=>2,'borderStyle'=>'dashed','radius'=>12);$r=command_apply($b,$form,array(array('part'=>'*','state'=>'normal','style'=>array('border'=>array('color'=>'#999999')))));
command_check($r['project']['design']['styles']['form']['normal']['borderColor']==='#999999'&&$r['project']['design']['styles']['button']['normal']['borderColor']==='#999999','Whole-form border colour reaches bordered fields and shared submit');
command_check($r['project']['design']['styles']['button']['normal']['borderWidth']===2.0&&$r['project']['design']['styles']['button']['normal']['borderStyle']==='dashed'&&$r['project']['design']['styles']['button']['normal']['radius']===12.0,'Colour-only border edit preserves width style and radius');
command_check(!isset($r['project']['design']['styles']['form-group']['normal']['borderColor']),'Borderless form group stays borderless without local colour override');
$b=$p;$b['design']['extraStyles']['tabs'][]=array('slug'=>'quiet','name'=>'Quiet');$sel=array('type'=>'tabs','style'=>'quiet','part'=>'panel','state'=>'normal');$r=command_apply($b,$sel,array(array('part'=>'label','state'=>'active','style'=>array('color'=>array('background'=>'var:preset|color|accent')))));
command_check($r['project']['design']['styles']['tabs--quiet']['active']['background']==='palette:accent'&&!isset($r['project']['design']['styles']['tabs']['active']['background']),'Named tab style and active state remain isolated');
command_check($r['selection']===array('part'=>'label','state'=>'active'),'Explicit state switches the inspector to the edited part/state');
$r2=command_apply($r['project'],$sel,array(array('part'=>'label','state'=>'active','style'=>array('color'=>array('background'=>null)))));
command_check(array_key_exists('background',$r2['project']['design']['styles']['tabs--quiet']['active'])&&null===$r2['project']['design']['styles']['tabs--quiet']['active']['background'],'Null clears a local override');
$scope=MTS_Commands::scope($p,$h);
foreach(array(
 array(array('part'=>'submit','state'=>'normal','style'=>array('color'=>array('text'=>'#000000')))),
 array(array('part'=>'label','state'=>'hover','style'=>array('color'=>array('text'=>'#000000')))),
 array(array('part'=>'label','state'=>'normal','style'=>array('customCss'=>'color:red;'))),
 array(array('part'=>'label','state'=>'normal','style'=>array('color'=>array('text'=>'var:preset|color|invented')))),
 array(array('part'=>'label','state'=>'normal','style'=>array('typography'=>array('fontSize'=>'900px')))),
 array(array('part'=>'label','state'=>'normal','style'=>array('typography'=>array('fontFamily'=>'invented-font'))))
)as $edits)command_check(is_wp_error(MTS_Commands::apply($p,$scope,$edits)),'Unsupported target/state/property/value refused atomically');
command_check(is_wp_error(MTS_Commands::response($p,$scope,'{"summary":"x","changes":{"defaultFont":"georgia"},"edits":[]}')),'AI cannot escape the command envelope into global settings');
$r=MTS_Commands::response($p,$scope,'{"summary":"Précisez la couleur.","edits":[]}');command_check(!is_wp_error($r)&&$r['changesCount']===0&&$r['project']===$p,'Clarification is a no-op');
$old=get_current_user_id();$user=wp_create_user('mts-command-'.wp_generate_password(8,false),'temporary');(new WP_User($user))->add_cap('edit_theme_options');$settings=get_option(MTS_Settings::OPTION,null);
try{
 wp_set_current_user($user);update_option(MTS_Settings::OPTION,array('provider'=>'mts-test-text','model'=>'test-model','maxTokens'=>2048,'timeout'=>0));
 $GLOBALS['mts_test_chat_reply']='{"summary":"Des champs plus doux.","edits":[{"part":"label","state":"normal","values":{"radius":"8px"}}]}';
 $request=new WP_REST_Request('POST','/minimal-theme-studio/v1/command');$request->set_header('Content-Type','application/json');$request->set_body(wp_json_encode(array('project'=>$p,'prompt'=>'des champs plus doux','selection'=>$form)));
 $response=rest_do_request($request);$data=$response->get_data();command_check($response->get_status()===200&&$data['project']['design']['styles']['form']['normal']['radius']===8.0&&$data['source']==='ai','Free wording uses configured SDK provider and applies scoped validated values');
 $text='';foreach($GLOBALS['mts_test_chat_capture']['messages'][0]->getParts()as $part)if($part->getType()->isText())$text.=$part->getText();$sent=json_decode($text,true);
 command_check(isset($sent['design']['parts']['placeholder'],$sent['design']['controls'])&&!isset($sent['design']['rawCurrentProject'])&&!isset($sent['design']['overview']),'AI context contains only component settings and available tokens');
 $GLOBALS['mts_test_chat_reply']='{"summary":"x","edits":[{"part":"h1","state":"normal","style":{"color":{"text":"#000000"}}}]}';command_check(rest_do_request($request)->get_status()===400,'Mock provider cannot edit another component');
 $GLOBALS['mts_test_chat_failure']=new RuntimeException('A local command must not call this provider');$request->set_body(wp_json_encode(array('project'=>$p,'prompt'=>'italic','selection'=>$h,'edits'=>array(array('part'=>'label','state'=>'normal','style'=>array('typography'=>array('fontStyle'=>'italic')))))));command_check(rest_do_request($request)->get_status()===200,'Exact parsed commands work without calling AI');unset($GLOBALS['mts_test_chat_failure']);
 wp_set_current_user(0);command_check(rest_do_request($request)->get_status()>=400,'Command endpoint requires an authorized session');
}finally{unset($GLOBALS['mts_test_chat_reply'],$GLOBALS['mts_test_chat_failure']);if(null===$settings)delete_option(MTS_Settings::OPTION);else update_option(MTS_Settings::OPTION,$settings);require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($user);wp_set_current_user($old);}
echo "$n command checks passed.\n";
