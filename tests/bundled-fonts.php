<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/bundled-fonts.php */
require getenv('WP_ROOT').'/wp-load.php';
wp_set_current_user(get_users(array('role'=>'administrator','number'=>1))[0]->ID);
$n=0;function bundled_check($ok,$message){global $n;if(!$ok){throw new RuntimeException($message);}++$n;echo "PASS $message\n";}
$before=count(MTS_Fonts::installed());$project=MTS_Charts::apply(MTS_Project::defaults(),'classic-premium');
bundled_check(count(MTS_Fonts::installed())===$before,'Browsing/applying pure model does not install fonts');
$bundle=MTS_Fonts::bundled();bundled_check(count($bundle)===10,'Ten local free font families');
foreach($bundle as $slug=>$font){foreach($font['faces'] as $face){bundled_check(is_file(dirname(__DIR__).'/assets/fonts/'.$slug.'/'.$face['src'][0]),$slug.' '.$face['fontStyle'].' exists');}}
$preview=MTS_Fonts::prepare($project,'preview');bundled_check(!is_wp_error($preview)&&count($preview['families'])===2&&count($preview['files'])===0,'Two families embedded for isolated preview');
bundled_check(strpos(MTS_Fonts::preview_styles($preview),'data:font/ttf;base64,')!==false,'Native renderer emits embedded font faces');
$files=MTS_Exporter::files($project);$json=json_decode($files['theme.json'],true);$slugs=array_column($json['settings']['typography']['fontFamilies'],'slug');
bundled_check(count($slugs)===count(array_unique($slugs)),'No duplicate exported font presets');
bundled_check(in_array('libre-baskerville',$slugs,true)&&in_array('source-sans-3',$slugs,true)&&!in_array('dm-sans',$slugs,true),'Only selected bundled families exported');
foreach(array('libre-baskerville','source-sans-3') as $slug){bundled_check($files['assets/fonts/'.$slug.'/OFL.txt']===file_get_contents(dirname(__DIR__).'/assets/fonts/'.$slug.'/OFL.txt'),'Exact license exported for '.$slug);}
foreach($json['settings']['typography']['fontFamilies']as $family){foreach($family['fontFace']??array()as $face){foreach((array)$face['src']as $src){bundled_check(isset($files[substr($src,7)]),'Every native font source resolves inside export');}}}
$req=new WP_REST_Request('POST','/minimal-theme-studio/v1/chart');$req->set_header('Content-Type','application/json');$req->set_body(wp_json_encode(array('chart'=>'classic-premium','project'=>$project)));$response=rest_do_request($req);
if($response->get_status()!==200){echo wp_json_encode($response->get_data());}
bundled_check($response->get_status()===200,'Chart endpoint installs via native WordPress controllers');
$installed=MTS_Fonts::installed();$count=count($installed);$names=array_column($installed,'family');
foreach(array('libre-baskerville','source-sans-3')as $slug){bundled_check(in_array($bundle[$slug]['family'],$names,true),'Native Font Library contains '.$slug);}
bundled_check(MTS_Fonts::install_for_project($project)===true&&count(MTS_Fonts::installed())===$count,'Repeated installation reuses existing families');
foreach($installed as $font){if(in_array($font['family'],array_column($bundle,'family'),true)){foreach($font['faces']as $face){bundled_check(MTS_Fonts::local_file($face['src'][0])!==false,'Native face lives inside WordPress font directory');}}}
foreach (get_posts(array('post_type'=>'wp_font_family','numberposts'=>-1)) as $family) {
    if (get_post_meta($family->ID,'_mts_bundled_font',true)) {
        foreach (get_posts(array('post_type'=>'wp_font_face','post_parent'=>$family->ID,'numberposts'=>-1)) as $face) {
            bundled_check((bool)get_post_meta($face->ID,'_wp_font_face_file',true),'Native file metadata supports WordPress deletion');
        }
    }
}
$choices=MTS_Project::fonts();foreach($bundle as $slug=>$font){bundled_check(count(array_filter($choices,static function($f)use($font){return $f['family']===$font['family'];}))===1,'No duplicate Studio choice for '.$slug);}
$atelier=MTS_Charts::apply($project,'atelier');bundled_check(!is_wp_error($atelier)&&$atelier['defaultFont']==='dm-sans'&&$atelier['chart']['signature']===MTS_Charts::signature($atelier),'Atelier roundtrips with stable chart signature');
$atelier_files=MTS_Exporter::files($atelier);$atelier_json=json_decode($atelier_files['theme.json'],true);$atelier_slugs=array_column($atelier_json['settings']['typography']['fontFamilies'],'slug');
bundled_check(in_array('dm-sans',$atelier_slugs,true)&&!in_array('libre-baskerville',$atelier_slugs,true),'Switch chart removes unused bundled fonts');
bundled_check(count(array_filter(array_keys($atelier_files),static function($k){return strpos($k,'assets/fonts/')===0;}))===3,'Atelier bundles two faces and one license');
$custom=MTS_Charts::apply($atelier,'standard');$custom['design']['styles']['button--outline']['normal']['font']='libre-baskerville';$prepared=MTS_Fonts::prepare($custom,'export');bundled_check(count($prepared['families'])===1&&$prepared['families'][0]['slug']==='libre-baskerville','Font used only by a component variant is exported');
$standard=MTS_Exporter::files(MTS_Charts::apply($atelier,'standard'));bundled_check(!array_filter(array_keys($standard),static function($k){return strpos($k,'assets/fonts/')===0;}),'System-only charter does not bundle extra fonts');
$archive=MTS_Exporter::archive($project);$zip=new ZipArchive();$zip->open($archive);bundled_check($zip->getFromName(MTS_Project::slug($project).'/assets/fonts/libre-baskerville/OFL.txt')===$files['assets/fonts/libre-baskerville/OFL.txt'],'Theme ZIP contains font license');$zip->close();unlink($archive);
echo "$n bundled font checks passed.\n";
