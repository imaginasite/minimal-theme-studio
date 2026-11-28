<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/shadows.php */
$root=getenv('WP_ROOT');if(!$root||!is_file($root.'/wp-load.php')){exit("Set WP_ROOT.\n");}require $root.'/wp-load.php';
$count=0;function shadow_check($ok,$label){global $count;if(!$ok){throw new RuntimeException($label);}++$count;echo "PASS $label\n";}
$d=MTS_Effects::defaults();$slugs=array('natural','deep','sharp','outlined','crisp');
shadow_check(array_column($d,'slug')===$slugs,'All five core shadow identifiers');
$expected=array('6px 6px 9px 0px rgba(0,0,0,0.2)','12px 12px 50px 0px rgba(0,0,0,0.4)','6px 6px 0px 0px rgba(0,0,0,0.2)','6px 6px 0px -3px rgba(255,255,255,1), 6px 6px 0px 0px rgba(0,0,0,1)','6px 6px 0px 0px rgba(0,0,0,1)');
foreach($d as $i=>$s){shadow_check(MTS_Effects::shadow_value($s)===$expected[$i],'Native dimensions and colors '.$s['slug']);}
$old=array_slice($d,0,3);$old[0]=array('slug'=>'natural','name'=>'Mon ombre douce','x'=>0,'y'=>2,'blur'=>18,'spread'=>0,'color'=>'#123456','opacity'=>12);
$m=MTS_Effects::validate_shadows($old);
shadow_check(count($m)===5&&$m[0]['name']==='Mon ombre douce'&&$m[0]['blur']==18,'Existing edited names and values survive migration');
shadow_check(array_column($m,'slug')===$slugs,'Only missing native presets are appended');
shadow_check(MTS_Effects::validate_shadows($m)===$m,'Migration is idempotent');
$custom=$d[0];$custom['slug']='mts-shadow-1';$custom['name']='Carte';$custom['blur']=20;$m[]=$custom;
$p=MTS_Project::defaults();$p['design']['shadows']=$m;$p['design']['styles']['button']['normal']=array('shadow'=>'shadow:mts-shadow-1');$p=MTS_Project::validate($p);
shadow_check(!is_wp_error($p),'Additional named preset and element reference validate');
$j=MTS_Project::theme_json($p);shadow_check(count($j['settings']['shadow']['presets'])===6,'Additional preset exported');
shadow_check($j['styles']['elements']['button']['shadow']==='var:preset|shadow|mts-shadow-1','Additional preset uses live native reference');
shadow_check(strpos($j['settings']['shadow']['presets'][3]['shadow'],', 6px')!==false,'Both outlined layers exported');
$p['design']['shadows'][3]['layers'][0]['blur']=4;$p=MTS_Project::validate($p);
shadow_check(!is_wp_error($p)&&strpos(MTS_Effects::shadow_value($p['design']['shadows'][3]),'4px 0px rgba(0,0,0,1)')!==false,'Second outlined layer is editable and persisted');
shadow_check(substr_count(MTS_Effects::drop_filter($d[3]),'drop-shadow(')===2,'Multilayer drop filter remains valid');
$x=$d;$x[3]['layers'][0]['color']='bad';shadow_check(is_wp_error(MTS_Effects::validate_shadows($x)),'Invalid secondary layer rejected');
$x=$d;$x[3]['layers'][0]['layers']=array();shadow_check(is_wp_error(MTS_Effects::validate_shadows($x)),'Nested layers rejected');
$x=$d;for($i=0;$i<7;$i++){$v=$custom;$v['slug']='mts-shadow-'.($i+1);$x[]=$v;}
shadow_check(count(MTS_Effects::validate_shadows($x))===12,'Twelve presets accepted');
$v=$custom;$v['slug']='mts-shadow-last';$x[]=$v;shadow_check(is_wp_error(MTS_Effects::validate_shadows($x)),'Preset limit enforced');
$x=$d;$x[]=$d[0];shadow_check(is_wp_error(MTS_Effects::validate_shadows($x)),'Duplicate identifiers rejected');
file_put_contents(sys_get_temp_dir().'/mts19-theme.json',wp_json_encode($j));
echo "$count shadow checks passed.\n";
