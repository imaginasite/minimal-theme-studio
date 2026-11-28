<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/content.php */
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function content_check($ok,$message){global $n;if(!$ok){throw new RuntimeException($message);}++$n;}
$p=MTS_Project::defaults();foreach(MTS_Content::types()as $t){$p['design']['canvas'][]=array('id'=>'sample-'.$t,'type'=>$t,'style'=>'');}
$p['design']['styles']['quote']['normal']=array('text'=>'palette:accent','font'=>'serif','size'=>1.25,'letterSpacing'=>.5);
$p['design']['styles']['preformatted']['normal']=array('background'=>'palette:contrast','text'=>'palette:base');
$p['design']['styles']['caption']['normal']=array('size'=>.875,'text'=>'palette:accent-3');
$p['design']['styles']['form']['normal']=array('font'=>'mono','background'=>'palette:accent-2','borderSides'=>array('top'=>1,'right'=>2,'bottom'=>3,'left'=>4),'borderUnit'=>'px','customCss'=>'letter-spacing: 1px;');
$p['design']['styles']['button']['normal']=array('paddingH'=>4,'paddingV'=>1,'background'=>'palette:accent');
$p['design']['styles']['button']['hover']=array('background'=>'palette:contrast');
$p=MTS_Project::validate($p);content_check(!is_wp_error($p),'New elements validate');content_check(MTS_Project::validate($p)===$p,'Round trip');
$j=MTS_Project::theme_json($p);content_check($j['$schema']==='https://schemas.wp.org/wp/6.9/theme.json','Native form schema');content_check(MTS_Design::minimum($p)==='6.9','Minimum native form version');
$e=$j['styles']['elements'];content_check($e['textInput']===$e['select'],'One field style for native input/textarea/select');
content_check($e['textInput']['border']['left']['width']==='4px','Four sided field borders');content_check($e['textInput']['typography']['fontFamily']==='var:preset|font-family|mono','Shared field font');content_check($e['caption']['typography']['fontSize']==='0.875rem','Native caption');
content_check($j['styles']['blocks']['core/quote']['color']['text']==='var:preset|color|accent','Native quote');$code=$j['styles']['blocks']['core/code'];$pre=$j['styles']['blocks']['core/preformatted'];unset($code['spacing']['margin'],$pre['spacing']['margin']);if(empty($code['spacing']))unset($code['spacing']);if(empty($pre['spacing']))unset($pre['spacing']);content_check($code===$pre,'Code and preformatted share visual definition apart from native flow hooks');
$css=MTS_Design::css($p,true);content_check(strpos($css,'blockquote.wp-block-quote > p{font-family:')!==false,'Quote text overrides paragraph style');content_check(strpos($css,'input[type="submit"]:hover')!==false&&strpos($css,'input[type="submit"].mts-state-hover')!==false,'Submit real and preview hover');
content_check(strpos($j['styles']['css'],'input[type="submit"]:hover')!==false,'Submit styles embedded in JSON');content_check(strpos($j['styles']['css'],'input:where(:not([type])')!==false,'Extra field types global');
$html=MTS_Project::specimen($p);content_check(strpos($html,'<blockquote class="wp-block-quote">')!==false,'Quote sample');content_check(strpos($html,'<pre class="wp-block-code"><code>')!==false,'Code sample');content_check(strpos($html,'<figcaption class="wp-element-caption">')!==false,'Caption sample');content_check(strpos($html,'<textarea')!==false&&strpos($html,'<select ')!==false,'Form sample');
content_check(strpos($html,'const theme = {'."\n")!==false,'Real line breaks in code');
$f=MTS_Exporter::files($p);content_check(!is_wp_error($f)&&strpos(json_decode($f['theme.json'],true)['styles']['css'],'input[type="submit"]:hover')!==false,'Standalone form stylesheet');
$old=MTS_Project::defaults();content_check(strpos(MTS_Project::theme_json($old)['$schema'],'6.6')!==false,'Older project compatibility');
$bad=$p;$bad['design']['styles']['form']['normal']['font']='invalid';content_check(is_wp_error(MTS_Project::validate($bad)),'Invalid font rejected');
echo "$n content and form checks passed.\n";
