<?php
/** One saved project per user-meta record; projects are private to their owner. */
if(!defined('ABSPATH')){exit;}
class MTS_Projects {
    const PREFIX='mts_saved_project_';
    private static function error($message,$status=400){return new WP_Error('mts_projects',$message,array('status'=>$status));}
    const MAX_PROJECTS=50;
    private static function prefix(){return is_multisite()?'mts_site_'.get_current_blog_id().'_project_':self::PREFIX;}
    private static function read_meta($key){
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read one current project record for revision checks without loading every project into the user-meta cache.
        return maybe_unserialize($wpdb->get_var($wpdb->prepare("SELECT meta_value FROM $wpdb->usermeta WHERE user_id=%d AND meta_key=%s ORDER BY umeta_id LIMIT 1",get_current_user_id(),$key)));
    }
    private static function rows($prefix){
        global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Read the current rows for this site's prefix, with only the summaries loaded for project lists.
        return $wpdb->get_results($wpdb->prepare("SELECT meta_key,meta_value FROM $wpdb->usermeta WHERE user_id=%d AND meta_key LIKE %s",get_current_user_id(),$wpdb->esc_like($prefix).'%'),ARRAY_A);
    }
    private static function summary($id,$r){
        update_user_meta(get_current_user_id(),self::prefix().'summary_'.$id,wp_slash(array('id'=>$id,'name'=>$r['project']['name'],'updated'=>$r['updated'],'revision'=>$r['revision'],'screenshotId'=>$r['project']['themeInfo']['screenshotId']??0)));
    }
    public static function migrate(){
        if(self::read_meta(self::prefix().'indexed_v72')){return;}
        return self::write(static function(){return self::migrate_records();});
    }
    private static function migrate_records(){
        $user=get_current_user_id();$prefix=self::prefix();$marker=$prefix.'indexed_v72';
        if(self::read_meta($marker)){return;}
        // Old network-wide projects have no site provenance: retain originals and
        // expose migrated copies only on the main site, never on every subsite.
        $legacy_allowed=!is_multisite()||get_current_blog_id()==get_main_site_id();
        if($legacy_allowed){
            if(is_multisite())foreach(self::rows(self::PREFIX) as $row){
                $id=substr($row['meta_key'],strlen(self::PREFIX));$r=maybe_unserialize($row['meta_value']);
                if(preg_match('/^[a-z0-9-]{1,48}$/D',$id)&&is_array($r)&&isset($r['project'])){add_user_meta($user,$prefix.$id,wp_slash($r),true);}
            }
            if(!self::read_meta('mts_projects_migrated')){
                $old=self::read_meta('mts_project_v1');
                if($old){$project=MTS_Project::validate($old);if(!is_wp_error($project)){
                    $r=array('project'=>$project,'updated'=>gmdate('c'),'revision'=>1);
                    if(!self::read_meta($prefix.'legacy')&&!add_user_meta($user,$prefix.'legacy',wp_slash($r),true)){return;}
                }}
                update_user_meta($user,'mts_projects_migrated',1);
            }
        }
        foreach(self::rows($prefix) as $row){
            $id=substr($row['meta_key'],strlen($prefix));$r=maybe_unserialize($row['meta_value']);
            if(preg_match('/^[a-z0-9-]{1,48}$/D',$id)&&is_array($r)&&isset($r['project'])){self::summary($id,$r);}
        }
        update_user_meta($user,$marker,1);
    }
    public static function listing(){
        self::migrate();$out=array();
        foreach(self::rows(self::prefix().'summary_') as $row){$r=maybe_unserialize($row['meta_value']);if(is_array($r)&&isset($r['id'],$r['name'],$r['revision'])){$r['screenshotUrl']=MTS_Images::screenshot_url($r['screenshotId']??0);$out[]=$r;}}
        usort($out,static function($a,$b){return strcmp($b['updated'],$a['updated']);});return $out;
    }
    public static function record($id){
        if(!is_string($id)||!preg_match('/^[a-z0-9-]{1,48}$/D',$id)){return self::error(__( 'Project not found.', 'minimal-theme-studio' ),404);}
        self::migrate();$r=self::read_meta(self::prefix().$id);
        return is_array($r)&&isset($r['project'])?$r:self::error(__( 'Project not found.', 'minimal-theme-studio' ),404);
    }
    public static function open($id){
        $r=self::record($id);if(is_wp_error($r)){return $r;}
        $project=MTS_Project::validate($r['project']);if(is_wp_error($project)){return $project;}
        return array('id'=>$id,'project'=>$project,'revision'=>$r['revision'],'screenshotUrl'=>MTS_Images::screenshot_url($project['themeInfo']['screenshotId']??0),'images'=>MTS_Images::metadata($project));
    }
    private static $locks=array();
    private static function write($callback){
        require_once ABSPATH.'wp-admin/includes/class-wp-upgrader.php';
        $key='mts_projects_'.get_current_blog_id().'_'.get_current_user_id();
        if(isset(self::$locks[$key])){return $callback();}
        if(!WP_Upgrader::create_lock($key,5*MINUTE_IN_SECONDS)){return self::error(__( 'A change is already in progress. Try again in a moment.', 'minimal-theme-studio' ),409);}
        self::$locks[$key]=true;
        try{return $callback();}finally{unset(self::$locks[$key]);WP_Upgrader::release_lock($key);}
    }
    public static function create($name,$source=null){return self::write(static function()use($name,$source){return self::create_record($name,$source);});}
    private static function create_record($name,$source=null){
        if(!is_string($name)||!trim($name)||strlen($name)>200){return self::error(__( 'Enter a theme name.', 'minimal-theme-studio' ));}
        self::migrate();
        if(count(self::listing())>=self::MAX_PROJECTS){return self::error(__( 'Limit of 50 projects per account and site. Delete a project before creating or duplicating another.', 'minimal-theme-studio' ),409);}
        $project=$source??MTS_Charts::apply(MTS_Project::defaults(),'standard');if(is_wp_error($project)){return $project;}$project['name']=$name;$project=MTS_Project::validate($project);
        if(is_wp_error($project)){return $project;}
        $id=wp_generate_uuid4();$r=array('project'=>$project,'updated'=>gmdate('c'),'revision'=>1);
        if(!add_user_meta(get_current_user_id(),self::prefix().$id,wp_slash($r),true)){return self::error(__( 'Unable to save.', 'minimal-theme-studio' ),500);}
        self::summary($id,$r);return self::open($id);
    }
    public static function save($id,$project,$revision){return self::write(static function()use($id,$project,$revision){return self::save_record($id,$project,$revision);});}
    private static function save_record($id,$project,$revision){
        $r=self::record($id);if(is_wp_error($r)){return $r;}
        if($revision!==$r['revision']){return self::error(__( 'This project changed in another window. Return to the list and reopen it before continuing.', 'minimal-theme-studio' ),409);}
        $project=MTS_Project::validate($project);if(is_wp_error($project)){return $project;}
        $fonts=MTS_Fonts::install_for_project($project);if(is_wp_error($fonts)){return $fonts;}
        $next=array('project'=>$project,'updated'=>gmdate('c'),'revision'=>$r['revision']+1);
        if(!update_user_meta(get_current_user_id(),self::prefix().$id,wp_slash($next),$r)){return self::error(__( 'Unable to save. The project may have changed in another window.', 'minimal-theme-studio' ),409);}
        self::summary($id,$next);
        return array('project'=>$project,'revision'=>$next['revision']);
    }
    public static function action($data){
        if(in_array($data['operation']??'list',array('list','open'),true)){return self::dispatch($data);}
        return self::write(static function()use($data){return self::dispatch($data);});
    }
    private static function dispatch($data){
        self::migrate();$op=$data['operation']??'list';$id=$data['id']??'';
        if('list'===$op){return array('projects'=>self::listing());}
        if('open'===$op){return self::open($id);}
        if('create'===$op){return self::create($data['name']??'');}
        $r=self::record($id);if(is_wp_error($r)){return $r;}
        if(in_array($op,array('rename','theme-info'),true)){
            if(($data['revision']??null)!==$r['revision']){return self::error(__( 'This project has changed. Refresh the list before editing it.', 'minimal-theme-studio' ),409);}
            $project=$r['project'];if('rename'===$op)$project['name']=$data['name']??null;else $project['themeInfo']=$data['themeInfo']??null;$project=MTS_Project::validate($project);if(is_wp_error($project)){return $project;}
            if('theme-info'===$op&&($project['themeInfo']['screenshotId']??0)!==($r['project']['themeInfo']['screenshotId']??0)){$image=MTS_Images::screenshot($project['themeInfo']['screenshotId']);if(is_wp_error($image))return $image;}
            $next=array('project'=>$project,'updated'=>gmdate('c'),'revision'=>$r['revision']+1);
            if(!update_user_meta(get_current_user_id(),self::prefix().$id,wp_slash($next),$r)){return self::error(__( 'Unable to save. The project may have changed.', 'minimal-theme-studio' ),409);}
            self::summary($id,$next);return array('projects'=>self::listing());
        }
        if('duplicate'===$op){return self::create($data['name']??($r['project']['name'].' — copie'),$r['project']);}
        if('delete'===$op){if(true!==($data['confirm']??false)){return self::error(__( 'Confirm that you want to delete the project.', 'minimal-theme-studio' ));}
            if(($data['revision']??null)!==$r['revision']){return self::error(__( 'This project has changed. Refresh the list before deleting it.', 'minimal-theme-studio' ),409);}
            if(!delete_user_meta(get_current_user_id(),self::prefix().$id,$r)){return self::error(__( 'The project changed while it was being deleted. Refresh the list.', 'minimal-theme-studio' ),409);}
            delete_user_meta(get_current_user_id(),self::prefix().'summary_'.$id);
            return array('projects'=>self::listing());
        }
        return self::error(__( 'Unknown action.', 'minimal-theme-studio' ));
    }
}
