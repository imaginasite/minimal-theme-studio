<?php
/** Site-scoped tool preferences, excluded from theme projects and exports. */
if(!defined('ABSPATH'))exit;
class MTS_Settings {
    const OPTION='mts_tool_settings';
    public static function get(){return array_replace(array('provider'=>'','model'=>'','maxTokens'=>2048,'timeout'=>0),(array)get_option(self::OPTION,array()));}
    public static function save($request){
        if(!current_user_can('manage_options'))return new WP_Error('mts_settings',__( 'Insufficient permissions.', 'minimal-theme-studio' ),array('status'=>403));
        $v=$request->get_json_params();
        if(!is_array($v)||array_diff(array_keys($v),array('provider','model','maxTokens','timeout'))||!is_string($v['provider']??null)||strlen($v['provider'])>100||!is_string($v['model']??null)||strlen($v['model'])>200||(!$v['provider']&&$v['model'])||!in_array($v['maxTokens']??null,array(2048,4096,8192),true)||!in_array($v['timeout']??null,array(0,60,90),true))return new WP_Error('mts_settings',__( 'Invalid AI settings.', 'minimal-theme-studio' ),array('status'=>400));
        if($v['provider']&&!in_array($v['provider'],array_column(MTS_Chat::status()['providers'],'id'),true))return new WP_Error('mts_settings',__( 'Provider unavailable.', 'minimal-theme-studio' ),array('status'=>400));
        update_option(self::OPTION,$v,false);return self::get();
    }
    public static function page(){if(!current_user_can('manage_options'))return;echo '<div class="wrap mts-root"><h1>' . esc_html__( 'Minimal Theme Studio — Settings', 'minimal-theme-studio' ) . '</h1><div id="mts-settings-root"></div></div>';}
    public static function assets($file){
        wp_enqueue_style('wp-components');wp_enqueue_style('mts-admin',plugins_url('assets/admin.css',$file),array('wp-components'),MTS_VERSION);
        MTS_I18n::enqueue_script('mts-panels',plugins_url('assets/panels.js',$file),array('wp-element','wp-components'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-abilities-ui',plugins_url('assets/abilities-ui.js',$file),array('wp-element','wp-components','wp-api-fetch','mts-panels'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-chat-ui',plugins_url('assets/chat-ui.js',$file),array('wp-element','wp-components','wp-api-fetch','mts-panels'),MTS_VERSION,true);
        MTS_I18n::enqueue_script('mts-settings-ui',plugins_url('assets/settings-ui.js',$file),array('mts-chat-ui','mts-abilities-ui'),MTS_VERSION,true);
        wp_add_inline_script('mts-settings-ui','window.MTS_CONFIG='.wp_json_encode(array('version'=>MTS_VERSION,'chat'=>MTS_Chat::status(),'ai'=>MTS_Abilities::status(),'restNonce'=>wp_create_nonce('wp_rest'),'project'=>MTS_Project::defaults(),'studioUrl'=>admin_url('themes.php?page=minimal-theme-studio'))).';','before');
    }
}
