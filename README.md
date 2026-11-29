# Minimal Theme Studio

Minimal Theme Studio is a visual workspace in WordPress for designing a block theme. Set typography, colors, spacing, layouts, and component styles in a live preview, then export your design as an installable theme ZIP.

**Current version: 0.80.57** · WordPress 6.6+ · PHP 7.4+

## What you can design

- Build a responsive type scale and set line heights, spacing rhythms, and content widths.
- Manage a palette and assign its colors to roles such as text, links, buttons, surfaces, and borders.
- Create reusable styles for headings, buttons, sections, cards, and other components. Sections and cards are exported as native styles for the Group block.
- Save separate projects and export a standalone theme with native WordPress templates, styles, and the local fonts and images used by the design. The exported theme works independently and remains editable in the WordPress Site Editor.

## Getting started

1. In WordPress, open **Plugins → Add Plugin → Upload Plugin** and upload the installable plugin ZIP.
2. Activate **Minimal Theme Studio**, then open **Appearance → Theme Studio**.
3. Create a project, adjust the design in the preview, and export the theme ZIP when ready.

To build the plugin ZIP from this repository, enable the PHP ZIP extension and run `php tools/build-release.php`. The archive is written to `dist/`. WordPress also needs the PHP ZIP extension to export or install generated themes from the Studio.

## Languages and optional AI

The Studio is available in English and French and follows the WordPress profile language. The visual editor and exact inspector commands work without an AI account. On compatible WordPress versions, you can connect an AI provider for design proposals or enable WordPress Abilities to let an authenticated MCP assistant preview and save authorized project changes.

## Documentation

- [Installation, requirements, and version history](readme.txt)
- [Detailed documentation in French](README.fr.md)
- [AI and MCP integration](AI.md)
- [Design protocol](DESIGN-PROTOCOL.md)
- [License](LICENSE)
