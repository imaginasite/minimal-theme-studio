<?php
/** Portable numeric font-size adaptation. This file belongs to the exported theme. */
if (!defined('ABSPATH')) { exit; }
if (!class_exists('MTS_Theme_Fluid_Typography', false)) {
class MTS_Theme_Fluid_Typography {
    private static $config;
    public static function config() {
        if (null === self::$config) {
            $file = dirname(__DIR__) . '/theme.json';
            $json = is_readable($file) ? json_decode(file_get_contents($file), true) : array();
            self::$config = $json['settings']['custom']['studioFluidTypography'] ?? array();
        }
        return self::$config;
    }
    public static function heading($name) {
        return in_array($name, array('core/heading','core/post-title','core/site-title','heading','h1','h2','h3','h4','h5','h6'), true);
    }
    public static function enabled($name) {
        $c = self::config();
        return !empty($c['forceWordPressTypography']) && (($c['typography'] ?? '') === 'all' || (($c['typography'] ?? '') === 'titles' && self::heading($name)));
    }
    /** Same reference-root convention and viewport interpolation as the Studio. */
    public static function value($size, $name) {
        if (!self::enabled($name) || !is_scalar($size) || !preg_match('/^\s*(\d+(?:\.\d*)?|\.\d+)(px|rem)\s*$/iD', (string) $size, $m)) { return $size; }
        $reference = (float) $m[1] / (strtolower($m[2]) === 'px' ? 16 : 1);
        if (!is_finite($reference) || $reference <= 0) { return $size; }
        $c = self::config();
        $min = (float) ($c['minScale'] ?? 1); $max = (float) ($c['maxScale'] ?? 1.125);
        $start = (float) ($c['minViewport'] ?? 400); $end = (float) ($c['maxViewport'] ?? 2000);
        if (!is_finite($min) || !is_finite($max) || !is_finite($start) || !is_finite($end) || $min <= 0 || $max < $min || $end <= $start) { return $size; }
        $slope = ($max - $min) / ($end - $start);
        $n = static function ($v) { return rtrim(rtrim(number_format($v, 8, '.', ''), '0'), '.'); };
        return 'clamp(' . $n($reference * $min) . 'rem, calc(' . $n($reference * ($min - $slope * $start)) . 'rem + ' . $n($reference * $slope * 1600) . 'vw), ' . $n($reference * $max) . 'rem)';
    }
    public static function presets() {
        $groups = function_exists('wp_get_global_settings') ? wp_get_global_settings(array('typography','fontSizes')) : array();
        $out = array();
        foreach ($groups as $group) {
            foreach (isset($group['slug']) ? array($group) : $group as $preset) {
                if (is_array($preset) && isset($preset['slug'])) { $out[$preset['slug']] = $preset; }
            }
        }
        return array_values($out);
    }
    public static function size($attrs, $presets) {
        if (!empty($attrs['fitText'])) { return null; }
        if (!empty($attrs['fontSize'])) {
            foreach ($presets as $preset) { if (($preset['slug'] ?? '') === $attrs['fontSize']) { return $preset['size'] ?? null; } }
            return null;
        }
        return $attrs['style']['typography']['fontSize'] ?? null;
    }
    public static function render($html, $block) {
        $name = $block['blockName'] ?? ''; $attrs = $block['attrs'] ?? array();
        if (!is_string($html) || !self::enabled($name)) { return $html; }
        $type = WP_Block_Type_Registry::get_instance()->get_registered($name);
        if (!$type || !block_has_support($type, array('typography','fontSize'), false)) { return $html; }
        $size = self::size($attrs, !empty($attrs['fontSize']) ? self::presets() : array());
        $fluid = self::value($size, $name);
        if ($fluid === $size) { return $html; }
        $preset = !empty($attrs['fontSize']);
        $processor = new WP_HTML_Tag_Processor($html);
        while ($processor->next_tag()) {
            // A button serializes font size on its link, rather than on the wrapper.
            if ($preset && $name === 'core/button' && !$processor->has_class('wp-block-button__link')) { continue; }
            $style = $processor->get_attribute('style');
            $style = is_string($style) ? $style : '';
            $changed = false;
            $next = preg_replace_callback('/(^|;)(\s*font-size\s*:\s*)([^;]+)(?=;|$)/i', static function ($m) use ($size, $fluid, $preset, &$changed) {
                $v = trim(preg_replace('/\s*!important\s*$/i', '', $m[3]));
                if (!$preset && $v !== trim((string) $size) && (!function_exists('wp_get_typography_font_size_value') || $v !== wp_get_typography_font_size_value(array('size'=>$size)))) { return $m[0]; }
                $changed = true;
                return $m[1] . $m[2] . $fluid . ($preset || stripos($m[3], '!important') !== false ? ' !important' : '');
            }, $style, 1);
            if ($preset && !$changed) { $next = rtrim($style, '; ') . ';font-size:' . $fluid . ' !important;'; $changed = true; }
            if ($changed) { $processor->set_attribute('style', ltrim($next, ';')); return $processor->get_updated_html(); }
            // Never search a child block for a missing style of its parent.
            if ($name !== 'core/button') { break; }
        }
        return $html;
    }
    public static function walk($styles, $name = '') {
        if (!is_array($styles)) { return $styles; }
        if (isset($styles['typography']['fontSize'])) { $styles['typography']['fontSize'] = self::value($styles['typography']['fontSize'], $name); }
        foreach (array('elements','blocks','variations') as $collection) {
            foreach ($styles[$collection] ?? array() as $key=>$child) {
                $styles[$collection][$key] = self::walk($child, $collection === 'variations' ? $name : $key);
            }
        }
        return $styles;
    }
    public static function user_styles($data) {
        $json = $data->get_data();
        if (isset($json['styles'])) { $data->update_with(array('version'=>3, 'styles'=>self::walk($json['styles']))); }
        return $data;
    }
    public static function preset_css() {
        if (!self::enabled('core/paragraph')) { return; }
        $rules = '';
        foreach (self::presets() as $preset) {
            $size = $preset['size'] ?? null; $fluid = self::value($size, 'core/paragraph');
            if ($fluid !== $size && preg_match('/^[a-z0-9-]+$/D', $preset['slug'] ?? '')) { $rules .= '--wp--preset--font-size--'.$preset['slug'].':'.$fluid.';'; }
        }
        if (!$rules) { return; }
        if (!wp_style_is('global-styles', 'registered')) {
            // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- The handle only carries inline CSS and has no URL to version.
            wp_register_style('global-styles', false, array(), null);
            wp_enqueue_style('global-styles');
        }
        wp_add_inline_style('global-styles', 'body{'.$rules.'}');
    }
    public static function editor() {
        $file = get_theme_file_path('assets/editor-fluid-typography.js');
        wp_enqueue_script('mts-editor-fluid-typography', get_theme_file_uri('assets/editor-fluid-typography.js'), array('wp-hooks','wp-element','wp-compose','wp-blocks','wp-block-editor'), (string) filemtime($file), true);
        wp_add_inline_script('mts-editor-fluid-typography', 'window.MTS_THEME_FLUID_TYPOGRAPHY = '.wp_json_encode(self::config()).';', 'before');
    }
}
add_filter('render_block', array('MTS_Theme_Fluid_Typography','render'), 20, 2);
add_filter('wp_theme_json_data_user', array('MTS_Theme_Fluid_Typography','user_styles'));
add_action('wp_enqueue_scripts', array('MTS_Theme_Fluid_Typography','preset_css'), 100);
add_action('enqueue_block_editor_assets', array('MTS_Theme_Fluid_Typography','editor'));
}
