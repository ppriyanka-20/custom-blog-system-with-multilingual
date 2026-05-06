<?php
/**
 * Plugin Name:       Custom Blog System
 * Plugin URI:        https://example.com/custom-blog-system
 * Description:       A production-ready custom blog system. Overrides listing & single post templates, adds Polylang-aware sidebar, styled comments, and featured image support — zero theme modifications required.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Priyanka Rajput
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       custom-blog-system
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ─── Constants ────────────────────────────────────────────────────────────────

define( 'CBS_VERSION',    '2.0.0' );
define( 'CBS_DIR',        plugin_dir_path( __FILE__ ) );
define( 'CBS_URL',        plugin_dir_url( __FILE__ ) );
define( 'CBS_TEMPLATES',  CBS_DIR . 'templates/' );
define( 'CBS_ASSETS_URL', CBS_URL . 'assets/' );
define( 'TEXT_DOMAIN',    'custom-blog-system' );

// ─── Bootstrap ────────────────────────────────────────────────────────────────

add_action( 'plugins_loaded',    'cbs_load_textdomain' );
add_action( 'after_setup_theme', 'cbs_theme_support' );
add_action( 'wp_enqueue_scripts', 'cbs_enqueue_assets' );
add_filter( 'template_include',   'cbs_template_include', 99 );

// ─── Text Domain ──────────────────────────────────────────────────────────────

function cbs_load_textdomain(): void {
    /*
     * Auto-detect the active language without requiring WordPress
     * "Site Language" to be configured in Settings → General.
     *
     * Priority order:
     *  1. Polylang current language  (pll_current_language)
     *  2. WordPress locale           (get_locale / WPLANG)
     *  3. Standard load_plugin_textdomain() fallback
     */
    $locale = '';

    // 1. Polylang — pll_current_language() returns e.g. 'bg', 'fr', 'de'.
    //    We map it to the full WP locale used in the filename (e.g. bg_BG).
    if ( function_exists( 'pll_current_language' ) ) {
        $pll_lang = pll_current_language( 'locale' ); // returns full locale
        if ( $pll_lang ) {
            $locale = $pll_lang;
        }
    }

    // 2. WordPress get_locale() — works even when WPLANG is not set,
    //    because WordPress derives it from user profile, browser, or default.
    if ( ! $locale ) {
        $locale = get_locale(); // e.g. 'bg_BG', 'fr_FR', 'en_US'
    }

    // 3. Try to load the .mo directly from our /languages/ folder.
    //    This works even when the WP language pack is not installed.
    $mo_file = CBS_DIR . 'languages/' . TEXT_DOMAIN . '-' . $locale . '.mo';
    if ( $locale && file_exists( $mo_file ) ) {
        load_textdomain( TEXT_DOMAIN, $mo_file );
        return; // Loaded successfully — no need to call load_plugin_textdomain().
    }

    // 4. Standard fallback — lets WP core resolve language packs etc.
    load_plugin_textdomain(
        TEXT_DOMAIN,
        false,
        dirname( plugin_basename( __FILE__ ) ) . '/languages/'
    );
}

// ─── Theme Support ────────────────────────────────────────────────────────────

function cbs_theme_support(): void {
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'cbs-card',         800, 480, true );
    add_image_size( 'cbs-single-hero',  1200, 560, true );
    add_image_size( 'cbs-sidebar-thumb', 110, 84,  true );
}

// ─── Assets ───────────────────────────────────────────────────────────────────

function cbs_enqueue_assets(): void {
    if ( ! is_home() && ! is_singular( 'post' ) ) {
        return;
    }

    // Google Fonts — Playfair Display + DM Sans.
    wp_enqueue_style(
        'cbs-google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'cbs-styles',
        CBS_ASSETS_URL . 'style.css',
        [ 'cbs-google-fonts' ],
        CBS_VERSION
    );
}

// ─── Template Override ────────────────────────────────────────────────────────

function cbs_template_include( string $template ): string {
    if ( is_home() ) {
        $custom = CBS_TEMPLATES . 'blog-list.php';
        if ( file_exists( $custom ) ) {
            return $custom;
        }
    }

    if ( is_singular( 'post' ) ) {
        $custom = CBS_TEMPLATES . 'single-blog.php';
        if ( file_exists( $custom ) ) {
            return $custom;
        }
    }

    return $template;
}

// ─── Helpers ──────────────────────────────────────────────────────────────────

/**
 * Return base WP_Query args.
 * suppress_filters = false lets Polylang / WPML automatically restrict
 * results to the current language via their own query filters.
 */
function cbs_query_args( array $args = [] ): array {
    return wp_parse_args( $args, [
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'ignore_sticky_posts' => true,
        'suppress_filters'    => false,
    ] );
}

/**
 * IDs to exclude from sidebar queries.
 *
 * When Polylang is active, pll_get_post_translations() returns an array of
 * [ language_slug => post_id ] pairs for every translation of a given post.
 * We exclude all of them so no language-sibling appears in the sidebar.
 */
function cbs_sidebar_excluded_ids( int $current_id ): array {
    $excluded = [ $current_id ];

    if ( function_exists( 'pll_get_post_translations' ) ) {
        $translations = pll_get_post_translations( $current_id );
        if ( is_array( $translations ) ) {
            foreach ( $translations as $lang_id ) {
                $excluded[] = absint( $lang_id );
            }
        }
    }

    return array_values( array_unique( array_filter( $excluded ) ) );
}

/**
 * Numeric pagination for a WP_Query instance.
 */
function cbs_pagination( WP_Query $query ): void {
    $total   = (int) $query->max_num_pages;
    $current = max( 1, get_query_var( 'paged' ) );

    if ( $total <= 1 ) {
        return;
    }

    $links = paginate_links( [
        'base'      => str_replace( PHP_INT_MAX, '%#%', esc_url( get_pagenum_link( PHP_INT_MAX ) ) ),
        'format'    => '?paged=%#%',
        'current'   => $current,
        'total'     => $total,
        'prev_text' => '&#8592;&nbsp;' . esc_html__( 'Previous', 'custom-blog-system' ),
        'next_text' => esc_html__( 'Next', 'custom-blog-system' ) . '&nbsp;&#8594;',
        'type'      => 'array',
        'end_size'  => 2,
        'mid_size'  => 2,
    ] );

    if ( ! $links ) {
        return;
    }

    echo '<nav class="cbs-pagination" aria-label="' . esc_attr__( 'Posts navigation', 'custom-blog-system' ) . '">';
    echo '<ul class="cbs-pagination__list">';
    foreach ( $links as $link ) {
        $active = str_contains( $link, 'current' ) ? ' class="is-active"' : '';
        // paginate_links() output is safe HTML — it uses esc_url internally.
        echo '<li' . $active . '>' . $link . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
    }
    echo '</ul></nav>';
}

/**
 * SVG placeholder shown when a post has no featured image.
 */
function cbs_placeholder_image( string $class = 'cbs-placeholder' ): void {
    echo '<div class="' . esc_attr( $class ) . '" aria-hidden="true">'
        . '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 54" fill="none">'
        . '<rect width="80" height="54" fill="#E8EEF6"/>'
        . '<path d="M28 38l9-12 6 7 4-4 7 9H28z" fill="#C4D2E2"/>'
        . '<circle cx="52" cy="20" r="5" fill="#C4D2E2"/>'
        . '</svg></div>';
}

/**
 * Trim a string to a given word count and append an ellipsis.
 */
function cbs_trim_excerpt( string $text, int $words = 25 ): string {
    $text = wp_strip_all_tags( $text );
    $arr  = preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );
    if ( ! $arr || count( $arr ) <= $words ) {
        return $text;
    }
    return implode( ' ', array_slice( $arr, 0, $words ) ) . '&hellip;';
}
