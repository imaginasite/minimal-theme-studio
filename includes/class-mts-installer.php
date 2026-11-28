<?php
/** Install only packages generated on this site, through the native WordPress upgrader. */
if(!defined('ABSPATH')){exit;}
class MTS_Installer {
    private static function error($message,$status=400){return new WP_Error('mts_install',$message,array('status'=>$status));}
    private static function key($kind,$token){return 'mts_'.$kind.'_'.md5(get_current_blog_id().':'.get_current_user_id().':'.$token);}
    private static function load($kind,$token){
        if(!is_string($token)||!preg_match('/^[a-f0-9-]{36}$/D',$token)){return self::error('Cette demande a expiré. Recommencez l’installation.',409);}
        $data=get_transient(self::key($kind,$token));return is_array($data)?$data:self::error('Cette demande a expiré. Recommencez l’installation.',409);
    }
    private static function state($slug){
        $root=realpath(get_theme_root());if(!$root){return self::error('Le dossier des thèmes est indisponible.');}
        if(!is_string($slug)||basename($slug)!==$slug||in_array($slug,array('','.','..'),true)||false!==strpos($slug,'\\')){return self::error('Identifiant de thème invalide.');}
        $path=$root.DIRECTORY_SEPARATOR.$slug;
        if(is_link($path)){return self::error('Un thème lié symboliquement ne peut pas être remplacé depuis le Studio.');}
        $exists=file_exists($path);$files=array();$bytes=0;$name='';
        if($exists){
            if(!is_dir($path)||realpath($path)!==$path){return self::error('Le dossier de destination ne peut pas être remplacé.');}
            $theme=wp_get_theme($slug,$root);if(!$theme->exists()||$theme->errors()){return self::error('Ce dossier ne contient pas un thème valide. Choisissez un autre nom de thème.');}
            $name=$theme->get('Name');
            try{$iterator=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path,FilesystemIterator::SKIP_DOTS));
                foreach($iterator as $file){if($file->isLink()){return self::error('Ce thème contient des liens symboliques : utilisez le gestionnaire WordPress.');}if(!$file->isFile()){continue;}$bytes+=$file->getSize();if(count($files)>=2000||$bytes>67108864){return self::error('Ce thème est trop volumineux pour être remplacé depuis le Studio.');}
                    if(!$file->isReadable()){return self::error('Certains fichiers du thème ne peuvent pas être lus.');}$hash=hash_file('sha256',$file->getPathname());if(false===$hash){return self::error('Impossible de vérifier les fichiers du thème.');}$files[substr($file->getPathname(),strlen($path)+1)]=$hash;
                }
            }catch(UnexpectedValueException $e){return self::error('Impossible de vérifier le dossier du thème.');}
        }
        ksort($files);$active=get_stylesheet()===$slug;$in_use=$active||get_template()===$slug;
        return array('slug'=>$slug,'exists'=>$exists,'name'=>$name,'active'=>$active,'inUse'=>$in_use,'fingerprint'=>hash('sha256',wp_json_encode(array($exists,$files,$active,$in_use))));
    }
    private static function filesystem(){
        require_once ABSPATH.'wp-admin/includes/file.php';
        if('direct'!==get_filesystem_method(array(),get_theme_root())){return self::error('Cet hébergement demande des identifiants FTP/SSH. Exportez le ZIP et installez-le depuis Apparence → Thèmes.');}
        if(!WP_Filesystem(false,get_theme_root())){return self::error('WordPress ne peut pas écrire dans le dossier des thèmes. Utilisez l’export ZIP.');}
        return true;
    }
    private static function result($slug,$token){
        $theme=wp_get_theme($slug);$active=get_stylesheet()===$slug;
        $allowed=!is_multisite()||$theme->is_allowed();
        return array('slug'=>$slug,'name'=>$theme->get('Name'),'active'=>$active,'receipt'=>$token,'canActivate'=>current_user_can('switch_themes')&&$allowed,'networkRestricted'=>!$allowed,'editorUrl'=>$active&&current_user_can('edit_theme_options')?admin_url('site-editor.php'):'','themesUrl'=>admin_url('themes.php'));
    }
    public static function dispatch($data){
        if(!current_user_can('edit_theme_options')||!current_user_can('install_themes')){return self::error('Votre compte ne peut pas installer de thèmes sur ce site.',403);}
        if(!is_array($data)){return self::error('Demande d’installation invalide.');}
        if('activate'===($data['operation']??'')){return self::activate($data['receipt']??'');}
        if(!in_array($data['operation']??'',array('inspect','install'),true)){return self::error('Opération invalide.');}
        $project=MTS_Project::validate($data['project']??null);if(is_wp_error($project)){return $project;}
        $slug=MTS_Project::slug($project);$state=self::state($slug);if(is_wp_error($state)){return $state;}
        if($state['exists']&&!current_user_can('update_themes')){return self::error('Votre compte ne peut pas remplacer un thème existant.',403);}
        $fs=self::filesystem();if(is_wp_error($fs)){return $fs;}
        if('inspect'===$data['operation']){
            $token=wp_generate_uuid4();$plan=array('state'=>$state,'project'=>hash('sha256',wp_json_encode($project)));
            set_transient(self::key('theme_plan',$token),$plan,10*MINUTE_IN_SECONDS);return array('token'=>$token,'target'=>$state);
        }
        $plan=self::load('theme_plan',$data['token']??'');if(is_wp_error($plan)){return $plan;}
        if($plan['project']!==hash('sha256',wp_json_encode($project))||$plan['state']!==$state){return self::error('Le projet ou le thème a changé. Relancez l’installation pour vérifier la destination.',409);}
        if($state['exists']&&true!==($data['confirmReplace']??false)){return self::error('Confirmez explicitement le remplacement de ce thème.',409);}
        require_once ABSPATH.'wp-admin/includes/class-wp-upgrader.php';
        $lock='mts_theme_'.md5(realpath(get_theme_root()).'/'.$slug);if(!WP_Upgrader::create_lock($lock,15*MINUTE_IN_SECONDS)){return self::error('Une installation de ce thème est déjà en cours. Réessayez dans quelques instants.',409);}
        $archive='';$backup=null;$upgrader=null;$filter=null;
        try{
            // Recheck under our per-theme lock, before any package or destination mutation.
            $now=self::state($slug);if(is_wp_error($now)){return $now;}if($now!==$state){return self::error('Le thème a changé. Relancez l’installation.',409);}
            $archive=MTS_Exporter::archive($project);if(is_wp_error($archive)){return $archive;}
            $upgrader=new Theme_Upgrader(new Automatic_Upgrader_Skin());
            if($state['exists']){
                $backup=array('slug'=>$slug,'src'=>get_theme_root(),'dir'=>'themes');
                $filter=static function($options)use($archive,$backup){if(($options['package']??'')===$archive){$options['hook_extra']['temp_backup']=$backup;}return $options;};
                add_filter('upgrader_package_options',$filter);
            }
            ob_start();try{$installed=$upgrader->install($archive,array('overwrite_package'=>$state['exists']));}catch(Throwable $e){$installed=self::error('Le programme d’installation WordPress a été interrompu.',500);}finally{ob_end_clean();}
            if(true===$installed&&is_wp_error($upgrader->skin->result)){$installed=$upgrader->skin->result;}
            if(true!==$installed){
                if($backup){$restored=$upgrader->restore_temp_backup(array($backup));remove_action('shutdown',array($upgrader,'restore_temp_backup'),10);
                    if(is_wp_error($restored)){remove_action('shutdown',array($upgrader,'delete_temp_backup'),100);return self::error('Installation interrompue. La restauration automatique a échoué ; une sauvegarde temporaire WordPress est conservée pour récupération.',500);}
                }
                wp_clean_themes_cache();if(function_exists('wp_clean_theme_json_cache')){wp_clean_theme_json_cache();}
                return self::error('Installation échouée. '.(is_wp_error($installed)?wp_strip_all_tags($installed->get_error_message()):'Vérifiez les droits d’écriture de WordPress.'),500);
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
        if(!current_user_can('switch_themes')){return self::error('Votre compte ne peut pas activer de thèmes.',403);}
        $receipt=self::load('theme_receipt',$token);if(is_wp_error($receipt)){return $receipt;}
        $state=self::state($receipt['state']['slug']);if(is_wp_error($state)){return $state;}
        if($state['fingerprint']!==$receipt['state']['fingerprint']){return self::error('Le thème a changé depuis l’installation. Vérifiez-le depuis Apparence → Thèmes.',409);}
        $theme=wp_get_theme($state['slug']);if(is_multisite()&&!$theme->is_allowed()){return self::error('Autorisez ce thème dans l’administration réseau avant de l’activer.',403);}
        $requirements=validate_theme_requirements($state['slug']);if(is_wp_error($requirements)){return $requirements;}
        if(!$state['active']){switch_theme($state['slug']);}
        $receipt['state']=self::state($state['slug']);set_transient(self::key('theme_receipt',$token),$receipt,30*MINUTE_IN_SECONDS);
        return self::result($state['slug'],$token);
    }
}
