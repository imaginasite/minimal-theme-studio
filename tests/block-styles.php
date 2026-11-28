<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/block-styles.php */
$root=getenv('WP_ROOT');if(!$root||!is_file($root.'/wp-load.php')){exit("Set WP_ROOT.\n");}require $root.'/wp-load.php';
$count=0;function style_check($ok,$label){global $count;if(!$ok){throw new RuntimeException($label);}++$count;echo "PASS $label\n";}
$p=MTS_Project::defaults();foreach(array('heading','body','tabs','accordion')as $f){$p['design']['extraStyles'][$f][]=array('slug'=>'mts-'.$f.'-1','name'=>'Variante '.$f);}
$p['design']['textSelections']=array(0=>'mts-heading-1',3=>'mts-heading-1',1=>'mts-body-1');
$p['design']['styles']=array(
 'heading--mts-heading-1'=>array('normal'=>array('text'=>'palette:accent','weight'=>'700','customCss'=>'text-transform: uppercase;')),
 'body--mts-body-1'=>array('normal'=>array('text'=>'palette:accent-3','letterSpacing'=>1)),
 'tabs--mts-tabs-1'=>array('normal'=>array('text'=>'palette:base','background'=>'palette:contrast'),'hover'=>array('background'=>'palette:accent')),
 'tabs-container--mts-tabs-1'=>array('normal'=>array('gap'=>3)),
 'tabs-panel--mts-tabs-1'=>array('normal'=>array('background'=>'palette:accent-2','paddingH'=>2)),
 'accordion--mts-accordion-1'=>array('normal'=>array('text'=>'palette:accent')),
 'accordion-panel--mts-accordion-1'=>array('normal'=>array('paddingV'=>2)),
);
$p['design']['canvas']=array(array('id'=>'tabs','type'=>'tabs','style'=>'mts-tabs-1'),array('id'=>'accordion','type'=>'accordion','style'=>'mts-accordion-1'));
$p=MTS_Project::validate($p);style_check(!is_wp_error($p),'New family definitions, text assignments and composite parts validate');
style_check(MTS_Project::validate($p)===$p,'Named styles survive validation round trip');
$html=MTS_Project::specimen($p);$blocks=parse_blocks($html);$styled=array();foreach($blocks as $b){if(!empty($b['attrs']['className'])){$styled[]=$b['attrs']['className'];}}
style_check(count(array_filter($styled,static function($s){return 0===strpos($s,'is-style-mts-heading-1');}))===2&&$p['design']['textSelections'][0]!==$p['design']['textSelections'][3],'Legacy H1 and H2 uses become independent variants');
style_check(in_array('is-style-mts-body-1',$styled,true),'Paragraph style assigned to chosen specimen only');
style_check(strpos($html,'wp-block-tabs is-style-mts-tabs-1')!==false&&strpos($html,'wp-block-accordion is-style-mts-accordion-1')!==false,'Native composite root class and attributes exported');
$j=MTS_Project::theme_json($p);$b=$j['styles']['blocks'];
style_check(isset($b['core/heading']['variations']['mts-heading-1']['css'])&&!isset($b['core/heading']['variations']['mts-heading-1']['color']),'Heading exports level-scoped CSS instead of a broad variation');
style_check($b['core/paragraph']['variations']['mts-body-1']['typography']['letterSpacing']==='1px','Paragraph uses native block variation');
style_check($b['core/tabs']['variations']['mts-tabs-1']['spacing']['blockGap']==='1.5rem','Composite native variation describes container');
style_check($j['styles']['elements']['h1']['typography']['fontSize']===MTS_Project::theme_json(MTS_Project::defaults())['styles']['elements']['h1']['typography']['fontSize'],'Grid sizes preserved');
$css=MTS_Design::css($p);
style_check(strpos($css,'h1.wp-block-heading.is-style-mts-heading-1{color:var(--wp--preset--color--accent);')!==false,'Heading appearance scoped by style');
style_check(strpos($css,'p.is-style-mts-body-1{color:var(--wp--preset--color--accent-3);')!==false,'Paragraph appearance scoped by style');
style_check(strpos($css,'.wp-block-tabs.is-style-mts-tabs-1 .wp-block-tab-panel{background-color:var(--wp--preset--color--accent-2);')!==false,'Tab panel appearance scoped under selected root style');
style_check(strpos($css,'.wp-block-tabs.is-style-mts-tabs-1 .wp-block-tab-list button:hover{background-color:var(--wp--preset--color--accent);')!==false,'Composite hover scoped by style');
style_check(strpos($css,'h1.wp-block-heading.is-style-mts-heading-1{text-transform: uppercase;}')!==false,'Advanced CSS targets named text style');
$files=MTS_Exporter::files($p);foreach(array('core/heading','core/paragraph','core/tabs','core/accordion')as $block){style_check(strpos($files['functions.php'],"register_block_style( '".$block."'")!==false,'Standalone registration '.$block);}
$legacy=$p;unset($legacy['design']['extraStyles'],$legacy['design']['textSelections']);$legacy['design']['styles']=array();$legacy['design']['canvas']=array();
style_check(!is_wp_error(MTS_Project::validate($legacy)),'Old projects migrate without new assignments');
foreach(array(array('textSelections',array(1=>'mts-heading-1')),array('textSelections',array(63=>'mts-body-1')),array('extraStyles',array('link'=>array())),array('extraStyles',array('heading'=>array(array('slug'=>'bad;css','name'=>'Bad')))))as $bad){$x=$p;$x['design'][$bad[0]]=$bad[1];style_check(is_wp_error(MTS_Project::validate($x)),'Reject invalid '.$bad[0]);}
$clean=$p;$clean['design']['extraStyles']['heading']=array();foreach(array_keys($clean['design']['styles'])as $key)if(0===strpos($key,'heading--'))unset($clean['design']['styles'][$key]);unset($clean['design']['textSelections'][0],$clean['design']['textSelections'][3]);
$clean=MTS_Project::validate($clean);style_check(!is_wp_error($clean),'Clean style removal accepted');
style_check(strpos(MTS_Exporter::files($clean)['functions.php'],"'name' => 'mts-heading-1'")===false,'Deleted definition not registered in export');
file_put_contents(sys_get_temp_dir().'/mts24-theme.json',$files['theme.json']);echo "$count block style checks passed.\n";
