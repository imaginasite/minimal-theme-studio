<?php
/** Session-local transport deduplication; no public cache or media endpoint. */
if(!defined('ABSPATH')){exit;}
class MTS_Preview_Assets {
    public static function response($html,$header){
        if(!is_string($header)||0!==strpos($header,'v1')){return array('html'=>$html);}
        $known=array();foreach(array_slice(explode(',',substr($header,2)),0,65)as $hash){if(preg_match('/^[a-f0-9]{64}$/D',$hash)){$known[$hash]=true;}}
        $assets=array();
        $html=preg_replace_callback('~data:(?:font|image)/[a-z0-9.+-]+;base64,[a-zA-Z0-9+/=]+~',static function($match)use($known,&$assets){
            $hash=hash('sha256',$match[0]);if(!isset($known[$hash])){$assets[$hash]=$match[0];}return 'mts-asset:'.$hash;
        },$html);
        return array('html'=>$html,'assets'=>(object)$assets);
    }
}
