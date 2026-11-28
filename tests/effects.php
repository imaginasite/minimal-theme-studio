<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/effects.php */
$root=getenv('WP_ROOT');if(!$root||!is_file($root.'/wp-load.php')){exit("Set WP_ROOT.\n");}require $root.'/wp-load.php';
$count=0;function effect_check($ok,$label){global $count;if(!$ok){throw new RuntimeException($label);}++$count;echo "PASS $label\n";}
$p=MTS_Project::defaults();$p['design']['styles']['button']=array(
    'normal'=>array('paddingSides'=>array('top'=>1,'right'=>2,'bottom'=>3,'left'=>4),'paddingUnit'=>'grid','paddingLinked'=>false,
        'marginSides'=>array('top'=>1,'right'=>0,'bottom'=>2,'left'=>0),'marginUnit'=>'rem',
        'borderSides'=>array('top'=>2,'right'=>0,'bottom'=>0,'left'=>0),'borderUnit'=>'px','borderLinked'=>false,'borderStyle'=>'dashed','borderColor'=>'palette:accent',
        'shadow'=>'shadow:natural','customCss'=>'text-transform: uppercase; transition: background-color .2s ease;'),
    'hover'=>array('customCss'=>'opacity: .7;','shadow'=>'none'),
);
$p['design']['styles']['tabs-panel']['normal']=array('shadow'=>'shadow:deep','shadowType'=>'drop','paddingSides'=>array('top'=>4),'paddingUnit'=>'px');
$p['design']['styles']['h1']['normal']=array('shadow'=>'custom','shadowCustom'=>array('x'=>0,'y'=>1,'blur'=>3,'spread'=>0,'opacity'=>20,'color'=>'#123456'),'borderSides'=>array('bottom'=>1),'customCss'=>'text-wrap: balance;');
$p['layout']['paddingSides']=array('top'=>0,'right'=>3,'bottom'=>1,'left'=>2);$p['layout']['paddingUnit']='grid';$p['layout']['paddingLinked']=false;
$p=MTS_Project::validate($p);effect_check(!is_wp_error($p),'Directional fields and reusable/custom/drop shadows validate');
$j=MTS_Project::theme_json($p);$button=$j['styles']['elements']['button'];
foreach(array('top'=>'0.5rem','right'=>'1rem','bottom'=>'1.5rem','left'=>'2rem') as $side=>$v){effect_check($button['spacing']['padding'][$side]===$v,'Button padding '.$side);}
effect_check('1rem'===$button['spacing']['margin']['top']&&'0rem'===$button['spacing']['margin']['left'],'Independent external margin units');
effect_check('2px'===$button['border']['top']['width']&&'0px'===$button['border']['right']['width'],'Top-only border exported');
effect_check('dashed'===$button['border']['top']['style']&&'var:preset|color|accent'===$button['border']['top']['color'],'Side style and color reference exported');
effect_check('var:preset|shadow|natural'===$button['shadow'],'Box shadow retains native preset reference');
effect_check('none'===$button[':hover']['shadow'],'Hover can remove the normal shadow');
effect_check(!isset($j['styles']['blocks']['core/tab-panel']['shadow']),'Drop shadow does not become a second native box shadow');
effect_check(count($j['settings']['shadow']['presets'])===5&&!$j['settings']['shadow']['defaultPresets'],'Five native reusable presets');
effect_check(strpos($j['styles']['css'],':where(.wp-element-button:hover),:where(.wp-block-button__link:hover){opacity: .7;}')!==false,'Advanced CSS stored in native global CSS with scoped state');
effect_check(strpos($j['styles']['css'],':where(h1){text-wrap: balance;}')!==false,'Heading advanced CSS scoped to its tag');
effect_check('1.5rem'===$j['styles']['spacing']['padding']['right'],'Root directional padding preserves the chosen value');
effect_check('0.5rem'===$j['styles']['spacing']['padding']['bottom'],'Root bottom padding follows grid');
$css=MTS_Design::css($p);
effect_check(strpos($css,'border-top-width:2px;border-top-style:dashed;border-right-width:0px;')!==false,'Directional CSS wins over legacy shorthand');
effect_check(strpos($css,'filter:var(--mts--drop-filter--deep);box-shadow:none;')!==false,'Drop-shadow filter exported');
effect_check(strpos($css,'--mts--drop-shadow--deep:12px 12px 50px rgba(0,0,0,0.4)')!==false,'Drop variant omits box-only spread');
effect_check(strpos($css,'box-shadow:var(--wp--preset--shadow--natural);')!==false,'Portable stylesheet retains shared shadow reference');
effect_check(strpos($css,'rgba(18,52,86,0.2)')!==false,'Local custom shadow exported');
effect_check(strpos(MTS_Design::css($p,true),'.mts-state-hover{opacity: .7;}')!==false,'Hover preview receives custom CSS');
$changed=$p;$changed['design']['shadows'][0]['blur']=18;$j2=MTS_Project::theme_json($changed);
effect_check($button['shadow']===$j2['styles']['elements']['button']['shadow']&&strpos($j2['settings']['shadow']['presets'][0]['shadow'],'18px')!==false,'Editing global preset preserves live element reference');
$changed=$p;$changed['grid']['base']=5;$j2=MTS_Project::theme_json($changed);
effect_check('0.3125rem'===$j2['styles']['elements']['button']['spacing']['padding']['top'],'Grid padding follows changed base');
effect_check('4px'===$j2['styles']['blocks']['core/tab-panel']['spacing']['padding']['top'],'Pixel padding remains independent');
effect_check(strpos($css,'box-shadow:var(--wp--preset--shadow--natural);filter:none;')!==false,'Box mode clears an inherited drop filter, including states');
$round=MTS_Project::validate($p);effect_check($round==$p,'New settings survive round-trip validation');
$legacy=MTS_Project::defaults();unset($legacy['design']['shadows']);$legacy['design']['styles']['button']['normal']=array('paddingH'=>4,'paddingV'=>1);
$legacy=MTS_Project::validate($legacy);$lj=MTS_Project::theme_json($legacy);
effect_check('2rem'===$lj['styles']['elements']['button']['spacing']['padding']['left']&&'0.5rem'===$lj['styles']['elements']['button']['spacing']['padding']['top'],'Old horizontal and vertical padding preserved');
effect_check(count($legacy['design']['shadows'])===5,'Old projects acquire default presets without styling elements');
foreach(array('text-wrap: balance;','--local-size: 2rem; font-size: calc(var(--local-size) * 2);','content: "→";','/* note */ opacity:.5;','')as $valid){effect_check(MTS_Effects::valid_css($valid),'Accept developer declarations '.substr($valid,0,20));}
foreach(array('p{color:red;}','</style><script>alert(1)</script>','@import "evil";','background:url(https://example.org);','color: red; } body { opacity:0;','filter:expression(evil);','color','color:calc(2px;','color: /* unfinished')as $invalid){$bad=$p;$bad['design']['styles']['h1']['normal']['customCss']=$invalid;effect_check(is_wp_error(MTS_Project::validate($bad)),'Reject malformed or unscoped CSS '.substr($invalid,0,20));}
foreach(array(array('paddingSides',array('top'=>'1;evil')),array('borderSides',array('up'=>1)),array('borderUnit','evil'),array('paddingLinked','yes'),array('shadow','shadow:missing'),array('shadowType','script'),array('shadowCustom',array('blur'=>-1)),array('borderStyle','url(evil)'))as $badProp){$bad=$p;$bad['design']['styles']['button']['normal'][$badProp[0]]=$badProp[1];effect_check(is_wp_error(MTS_Project::validate($bad)),'Reject invalid '.$badProp[0]);}
$files=MTS_Exporter::files($p);effect_check(!is_wp_error($files)&&strpos(json_decode($files['theme.json'],true)['styles']['css'],'drop-shadow(')!==false,'Theme carries effects without plugin');
file_put_contents(sys_get_temp_dir().'/mts18-theme.json',$files['theme.json']);
echo "$count effects checks passed.\n";
