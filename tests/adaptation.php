<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/adaptation.php */
require getenv('WP_ROOT').'/wp-load.php';$n=0;function adapt_check($ok,$label){global $n;if(!$ok){throw new RuntimeException($label);}++$n;}
$p=MTS_Project::defaults();adapt_check($p['adaptation']['typography']==='stable','New projects keep stable default');$old=$p;unset($old['adaptation']);$old['version']=10;$m=MTS_Project::validate($old);adapt_check(!is_wp_error($m)&&$m['adaptation']['typography']==='stable'&&$m['typography']==$p['typography'],'Existing values untouched');
$p['adaptation']=array_replace(MTS_Adaptation::defaults(),array('profile'=>'lecture','typography'=>'all','spacing'=>'follow'));
$p['typography']['h1']['size']=2.5;$p['typography']['h1']['scaleLinked']=false;
$p['design']['styles']['h2']['normal']=array('size'=>2.25,'line'=>1.3,'paddingSides'=>array('top'=>2,'right'=>3,'bottom'=>4,'left'=>5),'paddingUnit'=>'grid','letterSpacing'=>2,'radius'=>8,'borderWidth'=>1);
$p['design']['styles']['button']['hover']=array('size'=>1.5,'paddingV'=>2);
$p=MTS_Project::validate($p);adapt_check(!is_wp_error($p),'Fluid project validates');adapt_check(MTS_Project::validate($p)===$p,'Round trip');$j=MTS_Project::theme_json($p);
adapt_check(strpos($j['settings']['custom']['adaptation']['text-unit'],'clamp(')===0,'Bounded native custom reference');
adapt_check(strpos($j['styles']['elements']['h1']['typography']['fontSize'],'calc(2.5 * var(')===0,'Detached H1 size still follows general mode');adapt_check(strpos($j['styles']['elements']['h2']['typography']['fontSize'],'calc(2.25 * var(')===0,'Local heading size follows mode');
adapt_check(strpos($j['styles']['elements']['h2']['spacing']['padding']['left'],'calc(')===0,'Directional local padding follows mode');
adapt_check($j['styles']['elements']['h2']['border']['radius']==='8px','Radius remains stable');adapt_check($j['styles']['elements']['h2']['typography']['letterSpacing']==='2px','Tracking remains stable');
adapt_check(count($j['settings']['typography']['fontSizes'])===5&&count($j['settings']['spacing']['spacingSizes'])===5,'Exactly five shared presets');
adapt_check(strpos($j['settings']['spacing']['spacingSizes'][4]['size'],'calc(4 * var(')===0,'Spacing multiple eight follows common unit');
$css=MTS_Design::css($p);adapt_check(strpos($css,'font-size:calc(1.5 * var(--wp--custom--adaptation--text-unit))')!==false,'Hover local size follows mode');
adapt_check(strpos($css,'padding-left:calc(2.5 * var(')!==false,'CSS sides follow grid');
$trans=MTS_Adaptation::css('h1{font-size:40px;padding:20px 1rem;margin-left:-8px;border-width:2px;letter-spacing:2px;line-height:1.2;}.x{padding:2em 4%;}',$p);
adapt_check(strpos($trans,'font-size:calc(2.5 * var(')!==false,'Explicit pixel typography becomes relative bounded value');adapt_check(strpos($trans,'calc(-0.5 * var(')!==false,'Negative spacing preserved');adapt_check(strpos($trans,'border-width:2px;letter-spacing:2px;line-height:1.2')!==false,'Fine details and unitless leading untouched');adapt_check(strpos($trans,'padding:2em 4%')!==false,'Natural relative units do not scale twice');
$p['adaptation']['profile']='mixte';$p['adaptation']['typography']='titles';$j=MTS_Project::theme_json($p);
adapt_check($j['settings']['typography']['fontSizes'][1]['size']==='1rem','Mixed body preset stable');adapt_check(strpos($j['settings']['typography']['fontSizes'][2]['size'],'heading-unit')!==false,'Mixed heading preset fluid');adapt_check($j['settings']['spacing']['spacingSizes'][0]['size']==='0.5rem','Mixed Gutenberg spacing stable');
adapt_check(strpos($j['styles']['elements']['h6']['typography']['fontSize'],'heading-unit')!==false,'H6 follows titles even when sharing medium size');
$p['spacing']['body']=array('after'=>3,'override'=>true);$rhythm=MTS_Project::rhythm_css($p);adapt_check(strpos($rhythm,'body p+p{margin-block-start:1.5rem;}')!==false,'Mixed local paragraph after gap stays stable');adapt_check(strpos($rhythm,'heading-space-unit')!==false,'Mixed heading-related gaps fluid');
$original=$p;$p['adaptation']['typography']='stable';adapt_check(MTS_Adaptation::css('h1{font-size:2.5rem;padding:8px;}',$p)==='h1{font-size:2.5rem;padding:8px;}','Composition preserves exact CSS');
$p=$original;$p['adaptation']['spacing']='stable';$j=MTS_Project::theme_json($p);adapt_check(strpos($j['styles']['elements']['h1']['typography']['lineHeight'],'heading-unit')!==false,'Leading follows typography even if spacing detached');adapt_check($j['settings']['spacing']['spacingSizes'][0]['size']==='0.5rem','Deliberately stable spacing stays stable');
foreach(array(array('minViewport',0),array('maxViewport',400),array('minScale',2),array('maxScale',0),array('typography','bad'),array('spacing','bad'),array('profile','bad'))as $bad){$q=$p;$q['adaptation'][$bad[0]]=$bad[1];adapt_check(is_wp_error(MTS_Project::validate($q)),'Reject invalid '.$bad[0]);}
$f=MTS_Exporter::files($original);adapt_check(!is_wp_error($f)&&strpos(json_decode($f['theme.json'],true)['styles']['css'],'heading-space-unit')!==false,'Independent rhythm export');adapt_check(strpos($f['theme.json'],'heading-unit')!==false,'Independent JSON includes all references');
$reading=$original;$reading['adaptation']['content']='follow';$j=MTS_Project::theme_json($reading);adapt_check(strpos($j['settings']['layout']['contentSize'],'reading-unit')!==false,'Reading width independently fluid');
$reading['adaptation']['typography']='stable';$j=MTS_Project::theme_json($reading);adapt_check(strpos($j['settings']['layout']['contentSize'],'reading-unit')!==false&&$j['settings']['typography']['fontSizes'][1]['size']==='1rem','Reading can grow without growing text');
$reading['adaptation']['typography']='all';$reading['adaptation']['spacing']='follow';$reading['layout']['paddingSides']=array('left'=>20);$reading['layout']['paddingUnit']='px';adapt_check(strpos(MTS_Layout::spacing($reading)['padding']['left'],'space-unit')!==false,'Explicit outer padding follows global spacing');
$mixed=$original;$mixed['adaptation']['typography']='titles';$accordion=MTS_Design::effective($mixed,'accordion');adapt_check(isset($accordion['size'],$accordion['line'])&&$accordion['size']===$mixed['typography']['h3']['size'],'Mixed accordion avoids inheriting fluid H3 typography');
$mixed['design']['extraStyles']['heading'][]=array('slug'=>'feature','name'=>'Feature');$mixed['design']['styles']['heading--feature']['normal']=array('size'=>1.75);$j=MTS_Project::theme_json($mixed);adapt_check(strpos($j['styles']['blocks']['core/heading']['variations']['feature']['typography']['fontSize'],'heading-unit')!==false,'Named heading style follows mixed mode');
$independent=MTS_Project::defaults();$independent['adaptation']=array_replace(MTS_Adaptation::defaults(),array('typography'=>'all','content'=>'follow','maxScale'=>1.125,'contentMaxScale'=>1.25));
adapt_check(strpos(MTS_Adaptation::unit($independent,'reading'),'1.25rem)')!==false,'Reading ceiling independent from typography');
adapt_check(strpos(MTS_Adaptation::unit($independent,'text'),'1.125rem)')!==false,'Typography retains its own ceiling');
$legacy=$independent['adaptation'];unset($legacy['contentMinScale'],$legacy['contentMaxScale']);$legacy['minScale']=.9;$legacy['maxScale']=1.4;$m=MTS_Adaptation::validate($legacy);
adapt_check(!is_wp_error($m)&&$m['contentMinScale']===.9&&$m['contentMaxScale']===1.4,'Legacy content keeps its original shared progression');
foreach(array('contentMinScale'=>2,'contentMaxScale'=>5)as $key=>$v){$bad=$independent['adaptation'];$bad[$key]=$v;adapt_check(is_wp_error(MTS_Adaptation::validate($bad)),'Reject unbounded reading scale '.$key);}
$linked=array_replace(MTS_Adaptation::defaults(),array('profile'=>'lecture','typography'=>'all','content'=>'follow','linkContentTypography'=>true,'maxScale'=>1.25,'contentMaxScale'=>1.25));
adapt_check(!is_wp_error(MTS_Adaptation::validate($linked)),'Linked reading validates');
$bad=$linked;$bad['contentMaxScale']=1.4;adapt_check(is_wp_error(MTS_Adaptation::validate($bad)),'Reject contradictory linked scales');
$bad=$linked;$bad['linkContentTypography']='true';adapt_check(is_wp_error(MTS_Adaptation::validate($bad)),'Link flag is a boolean');
$legacy=$linked;unset($legacy['linkContentTypography']);$m=MTS_Adaptation::validate($legacy);adapt_check($m['linkContentTypography']===true,'Matching legacy Lecture is linked without changing scales');
$legacy['contentMaxScale']=1.4;$m=MTS_Adaptation::validate($legacy);adapt_check($m['linkContentTypography']===false&&$m['contentMaxScale']===1.4,'Different legacy ceilings stay independent');
$legacy['linkContentTypography']=false;$legacy['contentMaxScale']=1.25;$m=MTS_Adaptation::validate($legacy);adapt_check($m['linkContentTypography']===false,'Explicit unlink persists even with matching values');
echo "$n adaptation checks passed.\n";
