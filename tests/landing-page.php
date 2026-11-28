<?php
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function landing_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;}
$p=MTS_Charts::apply(MTS_Project::defaults(),'atelier');$before=wp_json_encode($p);$html=MTS_Demo::html($p,MTS_Images::prepare($p));$data=MTS_Demo::landing_data();
$counts=array();$walk=function($blocks)use(&$walk,&$counts){foreach($blocks as $b){if($b['blockName']){landing_check(WP_Block_Type_Registry::get_instance()->is_registered($b['blockName']),'Registered native block '.$b['blockName']);$counts[$b['blockName']]=($counts[$b['blockName']]??0)+1;}$walk($b['innerBlocks']);}};$walk(parse_blocks($html));
foreach(array('core/table'=>1,'core/accordion'=>1,'core/image'=>1,'core/quote'=>1,'core/html'=>1)as $block=>$count)landing_check(($counts[$block]??0)===$count,'Native component '.$block);
landing_check(($counts['core/columns']??0)>=3,'Native columns instead of custom layout HTML');
landing_check(strpos($html,'<script')===false&&strpos($html,'<dialog')===false&&strpos($html,'<details')===false,'Source scripts/modals/details replaced');
landing_check(strpos($html,'{{')===false,'All trusted image placeholders resolved');
landing_check(strpos($html,'data-mts-color')===false,'No implicit palette editing in page');
preg_match_all('/<(h[1-6]|p)\b[^>]*data-mts-text-index="(\d+)"/',$html,$matches,PREG_SET_ORDER);$ids=array();$tags=MTS_Styles::text_tags();foreach($matches as $m){$id=(int)$m[2];landing_check($id>=324&&($tags[$id]??'')===('p'===$m[1]?'body':$m[1]),'Fixed index/type '.$id);$ids[]=$id;}
landing_check(array_diff($ids,$data['activeTextIndices'])===array(),'Only intended active IDs render');
landing_check(count($ids)===count($data['activeTextIndices'])&&count($ids)===count(array_unique($ids)),'Every page text has its own stable index');
foreach($data['items']as $item)landing_check(strpos($html,'mts-sample-'.$item['id'])!==false,'Selectable component '.$item['id']);
landing_check(substr_count($html,'<h1 ')===1,'One semantic page H1');
$first=array_search('body',$data['tags'],true)+324;$p['design']['extraStyles']['body'][]=array('slug'=>'pretitle','name'=>'Pré-titre');$p['design']['textSelections'][$first]='pretitle';$valid=MTS_Project::validate($p);landing_check(!is_wp_error($valid),'New fixed page variant persists');landing_check(substr_count(MTS_Demo::html($valid,null),'is-style-pretitle')===1,'Only the selected paragraph receives its variant');
$p['design']['textSelections'][count($tags)]='pretitle';landing_check(is_wp_error(MTS_Project::validate($p)),'Out-of-range page selection rejected');
$p['design']['textSelections']=array();$p['design']['textExamples'][]=array('index'=>324,'type'=>$tags[324]);landing_check(is_wp_error(MTS_Project::validate($p)),'Fixed page IDs cannot be added as user examples');
$original=MTS_Charts::apply(MTS_Project::defaults(),'atelier');landing_check(wp_json_encode($original)===$before,'Preview leaves project untouched');$files=MTS_Exporter::files($original);foreach($files as $name=>$contents){if(is_string($contents))landing_check(strpos($contents,'mts-landing-')===false&&strpos($contents,'Maison Alba')===false,'Page not exported '.$name);}
foreach(array('standard','classic-premium','atelier','editorial')as $chart){
 $sample=MTS_Charts::apply(MTS_Project::defaults(),$chart);$assets=MTS_Images::prepare($sample);$copy=MTS_Context::data($sample);$page=MTS_Demo::html($sample,$assets);
 landing_check(strpos($page,esc_html($copy['title']))!==false,'Chart H1 '.$chart);
 foreach(array($copy['name'],$copy['caption'],$copy['quote'],$copy['tableRows'][0][0],$copy['landing']['faq'][0][1],$copy['formSubmit'])as $value)landing_check(strpos($page,esc_html($value))!==false,'Contextual page copy '.$chart);
 landing_check(strpos($page,esc_attr($assets['chartImage']))!==false,'Chart image reused '.$chart);
 landing_check(strpos($page,'H1 /')===false&&strpos($page,'Maison Alba')===false&&strpos($page,'mts-landing-trust')===false&&strpos($page,'mts-landing-price-section')===false,'Old demonstration clutter removed '.$chart);
 $rendered=do_blocks($page);landing_check(strpos($rendered,esc_html($copy['navCards']))!==false,'Dynamic nav copy '.$chart);
 landing_check((bool)preg_match('/<h2[^>]*>[^<]+<\/h2>\s*<p/',$rendered),'Heading then paragraph are siblings '.$chart);
 landing_check((bool)preg_match('/data-mts-text-index="366"[^>]*>[^<]+<\/p>\s*<p[^>]*data-mts-text-index="400"/',$rendered),'Paragraph pair is not split into groups '.$chart);
}
echo "$n native landing and selection checks passed.\n";
