<?php
/** Grid-derived layout, mapped to native theme.json settings. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class MTS_Layout {
    public static function defaults() {
        return array( 'content' => 96, 'wideMin' => 144, 'wideMax' => 224, 'fluid' => true, 'gutter' => 3, 'padding' => 2 );
    }
    public static function validate( $input ) {
        if ( null === $input ) { return self::defaults(); }
        if ( ! is_array( $input ) ) { return self::error(); }
        $out = self::defaults();
        foreach ( array( 'content', 'wideMin', 'wideMax' ) as $key ) {
            $value = $input[$key] ?? $out[$key];
            if ( ! is_numeric( $value ) || ! is_finite( (float) $value ) || (float) $value !== floor( (float) $value ) || $value < 16 || $value > 1024 ) { return self::error(); }
            $out[$key] = (int) $value;
        }
        if ( $out['wideMin'] < $out['content'] || $out['wideMax'] < $out['wideMin'] ) { return self::error(); }
        if ( isset( $input['fluid'] ) ) { if ( ! is_bool( $input['fluid'] ) ) { return self::error(); } $out['fluid'] = $input['fluid']; }
        foreach ( array( 'gutter', 'padding' ) as $key ) {
            $value = $input[$key] ?? $out[$key];
            if ( ! in_array( $value, array( 1, 2, 3, 4, 8 ), true ) ) { return self::error(); }
            $out[$key] = $value;
        }
        foreach (array('paddingSides','paddingUnit','paddingLinked') as $key) {
            if (array_key_exists($key,$input)) {
                $value=MTS_Effects::validate_property($key,$input[$key],array());
                if(is_wp_error($value)){return $value;}$out[$key]=$value;
            }
        }
        return $out;
    }
    private static function error() { return new WP_Error( 'mts_invalid_layout', __( 'Invalid dimensions. Content width ≤ minimum wide width ≤ maximum wide width, in grid units.', 'minimal-theme-studio' ), array( 'status' => 400 ) ); }
    public static function value( $project ) { return $project['layout'] ?? self::defaults(); }
    public static function spacing_slug( $multiple ) { return array( 1 => '30', 2 => '40', 3 => '50', 4 => '60', 8 => '70' )[$multiple]; }
    public static function rem( $units, $base ) { return round( $units * $base / 16, 6 ) . 'rem'; }
    public static function settings( $project ) {
        $l = self::value( $project ); $b = $project['grid']['base'];
        return array( 'contentSize' => self::rem( $l['content'], $b ), 'wideSize' => self::wide_size($project) );
    }
    public static function wide_size($project) {
        $l=self::value($project);$b=$project['grid']['base'];
        if(!$l['fluid']||$l['wideMin']===$l['wideMax'])return self::rem($l['wideMax'],$b);
        // Interpolate the maximum between explicit widths at the visible viewport bounds.
        // Core still constrains the block to its parent; root padding remains independent.
        $a=MTS_Adaptation::value($project);$min=$l['wideMin']*$b/16;$max=$l['wideMax']*$b/16;
        $slope=($max-$min)/($a['maxViewport']-$a['minViewport']);
        $intercept=round($min-$slope*$a['minViewport'],8);$vw=round($slope*1600,8);
        return 'clamp('.self::rem($l['wideMin'],$b).', calc('.$intercept.'rem + '.$vw.'vw), '.self::rem($l['wideMax'],$b).')';
    }
    public static function spacing( $project ) {
        $l = self::value( $project );
        // Honour native, editable root padding without an implicit viewport ceiling.
        $edge = 'var(--wp--preset--spacing--' . self::spacing_slug( $l['padding'] ) . ')';
        $padding=array('left'=>$edge,'right'=>$edge,'top'=>'0','bottom'=>'0');
        foreach($l['paddingSides']??array() as $side=>$v){
            if(null!==$v){$value=MTS_Adaptation::dimension(MTS_Effects::dimension($v,$l['paddingUnit']??'grid',$project['grid']['base']),$project,'space');$padding[$side]=$value;}
        }
        return array( 'blockGap' => 'var:preset|spacing|' . self::spacing_slug( $l['gutter'] ), 'padding' => $padding );
    }
}
