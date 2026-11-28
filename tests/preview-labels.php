<?php
require getenv('WP_ROOT').'/wp-load.php';$n=0;function label_check($ok,$message){global $n;if(!$ok)throw new RuntimeException($message);++$n;}
$p=MTS_Project::defaults();$before=wp_json_encode($p);$html=MTS_Demo::comparison($p);
foreach(array( __( 'Typography article', 'minimal-theme-studio' ), __( 'Heading hierarchy', 'minimal-theme-studio' ), __( 'Additional examples', 'minimal-theme-studio' ) )as $label)label_check(strpos($html,'aria-label="'.$label.'"')!==false,'Section '.$label);
foreach(range(27,32)as $id)label_check(strpos($html,'data-mts-text-index="'.$id.'"')!==false,'Isolated specimen '.$id);
label_check(strpos($html,'data-mts-text-index="0"')!==false&&strpos($html,'data-mts-text-index="9"')!==false,'Original rhythm retained');
label_check(strpos(MTS_Demo::html($p,null),'mts-preview-label')===false,'No labels in composed page');
$p['design']['extraStyles']['heading'][]=array('slug'=>'preview-title','name'=>'Title & test','level'=>'h3');$p['design']['textSelections'][124]='preview-title';$p['design']['textExamples']=array(array('index'=>124,'type'=>'h3','order'=>1));$p=MTS_Project::validate($p);$html=MTS_Demo::comparison($p);label_check((bool)preg_match('/class="[^"]*is-style-preview-title" data-mts-text-index="124"/',$html),'Independent supplementary heading style');label_check(strpos($html,'Title &amp; test')!==false,'Style label remains escaped');
foreach(MTS_Exporter::files($p)as $name=>$contents){if(in_array(pathinfo($name,PATHINFO_EXTENSION),array('css','html','json','php'),true))label_check(strpos($contents,'mts-preview-label')===false&&strpos($contents,__( 'Heading hierarchy', 'minimal-theme-studio' ))===false,'Preview furniture absent from '.$name);}
label_check(wp_json_encode(MTS_Project::defaults())===$before,'Preview does not alter default project');echo "$n preview label checks passed.\n";
