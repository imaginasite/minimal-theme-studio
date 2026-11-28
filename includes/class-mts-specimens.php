<?php
/** Editor-only text samples. They never enter the project model or exported theme. */
if (!defined('ABSPATH')) { exit; }
class MTS_Specimens {
    public static function catalogue() {
        return array(
            'hierarchy'=>array('label'=>__( 'Hierarchy', 'minimal-theme-studio' )),
            'reading'=>array('label'=>__( 'Reading', 'minimal-theme-studio' ),'headings'=>array(__( 'When words give meaning', 'minimal-theme-studio' ),__( 'Read easily on every screen', 'minimal-theme-studio' ),__( 'Ideas to share', 'minimal-theme-studio' ),__( 'A closer look at the details', 'minimal-theme-studio' ),__( 'Notes & references', 'minimal-theme-studio' ),__( 'Explore further', 'minimal-theme-studio' )),'paragraphs'=>array(
                __( 'Typography often goes unnoticed at first. Yet it guides every sentence, sets the tone, marks out ideas, and helps readers move from line to line. Text needs to stay readable on a phone as well as on a wide screen.', 'minimal-theme-studio' ),
                __( 'A short sentence offers a pause. A second paragraph shows whether the space between blocks feels natural and keeps the reader moving.', 'minimal-theme-studio' ),
                __( 'Letterforms, size, and line height work together. At the same size, one family can look compact while another feels generous. Look at line breaks, accents, and descenders ', 'minimal-theme-studio' ),
                'The quick brown fox jumps over the lazy dog. A clear reading experience balances character, contrast and space — without making the typography compete with the message.'
            )),
            'characters'=>array('label'=>__( 'Characters & numbers', 'minimal-theme-studio' ),'headings'=>array_fill(0,6,__( 'Echoes & ideas', 'minimal-theme-studio' )),'paragraphs'=>array(
                'ABCDEFGHIJKLM NOPQRSTUVWXYZ · abcdefghijklm nopqrstuvwxyz · Aa Bb Cc Dd Ee Ff Gg Hh Ii Jj Kk Ll Mm Nn Oo Pp Qq Rr Ss Tt Uu Vv Ww Xx Yy Zz.',
                __( 'À Â Ä Ç É È Ê Ë Î Ï Ô Ö Ù Û Ü Ÿ Œ Æ · à â ä ç é è ê ë î ï ô ö ù û ü ÿ œ æ. On a summer afternoon in the shade of the wisteria, a few ideas begin to take shape.', 'minimal-theme-studio' ),
                'Il1 · I l 1 · O0 · O 0 · rn m · cl d · 0123456789 · 1 234,56 € · $1,234.56 · £99.00 · −12,5 % · +3,75 % · 10 × 24 = 240 · ½ ¼ ¾.',
                array(__( 'Punctuation: “Hello!” ‘Hello?’ (parentheses) [brackets] — dash… / @ # & * ; : · ', 'minimal-theme-studio' ),array('tag'=>'strong','text'=>__( 'Bold text', 'minimal-theme-studio' )), ' · ',array('tag'=>'em','text'=>__( 'Italic text', 'minimal-theme-studio' )), __( ' · ffi fl fi: affinity, flower, fluidity.', 'minimal-theme-studio' ))
            )),
        );
    }
    public static function options() {
        $out=array();foreach(self::catalogue() as $value=>$sample){$out[]=array('value'=>$value,'label'=>$sample['label']);}return $out;
    }
}
