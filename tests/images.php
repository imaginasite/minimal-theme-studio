<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/images.php */
$root=getenv('WP_ROOT');if(!$root||!is_file($root.'/wp-load.php')){exit("Set WP_ROOT.\n");}require $root.'/wp-load.php';
$count=0;function image_check($ok,$label){global $count;if(!$ok){throw new RuntimeException($label);}++$count;echo "PASS $label\n";}
$bytes=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j4mQAAAAASUVORK5CYII=');
$upload=wp_upload_bits('mts-image-test.png',null,$bytes);$id=wp_insert_attachment(array('post_mime_type'=>'image/png','post_title'=>'MTS test image'),$upload['file']);
$p=MTS_Project::defaults();$p['design']['separatorStyles'][]=array('slug'=>'mts-image','name'=>'Motif');
$p['design']['listStyles'][]=array('slug'=>'mts-picture','name'=>'Images','marker'=>'image');
$p['design']['styles']=array(
 'button--outline'=>array('normal'=>array('imageId'=>$id,'imageSize'=>20,'imageGap'=>1,'imagePosition'=>'after'),'hover'=>array('imageSize'=>24)),
 'list--mts-picture'=>array('normal'=>array('imageId'=>$id,'imageSize'=>16,'imageGap'=>1,'imageOffset'=>3)),
 'separator--mts-image'=>array('normal'=>array('separatorMode'=>'image','imageId'=>$id,'imageFit'=>'repeat','separatorHeight'=>4,'separatorWidth'=>100)),
);
$p['design']['canvas']=array(array('id'=>'separator-image','type'=>'separator','style'=>'mts-image'));
$p=MTS_Project::validate($p);image_check(!is_wp_error($p),'Images, list marker and separator style validate');
image_check(in_array('separator',MTS_Design::types(),true),'Separator is an addable component');
$preview=MTS_Images::prepare($p);$assets=MTS_Images::prepare($p,'export');
image_check(!is_wp_error($preview)&&!is_wp_error($assets),'Local attachment usable for preview and export');
image_check(count($assets['files'])===1,'Shared image bundled once for three element families');
image_check(reset($assets['files'])===$bytes,'Bundled image bytes preserved');
image_check(strpos($preview['urls'][$id],'data:image/png;base64,')===0,'Isolated preview uses portable image data');
image_check(strpos($assets['urls'][$id],'images/image-')===0,'Export references relative theme assets');
$css=MTS_Design::css($p,false,$assets);
image_check(strpos($css,'order:1;')!==false&&strpos($css,'width:1.25rem;')!==false,'Button icon after text uses relative size');
image_check(strpos($css,':hover::before')!==false&&strpos($css,'width:1.5rem;')!==false,'Button hover can change image dimensions');
image_check(strpos($css,'>li::before{content:"";position:absolute;inset-inline-start:0;top:0.1875rem;')!==false,'Image bullets are scoped per direct list item');
image_check(strpos($css,'background-repeat:repeat-x;background-size:auto 100%;')!==false,'Separator repeats horizontally at chosen height');
image_check(strpos($css,'background-repeat:no-repeat;background-position:center;background-size:contain;')!==false,'Image bullets do not repeat');
$geometry=':root .wp-block-separator:not(.is-style-wide):not(.is-style-dots){width:var(--mts-separator-width,100%);}';
image_check(strpos(MTS_CSS::portable($css),$geometry)!==false,'Export retains geometry priority over Core 100px rule');
$defaultFit=$p;unset($defaultFit['design']['styles']['separator--mts-image']['normal']['imageFit']);
image_check(strpos(MTS_Images::css($defaultFit,$assets),'background-size:100% 100%;')!==false,'Image separator fills its configured width by default');
$defaultFit['design']['styles']['separator--mts-image']['normal']['imageFit']='contain';
image_check(strpos(MTS_Images::css($defaultFit,$assets),'background-repeat:no-repeat;background-size:contain;')!==false,'Explicit contain mode is preserved');
$files=MTS_Exporter::files($p);
image_check(count(array_filter(array_keys($files),static function($n){return 0===strpos($n,'assets/images/');}))===1,'Standalone export contains used image');
image_check(strpos(json_decode($files['theme.json'],true)['styles']['css'],'data:image')===false&&strpos(json_decode($files['theme.json'],true)['styles']['css'],'/uploads/')===false,'Export has no source-site image URL or inline binary');
image_check(strpos($files['functions.php'],"register_block_style( 'core/separator'")!==false,'Standalone separator style registered');
image_check(strpos($files['templates/typography.html'],'is-style-mts-image')!==false,'Native separator style class in template');
$j=json_decode($files['theme.json'],true);image_check(isset($j['styles']['blocks']['core/separator']['variations']['mts-image']),'Native separator variation in JSON');
$changed=$p;$changed['grid']['base']=5;image_check(strpos(MTS_Design::css($changed,false,$assets),'height:1.25rem;')!==false,'Separator height follows grid');
$changed=$p;$changed['design']['styles']['button--outline']['normal']['imageId']=0;
image_check(strpos(MTS_Design::css($changed,false,$assets),'.is-style-outline .wp-block-button__link::before{content:none;}')!==false,'An icon can be explicitly removed from a variant');
$unused=$p;$unused['design']['styles']['button--outline']['normal']['imageId']=0;$unused['design']['styles']['list--mts-picture']['normal']['marker']='disc';$unused['design']['styles']['separator--mts-image']['normal']['separatorMode']='line';
image_check(count(MTS_Images::prepare($unused,'export')['files'])===0,'Unselected image modes do not bundle unused files');
foreach(array(array('imageId',-1),array('imageId','https://example.org/x.png'),array('imageFit','url(evil)'),array('imagePosition','top'),array('separatorWidth',101),array('imageSize',0))as $badprop){$bad=$p;$bad['design']['styles']['separator--mts-image']['normal'][$badprop[0]]=$badprop[1];image_check(is_wp_error(MTS_Project::validate($bad)),'Reject invalid image property '.$badprop[0]);}
$bad=$p;$bad['design']['styles']['button--outline']['normal']['imageId']=999999;image_check(is_wp_error(MTS_Images::prepare($bad)),'Missing attachment produces explicit error');
$outside=tempnam(sys_get_temp_dir(),'mts-outside-image');file_put_contents($outside,$bytes);
$bad_id=wp_insert_attachment(array('post_mime_type'=>'image/png','post_title'=>'Outside uploads'),$outside);
image_check(is_wp_error(MTS_Images::file($bad_id)),'Files outside uploads cannot be packaged');wp_delete_attachment($bad_id,true);
$svg='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10"><path fill="#2271b1" d="M0 0h10v10H0z"/></svg>';
$su=wp_upload_bits('mts-library-test.svg',null,$svg);
if(!empty($su['error'])){
    // Fixtures bypass upload policy only inside this disposable integration test.
    $dir=wp_upload_dir();$svgfile=$dir['path'].'/mts-library-test.svg';file_put_contents($svgfile,$svg);
}else{$svgfile=$su['file'];}
$svgid=wp_insert_attachment(array('post_mime_type'=>'image/svg+xml','post_title'=>'Approved SVG fixture'),$svgfile);
$sp=$p;$sp['design']['styles']['separator--mts-image']['normal']['imageId']=$svgid;
$svg_assets=MTS_Images::prepare($sp,'export');
image_check(!is_wp_error($svg_assets),'SVG images accepted from native attachment metadata');
image_check(in_array($svg,$svg_assets['files'],true),'SVG bytes copied without reprocessing');
image_check(false!==strpos($svg_assets['urls'][$svgid],'.svg'),'SVG extension preserved in standalone theme');
$sv=MTS_Images::prepare($sp);
image_check(false!==strpos($sv['urls'][$svgid],'data:image/svg+xml;base64,'),'SVG preview uses its native MIME type');
wp_delete_attachment($svgid,true);
$dp=MTS_Project::defaults();$dp['design']['extraStyles']['body'][]=array('slug'=>'pretitle','name'=>'Pretitle');
foreach(array('body','h1','link','tabs','accordion','body--pretitle')as $key)$dp['design']['styles'][$key]['normal']=array('imageId'=>$id,'imageSize'=>24,'imageGap'=>1);
$dp['design']['styles']['body--pretitle']['normal']['marginSides']=array('left'=>'auto','right'=>'auto');
$dp=MTS_Project::validate($dp);image_check(!is_wp_error($dp),'Decorations and auto margins validate for text and labels');
$da=MTS_Images::prepare($dp,'export');image_check(!is_wp_error($da)&&count($da['files'])===1,'Decorative assets shared across text variants exported once');
$dc=MTS_Images::css($dp,$da);foreach(array('p.is-style-pretitle::before','h1::before','a:where(:not(.wp-element-button))::before','.wp-block-tab-list button::after','.wp-block-accordion-heading__toggle-title::before')as $sel)image_check(strpos($dc,$sel)!==false,'Decoration selector '.$sel);
image_check(strpos(MTS_Design::css($dp,false,$da),'margin-left:auto;')!==false,'Auto margin preserved in portable CSS');
image_check(MTS_Effects::dimension('auto','grid',8)==='auto','Auto never multiplied by grid');
image_check(is_wp_error(MTS_Effects::validate_property('paddingSides',array('left'=>'auto'),array())),'Auto prohibited for padding');
file_put_contents(sys_get_temp_dir().'/mts22-theme.json',$files['theme.json']);wp_delete_attachment($id,true);
echo "$count image checks passed.\n";
