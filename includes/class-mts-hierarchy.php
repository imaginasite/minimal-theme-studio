<?php
/** Heading rank profiles. Independent of fonts, scale ratio and responsive behaviour. */
if (!defined('ABSPATH')) { exit; }
class MTS_Hierarchy {
    public static function catalogue() {
        return array(
            'regular'=>array('label'=>__( 'Regular', 'minimal-theme-studio' ),'description'=>__( 'An even progression from H1 to H6. Each level occupies one step on the scale.', 'minimal-theme-studio' ),'ranks'=>array('body'=>0,'h1'=>5,'h2'=>4,'h3'=>3,'h4'=>2,'h5'=>1,'h6'=>0)),
            'editorial'=>array('label'=>__( 'Editorial', 'minimal-theme-studio' ),'description'=>__( 'A large H1, with H2 and H3 close to the body size. H4 through H6 use the base size.', 'minimal-theme-studio' ),'ranks'=>array('body'=>0,'h1'=>5,'h2'=>2,'h3'=>1,'h4'=>0,'h5'=>0,'h6'=>0)),
            'airy'=>array('label'=>__( 'High contrast', 'minimal-theme-studio' ),'description'=>__( 'Large H1 and H2 headings, then subheadings closer to the body size. Suited to spacious interfaces.', 'minimal-theme-studio' ),'ranks'=>array('body'=>0,'h1'=>5,'h2'=>4,'h3'=>2,'h4'=>1,'h5'=>0,'h6'=>0)),
            'compact'=>array('label'=>__( 'Compact', 'minimal-theme-studio' ),'description'=>__( 'Subtle headings: H1, H2, and H3 occupy the first three steps. H4 through H6 use the base size.', 'minimal-theme-studio' ),'ranks'=>array('body'=>0,'h1'=>3,'h2'=>2,'h3'=>1,'h4'=>0,'h5'=>0,'h6'=>0)),
        );
    }
    public static function id($project) { return isset(self::catalogue()[$project['hierarchy']??'regular']) ? ($project['hierarchy']??'regular') : 'regular'; }
    public static function ranks($id='regular') { $catalogue=self::catalogue();return ($catalogue[$id]??$catalogue['regular'])['ranks']; }
    public static function preset_ranks($id='regular') { $ranks=self::ranks($id);return array('large'=>$ranks['h3'],'x-large'=>$ranks['h2'],'xx-large'=>$ranks['h1']); }
    public static function apply($project,$id) {
        if(!is_string($id)||!isset(self::catalogue()[$id])) {return new WP_Error('mts_hierarchy',__( 'Invalid hierarchy.', 'minimal-theme-studio' ),array('status'=>400));}
        $project['hierarchy']=$id;
        foreach(self::ranks($id) as $tag=>$rank){if('body'===$tag){continue;}$project['typography'][$tag]['rank']=$rank;$project['typography'][$tag]['scaleLinked']=true;$project['typography'][$tag]['size']=MTS_Project::scale_size($project['scale'],$rank);}
        return $project['rhythmMode']==='recommended'?MTS_Project::apply_recommended($project):$project;
    }
}
