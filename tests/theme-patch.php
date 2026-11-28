<?php
require getenv('WP_ROOT').'/wp-load.php';$n=0;
function patch_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;echo "PASS $label\n";}
function native_patch($p,$json){$input=json_decode($json,true);return MTS_Abilities::prepare_project($p,$input);}
$p=MTS_Charts::apply(MTS_Project::defaults(),'standard');
$r=native_patch($p,'{"theme":{"styles":{"elements":{"h3":{"typography":{"fontSize":"24px","fontWeight":"500","letterSpacing":"0.2px"}}}}}}');
patch_check(!is_wp_error($r),'Native heading patch');$out=$r['project'];
patch_check($out['typography']['h3']['size']===1.5&&!$out['typography']['h3']['scaleLinked'],'Pixels become custom rem size');
patch_check($out['design']['styles']['h3']['normal']['weight']==='500'&&$out['design']['styles']['h3']['normal']['letterSpacing']===.2,'Native weight and tracking map exactly');
patch_check($out['typography']['h2']===$p['typography']['h2'],'Other heading preserved');
$r=native_patch($out,'{"theme":{"styles":{"elements":{"h3":{"typography":{"fontSize":null}}}}}}');patch_check(!is_wp_error($r)&&$r['project']['typography']['h3']['scaleLinked'],'Null heading size relinks rank');
$r=native_patch($p,'{"theme":{"styles":{"elements":{"button":{"color":{"background":"var:preset|color|accent"},":hover":{"color":{"background":"#123"}}}}}}}');
patch_check(!is_wp_error($r)&&$r['project']['design']['styles']['button']['hover']['background']==='#112233','Hover and shorthand color map');
patch_check(($r['project']['design']['styles']['button']['normal']['text']??null)===($p['design']['styles']['button']['normal']['text']??null),'Unchanged normal property preserved');
$r=native_patch($p,'{"theme":{"settings":{"color":{"palette":[{"slug":"accent","color":"#663344"}]}}},"studio":{"elements":{"button":{"normal":{"color":{"background":"var:preset|color|accent"}}}}}}');
patch_check(!is_wp_error($r)&&count($r['project']['design']['palette'])===count($p['design']['palette']),'Palette updates by slug without losing colors');
patch_check($r['project']['design']['styles']['button']['normal']['background']==='palette:accent','Color reference stays linked');
$r=native_patch($p,'{"theme":{"styles":{"elements":{"button":{"spacing":{"padding":{"top":"8px","bottom":"8px","left":"var:preset|spacing|40","right":"16px"}}}}}}}');
patch_check(!is_wp_error($r)&&$r['project']['design']['styles']['button']['normal']['paddingSides']===array('top'=>1.0,'right'=>2.0,'bottom'=>1.0,'left'=>2.0),'Native padding follows grid and preset factors');
patch_check($r['project']['design']['styles']['button']['normal']['paddingUnit']==='grid','Spacing retains grid relationship');
$r5=$p;$r5['grid']['base']=5;$r=native_patch($r5,'{"theme":{"styles":{"elements":{"button":{"spacing":{"padding":"var:preset|spacing|40"}}}}}}');
patch_check(!is_wp_error($r)&&$r['project']['design']['styles']['button']['normal']['paddingSides']['top']===2.0,'Preset respects changed 5px unit');
$r=native_patch($p,'{"studio":{"elements":{"tabs":{"active":{"color":{"background":"#778899"}}},"tabs-panel":{"normal":{"color":{"background":"var:preset|color|accent-2"}}}}}}');
patch_check(!is_wp_error($r)&&$r['project']['design']['styles']['tabs']['active']['background']==='#778899','Active tab exact target');
patch_check($r['project']['design']['styles']['tabs']['normal']===$p['design']['styles']['tabs']['normal'],'Active change preserves normal tab');
patch_check($r['project']['design']['styles']['tabs-panel']['normal']['background']==='palette:accent-2','Panel independently editable');
$r=native_patch($p,'{"theme":{"styles":{"typography":{"fontFamily":"serif","fontSize":"16px"}}},"studio":{"headingFont":"georgia","adaptation":{"profile":"lecture"}}}');
patch_check(!is_wp_error($r)&&$r['project']['defaultFont']==='serif'&&$r['project']['headingFont']==='georgia','Global serif theme settings');
patch_check($r['project']['adaptation']['linkContentTypography'],'Studio responsive preset remains functional');
foreach(array(
 '{"theme":{"styles":{"elements":{"button":{"typography":{"fontVariant":"small-caps"}}}}}}',
 '{"theme":{"styles":{"elements":{"button":{"typography":{"fontSize":"calc(1rem + 1vw)"}}}}}}',
 '{"theme":{"styles":{"elements":{"button":{"typography":{"fontSize":"200px"}}}}}}',
 '{"theme":{"styles":{"elements":{"button":{"color":{"background":"var:preset|color|unknown"}}}}}}',
 '{"theme":{"templates":[]}}',
 '{"theme":{"styles":{"elements":{"h3":{":hover":{"color":{"text":"#123456"}}}}}}}',
 '{"theme":{"styles":{"elements":{"button":{"bogus":{}}}}}}',
 '{"changes":{},"theme":{}}',
 '{"studio":{"elements":{"missing":{"normal":{}}}}}'
)as $json){$r=native_patch($p,$json);patch_check(is_wp_error($r),'Unsupported native property/state/path rejected');}
$r=native_patch($p,'{"theme":{"styles":{"elements":{"button":{"typography":{"fontVariant":"small-caps"}}}}}}');patch_check(strpos($r->get_error_message(),'fontVariant')!==false&&isset($r->get_error_data()['path']),'Error includes exact native path');
$s=MTS_Theme_Patch::schema('button',$p);patch_check(isset($s['styleSchema']['properties']['spacing']['properties']['padding'])&&in_array('hover',$s['states'],true)&&!in_array('active',$s['states'],true),'Element discovery describes actual supported states');
$small=MTS_Theme_Patch::context($p,'les boutons sont trop gros');$whole=MTS_Theme_Patch::context($p,'Un thème sobre pour la poésie');
patch_check(isset($small['elements']['button'])&&!isset($small['elements']['form']),'Targeted context excludes unrelated component details');
patch_check(strlen(wp_json_encode($small))<strlen(wp_json_encode($whole)),'Targeted context smaller than broad design context');
patch_check(isset($whole['elements']['h1'],$whole['elements']['quote'],$whole['elements']['button']),'Broad design context covers main foundations');
$r=native_patch($p,'{"studio":{"ranks":{"h3":2}}}');patch_check(!is_wp_error($r)&&$r['project']['typography']['h3']['rank']===2&&$r['project']['typography']['h3']['scaleLinked'],'Studio rank computes linked heading size');
$r=native_patch($p,'{"studio":{"layout":{"wideMin":300}},"theme":{"settings":{"layout":{"wideSize":"200rem"}}}}');patch_check(!is_wp_error($r)&&$r['project']['layout']['wideMin']===300&&$r['project']['layout']['wideMax']===400,'Whole layout patch validated together, not as invalid intermediate state');
$r=native_patch($p,'{"theme":{"settings":{},"styles":{}}}');patch_check(!is_wp_error($r)&&$r['changesCount']===0,'Empty native fragments are no-ops');
$r=native_patch($p,'{"theme":{"$schema":"https://schemas.wp.org/wp/7.1/theme.json","version":3}}');patch_check(!is_wp_error($r),'Schema marker accepted without fetching');
$hover=$p;$hover['design']['styles']['button']['hover']['paddingH']=4;
$r=native_patch($hover,'{"theme":{"styles":{"elements":{"button":{":hover":{"spacing":{"padding":{"top":"8px"}}}}}}}}');patch_check(!is_wp_error($r)&&$r['project']['design']['styles']['button']['hover']['paddingSides']['left']===4.0,'Partial state padding preserves state-specific horizontal padding');
$r=native_patch($p,'{"theme":{"styles":{"elements":{"h3":{"typography":{"fontSize":"24px"}}}}}}');$json=MTS_Project::theme_json($r['project']);patch_check($json['styles']['elements']['h3']['typography']['fontSize']==='1.5rem','Native input appears correctly in exported JSON');

echo "$n theme patch checks passed. Context bytes: ".strlen(wp_json_encode($small)).' / '.strlen(wp_json_encode($whole))."\n";
