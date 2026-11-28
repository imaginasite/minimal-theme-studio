<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/forms.php */
require getenv('WP_ROOT').'/wp-load.php';$n=0;
function form_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);$n++;}
$p=MTS_Project::defaults();$p['design']['canvas'][]=array('id'=>'form-one','type'=>'form','style'=>'');$p['design']['canvas'][]=array('id'=>'form-two','type'=>'form','style'=>'');
$p['design']['styles']['form-label']['normal']=array('text'=>'palette:accent','weight'=>'600');
$p['design']['styles']['form-help']['normal']=array('text'=>'palette:accent','size'=>.875);
$p['design']['styles']['form-choice']=array('normal'=>array('text'=>'palette:accent','size'=>1.25),'focus'=>array('outlineWidth'=>3),'disabled'=>array('text'=>'palette:contrast'));
$p['design']['styles']['form-group']['normal']=array('gap'=>3);
$p['design']['styles']['form-error']['normal']=array('text'=>'#bb1111');
$p['design']['styles']['form']['invalid']=array('borderColor'=>'#bb1111','customCss'=>'letter-spacing: 1px;');
$p['design']['styles']['form']['disabled']=array('background'=>'palette:accent-2');
$p['design']['styles']['form']['readonly']=array('background'=>'palette:base');
$p['design']['styles']['button']['disabled']=array('background'=>'palette:accent-3');
$p=MTS_Project::validate($p);form_check(!is_wp_error($p),'Form parts and states validate');form_check(MTS_Project::validate($p)===$p,'Round trip');
$css=MTS_Forms::css($p);$preview=MTS_Forms::css($p,true);
form_check(strpos($css,'accent-color:currentColor')!==false,'Native choice accent follows linked text colour');
form_check(strpos($css,'appearance:auto')!==false,'Native controls retained');form_check(strpos($css,'resize:vertical')!==false,'Textarea resizable vertically');
form_check(strpos($css,'::placeholder')===false,'Helper colours do not force placeholder colour or opacity');
form_check(strpos($css,':user-invalid')!==false&&strpos($css,'[aria-invalid="true"]')!==false,'User and explicit validation supported');form_check(strpos($css,':invalid')===false,'No premature invalid styling');
form_check(strpos($css,'[readonly]')!==false&&strpos($css,':disabled')!==false,'Read-only and disabled styles');
form_check(strpos($css,'letter-spacing: 1px;')!==false,'State CSS included');form_check(strpos(MTS_Design::advanced_css($p),'letter-spacing: 1px;')===false,'State CSS does not leak into normal rule');
form_check(strpos($css,'gap:1.5rem')!==false,'Group spacing follows grid');
$p5=$p;$p5['grid']['base']=5;form_check(strpos(MTS_Forms::css($p5),'gap:0.9375rem')!==false,'Changed unit updates form gaps');
form_check(strpos($preview,'.mts-state-invalid')!==false&&strpos($css,'.mts-state-invalid')===false,'Simulated states editor only');
form_check(strpos($preview,'.mts-state-disabled')!==false&&strpos($css,'.mts-state-disabled')===false,'Simulated disabled editor only');
form_check(strpos(MTS_Elements::focus_css($p), 'form :where(input[type="checkbox"],input[type="radio"]):focus-visible')!==false,'Choice keyboard focus exported');
$html=MTS_Project::specimen($p);form_check(strpos($html,'<fieldset>')!==false&&strpos($html,'<legend>')!==false,'Group example');form_check(substr_count($html,'id="mts-form-form-one-name"')===1&&strpos($html,'id="mts-form-form-two-name"')!==false,'Unique ids across forms');form_check(strpos($html,'aria-describedby="mts-form-form-one-help"')!==false,'Help associated with input');form_check(strpos($html,'mts-form-preview-error')===false,'No simulated errors in specimen');form_check(strpos($html,' required')!==false&&strpos($html,' disabled')===false,'Required native; examples start enabled');
$j=MTS_Project::theme_json($p);form_check($j['styles']['elements']['textInput']===$j['styles']['elements']['select'],'One native field style');form_check(strpos($j['styles']['css'],'.form-error')!==false,'Complementary CSS in JSON');
$f=MTS_Exporter::files($p);form_check(isset(json_decode($f['theme.json'],true)['styles']['css']),'Forms CSS bundled');form_check(strpos($f['functions.php'],"add_editor_style( 'assets/forms.css' )")===false,'No separate editor stylesheet');form_check(strpos($f['functions.php'],"wp_enqueue_style( 'mts-theme-forms'")===false,'No separate frontend stylesheet');
$d=MTS_Exporter::files(MTS_Project::defaults());form_check(strpos(json_decode($d['theme.json'],true)['styles']['css'],'min-block-size:3rem')!==false,'Default export includes foundations without specimen');
foreach(array(array('h1','disabled'),array('button','invalid'),array('form-label','readonly'),array('form-group','focus'))as $bad){$q=$p;$q['design']['styles'][$bad[0]][$bad[1]]=array();form_check(is_wp_error(MTS_Project::validate($q)),'Reject unsupported state '.$bad[0].'/'.$bad[1]);}
$q=$p;unset($q['design']['styles']['form']['invalid']['borderColor']);$q['design']['styles']['form-error']['normal']['text']='palette:accent';form_check(MTS_Design::effective($q,'form','invalid')['borderColor']==='palette:accent','Invalid border follows message colour by default');
form_check(MTS_Design::effective($p,'form','invalid')['borderColor']==='#bb1111','Explicit invalid border kept');
form_check(strpos(MTS_Forms::state_selector('readonly'),'select')===false,'Select has no fictional readonly state');
form_check(strpos(MTS_Forms::css($p5),'min-block-size:2.8125rem')!==false,'Minimum height snaps up to changed grid');
echo "$n form foundation checks passed.\n";
