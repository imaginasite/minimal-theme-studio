<?php
/** CSS emitted by our own generators: preserve selectors while normalizing specificity. */
if(!defined('ABSPATH')){exit;}
class MTS_CSS {
    public static function selectors($list){
        $out=array();$start=0;$depth=0;$quote='';$escaped=false;
        for($i=0;$i<strlen($list);$i++){
            $c=$list[$i];if($quote){if($escaped){$escaped=false;}elseif('\\'===$c){$escaped=true;}elseif($c===$quote){$quote='';}continue;}
            if('"'===$c||"'"===$c){$quote=$c;}elseif('('===$c||'['===$c){++$depth;}elseif(')'===$c||']'===$c){--$depth;}elseif(','===$c&&0===$depth){$out[]=trim(substr($list,$start,$i-$start));$start=$i+1;}
        }
        $out[]=trim(substr($list,$start));return $out;
    }
    public static function portable($css,$root=true){
        // No user selectors or @rules enter this transformer. Developer fields contain declarations only.
        $css=preg_replace('~/\*.*?\*/~s','',$css);
        return preg_replace_callback('/([^{}]+)\{([^{}]*)\}/',static function($m)use($root){
            $selectors=array();foreach(self::selectors($m[1])as $sel){
                if(':root'===$sel){$selectors[]=$sel;continue;}
                // Control states must override the native textInput/select base rule.
                // Wrapping the whole state in :where() would make readonly/invalid
                // fields lose their own fill, border and focus to their normal style.
                if(preg_match('/^(?:form\s|input\b|select\b|textarea\b)/',$sel)&&preg_match('/:disabled|\[readonly\]|:user-invalid|aria-invalid|:focus-visible/',$sel)){$selectors[]=$sel;continue;}
                // Core Navigation deliberately uses strong inherit/default-colour rules.
                // These fixed generator selectors must retain their matching specificity,
                // otherwise the standalone export disagrees with the Studio preview.
                if(':root .wp-block-separator:not(.is-style-wide):not(.is-style-dots)'===$sel||0===strpos($sel,'.wp-block-navigation ')){$selectors[]=$sel;continue;}
                // Pseudo-elements must stay outside :where(), which cannot contain them.
                $suffix='';$offset=strpos($sel,'::');if(false!==$offset){$suffix=substr($sel,$offset);$sel=substr($sel,0,$offset);}
                $state='';if(false!==strpos($sel,'is-style-')&&preg_match('/:hover$/',$sel)){$sel=substr($sel,0,-6);$state=':hover';}
                $selectors[]=($root?':root ':'').':where('.$sel.')'.$state.$suffix;
            }
            return implode(',',$selectors).'{'.$m[2]."}\n";
        },$css);
    }
    /** Keep explicit developer declarations in native properties, so core defaults cannot undo them. */
    public static function native($style,$css){
        if(!$css){return $style;}$css=preg_replace('~/\*.*?\*/~s','',$css);
        $map=array('color'=>'color.text','background-color'=>'color.background','font-family'=>'typography.fontFamily','font-size'=>'typography.fontSize','font-weight'=>'typography.fontWeight','font-style'=>'typography.fontStyle','line-height'=>'typography.lineHeight','letter-spacing'=>'typography.letterSpacing','text-decoration'=>'typography.textDecoration','text-transform'=>'typography.textTransform','box-shadow'=>'shadow','border-radius'=>'border.radius','border-color'=>'border.color','border-width'=>'border.width','border-style'=>'border.style','outline-color'=>'outline.color','outline-width'=>'outline.width','outline-style'=>'outline.style','outline-offset'=>'outline.offset','gap'=>'spacing.blockGap');
        foreach(explode(';',$css)as $declaration){if(!preg_match('/^\s*([a-z-]+)\s*:\s*(.+?)\s*$/is',$declaration,$m)){continue;}$prop=strtolower($m[1]);$value=trim(preg_replace('/\s*!important\s*$/i','',$m[2]));
            if(isset($map[$prop])){self::set_path($style,$map[$prop],$value);if(in_array($prop,array('border-color','border-width','border-style'),true)){foreach(array('top','right','bottom','left')as $side){if(isset($style['border'][$side])){self::set_path($style,'border.'.$side.'.'.substr($prop,7),$value);}}}continue;}
            if(preg_match('/^(margin|padding)-(top|right|bottom|left)$/',$prop,$side)){self::set_path($style,'spacing.'.$side[1].'.'.$side[2],$value);continue;}
            if(preg_match('/^border-(top|right|bottom|left)-(width|style|color)$/',$prop,$side)){self::set_path($style,'border.'.$side[1].'.'.$side[2],$value);continue;}
            if(in_array($prop,array('margin','padding'),true)){$parts=self::values($value);if(count($parts)>=1&&count($parts)<=4){$v=array($parts[0],$parts[1]??$parts[0],$parts[2]??$parts[0],$parts[3]??($parts[1]??$parts[0]));foreach(array('top','right','bottom','left')as $i=>$side){self::set_path($style,'spacing.'.$prop.'.'.$side,$v[$i]);}}}
        }
        return $style;
    }
    private static function values($value){
        $out=array();$part='';$depth=0;$quote='';
        for($i=0;$i<strlen($value);$i++){$c=$value[$i];if($quote){$part.=$c;if($c===$quote){$quote='';}continue;}if('"'===$c||"'"===$c){$quote=$c;}elseif('('===$c){++$depth;}elseif(')'===$c){--$depth;}if(ctype_space($c)&&0===$depth){if(''!==$part){$out[]=$part;$part='';}}else{$part.=$c;}}
        if(''!==$part){$out[]=$part;}return $out;
    }
    private static function set_path(&$array,$path,$value){$target=&$array;foreach(explode('.',$path)as $part){if(!isset($target[$part])||!is_array($target[$part])){$target[$part]=array();}$target=&$target[$part];}$target=$value;}

    public static function theme_json($json){
        if(isset($json['styles']['css'])){$json['styles']['css']=self::portable($json['styles']['css'],false);}
        // These supplemental selectors are already emitted in styles.css with low specificity.
        // Avoid duplicating them through WordPress's block-scoped ampersand rewriter.
        foreach(array('core/image','core/table')as $block){unset($json['styles']['blocks'][$block]['css']);if(empty($json['styles']['blocks'][$block])){unset($json['styles']['blocks'][$block]);}}
        return $json;
    }
}
