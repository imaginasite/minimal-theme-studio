<?php
/** Install only packages generated on this site, through the native WordPress upgrader. */
if(!defined('ABSPATH')){exit;}
class MTS_Installer {
    private static function error($message,$status=400){return new WP_Error('mts_install',$message,array('status'=>$status));}
    private static function key($kind,$token){return 'mts_'.$kind.'_'.md5(get_current_blog_id().':'.get_current_user_id().':'.$token);}
    private static function load($kind,$token){
        if(!is_string($token)||!preg_match('/^[a-f0-9-]{36}$/D',$token)){return self::error(__( 'This request expired. Start the installation again.', 'minimal-theme-studio' ),409);}
        $data=get_transient(self::key($kind,$token));return is_array($data)?$data:self::error(__( 'This request expired. Start the installation again.', 'minimal-theme-studio' ),409);
    }
    private static function state($slug){
        $root=realpath(get_theme_root());if(!$root){return self::error(__( 'The theme directory is unavailable.', 'minimal-theme-studio' ));}
        if(!is_string($slug)||basename($slug)!==$slug||in_array($slug,array('','.','..'),true)||false!==strpos($slug,'\\')){return self::error(__( 'Invalid theme identifier.', 'minimal-theme-studio' ));}
        $path=$root.DIRECTORY_SEPARATOR.$slug;
        if(is_link($path)){return self::error(__( 'Studio cannot replace a symlinked theme.', 'minimal-theme-studio' ));}
        $exists=file_exists($path);$files=array();$bytes=0;$name='';
        if($exists){
            if(!is_dir($path)||realpath($path)!==$path){return self::error(__( 'The destination directory cannot be replaced.', 'minimal-theme-studio' ));}
            $theme=wp_get_theme($slug,$root);if(!$theme->exists()||$theme->errors()){return self::error(__( 'This folder does not contain a valid theme. Choose another theme name.', 'minimal-theme-studio' ));}
            $name=$theme->get('Name');
            try{$iterator=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path,FilesystemIterator::SKIP_DOTS));
                foreach($iterator as $file){if($file->isLink()){return self::error(__( 'This theme contains symbolic links. Use the WordPress theme manager.', 'minimal-theme-studio' ));}if(!$file->isFile()){continue;}$bytes+=$file->getSize();if(count($files)>=2000||$bytes>67108864){return self::error(__( 'This theme is too large to replace from Studio.', 'minimal-theme-studio' ));}
                    if(!$file->isReadable()){return self::error(__( 'Some theme files could not be read.', 'minimal-theme-studio' ));}$hash=hash_file('sha256',$file->getPathname());if(false===$hash){return self::error(__( 'Unable to verify the theme files.', 'minimal-theme-studio' ));}$files[substr($file->getPathname(),strlen($path)+1)]=$hash;
                }
            }catch(UnexpectedValueException $e){return self::error(__( 'Unable to verify the theme directory.', 'minimal-theme-studio' ));}
        }
        ksort($files);$active=get_stylesheet()===$slug;$in_use=$active||get_template()===$slug;
        return array('slug'=>$slug,'exists'=>$exists,'name'=>$name,'active'=>$active,'inUse'=>$in_use,'fingerprint'=>hash('sha256',wp_json_encode(array($exists,$files,$active,$in_use))));
    }
    private static function filesystem(){
        require_once ABSPATH.'wp-admin/includes/file.php';
        if('direct'!==get_filesystem_method(array(),get_theme_root())){return self::error(__( 'This host requires FTP or SSH credentials. Export the ZIP and install it under Appearance → Themes.', 'minimal-theme-studio' ));}
        if(!WP_Filesystem(false,get_theme_root())){return self::error(__( 'WordPress cannot write to the themes directory. Use ZIP export.', 'minimal-theme-studio' ));}
        return true;
    }
    private static function result($slug,$token){
        $theme=wp_get_theme($slug);$active=get_stylesheet()===$slug;
        $allowed=!is_multisite()||$theme->is_allowed();
        return array('slug'=>$slug,'name'=>$theme->get('Name'),'active'=>$active,'receipt'=>$token,'canActivate'=>current_user_can('switch_themes')&&$allowed,'networkRestricted'=>!$allowed,'editorUrl'=>$active&&current_user_can('edit_theme_options')?admin_url('site-editor.php'):'','themesUrl'=>admin_url('themes.php'));
    }
    public static function dispatch($data){
        if(!current_user_can('edit_theme_options')||!current_user_can('install_themes')){return self::error(__( 'Your account cannot install themes on this site.', 'minimal-theme-studio' ),403);}
        if(!is_array($data)){return self::error(__( 'Invalid installation request.', 'minimal-theme-studio' ));}
        if('activate'===($data['operation']??'')){return self::activate($data['receipt']??'');}
        if(!in_array($data['operation']??'',array('inspect','install'),true)){return self::error(__( 'Invalid operation.', 'minimal-theme-studio' ));}
        $project=MTS_Project::validate($data['project']??null);if(is_wp_error($project)){return $project;}
        $slug=MTS_Project::slug($project);$state=self::state($slug);if(is_wp_error($state)){return $state;}
        if($state['exists']&&!current_user_can('update_themes')){return self::error(__( 'Your account cannot replace an existing theme.', 'minimal-theme-studio' ),403);}
        $fs=self::filesystem();if(is_wp_error($fs)){return $fs;}
        if('inspect'===$data['operation']){
            $token=wp_generate_uuid4();$plan=array('state'=>$state,'project'=>hash('sha256',wp_json_encode($project)));
            set_transient(self::key('theme_plan',$token),$plan,10*MINUTE_IN_SECONDS);return array('token'=>$token,'target'=>$state);
        }
        $plan=self::load('theme_plan',$data['token']??'');if(is_wp_error($plan)){return $plan;}
        if($plan['project']!==hash('sha256',wp_json_encode($project))||$plan['state']!==$state){return self::error(__( 'The project or theme changed. Restart installation to verify the destination.', 'minimal-theme-studio' ),409);}
        if($state['exists']&&true!==($data['confirmReplace']??false)){return self::error(__( 'Confirm that you want to replace this theme.', 'minimal-theme-studio' ),409);}
        require_once ABSPATH.'wp-admin/includes/class-wp-upgrader.php';
        $lock='mts_theme_'.md5(realpath(get_theme_root()).'/'.$slug);if(!WP_Upgrader::create_lock($lock,15*MINUTE_IN_SECONDS)){return self::error(__( 'This theme is already being installed. Try again in a moment.', 'minimal-theme-studio' ),409);}
        $archive='';$backup=null;$upgrader=null;$filter=null;
        try{
            // Recheck under our per-theme lock, before any package or destination mutation.
            $now=self::state($slug);if(is_wp_error($now)){return $now;}if($now!==$state){return self::error(__( 'The theme changed. Restart installation.', 'minimal-theme-studio' ),409);}
            $archive=MTS_Exporter::archive($project);if(is_wp_error($archive)){return $archive;}
            $upgrader=new Theme_Upgrader(new Automatic_Upgrader_Skin());
            if($state['exists']){
                $backup=array('slug'=>$slug,'src'=>get_theme_root(),'dir'=>'themes');
                $filter=static function($options)use($archive,$backup){if(($options['package']??'')===$archive){$options['hook_extra']['temp_backup']=$backup;}return $options;};
                add_filter('upgrader_package_options',$filter);
            }
            ob_start();try{$installed=$upgrader->install($archive,array('overwrite_package'=>$state['exists']));}catch(Throwable $e){$installed=self::error(__( 'The WordPress installer was interrupted.', 'minimal-theme-studio' ),500);}finally{ob_end_clean();}
            if(true===$installed&&is_wp_error($upgrader->skin->result)){$installed=$upgrader->skin->result;}
            if(true!==$installed){
                if($backup){$restored=$upgrader->restore_temp_backup(array($backup));remove_action('shutdown',array($upgrader,'restore_temp_backup'),10);
                    if(is_wp_error($restored)){remove_action('shutdown',array($upgrader,'delete_temp_backup'),100);return self::error(__( 'Installation stopped. Automatic recovery failed. WordPress has kept a temporary backup for recovery.', 'minimal-theme-studio' ),500);}
                }
                wp_clean_themes_cache();if(function_exists('wp_clean_theme_json_cache')){wp_clean_theme_json_cache();}
                return self::error(__( 'Installation failed. ', 'minimal-theme-studio' ).(is_wp_error($installed)?wp_strip_all_tags($installed->get_error_message()):__( 'Check WordPress write permissions.', 'minimal-theme-studio' )),500);
            }
            wp_clean_themes_cache();if(function_exists('wp_clean_theme_json_cache')){wp_clean_theme_json_cache();}
            $installed_state=self::state($slug);if(is_wp_error($installed_state)){return $installed_state;}
            delete_transient(self::key('theme_plan',$data['token']));
            $receipt=wp_generate_uuid4();set_transient(self::key('theme_receipt',$receipt),array('state'=>$installed_state),30*MINUTE_IN_SECONDS);
            return self::result($slug,$receipt);
        }finally{
            if($filter){remove_filter('upgrader_package_options',$filter);}
            if(is_string($archive)&&is_file($archive)){wp_delete_file($archive);}
            WP_Upgrader::release_lock($lock);
        }
    }
    private static function activate($token){
        if(!current_user_can('switch_themes')){return self::error(__( 'Your account cannot activate themes.', 'minimal-theme-studio' ),403);}
        $receipt=self::load('theme_receipt',$token);if(is_wp_error($receipt)){return $receipt;}
        $state=self::state($receipt['state']['slug']);if(is_wp_error($state)){return $state;}
        if($state['fingerprint']!==$receipt['state']['fingerprint']){return self::error(__( 'The theme changed after installation. Check it under Appearance → Themes.', 'minimal-theme-studio' ),409);}
        $theme=wp_get_theme($state['slug']);if(is_multisite()&&!$theme->is_allowed()){return self::error(__( 'Enable this theme in Network Admin before activating it.', 'minimal-theme-studio' ),403);}
        $requirements=validate_theme_requirements($state['slug']);if(is_wp_error($requirements)){return $requirements;}
        if(!$state['active']){switch_theme($state['slug']);}
        $receipt['state']=self::state($state['slug']);set_transient(self::key('theme_receipt',$token),$receipt,30*MINUTE_IN_SECONDS);
        return self::result($state['slug'],$token);
    }
}
