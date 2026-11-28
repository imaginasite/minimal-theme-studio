<?php
/** Native editor capabilities, independent of the authored design tokens. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class MTS_Editor_Options {
    public static function catalogue() {
        return array(
            'defaultPalette'=>array('label'=>__( 'Show default WordPress colors', 'minimal-theme-studio' ),'path'=>array('color','defaultPalette'),'group'=>__( 'WordPress palettes', 'minimal-theme-studio' )),
            'defaultGradients'=>array('label'=>__( 'Show default WordPress gradients', 'minimal-theme-studio' ),'path'=>array('color','defaultGradients'),'group'=>__( 'WordPress palettes', 'minimal-theme-studio' )),
            'defaultDuotone'=>array('label'=>__( 'Show default WordPress duotones', 'minimal-theme-studio' ),'path'=>array('color','defaultDuotone'),'group'=>__( 'WordPress palettes', 'minimal-theme-studio' )),
            'useRootPaddingAwareAlignments'=>array('label'=>'Root padding aware alignments','path'=>array('useRootPaddingAwareAlignments'),'group'=>__( 'Editor tools', 'minimal-theme-studio' ),'help'=>__( 'Lets full-width blocks extend beyond the site’s side padding.', 'minimal-theme-studio' )),
            'appearanceTools'=>array('label'=>__( 'Extended appearance tools', 'minimal-theme-studio' ),'path'=>array('appearanceTools'),'group'=>__( 'Editor tools', 'minimal-theme-studio' ),'help'=>__( 'Enables additional tools where supported by blocks. Explicitly enabled controls elsewhere remain available when this is off.', 'minimal-theme-studio' )),
            'customColors'=>array('label'=>__( 'Allow custom colors', 'minimal-theme-studio' ),'path'=>array('color','custom'),'group'=>__( 'Editor tools', 'minimal-theme-studio' )),
            'customGradients'=>array('label'=>__( 'Allow custom gradients', 'minimal-theme-studio' ),'path'=>array('color','customGradient'),'group'=>__( 'Editor tools', 'minimal-theme-studio' ),'help'=>__( 'Enables creation in Gutenberg. Studio adds no presets.', 'minimal-theme-studio' )),
            'customDuotone'=>array('label'=>__( 'Allow custom duotones', 'minimal-theme-studio' ),'path'=>array('color','customDuotone'),'group'=>__( 'Editor tools', 'minimal-theme-studio' ),'help'=>__( 'Enables creation in Gutenberg. Studio adds no presets.', 'minimal-theme-studio' )),
            'customFontSize'=>array('label'=>__( 'Custom text sizes', 'minimal-theme-studio' ),'path'=>array('typography','customFontSize'),'group'=>__( 'Editor tools', 'minimal-theme-studio' )),
            'customSpacingSize'=>array('label'=>__( 'Custom spacing', 'minimal-theme-studio' ),'path'=>array('spacing','customSpacingSize'),'group'=>__( 'Editor tools', 'minimal-theme-studio' )),
            'margin'=>array('label'=>__( 'Margin controls', 'minimal-theme-studio' ),'path'=>array('spacing','margin'),'group'=>__( 'Editor tools', 'minimal-theme-studio' )),
            'padding'=>array('label'=>__( 'Padding controls', 'minimal-theme-studio' ),'path'=>array('spacing','padding'),'group'=>__( 'Editor tools', 'minimal-theme-studio' )),
            'blockGap'=>array('label'=>__( 'Block gap control', 'minimal-theme-studio' ),'path'=>array('spacing','blockGap'),'group'=>__( 'Editor tools', 'minimal-theme-studio' )),
        );
    }
    public static function defaults() { return array_fill_keys(array_keys(self::catalogue()),true); }
    public static function legacy() { return array_replace(self::defaults(),array('defaultPalette'=>false,'appearanceTools'=>false)); }
    public static function validate($value) {
        if(null===$value){return self::legacy();}
        if(!is_array($value)||array_diff(array_keys($value),array_keys(self::catalogue()))){return new WP_Error('mts_editor_options',__( 'Invalid WordPress options.', 'minimal-theme-studio' ),array('status'=>400));}
        foreach($value as $v){if(!is_bool($v)){return new WP_Error('mts_editor_options',__( 'A WordPress option must be enabled or disabled.', 'minimal-theme-studio' ),array('status'=>400));}}
        return array_replace(self::defaults(),$value);
    }
    public static function theme_json($json,$project) {
        $options=$project['editorOptions']??self::legacy();
        foreach(self::catalogue()as $key=>$item){$target=&$json['settings'];foreach($item['path']as $part){if(!isset($target[$part])){$target[$part]=array();}$target=&$target[$part];}$target=$options[$key]??true;unset($target);}
        return $json;
    }
}
