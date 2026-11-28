<?php
/** Editable native block compositions; no content is injected into pages automatically. */
if(!defined('ABSPATH'))exit;
class MTS_Patterns {
    private static function block($type,$html,$attrs=array()){return '<!-- wp:'.$type.($attrs?' '.wp_json_encode($attrs,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES):'').' -->'.$html.'<!-- /wp:'.$type.' -->';}
    private static function text($text){return self::block('paragraph','<p>'.esc_html($text).'</p>');}
    private static function heading($text,$level=2){return self::block('heading','<h'.$level.' class="wp-block-heading">'.esc_html($text).'</h'.$level.'>',array('level'=>$level));}
    private static function group($content,$wide=false){return self::block('group','<div class="wp-block-group'.($wide?' alignwide':'').'">'.$content.'</div>',array_merge(array('layout'=>array('type'=>'constrained')),$wide?array('align'=>'wide'):array()));}
    private static function button($text,$outline=false){return self::block('buttons','<div class="wp-block-buttons">'.self::block('button','<div class="wp-block-button'.($outline?' is-style-outline':'').'"><a class="wp-block-button__link wp-element-button" href="#contact">'.esc_html($text).'</a></div>',$outline?array('className'=>'is-style-outline'):array()).'</div>');}
    private static function columns($items){$columns='';foreach($items as $content)$columns.=self::block('column','<div class="wp-block-column">'.$content.'</div>');return self::block('columns','<div class="wp-block-columns">'.$columns.'</div>');}
    private static function file($p,$key,$title,$content,$category='featured'){
        return "<?php\n/**\n * Title: ".$title."\n * Slug: ".MTS_Project::slug($p).'/'.$key."\n * Categories: ".$category."\n * Description: Composition de blocs modifiables, utilisant les styles du thème.\n */\n?>\n".$content;
    }
    public static function files($p){
        $d=MTS_Context::data($p);$out=array();$b=static function($key,$title,$content,$category='featured')use($p,&$out){$out['patterns/'.$key.'.php']=self::file($p,$key,$title,$content,$category);};
        $b('introduction','Introduction avec appel à l’action',self::group(self::heading($d['title']).self::text($d['lead']).self::button('Parlons de votre projet')));
        $cards=array();foreach(array('Découvrir','Concevoir','Accompagner')as $title)$cards[]=self::heading($title,3).self::text('Présentez ici votre service, ses bénéfices et ce qui le rend utile à vos visiteurs.').self::button('En savoir plus',true);
        $b('services','Trois services',self::group(self::heading('Des solutions adaptées').self::columns($cards),true),'columns');
        $b('appel-action','Appel à l’action',self::group(self::heading('Et si nous avancions ensemble ?').self::text('Présentez la prochaine étape et invitez vos visiteurs à vous contacter.').self::button('Nous contacter')),'call-to-action');
        $quote=self::block('quote','<blockquote class="wp-block-quote">'.self::text('Une approche claire, un accompagnement attentif et un résultat qui nous ressemble.').'<cite>Prénom Nom — Organisation</cite></blockquote>');
        $b('temoignage','Témoignage',self::group(self::heading('Ils nous font confiance').$quote),'testimonials');
        $table=self::block('table','<figure class="wp-block-table"><table class="has-fixed-layout"><thead><tr><th>Formule</th><th>Contenu</th><th>Tarif</th></tr></thead><tbody><tr><td>Essentiel</td><td>Les services indispensables</td><td>Sur devis</td></tr><tr><td>Accompagnement</td><td>Un suivi personnalisé</td><td>Sur devis</td></tr><tr><td>Sur mesure</td><td>Une solution adaptée à votre projet</td><td>Sur devis</td></tr></tbody></table></figure>');
        $b('tarifs','Tableau des offres',self::group(self::heading('Choisissez votre accompagnement').self::text('Comparez les formules puis adaptez les prestations et les prix à votre activité.').$table),'text');
        $b('contact','Coordonnées et contact',self::group(self::heading('Échangeons sur votre projet').self::columns(array(self::heading('Nous écrire',3).self::text('contact@example.com').self::text('Remplacez ces coordonnées par les vôtres.'),self::heading('Nous rencontrer',3).self::text('Votre adresse, votre ville').self::text('Du lundi au vendredi, sur rendez-vous.')))),'contact');
        $faq='';foreach(array('Comment se déroule un projet ?'=>'Nous commençons par échanger sur vos besoins, puis nous définissons les étapes et le calendrier.','Quels sont les délais ?'=>'Les délais dépendent du périmètre du projet. Nous les précisons ensemble avant de démarrer.','Comment obtenir un devis ?'=>'Contactez-nous en présentant votre besoin : nous vous proposerons un accompagnement adapté.')as $question=>$answer){$heading=self::block('accordion-heading','<h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">'.esc_html($question).'</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3>');$panel=self::block('accordion-panel','<div class="wp-block-accordion-panel" role="region">'.self::text($answer).'</div>');$faq.=self::block('accordion-item','<div class="wp-block-accordion-item">'.$heading.$panel.'</div>');}
        $faq=self::block('accordion','<div class="wp-block-accordion" role="group">'.$faq.'</div>');$b('faq','Questions fréquentes',self::group(self::heading('Questions fréquentes').$faq),'text');
        $tabs=self::block('tab-list','<div class="wp-block-tab-list" role="tablist"><button type="button" role="tab">Notre approche</button><button type="button" role="tab">Les étapes</button></div>');$panels='';foreach(array('Notre approche'=>'Nous privilégions des échanges simples et des choix durables.','Les étapes'=>'Écouter votre besoin, concevoir une solution puis vous accompagner dans sa mise en place.')as $title=>$text)$panels.=self::block('tab-panel','<section class="wp-block-tab-panel" role="tabpanel" tabindex="0">'.self::text($text).'</section>',array('label'=>$title));$tabs.=self::block('tab-panels','<div class="wp-block-tab-panels">'.$panels.'</div>');$b('onglets','Présentation en onglets',self::group(self::heading('Découvrez notre accompagnement').self::block('tabs','<div class="wp-block-tabs">'.$tabs.'</div>')),'text');
        $img=MTS_Elements::image_placeholder(); // Native placeholder; the site editor chooses the content image.
        $b('image-texte','Image et texte',self::group(self::columns(array($img,self::heading($d['imageTitle']).self::text($d['imageText'][0]).self::button('Découvrir'))),true),'media');
        return $out;
    }
    public static function setup($p){
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_var_export -- Serialize the slug as a PHP string literal in the exported theme's functions.php.
        $slug=var_export(MTS_Project::slug($p),true);
        return "\n// Hide compositions requiring blocks unavailable on this WordPress version.\nadd_action( 'init', static function () {\n    \$registry = WP_Block_Type_Registry::get_instance();\n    foreach ( array( 'faq' => 'core/accordion', 'onglets' => 'core/tabs' ) as \$pattern => \$block ) {\n        if ( ! \$registry->is_registered( \$block ) ) { unregister_block_pattern( ".$slug." . '/' . \$pattern ); }\n    }\n}, 20 );\n";
    }
}
