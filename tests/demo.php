<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/demo.php */
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function demo_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;}
$p=MTS_Project::defaults();$before=wp_json_encode($p);$base_json=MTS_Project::theme_json($p);
function demo_preview($project,$mode){$r=new WP_REST_Request('POST','/minimal-theme-studio/v1/preview');$r->set_header('Content-Type','application/json');$r->set_query_params(array('mode'=>$mode));$r->set_body(wp_json_encode($project));$out=MTS_Plugin::preview($r);if(is_wp_error($out))throw new RuntimeException($out->get_error_message());return $out->get_data();}
$page=demo_preview($p,'page');demo_check(strpos($page['html'],'mts-demo-page mts-landing-page')!==false,'Fixed page composed');
demo_check(count($page['demoItems'])===19,'Representative fixed components');demo_check((bool)preg_match('/<ol\b[^>]*class="[^"]*\bmts-sample-demo-type-ordered-list\b/',$page['html']),'Default ordered list included in typography');demo_check(strpos($page['html'],'data-mts-columns="2"')!==false&&strpos($page['html'],'data-mts-columns="3"')!==false,'Two and three-column compositions');
foreach(array('landing-image-1','landing-quote-1','landing-navigation-1','landing-form-1','landing-list-1','landing-table-1','landing-accordion-1')as $id)demo_check(strpos($page['html'],'mts-sample-demo-'.$id)!==false,'Composed '.$id);
demo_check(strpos($page['html'],'data-mts-text-index="5"')!==false,'Nested headings share canonical typography');
demo_check(strpos($page['html'],'class="mts-character-samples"')===false&&strpos($page['html'],'Chiffres et ponctuation')===false,'Character samples removed');demo_check(strpos($page['html'],'mts-sample-demo-type-separator')===false,'Separator removed from typography comparison');
demo_check(strpos($page['html'],'mts-sample-demo-landing-table-1')!==false,'Native table restored in supplied landing');
$work=demo_preview($p,'workshop');demo_check(count($work['demoItems'])===1&&strpos($work['html'],'Des idées claires.')===false,'No demo in workshop');demo_check(strpos($work['html'],'mts-sample-demo-type-separator')!==false,'Workshop contains default separator');
$p['design']['canvas'][]=array('id'=>'test-button','type'=>'button','style'=>'outline');$work=demo_preview($p,'workshop');demo_check(strpos($work['html'],'mts-sample-test-button')!==false,'Saved workshop preserved');demo_check(strpos(demo_preview($p,'page')['html'],'class="wp-block-group mts-sample-test-button"')===false,'Workshop specimens absent from page');array_pop($p['design']['canvas']);
demo_check(wp_json_encode($p)===$before,'Preview never changes project');demo_check(MTS_Project::theme_json($p)===$base_json,'No new layout or styles added to export');
$zip=MTS_Exporter::archive($p);if(is_wp_error($zip))throw new RuntimeException($zip->get_error_message());try{$z=new ZipArchive();$z->open($zip);foreach(array('templates/index.html','patterns/typography.php','assets/components.css','assets/rhythm.css')as $file){$name=MTS_Project::slug($p).'/'.$file;$text=$z->getFromName($name);if(false!==$text)demo_check(strpos($text,'mts-demo-page')===false&&strpos($text,'data-mts-columns')===false,'No fixed composition exported '.$file);}$z->close();}finally{unlink($zip);}
echo "$n demo and workshop checks passed.\n";
