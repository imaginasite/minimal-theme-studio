<?php
/**
 * Plugin Name: Minimal Theme Studio
 * Description: Design typography, grids, colors, and components visually and export a standalone block theme.
 * Version: 0.80.57
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Author: Minimal Theme Studio
 * License: GPL-2.0-or-later
 * Text Domain: minimal-theme-studio
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'MTS_VERSION', '0.80.57' );
require_once __DIR__ . '/includes/class-mts-i18n.php';
MTS_I18n::boot( __FILE__ );
require_once __DIR__ . '/includes/class-mts-limits.php';
require_once __DIR__ . '/includes/class-mts-css.php';
require_once __DIR__ . '/includes/class-mts-fonts.php';
require_once __DIR__ . '/includes/class-mts-effects.php';
require_once __DIR__ . '/includes/class-mts-images.php';
require_once __DIR__ . '/includes/class-mts-group-styles.php';
require_once __DIR__ . '/includes/class-mts-styles.php';
require_once __DIR__ . '/includes/class-mts-content.php';
require_once __DIR__ . '/includes/class-mts-elements.php';
require_once __DIR__ . '/includes/class-mts-forms.php';
require_once __DIR__ . '/includes/class-mts-navigation.php';
require_once __DIR__ . '/includes/class-mts-design.php';
require_once __DIR__ . '/includes/class-mts-layout.php';
require_once __DIR__ . '/includes/class-mts-adaptation.php';
require_once __DIR__ . '/includes/class-mts-specimens.php';
require_once __DIR__ . '/includes/class-mts-hierarchy.php';
require_once __DIR__ . '/includes/class-mts-editor-options.php';
require_once __DIR__ . '/includes/class-mts-motion.php';
require_once __DIR__ . '/includes/class-mts-patterns.php';
require_once __DIR__ . '/includes/class-mts-background.php';
require_once __DIR__ . '/includes/class-mts-global-styles.php';
require_once __DIR__ . '/includes/class-mts-project.php';
require_once __DIR__ . '/includes/class-mts-charts.php';
require_once __DIR__ . '/includes/class-mts-exporter.php';
require_once __DIR__ . '/includes/class-mts-projects.php';
require_once __DIR__ . '/includes/class-mts-installer.php';
require_once __DIR__ . '/includes/class-mts-context.php';
require_once __DIR__ . '/includes/class-mts-demo.php';
require_once __DIR__ . '/includes/class-mts-color-demo.php';
require_once __DIR__ . '/includes/class-mts-component-rhythm.php';
require_once __DIR__ . '/includes/class-mts-preview-assets.php';
require_once __DIR__ . '/includes/class-mts-plugin.php';
require_once __DIR__ . '/includes/class-mts-theme-patch.php';
require_once __DIR__ . '/includes/class-mts-parameter-schema.php';
require_once __DIR__ . '/includes/class-mts-abilities.php';
require_once __DIR__ . '/includes/class-mts-settings.php';
require_once __DIR__ . '/includes/class-mts-chat.php';
require_once __DIR__ . '/includes/class-mts-command-controls.php';
require_once __DIR__ . '/includes/class-mts-commands.php';
MTS_Abilities::boot();
MTS_Plugin::boot( __FILE__ );
