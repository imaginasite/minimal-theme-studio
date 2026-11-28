<?php
/** Run with fr_FR installed in the disposable WordPress site selected by WP_ROOT. */
require getenv( 'WP_ROOT' ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

function i18n_check( $condition, $message ) {
    if ( ! $condition ) {
        throw new RuntimeException( $message );
    }
}

$plugin = WP_PLUGIN_DIR . '/minimal-theme-studio/minimal-theme-studio.php';
$languages = dirname( $plugin ) . '/languages';
$project = MTS_Charts::apply( MTS_Project::defaults(), 'standard' );
$signature = $project['chart']['signature'];
$preview = static function ( $project ) {
    $request = new WP_REST_Request( 'POST', '/minimal-theme-studio/v1/preview' );
    $request->set_header( 'Content-Type', 'application/json' );
    $request->set_body( wp_json_encode( $project ) );
    return MTS_Plugin::preview( $request )->get_data()['html'];
};

i18n_check( 'A clear website for your projects' === MTS_Context::data( $project )['title'], 'English is the source language' );
i18n_check( strpos( $preview( $project ), 'lang="en-US"' ) !== false, 'English preview language' );
i18n_check( strpos( get_plugin_data( $plugin )['Description'], 'Design typography' ) === 0, 'English plugin description' );
i18n_check( switch_to_locale( 'fr_FR' ), 'Install the French WordPress language pack before running this test' );
try {
    i18n_check( 'Un site clair pour vos projets' === MTS_Context::data( $project )['title'], 'French preview copy, including after the English cache is populated' );
    i18n_check( strpos( $preview( $project ), 'lang="fr-FR"' ) !== false, 'French preview language' );
    i18n_check( strpos( get_plugin_data( $plugin )['Description'], 'Créez visuellement' ) === 0, 'French plugin description' );

    MTS_I18n::enqueue_script( 'mts-app', plugins_url( 'assets/app.js', $plugin ), array(), MTS_VERSION, true );
    $script = json_decode( load_script_textdomain( 'mts-app', 'minimal-theme-studio', $languages ), true );
    i18n_check( 'Enregistrer' === ( $script['locale_data']['messages']['Save'][0] ?? null ), 'WordPress serves the French admin script catalogue' );
    $messages = MTS_I18n::preview_messages( $plugin );
    i18n_check( 'Monter ce bloc' === ( $messages->{'Move this block up'}[0] ?? null ), 'French text reaches the sandboxed preview script' );
    $reopened = MTS_Project::validate( $project );
    i18n_check( $signature === MTS_Charts::signature( $reopened ), 'Switching locale does not mark an existing chart as customized' );
    i18n_check( $project['name'] === $reopened['name'], 'Switching locale preserves the saved project name' );
    i18n_check( strpos( MTS_Exporter::files( $project )['README.txt'], 'Installez ce ZIP' ) !== false, 'French instructions are included on export' );
} finally {
    restore_previous_locale();
}
i18n_check( 'A clear website for your projects' === MTS_Context::data( $project )['title'], 'Restoring English restores sample copy' );
echo "English and French internationalization checks passed.\n";
