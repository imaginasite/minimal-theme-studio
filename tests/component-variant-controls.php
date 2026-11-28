<?php
/** Disposable WordPress: named composite styles retain every editable part. */
require getenv('WP_ROOT').'/wp-load.php';$count=0;
function variant_control_check($ok,$message){global $count;if(!$ok)throw new RuntimeException($message);$count++;echo "PASS $message\n";}
$p=MTS_Charts::apply(MTS_Project::defaults(),'standard');
foreach(array('tabs','accordion')as $family){
 $slug='qa-'.$family;$p['design']['extraStyles'][$family][]=array('slug'=>$slug,'name'=>'QA '.$family);
 foreach(MTS_Styles::base_keys($family)as $base){$p['design']['styles'][$base.'--'.$slug]=array();foreach($base===$family?array('normal','hover','active'):array('normal')as $state)$p['design']['styles'][$base.'--'.$slug][$state]=MTS_Design::effective($p,$base,$state);}
 $p['design']['canvas'][]=array('id'=>'qa-'.$family,'type'=>$family,'style'=>$slug);
}
variant_control_check(!isset($p['design']['styles']['accordion--qa-accordion']['active']['indicatorColor']),'Accordion copy excludes tab indicator');
variant_control_check(isset($p['design']['styles']['tabs--qa-tabs']['active']['indicatorColor']),'Tab copy keeps indicator');
$p['design']['styles']['tabs-list--qa-tabs']['normal']=array_replace($p['design']['styles']['tabs-list--qa-tabs']['normal'],array('gap'=>2,'justify'=>'center','wrap'=>'nowrap'));
$p['design']['styles']['tabs-container--qa-tabs']['normal']['gap']=3;
$p['design']['styles']['accordion-container--qa-accordion']['normal']['gap']=2;
$p['design']['styles']['accordion-item--qa-accordion']['normal']['gap']=1;
$q=MTS_Project::validate($p);variant_control_check(!is_wp_error($q),'Whole variants with modified parts validate');variant_control_check(MTS_Project::validate($q)===$q,'Variant controls survive save/reload validation');
foreach(array('tabs-list','tabs-container','accordion-container','accordion-item')as $base)variant_control_check((float)MTS_Design::effective($q,$base)['gap']===0.0,'Default '.$base.' stays unchanged');
$css=MTS_Styles::css($q);variant_control_check(strpos($css,'.wp-block-tabs.is-style-qa-tabs .wp-block-tab-list{')!==false&&strpos($css,'justify-content:center;')!==false&&strpos($css,'flex-wrap:nowrap;')!==false,'Variant bar alignment and wrapping exported');
variant_control_check(strpos($css,'.wp-block-tabs.is-style-qa-tabs>:where(*+*){margin-block-start:1.5rem;}')!==false,'Variant bar/panel spacing exported');
variant_control_check(strpos($css,'.wp-block-accordion.is-style-qa-accordion>:where(*+*){margin-block-start:1rem;}')!==false,'Accordion container spacing exported');
variant_control_check(strpos($css,'.wp-block-accordion.is-style-qa-accordion .wp-block-accordion-item>:where(*+*){margin-block-start:0.5rem;}')!==false,'Accordion item spacing exported');
$f=MTS_Exporter::files($q);variant_control_check(!is_wp_error($f),'Configured composite variants export autonomously');$j=json_decode($f['theme.json'],true);
variant_control_check($j['styles']['blocks']['core/tabs']['variations']['qa-tabs']['spacing']['blockGap']==='1.5rem','Native tabs variation retains root gap');
variant_control_check($j['styles']['blocks']['core/accordion']['variations']['qa-accordion']['spacing']['blockGap']==='1rem','Native accordion variation retains root gap');
variant_control_check(!isset($j['styles']['blocks']['core/tabs']['variations']['qa-accordion']),'Style definitions stay in their own family');
echo "$count composite variant checks passed.\n";
