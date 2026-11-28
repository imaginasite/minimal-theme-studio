<?php
/** Disposable WordPress: distinct media, two saved projects, actual standalone ZIP inventories. */
require getenv('WP_ROOT').'/wp-load.php';
$count=0;function scope_image_check($ok,$label){global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
function scope_image_files($p){$f=MTS_Exporter::files($p);if(is_wp_error($f))throw new RuntimeException($f->get_error_message());return $f;}
function scope_image_paths($f){$paths=array_values(array_filter(array_keys($f),static function($p){return 0===strpos($p,'assets/images/');}));sort($paths);return $paths;}
$ids=array();$media=array();$records=array();$archives=array();$old=get_current_user_id();$user=wp_create_user('mts-media-scope-'.wp_generate_password(8,false),'temporary');wp_set_current_user($user);(new WP_User($user))->add_cap('edit_theme_options');
try{
 $base=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a0u8AAAAASUVORK5CYII=');
 foreach(array('a-icon','a-hover','a-bullet','a-separator','a-background','a-demo','a-screenshot','b-icon','b-demo','unrelated','derivative')as $name){
  // A valid PNG ancillary chunk gives each fixture distinct bytes without a graphics dependency.
  $data='Source'.chr(0).$name;$chunk='tEXt'.$data;$bytes=substr($base,0,-12).pack('N',strlen($data)).$chunk.pack('N',crc32($chunk)).substr($base,-12);
  $upload=wp_upload_bits('mts-scope-'.$name.'-'.wp_generate_uuid4().'.png',null,$bytes);if($upload['error'])throw new RuntimeException($upload['error']);
  $id=wp_insert_attachment(array('post_mime_type'=>'image/png','post_title'=>'Image scope '.$name),$upload['file']);$ids[]=$id;
  $media[$name]=array('id'=>$id,'bytes'=>$bytes,'file'=>$upload['file'],'path'=>'assets/images/image-'.substr(hash('sha256',$bytes),0,20).'.png');
 }
 wp_update_attachment_metadata($media['a-icon']['id'],array('width'=>1,'height'=>1,'file'=>_wp_relative_upload_path($media['a-icon']['file']),'sizes'=>array('large'=>array('file'=>basename($media['derivative']['file']),'width'=>1,'height'=>1,'mime-type'=>'image/png'))));
 $a=MTS_Charts::apply(MTS_Project::defaults(),'atelier');$a['name']='Project A media scope';$a['siteBackground']['imageId']=$media['a-background']['id'];$a['themeInfo']['screenshotId']=$media['a-screenshot']['id'];
 $a['design']['listStyles'][]=array('slug'=>'picture','name'=>'Picture','marker'=>'image');$a['design']['separatorStyles'][]=array('slug'=>'picture','name'=>'Picture');
 $a['design']['styles']['button--outline']['normal']['imageId']=$media['a-icon']['id'];$a['design']['styles']['button--outline']['hover']['imageId']=$media['a-hover']['id'];
 $a['design']['styles']['h3']['normal']['imageId']=$media['a-icon']['id'];
 $a['design']['styles']['list--picture']['normal']=array('marker'=>'image','imageId'=>$media['a-bullet']['id']);
 $a['design']['styles']['separator--picture']['normal']=array('separatorMode'=>'image','imageId'=>$media['a-separator']['id']);
 $a['design']['styles']['image']['normal']['imageId']=$media['a-demo']['id'];$a['design']['canvas']=array(array('id'=>'preview-image','type'=>'image','style'=>''));
 $b=MTS_Charts::apply(MTS_Project::defaults(),'editorial');$b['name']='Project B media scope';$b['design']['styles']['button']['normal']['imageId']=$media['b-icon']['id'];$b['design']['styles']['image']['normal']['imageId']=$media['b-demo']['id'];
 foreach(array($a,$b)as $p){$r=MTS_Projects::create($p['name'],$p);if(is_wp_error($r))throw new RuntimeException($r->get_error_message());$records[]=$r;}
 $a=MTS_Projects::open($records[0]['id'])['project'];$b=MTS_Projects::open($records[1]['id'])['project'];$before=wp_json_encode($a);$fa=scope_image_files($a);$fb=scope_image_files($b);
 $expected=array();foreach(array('a-icon','a-hover','a-bullet','a-separator','a-background')as $name)$expected[]=$media[$name]['path'];sort($expected);
 scope_image_check(scope_image_paths($fa)===$expected,'A exports exactly its five used style assets, including off-grid styles');
 scope_image_check(scope_image_paths($fb)===array($media['b-icon']['path']),'B exports only its own icon');
 scope_image_check(!isset($fa[$media['b-icon']['path']])&&!isset($fb[$media['a-icon']['path']]),'Saved projects do not share an implicit image collection');
 foreach(array('a-demo','b-demo','unrelated','derivative')as $name)scope_image_check(!isset($fa[$media[$name]['path']]),'A excludes media '.$name);
 foreach(array('a-icon','a-hover','a-bullet','a-separator','a-background')as $name)scope_image_check($fa[$media[$name]['path']]===$media[$name]['bytes'],'Exact used binary preserved '.$name);
 scope_image_check($fa[$media['a-icon']['path']]===$media['a-icon']['bytes'],'Export keeps the original bytes, not a WordPress derivative');
 scope_image_check(count(array_filter(scope_image_paths($fa),static function($p)use($media){return $p===$media['a-icon']['path'];}))===1,'Image shared by H3 and button is bundled once');
 scope_image_check(isset($fa['screenshot.png'])&&$fa['screenshot.png']===$media['a-screenshot']['bytes'],'Explicit theme screenshot remains separate from style assets');
 $assets=MTS_Images::prepare($a,'export');scope_image_check($assets['htmlUrls']===array()&&!isset($assets['chartImage'],$assets['chartImagePath']),'Export does not prepare inline image binaries or chart illustrations');
 scope_image_check(MTS_Elements::image_data($a,$assets)==='','Export cannot fall back to an illustration');
 scope_image_check(!isset($fa['patterns/charte-image.php']),'No demonstration image pattern is exported');
 scope_image_check(strpos($fa['patterns/image-texte.php'],MTS_Elements::image_placeholder())!==false&&strpos($fa['patterns/image-texte.php'],' src=')===false,'Image/text composition keeps an empty native image block');
 scope_image_check(strpos($fa['templates/typography.html'],MTS_Elements::image_placeholder())!==false&&strpos($fa['templates/typography.html'],' src=')===false,'Typography specimen has no source image content');
 $text='';foreach($fa as $path=>$bytes)if(preg_match('/\.(json|html|php|css|txt)$/',$path))$text.=$bytes;
 scope_image_check(strpos($text,'data:image')===false&&strpos($text,'/uploads/')===false,'No hidden illustration bytes or source-media URLs in text files');
 scope_image_check(strpos($text,'assets/images/chart-')===false,'No reference to missing chart files');
 $json=json_decode($fa['theme.json'],true);$css=$json['styles']['css'];foreach($expected as $path)scope_image_check(strpos(wp_json_encode($json),basename($path))!==false,'Every bundled style image is actually referenced '.$path);
 scope_image_check(strpos($css,'file:./assets/images/')!==false,'Decoration URLs remain portable theme references');
 scope_image_check(substr($json['styles']['background']['backgroundImage']['url'],7)===$media['a-background']['path'],'Site background references its own bundled asset');
 $preview=MTS_Images::prepare($a,'preview');scope_image_check(isset($preview['htmlUrls'][$media['a-demo']['id']]),'Custom demonstration image remains usable in Studio preview');
 $plain=MTS_Charts::apply(MTS_Project::defaults(),'standard');$chart=MTS_Context::image($plain);$preview=MTS_Images::prepare($plain,'preview');scope_image_check(isset($preview['chartImage'])&&strpos($preview['chartImage'],'data:image/webp;base64,')===0,'Bundled illustration remains in preview');
 $empty=scope_image_files($plain);scope_image_check(scope_image_paths($empty)===array()&&!isset($empty['patterns/charte-image.php']),'A chart alone exports no image files');
 $missing=$plain;$missing['design']['styles']['image']['normal']['imageId']=PHP_INT_MAX;$missing['design']['canvas']=$a['design']['canvas'];scope_image_check(!is_wp_error(MTS_Exporter::files($missing)),'A missing preview-only image does not block theme export');
 $disabled=$a;$disabled['siteBackground']['imageId']=0;$disabled['themeInfo']['screenshotId']=0;$disabled['design']['styles']['button--outline']['normal']['imageId']=0;$disabled['design']['styles']['button--outline']['hover']['imageId']=0;$disabled['design']['styles']['h3']['normal']['imageId']=0;$disabled['design']['styles']['list--picture']['normal']['marker']='disc';$disabled['design']['styles']['separator--picture']['normal']['separatorMode']='line';
 scope_image_check(scope_image_paths(scope_image_files($disabled))===array(),'Removing style use drops old assets and inactive image modes');
 $reused=$plain;$reused['design']['styles']['image']['normal']['imageId']=$media['a-demo']['id'];$reused['design']['styles']['button']['normal']['imageId']=$media['a-demo']['id'];scope_image_check(scope_image_paths(scope_image_files($reused))===array($media['a-demo']['path']),'A preview image explicitly reused as a style asset is exported for that style');
 scope_image_check(scope_image_files($a)===$fa&&wp_json_encode($a)===$before,'A/B/A exports are deterministic and never modify project settings');
 foreach(array($a,$b)as $index=>$p){
  $archive=MTS_Exporter::archive($p);if(is_wp_error($archive))throw new RuntimeException($archive->get_error_message());$archives[]=$archive;$zip=new ZipArchive();scope_image_check(true===$zip->open($archive),'Actual theme ZIP opens');$found=array();
  for($i=0;$i<$zip->numFiles;$i++){$entry=$zip->getNameIndex($i);$relative=substr($entry,strlen(MTS_Project::slug($p))+1);if(0===strpos($relative,'assets/images/'))$found[]=$relative;}sort($found);
  scope_image_check($found===($index?array($media['b-icon']['path']):$expected),'ZIP inventory respects project scope');$zip->close();
 }
}finally{
 foreach($archives as $file)if(is_file($file))unlink($file);
 foreach($records as $record){$r=MTS_Projects::open($record['id']);if(!is_wp_error($r))MTS_Projects::action(array('operation'=>'delete','id'=>$record['id'],'revision'=>$r['revision'],'confirm'=>true));}
 foreach($ids as $id)wp_delete_attachment($id,true);
 require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($user);wp_set_current_user($old);
}

echo "$count image export scope checks passed.\n";
