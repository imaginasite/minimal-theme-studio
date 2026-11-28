<?php
/** Disposable WordPress: natural typography flow and stable supplementary examples. */
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function flow_check($ok,$message){global $n;if(!$ok)throw new RuntimeException($message);++$n;echo "PASS $message\n";}
$p=MTS_Charts::apply(MTS_Project::defaults(),'atelier');$before=wp_json_encode($p);$html=MTS_Demo::comparison($p);
flow_check(strpos($html,'mts-preview-article')<strpos($html,'mts-preview-headings'),'Article precedes the heading scale');
flow_check(strpos($html,'mts-preview-headings')<strpos($html,'mts-extra-text-examples'),'Supplementary examples follow both fixed sections');
preg_match('~<article class="[^"]*mts-typography-article[^"]*">(.*?)</article>~s',$html,$m);$article=$m[1]??'';
flow_check($article!==''&&strpos($html,'is-layout-flow mts-preview-rhythm mts-typography-article')!==false,'Article uses the native flow rhythm');
foreach(array('h1','h2','h3','p','ul','ol','blockquote','pre','figcaption')as $tag)flow_check((bool)preg_match('~<'.$tag.'[\s>]~',$article),'Article contains '.$tag);
flow_check(!preg_match('~<h[4-6][\s>]~',$article),'Lower heading levels remain in the secondary scale');
flow_check(strpos($article,'mts-preview-label')===false&&strpos($article,'data-mts-isolated')===false,'No specimen furniture splits the article');
flow_check(strpos($article,'Aperçu d’un média')===false&&strpos($article,'min-height:6rem')===false,'Caption stays textual without a fake media box');
foreach(MTS_Demo::text_types()as $type)flow_check(preg_match_all('/\bmts-sample-demo-type-'.preg_quote($type,'/').'(?=[\s"])/',$article)===1,'Default text component appears once: '.$type);
preg_match_all('/data-mts-text-index="(\d+)"/',$html,$ids);flow_check(count($ids[1])===count(array_unique($ids[1])),'Fixed text selection IDs remain unique');
$tags=MTS_Styles::text_tags();preg_match_all('/<(h[1-6]|p)\b[^>]*data-mts-text-index="(\d+)"/',$html,$matches,PREG_SET_ORDER);foreach($matches as $item)flow_check(($tags[(int)$item[2]]??'')===($item[1]==='p'?'body':$item[1]),'Stable type for selection '.$item[2]);
$p['design']['extraStyles']['heading'][]=array('slug'=>'supplement','name'=>'Supplement','level'=>'h3');$p['design']['textSelections'][124]='supplement';$p['design']['textExamples']=array(array('index'=>124,'type'=>'h3','order'=>300),array('index'=>284,'type'=>'body','order'=>100));
$p['design']['canvas']=array(array('id'=>'extra-list','type'=>'list','style'=>'','order'=>200),array('id'=>'extra-quote','type'=>'quote','style'=>'','order'=>400));$p=MTS_Project::validate($p);$html=MTS_Demo::comparison($p);
$start=strpos($html,'mts-extra-text-examples');$extra=substr($html,$start);
flow_check(strpos($extra,'data-mts-text-index="284"')<strpos($extra,'mts-sample-extra-list'),'Text and component examples share chronological order');
flow_check(strpos($extra,'mts-sample-extra-list')<strpos($extra,'data-mts-text-index="124"')&&strpos($extra,'data-mts-text-index="124"')<strpos($extra,'mts-sample-extra-quote'),'Later styles remain at the end');
flow_check(strpos($extra,'H3 · Supplement')!==false&&strpos($extra,'data-mts-remove-text="124"')!==false,'Added styles retain their labels and removal controls');
flow_check(wp_json_encode(MTS_Charts::apply(MTS_Project::defaults(),'atelier'))===$before,'Rendering does not modify project settings');
$a=MTS_Exporter::files(MTS_Charts::apply(MTS_Project::defaults(),'atelier'));foreach(array('templates/typography.html','theme.json')as $path)flow_check(strpos($a[$path],'mts-typography-article')===false&&strpos($a[$path],'mts-preview-headings')===false,'Studio layout does not leak into '.$path);
echo "$n natural typography flow checks passed.\n";
