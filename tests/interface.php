<?php
require getenv('WP_ROOT').'/wp-load.php';$n=0;function interface_check($ok,$message){global $n;if(!$ok)throw new RuntimeException($message);++$n;}
$seed=MTS_Project::defaults();$p=MTS_Charts::apply($seed,'atelier');interface_check(!is_wp_error($p),'Interface applies');
interface_check(MTS_Charts::catalogue()['atelier']['name']==='Interface','Named chart keeps internal identity');
interface_check($p['scale']['base']===1.125&&$p['typography']['body']['size']===1.125,'18px text');
interface_check($p['typography']['h3']['rank']===2&&$p['typography']['h1']['scaleLinked'],'Contrasted linked ranks');
interface_check($p['design']['styles']['h1']['normal']['weight']==='800','Variable font extra bold');
interface_check($p['headingGaps']['h2']['before']>$p['headingGaps']['h2']['after']*2,'Groups separated, title stays close to text');
interface_check($p['design']['styles']['quote']['normal']['before']===8.0,'Quotation breathes');
interface_check($p['layout']===$seed['layout']&&$p['adaptation']==$seed['adaptation'],'Layout and responsive policy retained');
interface_check(MTS_Project::validate($p)===$p,'Stable validated roundtrip');
foreach(array('standard','classic-premium','atelier','editorial')as $id){$v=MTS_Charts::apply($seed,$id);$palette=$v['design']['palette'];interface_check(count($palette)===10,'Ten colors '.$id);interface_check(array_column($palette,'slug')===array('base','contrast','accent','accent-2','accent-3','accent-4','accent-5','accent-6','accent-7','accent-8'),'Stable slugs '.$id);$j=MTS_Project::theme_json($v);interface_check(count($j['settings']['color']['palette'])===10,'Native export palette '.$id);}
$f=MTS_Exporter::files($p);interface_check(!is_wp_error($f)&&isset(json_decode($f['theme.json'],true)['styles']['css'],$f['theme.json']),'Standalone export');$j=json_decode($f['theme.json'],true);interface_check(count($j['settings']['spacing']['spacingSizes'])===5&&count($j['settings']['typography']['fontSizes'])===5,'Five shared spacing/type presets');
$five=$p;$five['grid']['base']=5;$five=MTS_Project::validate($five);interface_check(!is_wp_error($five)&&$five['headingGaps']!==$p['headingGaps'],'Recommended rhythm follows grid');
$old=$p;$old['hierarchy']='regular';$old=MTS_Project::apply_recommended($old);$neutral=$old;$neutral['chart']['id']='';$neutral=MTS_Project::apply_recommended($neutral);interface_check($old['headingGaps']===$neutral['headingGaps'],'Legacy Atelier regular rhythm stays unchanged');
$manual=$p;$manual['rhythmMode']='custom';$manual['headingGaps']['h2']['before']=3;$manual=MTS_Project::validate($manual);interface_check($manual['headingGaps']['h2']['before']===3.0,'Manual rhythm respected');
file_put_contents(getenv('MTS_INTERFACE_FIXTURE')?:sys_get_temp_dir().'/mts-interface.json',wp_json_encode(array('project'=>$p,'five'=>$five)));
echo "$n Interface checks passed.\n";
