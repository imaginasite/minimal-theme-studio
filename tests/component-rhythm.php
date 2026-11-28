<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/component-rhythm.php */
require getenv('WP_ROOT').'/wp-load.php';$n=0;function component_check($v,$m){global $n;if(!$v)throw new RuntimeException($m);++$n;}
$p=MTS_Charts::apply(MTS_Project::defaults(),'editorial');$original=wp_json_encode($p);
component_check(MTS_Design::effective($p,'quote')['before']==4&&MTS_Design::effective($p,'quote')['after']==4,'Quotes receive four units');
component_check(MTS_Design::effective($p,'list')['before']===1&&MTS_Design::effective($p,'list')['after']===2,'List follows text closely');
component_check(MTS_Design::effective($p,'table-container')['before']===2&&!isset(MTS_Design::effective($p,'table')['before']),'Table container owns spacing, not cells');
$j=MTS_Project::theme_json($p);component_check($j['styles']['blocks']['core/columns']['spacing']['blockGap']==='var:preset|spacing|50','Columns share native gutter preset');
$css=MTS_Component_Rhythm::css($p);component_check(strpos($css,'var(--wp--preset--spacing--60)')!==false&&strpos($css,'var(--wp--preset--spacing--30)')!==false,'Defaults reference native grid presets');
component_check(strpos($css,'--mts-prev-after:')!==false&&strpos($css,'margin-block-end:0px')!==false,'Following block owns interval');
component_check($j['styles']['blocks']['core/paragraph']['spacing']['margin']['top']==='var(--mts-text-space,0px)','Native text style consumes contextual gap');
$p['headingGaps']['h2']['after']=1.5;$css=MTS_Component_Rhythm::css($p);component_check(strpos($css,'h2+:is(')!==false&&strpos($css,'--mts-context-before:0.75rem')!==false,'Per-heading rhythm extends to components');
$p['grid']['base']=5;$j=MTS_Project::theme_json($p);component_check($j['settings']['spacing']['spacingSizes'][3]['size']==='1.25rem','Four grid units become 20px');
$p['design']['styles']['quote']['normal']['marginSides']=array('top'=>0,'bottom'=>0);$j=MTS_Project::theme_json($p);component_check($j['styles']['blocks']['core/quote']['spacing']['margin']['top']==='0rem','Explicit zero retained in native JSON');component_check(strpos(MTS_Component_Rhythm::css($p),'--mts-prev-explicit:0rem')!==false,'Explicit after zero carries to next block');
$p['design']['styles']['table-container']['normal']['customCss']='margin-top: 7px;';component_check(strpos(MTS_Component_Rhythm::css($p),'--mts-component-space:7px;')!==false,'Advanced custom margins remain authoritative');
$p['design']['styles']['table-container']['normal']['customCss']='/* ;margin-block-start: 99px; */ margin-top: 7px;';component_check(strpos(MTS_Component_Rhythm::css($p),'--mts-component-space:7px;')!==false&&strpos(MTS_Component_Rhythm::css($p),'99px')===false,'Comment contents never enter spacing rules');
$p=MTS_Charts::apply(MTS_Project::defaults(),'editorial');$html=MTS_Demo::html($p,MTS_Images::prepare($p));component_check(strpos($html,'alignwide mts-demo-page')===false,'Default composition is contained');component_check(substr_count($html,'<!-- wp:columns ')>=3&&substr_count($html,'<!-- wp:column -->')>=7,'Real native two/three columns');component_check((bool)preg_match('/<ul[^>]+class="[^"]*mts-sample-demo-landing-list/',$html),'List sample is actual list, no artificial group');component_check(wp_json_encode($p)===$original,'Rendering does not rewrite project settings');
echo "$n component rhythm checks passed.\n";
