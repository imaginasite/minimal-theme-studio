<?php
/** Theme defaults for native navigation and pagination. No menus or queries are stored. */
if(!defined('ABSPATH')){exit;}
class MTS_Navigation {
    public static function types(){return array('navigation','pagination');}
    public static function keys(){return array('navigation-container','navigation-submenu','navigation-overlay','pagination-container','pagination-current');}
    public static function defaults($key){
        if(in_array($key,array('navigation-container','pagination-container'),true))return array('gap'=>'navigation-container'===$key?2:1,'before'=>2,'after'=>2);
        if('navigation-submenu'===$key)return array('background'=>'palette:base','text'=>'palette:contrast','padding'=>1,'borderWidth'=>1,'borderColor'=>'palette:accent-3');
        if('navigation-overlay'===$key)return array('background'=>'palette:base','text'=>'palette:contrast','padding'=>4);
        if('pagination-current'===$key)return array('background'=>'palette:accent','text'=>'palette:base','weight'=>'600');
        return array('decoration'=>'none');
    }
    public static function chart_styles($s){
        $text=array('font'=>$s['defaultFont'],'size'=>$s['scale']['base'],'line'=>1.5,'weight'=>'500','text'=>'palette:contrast','decoration'=>'none');
        $styles=array();foreach(array_merge(self::types(),self::keys())as $key)$styles[$key]=array('normal'=>self::defaults($key));
        foreach(self::types()as $key)$styles[$key]=array('normal'=>array_replace($text,array('paddingH'=>1,'paddingV'=>.5)),'hover'=>array('text'=>'palette:accent','decoration'=>'underline'));
        $styles['navigation']['active']=array('text'=>'palette:accent','weight'=>'600');
        $styles['pagination']['normal']['radius']=$s['styles']['button']['normal']['radius']??0;
        return $styles;
    }
    public static function selectors(){return array(
        // Match Core's deliberate doubled class so explicit menu colours win over color:inherit.
        'navigation'=>'.wp-block-navigation .wp-block-navigation-item__content.wp-block-navigation-item__content',
        'navigation-container'=>':where(nav.wp-block-navigation)',
        'navigation-submenu'=>'.wp-block-navigation .wp-block-navigation__submenu-container.wp-block-navigation__submenu-container',
        // Core's fallback mobile colour has specificity 0,5,0. Match it, without !important.
        'navigation-overlay'=>'.wp-block-navigation .wp-block-navigation__responsive-container.is-menu-open.is-menu-open.is-menu-open',
        'pagination'=>':is(.wp-block-query-pagination,.wp-block-comments-pagination) :is(.page-numbers,.wp-block-query-pagination-previous,.wp-block-query-pagination-next,.wp-block-comments-pagination-previous,.wp-block-comments-pagination-next)',
        'pagination-current'=>':is(.wp-block-query-pagination,.wp-block-comments-pagination) .page-numbers.current',
        'pagination-container'=>':is(.wp-block-query-pagination,.wp-block-comments-pagination)'
    );}
    public static function gap($value,$p,$native=false){
        if(in_array((float)$value,array(1.0,2.0,3.0,4.0,8.0),true)){$slug=MTS_Layout::spacing_slug((int)$value);return $native?'var:preset|spacing|'.$slug:'var(--wp--preset--spacing--'.$slug.')';}
        return ($value*$p['grid']['base']/16).'rem';
    }
    public static function css($p,$preview=false){
        $css='';$b=$p['grid']['base'];
        foreach(self::selectors()as $key=>$selector){
            $props=MTS_Design::effective($p,$key);
            if(in_array($key,self::types(),true)){
                $typography=array_intersect_key($props,array_flip('navigation'===$key?array('font','size','line','weight','text'):array('font','size','line','weight')));
                $root='navigation'===$key?':where(nav.wp-block-navigation)':':where(.wp-block-query-pagination,.wp-block-comments-pagination)';
                $css.=$root.'{'.MTS_Design::css_props($typography,$b)."}\n";
                // Normal colour belongs to the native root; links inherit it so Site Editor overrides remain possible.
                $props=array_diff_key($props,$typography);
            }
            $rule=MTS_Design::css_props($props,$b);
            if(isset($props['gap']))$rule.='gap:'.self::gap($props['gap'],$p).';';
            $css.=$selector.'{'.$rule."}\n";
        }
        $css.='.wp-block-navigation :where(.wp-block-navigation__submenu-container,.wp-block-navigation__responsive-container.is-menu-open) .wp-block-navigation-item__content.wp-block-navigation-item__content{color:inherit;}';
        foreach(self::types()as $key){$selector=self::selectors()[$key];foreach(array('hover','focus')as $state){
            $sels=$selector.('hover'===$state?':hover':':focus-visible');if($preview)$sels.=','.$selector.'.mts-state-'.$state;
            $props=MTS_Design::effective($p,$key,$state);$css.=$sels.'{'.MTS_Design::css_props($props,$b).($props['customCss']??'')."}\n";
        }}
        $sel=self::selectors()['navigation'];$active=$sel.'[aria-current="page"]';if($preview)$active.=','.$sel.'.mts-state-active';
        $props=MTS_Design::effective($p,'navigation','active');$css.=$active.'{'.MTS_Design::css_props($props,$b).($props['customCss']??'')."}\n";
        // The current page gets base geometry but its own color/weight, after link state rules.
        $css.=self::selectors()['pagination-current'].'{'.MTS_Design::css_props(MTS_Design::effective($p,'pagination-current'),$b)."}\n";
        if($preview)$css.='.mts-nav-overlay-preview .wp-block-navigation__responsive-container.is-menu-open{position:relative;inset:auto;min-height:12rem;width:100%;}.mts-nav-overlay-preview .wp-block-navigation__responsive-container-content{padding-top:2rem;}';
        return $css;
    }
    public static function theme_json($j,$p){
        $b=$p['grid']['base'];$nav=MTS_Design::native_style(MTS_Design::effective($p,'navigation-container'),$b);
        $nav['spacing']['blockGap']=self::gap(MTS_Design::effective($p,'navigation-container')['gap']??2,$p,true);
        $nav=array_replace_recursive($nav,MTS_Design::native_style(array_intersect_key(MTS_Design::effective($p,'navigation'),array_flip(array('font','size','line','weight','text'))),$b));
        $nav['elements']['link']=MTS_Design::native_style(array_intersect_key(MTS_Design::effective($p,'navigation'),array_flip(array('text','decoration'))),$b);
        $nav['elements']['link'][':hover']=MTS_Design::native_style(MTS_Design::effective($p,'navigation','hover'),$b);
        $j['styles']['blocks']['core/navigation']=$nav;
        // Panel selectors have no complete equivalent in theme.json; native scoped CSS handles them.
        $page=MTS_Design::native_style(MTS_Design::effective($p,'pagination-container'),$b);$page=array_replace_recursive($page,MTS_Design::native_style(array_intersect_key(MTS_Design::effective($p,'pagination'),array_flip(array('font','size','line','weight'))),$b));$page['spacing']['blockGap']=self::gap(MTS_Design::effective($p,'pagination-container')['gap']??1,$p,true);
        foreach(array('core/query-pagination','core/comments-pagination')as $block)$j['styles']['blocks'][$block]=$page;
        return $j;
    }
    public static function specimen($type){
        if('navigation'===$type){
            $link=static function($label,$url){return '<!-- wp:navigation-link '.wp_json_encode(array('label'=>$label,'url'=>$url,'kind'=>'custom')).' /-->';};
            return '<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"left"}} -->'.$link(__( 'Home', 'minimal-theme-studio' ),'#accueil').'<!-- wp:navigation-submenu ' . serialize_block_attributes( array( 'label' => __( 'Explore', 'minimal-theme-studio' ), 'url' => '#decouvrir', 'kind' => 'custom' ) ) . ' -->'.$link(__( 'Our approach', 'minimal-theme-studio' ),'#approche').$link(__( 'Our projects', 'minimal-theme-studio' ),'#projets').'<!-- /wp:navigation-submenu -->'.$link('Contact','#contact').'<!-- /wp:navigation -->';
        }
        if('pagination'===$type)return '<!-- wp:html --><nav class="wp-block-query-pagination is-layout-flex" aria-label="' . esc_attr__( 'Sample pagination', 'minimal-theme-studio' ) . '"><a class="wp-block-query-pagination-previous" href="#precedent">' . esc_html__( '← Previous', 'minimal-theme-studio' ) . '</a><div class="wp-block-query-pagination-numbers"><a class="page-numbers" href="#page-1">1</a><span class="page-numbers current" aria-current="page">2</span><a class="page-numbers" href="#page-3">3</a></div><a class="wp-block-query-pagination-next" href="#suivant">' . esc_html__( 'Next →', 'minimal-theme-studio' ) . '</a></nav><!-- /wp:html -->';
        return '';
    }
}
