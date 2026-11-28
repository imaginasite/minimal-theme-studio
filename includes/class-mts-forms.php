<?php
/** Portable form foundations. Native controls and validation keep their behaviour. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class MTS_Forms {
    public static function keys() { return array( 'form-label', 'form-help', 'form-placeholder', 'form-choice', 'form-group', 'form-error' ); }
    public static function defaults( $key, $state = 'normal' ) {
        if ( 'form' === $key && 'invalid' === $state ) { return array( 'borderColor' => '#b32d2e' ); }
        if ( 'form' === $key && in_array( $state, array( 'disabled', 'readonly' ), true ) ) { return array( 'background' => 'palette:accent-2' ); }
        if ( 'normal' !== $state ) { return array(); }
        switch ( $key ) {
            case 'form-label': return array( 'weight' => '500', 'line' => 1.5, 'after' => .5 );
            case 'form-help': return array( 'size' => .875, 'line' => 1.5, 'text' => 'palette:contrast', 'before' => .5 );
            case 'form-choice': return array( 'text' => 'palette:accent', 'size' => 1.125 );
            case 'form-group': return array( 'gap' => 2, 'borderWidth' => 0, 'padding' => 0, 'before' => 0, 'after' => 2 );
            case 'form-error': return array( 'size' => .875, 'line' => 1.5, 'text' => '#b32d2e', 'before' => .5 );
        }
        return array();
    }
    public static function selectors() {
        return array(
            'form-label' => 'form :where(label,legend)',
            'form-help' => 'form :where(.form-help,.help-text,.description)',
            'form-choice' => 'form :where(input[type="checkbox"],input[type="radio"])',
            'form-group' => 'form :where(fieldset)',
            'form-error' => 'form :where(.form-error,.field-error)',
        );
    }
    public static function state_selector( $state, $preview = false ) {
        $fields = explode( ', ', MTS_Content::selectors()['form'] ); $out = array();
        foreach ( $fields as $field ) {
            if ( 'readonly' === $state && 'select' === $field ) { continue; }
            $suffix = array( 'invalid' => ':is([aria-invalid="true"],:user-invalid)', 'disabled' => ':disabled', 'readonly' => '[readonly]' )[$state];
            $out[] = 'form ' . $field . $suffix;
            if ( $preview ) { $out[] = 'form ' . $field . '.mts-state-' . $state; }
        }
        return implode( ', ', $out );
    }
    public static function css( $p, $preview = false ) {
        $b = $p['grid']['base']; $u = $b / 16;
        $control_height = ceil( 44 / $b ) * $u;
        $fields = MTS_Content::selectors()['form'];
        $css = "/* Theme Studio: native form foundations; no submission or validation scripts. */\n";
        $css .= $fields . '{font-family:inherit;font-size:inherit;line-height:inherit;' . MTS_Design::css_props( MTS_Design::effective( $p, 'form' ), $b ) . '}';
        // Zero-specificity foundations let blocks and form plugins keep their layouts.
        $css .= ':where(' . $fields . '){box-sizing:border-box;max-inline-size:100%;min-inline-size:0;inline-size:100%;min-block-size:' . $control_height . 'rem;}';
        $css .= ':where(textarea){min-block-size:' . ( ceil( max( 96, $b * 12 ) / $b ) * $u ) . 'rem;resize:vertical;}';
        $css .= ':where(select){padding-inline-end:' . max( 2, $u * 4 ) . 'rem;}';
        $css .= 'form :where(label,legend){display:block;}form :where(legend){max-inline-size:100%;padding:0;}';
        $css .= 'form :where(fieldset){min-inline-size:0;}';
        $css .= 'form :where(.form-help,.help-text,.description,.form-error,.field-error){display:block;}';
        $css .= 'form :where(input[type="checkbox"],input[type="radio"]){appearance:auto;box-sizing:border-box;flex:none;vertical-align:middle;margin:0;min-block-size:0;padding:0;}';
        $css .= 'form :where(label:has(>input[type="checkbox"]),label:has(>input[type="radio"])){display:flex;align-items:center;gap:' . $u . 'rem;min-block-size:' . $control_height . 'rem;cursor:pointer;}';
        foreach ( self::selectors() as $key => $selector ) {
            $props = MTS_Design::effective( $p, $key );
            $css .= $selector . '{' . MTS_Design::css_props( $props, $b );
            if ( 'form-choice' === $key ) {
                $css .= 'accent-color:currentColor;inline-size:' . ( $props['size'] ?? 1.125 ) . 'rem;block-size:' . ( $props['size'] ?? 1.125 ) . 'rem;';
            }
            $css .= ( $props['customCss'] ?? '' ) . "}\n";
        }
        // No placeholder rule by default: preserve the browser colour and opacity.
        $placeholder=MTS_Design::effective($p,'form-placeholder');
        $placeholder_css=MTS_Design::css_props($placeholder,$b).($placeholder['customCss']??'');
        if($placeholder_css!=='')foreach(explode(', ',$fields)as $field)$css.='form '.$field.'::placeholder{'.$placeholder_css.'}';
        // Keep native autofill colours; explicit field typography still applies.
        $css .= self::state_selector( 'readonly', $preview ) . '{' . MTS_Design::css_props( MTS_Design::effective( $p, 'form', 'readonly' ), $b ) . ( MTS_Design::effective( $p, 'form', 'readonly' )['customCss'] ?? '' ) . '}';
        $css .= self::state_selector( 'invalid', $preview ) . '{' . MTS_Design::css_props( MTS_Design::effective( $p, 'form', 'invalid' ), $b ) . ( MTS_Design::effective( $p, 'form', 'invalid' )['customCss'] ?? '' ) . '}';
        $css .= self::state_selector( 'disabled', $preview ) . '{cursor:not-allowed;opacity:.65;' . MTS_Design::css_props( MTS_Design::effective( $p, 'form', 'disabled' ), $b ) . ( MTS_Design::effective( $p, 'form', 'disabled' )['customCss'] ?? '' ) . '}';
        $choice_disabled = 'form :where(input[type="checkbox"],input[type="radio"]):disabled';
        if ( $preview ) { $choice_disabled .= ', form :where(input[type="checkbox"],input[type="radio"]).mts-state-disabled'; }
        $css .= $choice_disabled . '{cursor:not-allowed;opacity:.65;' . MTS_Design::css_props( MTS_Design::effective( $p, 'form-choice', 'disabled' ), $b ) . ( MTS_Design::effective( $p, 'form-choice', 'disabled' )['customCss'] ?? '' ) . '}';
        $disabled = array(); foreach ( explode( ', ', MTS_Content::submit_selector() ) as $sel ) { $disabled[] = $sel . ':disabled'; if ( $preview ) { $disabled[] = $sel . '.mts-state-disabled'; } }
        $css .= implode( ', ', $disabled ) . '{cursor:not-allowed;opacity:.65;' . MTS_Design::css_props( MTS_Design::effective( $p, 'button', 'disabled' ), $b ) . ( MTS_Design::effective( $p, 'button', 'disabled' )['customCss'] ?? '' ) . '}';
        $gap = MTS_Design::effective( $p, 'form-group' )['gap'] ?? 2;
        $css .= 'form :where(.mts-form-fields){display:grid;grid-template-columns:minmax(0,1fr);gap:' . ( $gap * $u ) . 'rem;}';
        $css .= 'form :where(.mts-form-field){min-inline-size:0;}form :where(.mts-form-actions){display:flex;gap:' . ( 2 * $u ) . 'rem;flex-wrap:wrap;}';
        // Only the specimen owns these layout classes; third-party rows stay untouched.
        return MTS_Adaptation::css($css . 'form :where([hidden]){display:none;}' . "\n",$p);
    }
    public static function specimen( $id = 'example' ) {
        $id = 'mts-form-' . sanitize_html_class( $id );
        return '<!-- wp:html --><form class="mts-form-example" action="#" method="get"><fieldset><legend>' . esc_html__( 'Your request', 'minimal-theme-studio' ) . '</legend><div class="mts-form-fields">' .
            '<div class="mts-form-field"><label for="' . $id . '-name">' . esc_html__( 'Name', 'minimal-theme-studio' ) . '</label><input id="' . $id . '-name" type="text" placeholder="' . esc_attr__( 'Your name', 'minimal-theme-studio' ) . '" autocomplete="name" aria-describedby="' . $id . '-help"><small class="form-help" id="' . $id . '-help">' . esc_html__( 'The name we should use when we reply.', 'minimal-theme-studio' ) . '</small></div>' .
            '<div class="mts-form-field"><label for="' . $id . '-email">' . esc_html__( 'Email', 'minimal-theme-studio' ) . ' <span aria-hidden="true">*</span></label><input id="' . $id . '-email" type="email" placeholder="' . esc_attr__( 'you@example.com', 'minimal-theme-studio' ) . '" autocomplete="email" required></div>' .
            '<div class="mts-form-field"><label for="' . $id . '-subject">' . esc_html__( 'Subject', 'minimal-theme-studio' ) . '</label><select id="' . $id . '-subject"><option>' . esc_html__( 'A question', 'minimal-theme-studio' ) . '</option><option>' . esc_html__( 'A project', 'minimal-theme-studio' ) . '</option></select></div>' .
            '<div class="mts-form-field"><label for="' . $id . '-message">Message</label><textarea id="' . $id . '-message" rows="3" placeholder="' . esc_attr__( 'Your message', 'minimal-theme-studio' ) . '"></textarea></div>' .
            '<div class="mts-form-field"><label><input type="checkbox"> ' . esc_html__( 'Please contact me.', 'minimal-theme-studio' ) . '</label><label><input type="radio" name="' . $id . '-contact" value="email" checked> ' . esc_html__( 'By email', 'minimal-theme-studio' ) . '</label><label><input type="radio" name="' . $id . '-contact" value="phone"> ' . esc_html__( 'By phone', 'minimal-theme-studio' ) . '</label></div>' .
            '</div></fieldset><div class="mts-form-actions"><input type="submit" value="' . esc_attr__( 'Submit', 'minimal-theme-studio' ) . '"></div></form><!-- /wp:html -->';
    }
}
