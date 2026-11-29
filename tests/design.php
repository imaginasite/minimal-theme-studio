<?php
/** Disposable WordPress integration test: WP_ROOT=/path/to/wp php tests/design.php */
$root=getenv('WP_ROOT');if(!$root||!is_file($root.'/wp-load.php')){exit("Set WP_ROOT to a disposable WordPress installation.\n");}require $root.'/wp-load.php';
$checks=0;
function design_assert($ok,$label){global $checks;if(!$ok){throw new RuntimeException($label);}++$checks;echo "PASS $label\n";}
$p=MTS_Project::defaults();$old=$p;unset($old['design']);$old['version']=7;$migrated=MTS_Project::validate($old);design_assert(!is_wp_error($migrated)&&MTS_Project::defaults()['version']===$migrated['version']&&$migrated['typography']==$p['typography'],'Migrate v7 without typography changes');
$p['design']['canvas']=array();foreach(MTS_Design::types()as $i=>$type){$p['design']['canvas'][]=array('id'=>'sample-'.$i,'type'=>$type,'style'=>'');}
$p['design']['listStyles']=array(array('slug'=>'mts-checklist','name'=>'Checklist','marker'=>'check'),array('slug'=>'mts-arrow','name'=>'Flèches','marker'=>'arrow'));
$p['design']['canvas'][4]['style']='mts-checklist';
$p['design']['styles']=array('link'=>array('normal'=>array('text'=>'palette:accent'),'hover'=>array('text'=>'#ff0033','decoration'=>'none')),'button'=>array('hover'=>array('background'=>'palette:accent')),'list--mts-checklist'=>array('normal'=>array('text'=>'palette:accent','gap'=>1.5)),'tabs'=>array('active'=>array('background'=>'palette:accent')),'h1'=>array('normal'=>array('text'=>'palette:accent')));
$p=MTS_Project::validate($p);design_assert(!is_wp_error($p),'All native component settings validate');$j=MTS_Project::theme_json($p);
design_assert('var:preset|color|accent'===$j['styles']['elements']['link']['color']['text'],'Named link color remains a reference');design_assert('#ff0033'===$j['styles']['elements']['link'][':hover']['color']['text'],'Custom hover color remains independent');design_assert('var:preset|color|accent'===$j['styles']['elements']['h1']['color']['text'],'Heading uses same palette reference');
design_assert(count($j['settings']['color']['palette']) >= 5 && $j['settings']['color']['defaultPalette'],'At least five theme colors alongside the enabled WordPress palette');
$css=MTS_Design::css($p);design_assert(false!==strpos($css,'.wp-block-list.is-style-mts-checklist>li::marker{content:"✓  ";}'),'Checklist marker exported');design_assert(false!==strpos($css,'content:"→  ";'),'Arrow marker exported');design_assert(false!==strpos($css,'button[aria-selected="true"]'),'Native selected tabs selector');design_assert(false!==strpos($css,'toggle[aria-expanded="true"]'),'Native open accordion selector');design_assert(false===strpos($css,'mts-state-hover'),'Preview simulations absent from export');
$p['design']['palette'][2]['color']='#aabbcc';$new=MTS_Project::theme_json($p);design_assert($new['styles']['elements']['link']===$j['styles']['elements']['link'],'Palette edits do not replace element references');design_assert('#aabbcc'===$new['settings']['color']['palette'][2]['color'],'Edited palette exported');
$p['grid']['base']=5;design_assert(false!==strpos(MTS_Design::css($p),'margin-block-start:0.46875rem'),'List spacing follows grid unit');
foreach(array('palette'=>array(array('slug'=>'bad;body','name'=>'Bad','color'=>'#ffffff')),'styles'=>array('link'=>array('normal'=>array('text'=>'red; color:blue'))),'canvas'=>array(array('id'=>'id','type'=>'script','style'=>'')),'listStyles'=>array(array('slug'=>'bad','name'=>'Bad','marker'=>'url(evil)')))as $field=>$value){$bad=$p;$bad['design'][$field]=$value;design_assert(is_wp_error(MTS_Project::validate($bad)),'Reject injected '.$field);}
$bad=$p;$bad['design']['styles']['link']['normal']['text']='palette:missing';design_assert(is_wp_error(MTS_Project::validate($bad)),'Reject unknown palette reference');
$bad=$p;$bad['design']['styles']['button']['normal']['padding']=99;design_assert(is_wp_error(MTS_Project::validate($bad)),'Reject oversized dimensions');
$p['design']['styles']['button']['normal']=array('background'=>null);
$inherited=MTS_Project::validate($p);
design_assert(array_key_exists('background',$inherited['design']['styles']['button']['normal']),'Explicit inheritance survives save');
$inherited['globalStyles']['buttonBackground']='palette:accent-2';
design_assert('var:preset|color|accent-2'===MTS_Project::theme_json($inherited)['styles']['elements']['button']['color']['background'],'Clearing the local button background restores the global button color');
$inherited['design']['styles']['button']['normal']['background']='transparent';
design_assert('transparent'===MTS_Project::theme_json($inherited)['styles']['elements']['button']['color']['background'],'An explicit transparent button background overrides the global color');
$files=MTS_Exporter::files($p);design_assert(isset(json_decode($files['theme.json'],true)['styles']['css']),'Portable component stylesheet included');design_assert(false!==strpos($files['functions.php'],"register_block_style( 'core/list'"),'List styles registered by exported theme');design_assert(false!==strpos($files['style.css'],'Requires at least: 7.1'),'Native tabs minimum version declared');
$html=do_blocks(MTS_Project::wrap(MTS_Project::specimen($p),$p));foreach(array('wp-block-tabs','wp-block-tab-list','wp-block-tab-panel','wp-block-accordion','wp-block-accordion-heading__toggle','wp-block-accordion-panel','is-style-mts-checklist')as $cl){design_assert(false!==strpos($html,$cl),'Real native markup '.$cl);}
file_put_contents(sys_get_temp_dir().'/mts14-design-specimen.html',$files['templates/typography.html']);file_put_contents(sys_get_temp_dir().'/mts14-schema.json',$files['theme.json']);
$tracking=MTS_Project::defaults();
$tracking['design']['styles']=array('h2'=>array('normal'=>array('weight'=>'600','decoration'=>'underline','letterSpacing'=>.05)),'body'=>array('normal'=>array('letterSpacing'=>-.02)),'button'=>array('hover'=>array('letterSpacing'=>.08)));
$tracking=MTS_Project::validate($tracking);design_assert(!is_wp_error($tracking),'Tracking accepts positive and negative pixel values');
$tracking_json=MTS_Project::theme_json($tracking);
design_assert('0.05px'===$tracking_json['styles']['elements']['h2']['typography']['letterSpacing'],'Heading tracking uses px in theme.json');
design_assert('-0.02px'===$tracking_json['styles']['blocks']['core/paragraph']['typography']['letterSpacing'],'Paragraph tracking uses px in theme.json');
design_assert(false!==strpos(MTS_Design::css($tracking),'letter-spacing:0.08px;'),'Component state tracking exported to stylesheet');
$tracking['design']['styles']['h2']['normal']['letterSpacing']='.1em; color:red';design_assert(is_wp_error(MTS_Project::validate($tracking)),'Reject injected tracking');
$buttons=MTS_Project::defaults();$buttons['design']['styles']['button']['normal']=array('padding'=>2);
$buttons=MTS_Project::validate($buttons);design_assert(2.0===$buttons['design']['styles']['button']['normal']['paddingH']&&2.0===$buttons['design']['styles']['button']['normal']['paddingV'],'Legacy uniform button padding preserved on both axes');
$buttons['design']['styles']['button']['normal']=array('paddingH'=>4,'paddingV'=>1);$j=MTS_Project::theme_json($buttons);$padding=$j['styles']['elements']['button']['spacing']['padding'];
design_assert('2rem'===$padding['left']&&'2rem'===$padding['right'],'Button horizontal padding exported independently');
design_assert('0.5rem'===$padding['top']&&'0.5rem'===$padding['bottom'],'Button vertical padding exported independently');
design_assert(false!==strpos(MTS_Design::css($buttons),'padding-left:2rem;')&&false!==strpos(MTS_Design::css($buttons),'padding-top:0.5rem;'),'Component stylesheet uses both button axes');
$buttons['design']['styles']['button']['normal']['paddingV']=-1;design_assert(is_wp_error(MTS_Project::validate($buttons)),'Reject negative axis padding');
echo "$checks design checks passed.\n";
