<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/contexts.php */
require getenv('WP_ROOT').'/wp-load.php';
require_once ABSPATH.'wp-admin/includes/file.php';
$n=0;function context_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;}
$titles=array();$images=array();
foreach(array('standard','classic-premium','atelier','editorial')as $id){
 $p=MTS_Charts::apply(MTS_Project::defaults(),$id);$before=wp_json_encode($p);$d=MTS_Context::data($p);$asset=MTS_Context::image($p);$titles[]=$d['title'];
 $prepared=MTS_Images::prepare($p,'preview');context_check(!is_wp_error($prepared)&&strpos($prepared['chartImage'],'data:image/webp;base64,')===0,'Local preview image '.$id);
 $size=getimagesize($asset['file']);context_check($size[0]===1200&&$size[1]===800&&$size['mime']==='image/webp','Optimized image '.$id);$images[]=hash_file('sha256',$asset['file']);
 $html=MTS_Demo::html($p,$prepared);context_check(strpos($html,esc_html($d['title']))!==false&&strpos($html,esc_html($d['cards'][0][2]))!==false,'Context copy and buttons '.$id);context_check(strpos($html,esc_attr($d['alt']))!==false,'Meaningful image alt '.$id);
 $f=MTS_Exporter::files($p);context_check(!is_wp_error($f)&&!isset($f[$asset['path']]),'Demo image excluded from theme '.$id);context_check(!isset($f['patterns/charte-image.php'])&&strpos($f['patterns/image-texte.php'],MTS_Elements::image_placeholder())!==false,'Native empty image placeholder '.$id);
 $tmp=wp_tempnam('mts-pattern');file_put_contents($tmp,$f['patterns/image-texte.php']);try{$header=get_file_data($tmp,array('title'=>'Title','slug'=>'Slug'));context_check($header['title']&&$header['slug'],'Valid pattern headers '.$id);ob_start();include $tmp;$rendered=ob_get_clean();context_check(strpos($rendered,'<?php')===false&&strpos($rendered,MTS_Elements::image_placeholder())!==false&&strpos($rendered,$asset['path'])===false,'Native pattern renders '.$id);}finally{unlink($tmp);}
 context_check(strpos($f['templates/typography.html'],esc_html($d['headings'][0]))!==false,'Exported typography uses context '.$id);context_check(wp_json_encode($p)===$before&&$p['design']['canvas']===array(),'Context never edits project '.$id);
}
context_check(count(array_unique($titles))===4&&count(array_unique($images))===4,'Four distinct editorial universes');
$p=MTS_Charts::apply(MTS_Project::defaults(),'editorial');context_check($p['typography']['body']['size']===1.0&&$p['scale']['base']===1.0,'Editorial reference 16px');context_check($p['design']['styles']['caption']['normal']['size']===.875,'Editorial caption 14px');context_check($p['defaultFont']==='inter'&&MTS_Project::heading_font($p)==='eb-garamond','Variable Inter and regular serif retained');
$upload=wp_upload_bits('mts-context-'.wp_generate_uuid4().'.webp',null,file_get_contents(MTS_Context::image($p)['file']));if($upload['error'])throw new RuntimeException($upload['error']);$id=wp_insert_attachment(array('post_title'=>'Context override QA','post_mime_type'=>'image/webp','post_status'=>'inherit'),$upload['file']);
try{$p['design']['styles']['image']['normal']['imageId']=$id;context_check(MTS_Context::image($p)===null,'Media choice takes precedence');$f=MTS_Exporter::files($p);context_check(!is_wp_error($f)&&!isset($f['assets/images/chart-editorial.webp'])&&!isset($f['patterns/charte-image.php']),'Unused default image not exported');context_check(count(array_filter(array_keys($f),static function($path){return 0===strpos($path,'assets/images/');}))===0,'Custom preview image excluded from theme');}finally{wp_delete_attachment($id,true);}
$p['chart']['id']='../../unsafe';context_check(MTS_Context::image($p)===null,'No arbitrary bundled image path');
echo "$n context, asset and typography checks passed.\n";
