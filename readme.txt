=== Minimal Theme Studio ===
Tags: block themes, typography, theme design, editor styles, theme export
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.80.56
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Design typography, colors and layouts in a visual studio, then export a standalone WordPress block theme.

== Description ==

Minimal Theme Studio is a WordPress admin workspace for designing a block theme. Use the live preview to adjust typography, colors, spacing, layouts, and component styles. Save separate projects and export your design as an installable theme ZIP with native WordPress templates, styles and the local fonts and images used by the design.

* Set type scales, line heights, responsive sizes, spacing rhythms, and content widths.
* Preview palettes, headings, buttons, lists, forms, and other components with their individual states.
* Start from a design preset or use the WordPress Font Library.
* Export a theme you can edit in the WordPress Site Editor and use independently of the plugin.

The visual editor and local commands are available without an AI account. The optional design assistant can propose changes for you to preview and apply. You choose when to save the project.

The interface is available in English and French. Studio follows the language selected for your WordPress profile or, by default, the site language.

= External services =

The optional AI assistant uses the WordPress AI Client, available in WordPress 7.0 and later. To use it, an administrator connects a compatible provider under Settings > Connectors and can select the preferred provider and model under Settings > Minimal Theme Studio. If you use automatic selection, WordPress chooses a compatible model from your configured providers. Your provider may charge for requests.

When you request an AI proposal or run a free-form AI command, WordPress sends the selected provider your text request, the project name, the relevant design settings and selections, and the context the model needs to interpret them, including available font names and controls. Chat requests can include recent conversation messages and a JPEG, PNG, or WebP reference image you explicitly choose from the Media Library. The connection test sends a short test prompt. Choosing a model can query the configured provider for its model list. WordPress and its connector manage API credentials, and the plugin does not include credentials in prompts.

WordPress offers connectors for these providers. If you configure another compatible connector, its provider's terms and privacy policy apply.

* [OpenAI API](https://openai.com/api/) ([API terms and customer data handling](https://openai.com/policies/services-agreement/))
* [Google Gemini API](https://ai.google.dev/gemini-api) ([terms and data handling](https://ai.google.dev/gemini-api/terms), [privacy policy](https://policies.google.com/privacy))
* [Anthropic Claude API](https://platform.claude.com/docs/en/home) ([commercial terms](https://www.anthropic.com/legal/commercial-terms), [privacy policy](https://www.anthropic.com/legal/privacy))

The optional Abilities connection uses the WordPress Abilities API, available in WordPress 6.9 and later. It is disabled by default. If you enable it and connect an authenticated external assistant through an adapter, that assistant can request project design data or make authorized project changes. Refer to the assistant provider for its terms and data handling.

== Installation ==

1. Upload the plugin ZIP via Plugins > Add Plugin > Upload Plugin.
2. Activate Minimal Theme Studio.
3. Open Appearance > Theme Studio to create a project.
4. Enable the PHP zip extension to export or install generated theme ZIPs.

== Frequently Asked Questions ==

= Does the exported theme require this plugin? =

The exported theme works independently. Edit its templates and styles in the WordPress Site Editor.

= Does previewing a design change the active theme? =

The studio renders an isolated preview. You can save the design as a project and export or install the theme when ready.

== Changelog ==

= Unreleased =

* Added named Section and Card styles to the Studio, design assistant, and WordPress Abilities. Exported themes offer both families as native Group block styles.

= 0.80.56 =

* Made English the source language and included French translations for Studio, its preview, and the plugin description.

= 0.80.55 =

* Streamlined the distribution ZIP and documented the optional AI services.
* Updated bundled font filenames, temporary ZIP cleanup, and compatibility checks for the WordPress Abilities API.
* Registered the preview stylesheet through the WordPress styles API.

= 0.80.54 =

* Unified element commands around the same labels, limits and controls as the visual inspector.

= 0.80.53 =

* Added keyboard reordering for typography examples and consolidated contextual spacing controls.
