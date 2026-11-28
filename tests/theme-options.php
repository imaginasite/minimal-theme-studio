<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/theme-options.php */
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function option_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;echo "PASS $label\n";}
$p=MTS_Project::defaults();option_check('inherit'===$p['headingFont'],'Heading default inherits theme');
$p['defaultFont']='arial';$p['headingFont']='georgia';$j=MTS_Project::theme_json($p);
foreach(range(1,6)as $i)option_check($j['styles']['elements']['h'.$i]['typography']['fontFamily']==='var:preset|font-family|georgia','Shared heading font H'.$i);
option_check($j['styles']['blocks']['core/paragraph']['typography']['fontFamily']==='var:preset|font-family|arial','Paragraph uses theme font');
$p['typography']['h2']['font']='poppins';$j=MTS_Project::theme_json($p);option_check($j['styles']['elements']['h2']['typography']['fontFamily']==='var:preset|font-family|poppins','Local heading override wins');
$p['headingFont']='inherit';$j=MTS_Project::theme_json($p);option_check($j['styles']['elements']['h1']['typography']['fontFamily']==='var:preset|font-family|arial','Unspecified heading default uses theme');
$p['headingFont']='eb-garamond';$p['typography']['h2']['font']='inherit';$prepared=MTS_Fonts::prepare($p,'export');option_check(!is_wp_error($prepared)&&in_array('eb-garamond',array_column($prepared['families'],'slug'),true),'Heading-only font and assets exported');
foreach(array('Poppins'=>'Poppins, sans-serif','"EB Garamond"'=>'"EB Garamond", serif','Custom Local Font'=>'Custom Local Font, sans-serif','Georgia, serif'=>'Georgia, serif','"serif"'=>'"serif", sans-serif','system-ui'=>'system-ui')as $input=>$expected)option_check(MTS_Fonts::with_fallback($input)===$expected,'Safe stack '.$input);
$j=MTS_Project::theme_json($p);$palette=$j['settings']['color']['palette'];$sizes=$j['settings']['typography']['fontSizes'];
foreach(MTS_Editor_Options::catalogue()as $key=>$item){
 foreach(array(true,false)as $value){$q=$p;$q['editorOptions'][$key]=$value;$out=MTS_Project::theme_json($q);$target=$out['settings'];foreach($item['path']as $part)$target=$target[$part];option_check($target===$value,'Export '.$key.' '.($value?'on':'off'));option_check($palette===$out['settings']['color']['palette'],'Theme palette preserved '.$key);option_check($sizes===$out['settings']['typography']['fontSizes'],'Five fluid presets preserved '.$key);}
 $bad=$p;$bad['editorOptions'][$key]='false';option_check(is_wp_error(MTS_Project::validate($bad)),'Reject nonboolean '.$key);
}
$old=MTS_Project::validate($p);unset($old['headingFont'],$old['editorOptions']);$old['version']=13;$old['typography']['h1']['font']='inter';$q=MTS_Project::validate($old);option_check(!is_wp_error($q)&&$q['typography']===$old['typography'],'Legacy local fonts unchanged');option_check(!$q['editorOptions']['defaultPalette']&&!$q['editorOptions']['appearanceTools'],'Legacy options preserved');option_check(MTS_Project::validate($q)===$q,'Migration idempotent');
foreach(array('standard','classic-premium','atelier','editorial')as $id){$q=MTS_Charts::apply($p,$id);option_check(!is_wp_error($q)&&$q['typography']['h1']['font']==='inherit','Chart follows shared heading family '.$id);option_check($q['editorOptions']===$p['editorOptions'],'Chart preserves editor settings '.$id);}
$old=MTS_Project::validate($p);unset($old['headingFont']);foreach(range(1,6)as $i)$old['typography']['h'.$i]['font']='georgia';$old['chart']=array('id'=>'standard','signature'=>'');$old['chart']['signature']=MTS_Charts::signature($old);$q=MTS_Project::validate($old);option_check($q['headingFont']==='georgia'&&count(array_unique(array_column($q['typography'],'font')))===1,'Old common heading family consolidated');option_check($q['chart']['signature']===MTS_Charts::signature($q),'Legacy chart status preserved');option_check(MTS_Project::validate($q)===$q,'Heading consolidation once only');
$bad=$p;$bad['headingFont']='not-a-font';option_check(is_wp_error(MTS_Project::validate($bad)),'Reject unknown heading font');
$q=$p;foreach(array('defaultPalette','defaultGradients','defaultDuotone')as $key)$q['editorOptions'][$key]=false;
$out=MTS_Project::theme_json($q);option_check(!isset($out['settings']['color']['gradients'])&&!isset($out['settings']['color']['duotone']),'No invented theme gradient or duotone presets');
$core=WP_Theme_JSON_Resolver::get_core_data();$merged=new WP_Theme_JSON($core->get_raw_data(),'default');$merged->merge(new WP_Theme_JSON($out,'theme'));$settings=$merged->get_settings();$css=$merged->get_stylesheet(array('variables','presets'));
foreach(array('defaultPalette','defaultGradients','defaultDuotone')as $key)option_check($settings['color'][$key]===false,'Native merged flag '.$key.' disabled');
option_check(strpos($css,'--wp--preset--color--black:')!==false,'WordPress retains default color CSS for compatibility');
option_check(strpos($css,'--wp--preset--gradient--blush-bordeaux:')!==false,'WordPress retains default gradient CSS for compatibility');
option_check(!empty($settings['color']['duotone']['default']),'Core duotone data retained for existing content');
echo "$n heading font and native option checks passed.\n";
