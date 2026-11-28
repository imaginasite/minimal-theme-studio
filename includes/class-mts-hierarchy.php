<?php
/** Heading rank profiles. Independent of fonts, scale ratio and responsive behaviour. */
if (!defined('ABSPATH')) { exit; }
class MTS_Hierarchy {
    public static function catalogue() {
        return array(
            'regular'=>array('label'=>'Régulière','description'=>'Une progression régulière entre H1 et H6. Chaque niveau occupe un cran de l’échelle.','ranks'=>array('body'=>0,'h1'=>5,'h2'=>4,'h3'=>3,'h4'=>2,'h5'=>1,'h6'=>0)),
            'editorial'=>array('label'=>'Éditoriale','description'=>'Un grand H1 ; H2 et H3 restent proches du texte courant. H4 à H6 prennent la taille de référence.','ranks'=>array('body'=>0,'h1'=>5,'h2'=>2,'h3'=>1,'h4'=>0,'h5'=>0,'h6'=>0)),
            'airy'=>array('label'=>'Contrastée','description'=>'De grands H1 et H2, puis des sous-titres plus proches du texte. Un rythme adapté aux interfaces aérées.','ranks'=>array('body'=>0,'h1'=>5,'h2'=>4,'h3'=>2,'h4'=>1,'h5'=>0,'h6'=>0)),
            'compact'=>array('label'=>'Compacte','description'=>'Des titres plus discrets : H1, H2 et H3 occupent les trois premiers crans. H4 à H6 prennent la taille de référence.','ranks'=>array('body'=>0,'h1'=>3,'h2'=>2,'h3'=>1,'h4'=>0,'h5'=>0,'h6'=>0)),
        );
    }
    public static function id($project) { return isset(self::catalogue()[$project['hierarchy']??'regular']) ? ($project['hierarchy']??'regular') : 'regular'; }
    public static function ranks($id='regular') { $catalogue=self::catalogue();return ($catalogue[$id]??$catalogue['regular'])['ranks']; }
    public static function preset_ranks($id='regular') { $ranks=self::ranks($id);return array('large'=>$ranks['h3'],'x-large'=>$ranks['h2'],'xx-large'=>$ranks['h1']); }
    public static function apply($project,$id) {
        if(!is_string($id)||!isset(self::catalogue()[$id])) {return new WP_Error('mts_hierarchy','Hiérarchie invalide.',array('status'=>400));}
        $project['hierarchy']=$id;
        foreach(self::ranks($id) as $tag=>$rank){if('body'===$tag){continue;}$project['typography'][$tag]['rank']=$rank;$project['typography'][$tag]['scaleLinked']=true;$project['typography'][$tag]['size']=MTS_Project::scale_size($project['scale'],$rank);}
        return $project['rhythmMode']==='recommended'?MTS_Project::apply_recommended($project):$project;
    }
}
