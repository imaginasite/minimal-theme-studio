<?php
/** Disposable WordPress: preview order, schema and exported spacing cascade. */
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function context_check($ok,$message){global $n;if(!$ok)throw new RuntimeException($message);++$n;echo "PASS $message\n";}
$p=MTS_Charts::apply(MTS_Project::defaults(),'atelier');$keys=MTS_Styles::article_keys();
context_check($p['design']['articleOrder']===array(),'Old projects keep canonical article order');
$ordered=$keys;list($ordered[2],$ordered[3])=array($ordered[3],$ordered[2]);$p['design']['articleOrder']=$ordered;$p=MTS_Project::validate($p);context_check(!is_wp_error($p)&&$p['design']['articleOrder']===$ordered,'A complete permutation survives model validation');
$html=MTS_Demo::comparison($p);preg_match_all('/data-mts-article-block="([^"]+)"/',$html,$m);context_check($m[1]===$ordered,'Rendering applies the saved order to entire blocks');
foreach(array(array('text-0'),array_fill(0,count($keys),'text-0'),array_merge(array_slice($keys,1),array('unknown')),array('bad'=>'value'),array_merge(array_slice($keys,1),array(array('bad'))))as $bad){$test=$p;$test['design']['articleOrder']=$bad;context_check(is_wp_error(MTS_Project::validate($test)),'Reject malformed, partial, duplicate or unknown article order');}
$a=MTS_Exporter::files($p);$canonical=$p;$canonical['design']['articleOrder']=array();$b=MTS_Exporter::files($canonical);context_check($a===$b,'Moving preview blocks does not change any exported theme file');
context_check(!array_filter($a,static function($content){return strpos($content,'data-mts-article-block')!==false;}),'Move markers stay out of all exported files');
context_check(MTS_Charts::apply($p,'atelier')['design']['articleOrder']===$ordered,'Applying a chart preserves preview order');
$schema=MTS_Abilities::changes_schema();$detail=MTS_Parameter_Schema::read($p,'design.articleOrder',$schema);
context_check(!is_wp_error($detail)&&$detail['schema']['items']['enum']===$keys,'AI schema describes the stable article IDs');
$patched=MTS_Abilities::prepare_project($p,array('changes'=>array('design'=>array('articleOrder'=>array_reverse($keys)))));
context_check(!is_wp_error($patched)&&$patched['project']['design']['articleOrder']===array_reverse($keys),'Structured abilities can set preview order');
$p['adaptation']['typography']='stable';$p['design']['extraStyles']['heading'][]=array('slug'=>'editorial','name'=>'Editorial','level'=>'h2');
$p['design']['styles']['heading--editorial']['normal']=array('marginUnit'=>'px','marginSides'=>array('top'=>0,'bottom'=>36,'left'=>13));$p=MTS_Project::validate($p);
context_check(!is_wp_error($p),'Named heading margins validate');$css=MTS_Component_Rhythm::css($p);
context_check(strpos($css,'h2.wp-block-heading.is-style-editorial{--mts-flow-before:0px;}')!==false,'A named zero before-margin enters the flow cascade');
context_check(strpos($css,'h2.wp-block-heading.is-style-editorial+:is(')!==false&&strpos($css,'--mts-prev-explicit:36px')!==false,'A named after-margin passes to the following native block');
context_check(strpos($css,'--mts-flow-before,var(--mts-prev-explicit,var(--mts-text-space,0px))')!==false,'Explicit own-before takes priority, then previous-after, then shared rhythm');
$j=MTS_Project::theme_json($p);context_check(strpos($j['styles']['blocks']['core/heading']['variations']['editorial']['css'],'margin-bottom:36px')!==false,'Native heading variation retains the user margin in exported JSON');
$p['design']['styles']['heading--editorial']['normal']['marginSides']['bottom']=null;$p['design']['styles']['heading--editorial']['normal']['after']=null;
context_check(strpos(MTS_Component_Rhythm::css($p),'--mts-prev-explicit:36px')===false,'Clearing both representations restores inherited after rhythm');
$p['design']['styles']['heading--editorial']['normal']['marginSides']['bottom']=2;$p['design']['styles']['heading--editorial']['normal']['marginUnit']='rem';$p['adaptation']['typography']='all';$p['adaptation']['spacing']='follow';
context_check(strpos(MTS_Component_Rhythm::css($p),'--mts-prev-explicit:calc(2 * var(--wp--custom--adaptation--heading-space-unit))')!==false,'Local text margins follow the same fluid spacing bounds');
$p['design']['styles']['heading--editorial']['normal']['marginSides']['bottom']=null;$p['design']['styles']['h2']['normal']['marginSides']=array('bottom'=>1);$p['design']['styles']['h2']['normal']['marginUnit']='rem';
context_check(strpos(MTS_Component_Rhythm::css($p),'h2+:is(')!==false,'Blank variant edges still receive the base heading margin');
$list=MTS_Project::defaults();$list['design']['listStyles'][]=array('slug'=>'quiet','name'=>'Quiet','marker'=>'disc');$list['design']['styles']['list']['normal']=array('marginUnit'=>'grid','marginSides'=>array('bottom'=>5));$list['design']['styles']['list--quiet']['normal']=array('marginSides'=>array('bottom'=>null));$list=MTS_Project::validate($list);$css=MTS_Component_Rhythm::css($list);
context_check(!is_wp_error($list)&&preg_match('/ul\.wp-block-list\.is-style-quiet\+:is\([^{}]+\)\{--mts-prev-after:2\.5rem;--mts-prev-explicit:2\.5rem;\}/',$css),'A blank list variant edge inherits the base list margin and unit');
echo "$n article context checks passed.\n";
