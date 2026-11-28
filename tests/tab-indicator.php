<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/tab-indicator.php */
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function indicator_check($v,$m){global $n;if(!$v){throw new RuntimeException($m);}++$n;}
$p=MTS_Project::defaults();
indicator_check(strpos(MTS_Design::css($p),'border-bottom:2px solid currentColor;')!==false,'Legacy native marker preserved');
$p['design']['styles']['tabs']['active']=array('indicatorVisible'=>false,'indicatorHeight'=>5,'indicatorColor'=>'palette:accent-3');
$p=MTS_Project::validate($p);indicator_check(!is_wp_error($p),'Fields validate');indicator_check(MTS_Project::validate($p)===$p,'Round trip');
$css=MTS_Design::css($p);indicator_check(strpos($css,'display:none;border-bottom:5px solid var(--wp--preset--color--accent-3);')!==false,'Hidden marker and palette ref');
$p['design']['extraStyles']['tabs'][]=array('slug'=>'custom-tabs','name'=>'Custom');
$p['design']['styles']['tabs--custom-tabs']['active']=array('indicatorVisible'=>true,'indicatorHeight'=>0,'indicatorColor'=>'#ff0000');
$p=MTS_Project::validate($p);indicator_check(!is_wp_error($p),'Named variant validates');
$needle='.wp-block-tabs.is-style-custom-tabs .wp-block-tab-list button[aria-selected="true"]::before';
indicator_check(strpos(MTS_Design::css($p),$needle)!==false,'Scoped named indicator');
indicator_check(strpos(MTS_Design::css($p),'display:block;border-bottom:0px solid #ff0000;')!==false,'Zero height and custom color');
indicator_check(strpos(MTS_Design::css($p,true),'.mts-state-active::before')!==false,'Simulated preview state');
$files=MTS_Exporter::files($p);indicator_check(!is_wp_error($files),'Standalone export');
indicator_check(strpos(implode("\n",$files),str_replace('::before',')::before',$needle))!==false,'Indicator CSS exported');
foreach(array(array('indicatorVisible','yes'),array('indicatorHeight',-1),array('indicatorHeight',17),array('indicatorColor','palette:missing'),array('indicatorColor','red;display:none'))as $bad){$q=$p;$q['design']['styles']['tabs']['active'][$bad[0]]=$bad[1];indicator_check(is_wp_error(MTS_Project::validate($q)),'Reject invalid '.$bad[0]);}
$q=$p;$q['design']['styles']['button']['active']=array('indicatorVisible'=>true);indicator_check(is_wp_error(MTS_Project::validate($q)),'Only tabs');
$q=$p;$q['design']['styles']['tabs']['normal']=array('indicatorHeight'=>2);indicator_check(is_wp_error(MTS_Project::validate($q)),'Only active');
echo "$n tab indicator checks passed.\n";
