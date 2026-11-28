<?php
/** Editor-only text samples. They never enter the project model or exported theme. */
if (!defined('ABSPATH')) { exit; }
class MTS_Specimens {
    public static function catalogue() {
        return array(
            'hierarchy'=>array('label'=>'Hiérarchie'),
            'reading'=>array('label'=>'Lecture','headings'=>array('Quand les mots donnent du sens','Lire sans effort, sur chaque écran','Des idées à partager','Un regard sur les détails','Notes & références','Pour aller plus loin'),'paragraphs'=>array(
                'À la première lecture, on remarque rarement la typographie. Pourtant, elle accompagne chaque phrase : elle donne le ton, distingue les idées et facilite le passage d’une ligne à la suivante. Sur un téléphone comme sur un grand écran, le texte doit conserver une présence juste, sans devenir trop serré ni se perdre dans une page trop vaste. Une bonne composition invite à poursuivre la lecture, même lorsque le paragraphe s’allonge et que plusieurs informations se répondent.',
                'Une phrase courte offre une pause. Un deuxième paragraphe permet de vérifier si l’espace entre les blocs reste naturel, sans interrompre le fil du propos.',
                'Les formes des lettres, leur taille et leur interligne fonctionnent ensemble. Deux familles réglées à la même taille peuvent sembler très différentes : l’une paraît compacte, l’autre plus généreuse. Observez les retours à la ligne, les accents et les jambages des lettres g, j, p, q et y. Puis réduisez la largeur de l’aperçu pour vérifier que les titres restent lisibles et que le rythme accompagne toujours le contenu.',
                'The quick brown fox jumps over the lazy dog. A clear reading experience balances character, contrast and space — without making the typography compete with the message.'
            )),
            'characters'=>array('label'=>'Caractères & chiffres','headings'=>array_fill(0,6,'Échos & idées'),'paragraphs'=>array(
                'ABCDEFGHIJKLM NOPQRSTUVWXYZ · abcdefghijklm nopqrstuvwxyz · Aa Bb Cc Dd Ee Ff Gg Hh Ii Jj Kk Ll Mm Nn Oo Pp Qq Rr Ss Tt Uu Vv Ww Xx Yy Zz.',
                'À Â Ä Ç É È Ê Ë Î Ï Ô Ö Ù Û Ü Ÿ Œ Æ · à â ä ç é è ê ë î ï ô ö ù û ü ÿ œ æ. L’été, à l’ombre des glycines, quelques idées prennent déjà forme.',
                'Il1 · I l 1 · O0 · O 0 · rn m · cl d · 0123456789 · 1 234,56 € · $1,234.56 · £99.00 · −12,5 % · +3,75 % · 10 × 24 = 240 · ½ ¼ ¾.',
                array('Ponctuation : « Bonjour ! » “Hello?” (parenthèses) [crochets] — tiret… / @ # & * ; : · ',array('tag'=>'strong','text'=>'Texte en gras'), ' · ',array('tag'=>'em','text'=>'Texte en italique'), ' · ffi fl fi : affinité, fleur, fluidité.')
            )),
        );
    }
    public static function options() {
        $out=array();foreach(self::catalogue() as $value=>$sample){$out[]=array('value'=>$value,'label'=>$sample['label']);}return $out;
    }
}
