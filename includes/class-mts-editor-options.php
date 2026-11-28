<?php
/** Native editor capabilities, independent of the authored design tokens. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class MTS_Editor_Options {
    public static function catalogue() {
        return array(
            'defaultPalette'=>array('label'=>'Afficher les couleurs WordPress par défaut','path'=>array('color','defaultPalette'),'group'=>'Palettes WordPress'),
            'defaultGradients'=>array('label'=>'Afficher les dégradés WordPress par défaut','path'=>array('color','defaultGradients'),'group'=>'Palettes WordPress'),
            'defaultDuotone'=>array('label'=>'Afficher les duotones WordPress par défaut','path'=>array('color','defaultDuotone'),'group'=>'Palettes WordPress'),
            'useRootPaddingAwareAlignments'=>array('label'=>'Root padding aware alignments','path'=>array('useRootPaddingAwareAlignments'),'group'=>'Outils de l’éditeur','help'=>'Permet aux blocs pleine largeur de dépasser le padding latéral du site.'),
            'appearanceTools'=>array('label'=>'Outils d’apparence étendus','path'=>array('appearanceTools'),'group'=>'Outils de l’éditeur','help'=>'Active des outils supplémentaires selon les blocs. Désactivé, les contrôles explicitement autorisés ailleurs restent disponibles.'),
            'customColors'=>array('label'=>'Autoriser les couleurs personnalisées','path'=>array('color','custom'),'group'=>'Outils de l’éditeur'),
            'customGradients'=>array('label'=>'Autoriser les dégradés personnalisés','path'=>array('color','customGradient'),'group'=>'Outils de l’éditeur','help'=>'Permet leur création dans Gutenberg ; aucun préréglage n’est ajouté par le Studio.'),
            'customDuotone'=>array('label'=>'Autoriser les duotones personnalisés','path'=>array('color','customDuotone'),'group'=>'Outils de l’éditeur','help'=>'Permet leur création dans Gutenberg ; aucun préréglage n’est ajouté par le Studio.'),
            'customFontSize'=>array('label'=>'Tailles de texte personnalisées','path'=>array('typography','customFontSize'),'group'=>'Outils de l’éditeur'),
            'customSpacingSize'=>array('label'=>'Espacements personnalisés','path'=>array('spacing','customSpacingSize'),'group'=>'Outils de l’éditeur'),
            'margin'=>array('label'=>'Contrôles de margin','path'=>array('spacing','margin'),'group'=>'Outils de l’éditeur'),
            'padding'=>array('label'=>'Contrôles de padding','path'=>array('spacing','padding'),'group'=>'Outils de l’éditeur'),
            'blockGap'=>array('label'=>'Contrôle de block-gap','path'=>array('spacing','blockGap'),'group'=>'Outils de l’éditeur'),
        );
    }
    public static function defaults() { return array_fill_keys(array_keys(self::catalogue()),true); }
    public static function legacy() { return array_replace(self::defaults(),array('defaultPalette'=>false,'appearanceTools'=>false)); }
    public static function validate($value) {
        if(null===$value){return self::legacy();}
        if(!is_array($value)||array_diff(array_keys($value),array_keys(self::catalogue()))){return new WP_Error('mts_editor_options','Options WordPress invalides.',array('status'=>400));}
        foreach($value as $v){if(!is_bool($v)){return new WP_Error('mts_editor_options','Une option WordPress doit être activée ou désactivée.',array('status'=>400));}}
        return array_replace(self::defaults(),$value);
    }
    public static function theme_json($json,$project) {
        $options=$project['editorOptions']??self::legacy();
        foreach(self::catalogue()as $key=>$item){$target=&$json['settings'];foreach($item['path']as $part){if(!isset($target[$part])){$target[$part]=array();}$target=&$target[$part];}$target=$options[$key]??true;unset($target);}
        return $json;
    }
}
