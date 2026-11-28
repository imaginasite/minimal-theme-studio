<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/button-styles.php */
$root=getenv('WP_ROOT');if(!$root||!is_file($root.'/wp-load.php')){exit("Set WP_ROOT.\n");}require $root.'/wp-load.php';
$count=0;function button_check($ok,$label){global $count;if(!$ok){throw new RuntimeException($label);}++$count;echo "PASS $label\n";}
$p=MTS_Project::defaults();button_check($p['design']['buttonStyles']===array(array('slug'=>'outline','name'=>__( 'Outline', 'minimal-theme-studio' ))),'Native outline available by default');
$legacy=$p;unset($legacy['design']['buttonStyles']);$legacy['design']['styles']['button']['normal']=array('background'=>'palette:accent','paddingH'=>4);
$legacy=MTS_Project::validate($legacy);button_check(!is_wp_error($legacy)&&$legacy['design']['styles']['button']['normal']['paddingH']===4.0,'Existing filled settings preserved');
button_check(count($legacy['design']['buttonStyles'])===1,'Old projects gain outline without duplicate styles');
button_check(MTS_Project::validate($legacy)===$legacy,'Migration idempotent');
$p['design']['buttonStyles'][]=array('slug'=>'mts-bouton-1','name'=>'Secondaire');
$p['design']['styles']['button--mts-bouton-1']=array(
 'normal'=>array('background'=>'transparent','text'=>'palette:accent','borderWidth'=>2,'borderColor'=>'palette:accent','paddingH'=>4,'paddingV'=>1,'customCss'=>'text-transform: uppercase;'),
 'hover'=>array('background'=>'palette:accent','text'=>'palette:base','customCss'=>'letter-spacing: 2px;'),
);
$p['design']['canvas']=array(array('id'=>'filled','type'=>'button','style'=>''),array('id'=>'outlined','type'=>'button','style'=>'outline'),array('id'=>'secondary','type'=>'button','style'=>'mts-bouton-1'));
$p=MTS_Project::validate($p);button_check(!is_wp_error($p),'Style declarations and three sample choices validate');
$j=MTS_Project::theme_json($p);$v=$j['styles']['blocks']['core/button']['variations'];
button_check(isset($v['outline'],$v['mts-bouton-1']),'Native theme.json variations exported');
button_check($v['outline']['color']['background']==='transparent'&&$v['outline']['border']['width']==='1px','Outline is transparent with explicit border');
button_check($v['mts-bouton-1']['color']['text']==='var:preset|color|accent','Variant keeps live palette references');
button_check($v['mts-bouton-1']['spacing']['padding']['left']==='2rem'&&$v['mts-bouton-1']['spacing']['padding']['top']==='0.5rem','Variant keeps independent horizontal/vertical padding');
$css=MTS_Design::css($p);$selector=MTS_Design::button_selector('mts-bouton-1');
button_check(strpos($css,$selector.'{color:var(--wp--preset--color--accent);background-color:transparent;')!==false,'Normal CSS scoped to named wrapper');
button_check(strpos($css,$selector.':hover{color:var(--wp--preset--color--base);')!==false,'Variant hover scoped independently');
button_check(strpos($css,$selector.'{text-transform: uppercase;}')!==false&&strpos($css,$selector.':hover{letter-spacing: 2px;}')!==false,'Normal and hover advanced CSS scoped to variant');
button_check(strpos(MTS_Design::css($p,true),$selector.'.mts-state-hover')!==false,'Simulated hover retains variant selector');
$html=MTS_Design::specimen($p);
button_check(strpos($html,'class="wp-block-button is-style-outline"')!==false&&strpos($html,'"className":"is-style-mts-bouton-1"')!==false,'Specimen uses native style classes and block attributes');
$files=MTS_Exporter::files($p);button_check(strpos($files['functions.php'],"register_block_style( 'core/button'")!==false&&strpos($files['functions.php'],"'label' => 'Secondaire'")!==false,'Standalone theme registers custom native style');
button_check(strpos($files['functions.php'],"'name' => 'outline'")===false,'Built-in outline is not redundantly registered');
$changed=$p;$changed['design']['styles']['button']['normal']['background']='#ff0000';
button_check(MTS_Design::effective($changed,'button--mts-bouton-1')===MTS_Design::effective($p,'button--mts-bouton-1'),'Filled overrides do not change named variant properties');
$changed['grid']['base']=5;$v=MTS_Project::theme_json($changed)['styles']['blocks']['core/button']['variations']['mts-bouton-1'];
button_check($v['spacing']['padding']['left']==='1.25rem','Variant spacing follows grid');
foreach(array(array('slug'=>'fill','name'=>'Reserved'),array('slug'=>'outline','name'=>'Duplicate'),array('slug'=>'bad;body','name'=>'Unsafe'),array('slug'=>'valid','name'=>''))as $style){$bad=$p;$bad['design']['buttonStyles'][]=$style;button_check(is_wp_error(MTS_Project::validate($bad)),'Reject invalid/reserved duplicate style '.$style['slug']);}
$bad=$p;$bad['design']['canvas'][0]['style']='missing';button_check(is_wp_error(MTS_Project::validate($bad)),'Reject unknown sample style');
$bad=$p;$bad['design']['styles']['button--missing']['normal']=array('radius'=>1);button_check(is_wp_error(MTS_Project::validate($bad)),'Reject settings for unknown variant');
$bad=$p;$bad['design']['styles']['button--outline']['normal']['text']='transparent';button_check(is_wp_error(MTS_Project::validate($bad)),'Transparency restricted to background control');
$bad=$p;$bad['design']['styles']['button--outline']['normal']['background']='transparent;body{opacity:0}';button_check(is_wp_error(MTS_Project::validate($bad)),'Reject injected transparent declaration');
file_put_contents(sys_get_temp_dir().'/mts21-theme.json',$files['theme.json']);
file_put_contents(sys_get_temp_dir().'/mts21-blocks.html',MTS_Project::specimen($p));
echo "$count button style checks passed.\n";
