<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/elements.php */
require getenv('WP_ROOT').'/wp-load.php';$n=0;function element_check($ok,$name){global $n;if(!$ok)throw new RuntimeException($name);$n++;}
$default = MTS_Project::defaults();
$auto = array( 'aspectRatio' => 'auto', 'objectFit' => 'cover' );
element_check( MTS_Elements::extra_props( $auto ) === 'object-fit:cover;', 'Auto does not emit ratio or width CSS' );
element_check( MTS_Elements::extra_props( array( 'aspectRatio' => '16/9', 'objectFit' => 'contain' ) ) === 'width:100%;aspect-ratio:16/9;object-fit:contain;', 'A selected ratio and fit are still emitted' );
$auto_files = MTS_Exporter::files( $default );
element_check( ! is_wp_error( $auto_files ), 'Default export succeeds' );
$auto_json = json_decode( $auto_files['theme.json'], true );
foreach ( array( 'assets/components.css' => json_decode($auto_files['theme.json'],true)['styles']['css'], 'theme.json' => $auto_json['styles']['css'] ) as $path => $css ) {
    $image_rules = preg_match_all( '/\.wp-block-image img\)?\s*\{([^}]*)\}/', $css, $matches );
    element_check( $image_rules > 0, 'Image rules are present in ' . $path );
    element_check( ! preg_match( '/aspect-ratio\s*:/', implode( ';', $matches[1] ) ), 'Default image rules preserve the native ratio fallback in ' . $path );
}
$p=MTS_Project::defaults();foreach(array('image','table','link','button','form')as $t)$p['design']['canvas'][]=array('id'=>'sample-'.$t,'type'=>$t,'style'=>'');
$p['design']['styles']=array('image'=>array('normal'=>array('aspectRatio'=>'1/1','objectFit'=>'cover','radius'=>16,'imageAlt'=>'Un paysage')),'image-figure'=>array('normal'=>array('background'=>'palette:accent-2','padding'=>2)),'table'=>array('normal'=>array('paddingH'=>2,'borderWidth'=>2)),'table-header'=>array('normal'=>array('background'=>'palette:accent','text'=>'palette:base')),'table-stripe'=>array('normal'=>array('background'=>'palette:accent-2')),'table-container'=>array('normal'=>array('tableLayout'=>'fixed')),'button'=>array('focus'=>array('outlineColor'=>'palette:contrast','outlineWidth'=>4,'outlineOffset'=>5)),'button--outline'=>array('focus'=>array('outlineWidth'=>3)),'form'=>array('focus'=>array('outlineColor'=>'#ff0000')));
$p=MTS_Project::validate($p);element_check(!is_wp_error($p),'New properties/states validate');element_check(MTS_Project::validate($p)===$p,'Round trip');
$j=MTS_Project::theme_json($p);element_check(isset($j['styles']['blocks']['core/image']['border']['radius']),'Native image border');element_check(strpos($j['styles']['css'],'aspect-ratio:1/1')!==false,'Ratio in JSON');element_check(strpos($j['styles']['css'],'nth-child(even)')!==false,'Stripe JSON');element_check($j['styles']['elements']['button'][':focus-visible']['outline']['width']==='4px','Native focus outline');element_check(strpos($j['styles']['css'],'textarea:focus-visible')!==false,'Global field focus in JSON');
$css=MTS_Design::css($p,true);element_check(strpos($css,'.mts-state-focus')!==false,'Preview focus selectors');element_check(strpos($css,'outline-width:4px')!==false,'Focus width');element_check(MTS_Design::effective($p,'button--outline','focus')['outlineColor']==='palette:contrast','Variant inherits shared focus');element_check(MTS_Design::effective($p,'button--outline','focus')['outlineWidth']===3.0,'Variant focus override');element_check(strpos($css,'table-layout:fixed')!==false,'Actual table layout');
$html=MTS_Project::specimen($p);element_check(strpos($html,'<!-- wp:image')!==false&&strpos($html,'data:image/svg+xml;base64,')!==false,'Portable default image');element_check(strpos($html,'alt="Un paysage"')!==false,'Image alt');element_check(strpos($html,'<!-- wp:table')!==false&&strpos($html,'<thead>')!==false,'Native table');
foreach(array(array('image','aspectRatio','bad'),array('image','objectFit','javascript:bad'),array('table-container','tableLayout','bad'),array('button','outlineWidth',0),array('button','outlineOffset',-1),array('button','outlineColor','palette:missing'))as $bad){$q=$p;$q['design']['styles'][$bad[0]]['button'===$bad[0]?'focus':'normal'][$bad[1]]=$bad[2];element_check(is_wp_error(MTS_Project::validate($q)),'Reject '.$bad[1]);}
$q=$p;$q['design']['styles']['image']['focus']=array();element_check(is_wp_error(MTS_Project::validate($q)),'Focus restricted to interactive targets');$q=$p;$q['design']['styles']['button']['focus']['outlineWidth']=null;element_check(!is_wp_error($q=MTS_Project::validate($q))&&MTS_Design::effective($q,'button','focus')['outlineWidth']===2,'Null focus uses default');
$f=MTS_Exporter::files($p);element_check(!is_wp_error($f)&&strpos(json_decode($f['theme.json'],true)['styles']['css'],':focus-visible')!==false,'Independent export');
echo "$n image/table/focus checks passed.\n";
