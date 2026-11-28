<?php
/** WP_ROOT=/path/to/disposable/wordpress php tests/text-instances.php */
require getenv('WP_ROOT').'/wp-load.php';
$n=0;function instance_check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);++$n;}
function instance_nodes($html){$out=array();$tags=new WP_HTML_Tag_Processor($html);while($tags->next_tag()){if(null===$tags->get_attribute('data-mts-text-index'))continue;$out[]=array('id'=>(int)$tags->get_attribute('data-mts-text-index'),'tag'=>strtolower($tags->get_tag()),'class'=>(string)$tags->get_attribute('class'));}return $out;}
$p=MTS_Project::defaults();foreach(array('heading','body')as $family)$p['design']['extraStyles'][$family][]=array('slug'=>'test-'.$family,'name'=>'Test '.$family);
$tags=MTS_Styles::text_tags();
foreach(array('page','hierarchy')as $view){
 $render=static function($project)use($view){return 'page'===$view?MTS_Demo::html($project,null):MTS_Demo::comparison($project);};
 $nodes=instance_nodes($render($p));$ids=array_column($nodes,'id');instance_check(count($ids)===count(array_unique($ids)),'Each '.$view.' text has a unique ID');
 foreach($nodes as $node){$family='p'===$node['tag']?'body':'heading';$slug='test-'.$family;$sample=$p;$sample['design']['textSelections']=array($node['id']=>$slug);$validated=MTS_Project::validate($sample);instance_check(!is_wp_error($validated),'Valid persisted instance '.$node['id']);$target=$node['id'];if($view==='hierarchy'&&$target>=27&&$target<=33){foreach($validated['design']['textSelections']as $id=>$v)if($v===$slug)$target=$id;} $found=0;
  foreach(instance_nodes($render($validated))as $result){$applied=in_array('is-style-'.$slug,explode(' ',$result['class']),true);instance_check($applied===($result['id']===$target),'Only selected '.$view.' instance receives variant '.$node['id']);if($applied)$found++;}
  instance_check(1===$found,'Exactly one selected '.$view.' specimen');instance_check($tags[$node['id']]===('p'===$node['tag']?'body':$node['tag']),'Client/server ID type matches');
 }
}
// Original saved specimen IDs are unchanged.
instance_check(array_slice($tags,0,10)===array('h1','body','body','h2','body','h3','h4','h5','h6','body'),'Legacy selections remain compatible');
foreach(array('button','list','separator','tabs','accordion')as $family){
 $sample=$p;$slug='test-component';if(in_array($family,array('tabs','accordion'),true))$sample['design']['extraStyles'][$family][]=array('slug'=>$slug,'name'=>'Test');else $sample['design'][$family.'Styles'][]=array_merge(array('slug'=>$slug,'name'=>'Test'),'list'===$family?array('marker'=>'disc'):array());
 $sample['design']['canvas']=array(array('id'=>'first-example','type'=>$family,'style'=>$slug),array('id'=>'second-example','type'=>$family,'style'=>''));$sample=MTS_Project::validate($sample);instance_check(!is_wp_error($sample),'Valid component pair '.$family);
 $blocks=parse_blocks(MTS_Design::specimen($sample));$examples=array_values(array_filter($blocks,static function($block){return 'core/group'===$block['blockName'];}));
 instance_check(count($examples)===2,'Two component specimens '.$family);instance_check(strpos(serialize_block($examples[0]),'is-style-'.$slug)!==false,'Variant on first '.$family);instance_check(strpos(serialize_block($examples[1]),'is-style-'.$slug)===false,'Default on second '.$family);
}
echo "$n independent text/component specimen checks passed.\n";
