<?php
/** Named section and card styles for the native Group block. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class MTS_Group_Styles {
    public const FAMILIES = array( 'section', 'card' );

    public static function parts() {
        return array(
            'container' => __( 'Container', 'minimal-theme-studio' ),
            'headings'  => __( 'Headings', 'minimal-theme-studio' ),
            'text'      => __( 'Text', 'minimal-theme-studio' ),
            'links'     => __( 'Links', 'minimal-theme-studio' ),
            'buttons'   => __( 'Buttons', 'minimal-theme-studio' ),
        );
    }

    public static function target( $family, $part ) {
        return 'container' === $part ? $family : $family . '-' . $part;
    }

    public static function part( $key ) {
        $base = explode( '--', $key, 2 )[0];
        foreach ( self::FAMILIES as $family ) {
            foreach ( array_keys( self::parts() ) as $part ) {
                if ( self::target( $family, $part ) === $base ) { return $part; }
            }
        }
        return null;
    }

    public static function properties( $part ) {
        $box = array( 'text', 'background', 'borderColor', 'borderWidth', 'radius', 'padding', 'paddingH', 'paddingV', 'before', 'after' );
        if ( 'container' === $part ) { $box[] = 'gap'; }
        else { $box = array_merge( $box, array( 'font', 'size', 'line', 'weight', 'fontStyle', 'textTransform', 'decoration', 'letterSpacing' ) ); }
        return array_merge( $box, MTS_Effects::properties() );
    }

    public static function slug( $family, $slug ) {
        return 'mts-' . $family . '-' . $slug;
    }

    public static function rebind( $project, $previous ) {
        $palette = array_column( $project['design']['palette'], 'color', 'slug' );
        $old_palette = array_column( $previous['palette'], 'color', 'slug' );
        $shadows = array_column( $project['design']['shadows'], 'slug' );
        $old_shadows = array_column( $previous['shadows'], null, 'slug' );
        foreach ( $previous['styles'] as $key => $states ) {
            if ( ! self::part( $key ) ) { continue; }
            $props = $states['normal'];
            foreach ( array( 'text', 'background', 'borderColor' ) as $field ) {
                if ( 0 !== strpos( $props[ $field ] ?? '', 'palette:' ) ) { continue; }
                $slug = substr( $props[ $field ], 8 );
                if ( ! isset( $palette[ $slug ] ) ) { $props[ $field ] = $old_palette[ $slug ]; }
            }
            if ( 0 === strpos( $props['shadow'] ?? '', 'shadow:' ) ) {
                $slug = substr( $props['shadow'], 7 );
                if ( ! in_array( $slug, $shadows, true ) ) {
                    $props['shadow'] = 'custom';
                    $props['shadowCustom'] = array_diff_key( $old_shadows[ $slug ], array( 'slug' => true, 'name' => true ) );
                }
            }
            $project['design']['styles'][ $key ]['normal'] = $props;
        }
        return $project;
    }

    private static function props( $project, $family, $slug, $part ) {
        $key = self::target( $family, $part ) . '--' . $slug;
        return $project['design']['styles'][ $key ]['normal'] ?? array();
    }

    private static function native( $project, $props, $part ) {
        // Preserve the same fluid sizing and spacing as the rest of the project.
        $base = $project['grid']['base'];
        $style = MTS_Design::native_style( $props, $base );
        if ( isset( $props['gap'] ) ) { $style['spacing']['blockGap'] = ( $props['gap'] * $base / 16 ) . 'rem'; }
        $role = 'headings' === $part ? 'heading' : 'text';
        if ( isset( $style['typography']['fontSize'] ) ) {
            $style['typography']['fontSize'] = MTS_Adaptation::dimension( $style['typography']['fontSize'], $project, $role );
        }
        $space = 'headings' === $part ? 'heading-space' : 'space';
        if ( isset( $style['spacing'] ) ) {
            array_walk_recursive( $style['spacing'], static function ( &$value ) use ( $base, $project, $space ) {
                foreach ( array( 1, 2, 3, 4, 8 ) as $units ) {
                    if ( 'space' === $space && $value === ( $units * $base / 16 ) . 'rem' ) {
                        $value = 'var:preset|spacing|' . MTS_Layout::spacing_slug( $units );
                        return;
                    }
                }
                $value = MTS_Adaptation::dimension( $value, $project, $space );
            } );
        }
        $css = $props['customCss'] ?? '';
        if ( 'drop' === ( $props['shadowType'] ?? '' ) ) {
            $shadow = MTS_Effects::shadow_reference( $props, true );
            if ( $shadow ) { $css = 'filter:' . $shadow . ';box-shadow:none;' . $css; }
        }
        if ( $css ) { $style['css'] = $css; }
        return $style;
    }

    private static function targets() {
        return array(
            'headings' => array( 'blocks', 'core/heading', ':is(h1,h2,h3,h4,h5,h6)' ),
            'text'     => array( 'blocks', 'core/paragraph', 'p' ),
            'links'    => array( 'elements', 'link', 'a:not(.wp-element-button)' ),
            'buttons'  => array( 'elements', 'button', '.wp-element-button' ),
        );
    }

    private static function part_props( $project, $family, $slug, $part, $container ) {
        $props = self::props( $project, $family, $slug, $part );
        // Theme-level heading and link colors can be explicit. A chosen group foreground
        // becomes their fallback within this group, with local block colors still winning.
        if ( isset( $container['text'] ) && 'buttons' !== $part && ! isset( $props['text'] ) ) { $props['text'] = 'inherit'; }
        return $props;
    }

    public static function files( $project ) {
        $files = array();
        foreach ( self::FAMILIES as $family ) {
            foreach ( $project['design']['extraStyles'][ $family ] ?? array() as $definition ) {
                $slug = $definition['slug'];
                $name = self::slug( $family, $slug );
                $container = self::props( $project, $family, $slug, 'container' );
                $styles = self::native( $project, $container, 'container' );
                foreach ( self::targets() as $part => list( $group, $target ) ) {
                    $style = self::native( $project, self::part_props( $project, $family, $slug, $part, $container ), $part );
                    if ( $style ) { $styles[ $group ][ $target ] = $style; }
                }
                $title = 'section' === $family ? __( 'Section', 'minimal-theme-studio' ) : __( 'Card', 'minimal-theme-studio' );
                $file = array( 'version' => 3, 'slug' => $name, 'title' => $title . ' · ' . $definition['name'], 'blockTypes' => array( 'core/group' ), 'styles' => $styles ?: (object) array() );
                $files[ 'styles/' . $name . '.json' ] = wp_json_encode( $file, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "\n";
            }
        }
        return $files;
    }

    public static function setup( $project ) {
        $code = '';
        foreach ( self::files( $project ) as $file ) {
            $style = json_decode( $file, true );
            // WordPress only auto-registers JSON partials with non-empty styles.
            if ( empty( $style['styles'] ) ) {
                // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_var_export -- Generate a PHP literal for an inherited theme style.
                $args = var_export( array( 'name' => $style['slug'], 'label' => $style['title'] ), true );
                $code .= "    register_block_style( 'core/group', " . $args . " );\n";
            }
        }
        return $code ? "add_action( 'init', function () {\n" . $code . "} );\n" : '';
    }

    public static function preview_css( $project ) {
        $css = '';
        $base = $project['grid']['base'];
        foreach ( self::FAMILIES as $family ) {
            foreach ( $project['design']['extraStyles'][ $family ] ?? array() as $style ) {
                $slug = $style['slug'];
                $root = '.wp-block-group.is-style-' . self::slug( $family, $slug );
                $container = self::props( $project, $family, $slug, 'container' );
                $rule = MTS_Design::css_props( $container, $base ) . ( $container['customCss'] ?? '' );
                if ( $rule ) { $css .= $root . '{' . $rule . "}\n"; }
                if ( isset( $container['gap'] ) ) {
                    $css .= $root . '>:where(*+*){margin-block-start:' . ( $container['gap'] * $base / 16 ) . "rem;}\n";
                }
                foreach ( self::targets() as $part => list( , , $selector ) ) {
                    $props = self::part_props( $project, $family, $slug, $part, $container );
                    $rule = MTS_Design::css_props( $props, $base ) . ( $props['customCss'] ?? '' );
                    if ( $rule ) { $css .= $root . ' ' . $selector . '{' . $rule . "}\n"; }
                }
            }
        }
        return MTS_Adaptation::css( $css, $project );
    }

    public static function specimen( $item, $preview ) {
        $card = 'card' === $item['type'];
        $heading = $card ? __( 'A featured card', 'minimal-theme-studio' ) : __( 'A section heading', 'minimal-theme-studio' );
        $text = $card ? __( 'A short description of the featured content.', 'minimal-theme-studio' ) : __( 'Use a section to introduce a topic and group related content.', 'minimal-theme-studio' );
        $html = '';
        if ( $card ) {
            if ( $preview ) {
                $url = plugins_url( 'assets/chart-images/standard.webp', dirname( __DIR__ ) . '/minimal-theme-studio.php' );
                $html .= '<!-- wp:image --><figure class="wp-block-image"><img src="' . esc_url( $url ) . '" alt="" /></figure><!-- /wp:image -->';
            } else { $html .= MTS_Elements::image_placeholder(); }
        }
        $html .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $heading ) . '</h2><!-- /wp:heading -->';
        $link = ' <a href="#exemple">' . esc_html__( 'Learn more', 'minimal-theme-studio' ) . '</a>';
        $html .= '<!-- wp:paragraph --><p>' . esc_html( $text ) . $link . '</p><!-- /wp:paragraph -->';
        $html .= '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#exemple">' . esc_html__( 'Explore', 'minimal-theme-studio' ) . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
        $attrs = array( 'layout' => array( 'type' => 'default' ) );
        $class = '';
        if ( $item['style'] ) {
            $attrs['className'] = 'is-style-' . self::slug( $item['type'], $item['style'] );
            $class = ' ' . $attrs['className'];
        }
        return '<!-- wp:group ' . wp_json_encode( $attrs ) . ' --><div class="wp-block-group' . $class . '">' . $html . '</div><!-- /wp:group -->';
    }
}
