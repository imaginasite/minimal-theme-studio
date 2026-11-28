<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/component-parts.php */
$root=getenv('WP_ROOT');if(!$root||!is_file($root.'/wp-load.php')){exit("Set WP_ROOT.\n");}require $root.'/wp-load.php';
$count=0;function part_check($ok,$name){global $count;if(!$ok){throw new RuntimeException($name);}++$count;echo "PASS $name\n";}
$p=MTS_Project::defaults();$p['design']['styles']=array(
 'tabs'=>array('normal'=>array('background'=>'palette:accent-2'),'active'=>array('background'=>'palette:accent')),
 'tabs-container'=>array('normal'=>array('gap'=>3,'paddingH'=>2)),
 'tabs-list'=>array('normal'=>array('background'=>'palette:contrast','gap'=>1,'justify'=>'center','wrap'=>'wrap')),
 'tabs-panels'=>array('normal'=>array('paddingV'=>1,'borderWidth'=>1)),
 'tabs-panel'=>array('normal'=>array('background'=>'palette:base','text'=>'palette:contrast','paddingH'=>3,'paddingV'=>2,'size'=>1.25)),
 'accordion-container'=>array('normal'=>array('gap'=>1)),
 'accordion-item'=>array('normal'=>array('radius'=>8,'borderWidth'=>1)),
 'accordion-panel'=>array('normal'=>array('paddingH'=>2,'background'=>'palette:accent-2','weight'=>'500')),
);
$p=MTS_Project::validate($p);part_check(!is_wp_error($p),'All native component parts validate');$j=MTS_Project::theme_json($p);$b=$j['styles']['blocks'];
foreach(array('core/tabs','core/tab-list','core/tab-panels','core/tab-panel','core/accordion','core/accordion-item','core/accordion-panel')as $key){part_check(isset($b[$key]),'Native style exported for '.$key);}
part_check(!isset($b['core/tab-list']['color'])&&!isset($b['core/tab-list']['border']),'Parent bar color is not routed to buttons by core metadata');
part_check('0.5rem'===$b['core/tab-list']['spacing']['blockGap'],'Bar gap exported independently');
part_check('1.5rem'===$b['core/tabs']['spacing']['blockGap'],'Bar-to-panels gap exported independently');
part_check('1.5rem'===$b['core/tab-panel']['spacing']['padding']['left'],'Panel horizontal padding exported');
part_check('1rem'===$b['core/tab-panel']['spacing']['padding']['top'],'Panel vertical padding exported');
part_check('8px'===$b['core/accordion-item']['border']['radius'],'Accordion item radius exported');
$css=MTS_Design::css($p);
part_check(false!==strpos($css,':where(.wp-block-tabs) .wp-block-tab-list{box-sizing:border-box;background-color:var(--wp--preset--color--contrast);'),'Bar background targets the parent');
part_check(false!==strpos($css,'justify-content:center;')&&false!==strpos($css,'flex-wrap:wrap;'),'Bar alignment and wrapping exported');
part_check(false!==strpos($css,'.wp-block-tab-panel :where(p,li){color:var(--wp--preset--color--contrast);font-size:1.25rem;'),'Panel typography reaches text blocks');
part_check(preg_match('/\.wp-block-accordion-panel :where\(p,li\)\{[^}]*font-weight:500;/', $css)===1,'Accordion panel text style exported');
part_check($p['design']['styles']['tabs']['normal']['background']==='palette:accent-2','Legacy tab-label styles preserved');
$d=MTS_Project::defaults();part_check(0===MTS_Design::effective($d,'tabs-list')['gap'],'New bars compact by default');
foreach(array(array('tabs-list','justify','space-evenly'),array('tabs-list','wrap','url(evil)'),array('tabs-panel','paddingH',99))as $bad){$x=$p;$x['design']['styles'][$bad[0]]['normal'][$bad[1]]=$bad[2];part_check(is_wp_error(MTS_Project::validate($x)),'Reject invalid part property '.$bad[1]);}
file_put_contents(sys_get_temp_dir().'/mts17-parts.json',wp_json_encode($j));echo "$count component-part checks passed.\n";
