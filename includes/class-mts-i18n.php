<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class MTS_I18n {
    const DOMAIN = 'minimal-theme-studio';

    public static function boot( $file ) {
        add_action( 'init', static function () use ( $file ) {
            // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Load the bundled catalogue when installed directly from the release ZIP.
            load_plugin_textdomain( self::DOMAIN, false, dirname( plugin_basename( $file ) ) . '/languages' );
        }, 0 );
    }

    private static function path() {
        return dirname( __DIR__ ) . '/languages';
    }

    public static function locale() {
        return str_replace( '_', '-', determine_locale() );
    }

    public static function enqueue_script( $handle, $src, $deps, $version, $in_footer ) {
        wp_enqueue_script( $handle, $src, $deps, $version, $in_footer );
        wp_set_script_translations( $handle, self::DOMAIN, self::path() );
    }

    /** The sandboxed preview uses a dictionary because it does not load the admin scripts. */
    public static function preview_messages( $file ) {
        $messages = array();
        foreach ( array( 'rhythm', 'flow', 'adaptation', 'text-metrics', 'preview' ) as $script ) {
            $handle = 'mts-' . $script;
            wp_register_script( $handle, plugins_url( 'assets/' . $script . '.js', $file ), array(), MTS_VERSION, true );
            $data = json_decode( load_script_textdomain( $handle, self::DOMAIN, self::path() ) ?: '{}', true );
            $messages += $data['locale_data'][ self::DOMAIN ] ?? $data['locale_data']['messages'] ?? array();
        }
        unset( $messages[''] );
        return (object) $messages;
    }
}
