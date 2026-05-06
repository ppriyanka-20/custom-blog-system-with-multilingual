<?php
/**
 * Template: Blog Listing Page
 *
 * Full-width card grid — NO sidebar.
 * Polylang-aware (suppress_filters = false lets Polylang filter the query).
 *
 * @package Custom_Blog_System
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$paged = max(1, get_query_var('paged'));

$base_per_page = (int) get_option('posts_per_page', 10);

// Page 1 → +1 post
$posts_per_page = ($paged == 1) ? $base_per_page + 1 : $base_per_page;

// Correct offset
if ($paged == 1) {
    $offset = 0;
} else {
    $offset = ($base_per_page + 1) + (($paged - 2) * $base_per_page);
}

$blog_query = new WP_Query(
    cbs_query_args([
        'posts_per_page' => $posts_per_page,
        'paged'          => $paged,
        'offset'         => $offset,
    ])
);
?>

<main id="cbs-main" class="cbs-listing-page">

    <div class="cbs-container">

        <!-- ── Page Header ──────────────────────────────────────────── -->
        <header class="cbs-listing-header">
            <p class="cbs-listing-header__eyebrow">
                <?php esc_html_e( 'Our Journal', 'custom-blog-system' ); ?>
            </p>
            <h1 class="cbs-listing-header__title">
                <?php esc_html_e( 'Latest Stories', 'custom-blog-system' ); ?>
            </h1>
            <div class="cbs-listing-header__rule"></div>
        </header>

        <?php if ( $blog_query->have_posts() ) : ?>

            <!-- ── Card Grid ────────────────────────────────────────── -->
            <div class="cbs-grid" role="list">

                <?php
                $index = 0;
                while ( $blog_query->have_posts() ) :
                    $blog_query->the_post();
                    $index++;
                    $is_featured = ( $index === 1 && $paged === 1 ); // First card is "hero" card.
                    $post_id     = get_the_ID();
                    $permalink   = get_permalink();
                    $title       = get_the_title();
                    $author      = get_the_author();
                    $date_iso    = get_the_date( 'c' );
                    $date_fmt    = get_the_date();
                    $excerpt     = cbs_trim_excerpt( get_the_excerpt() ?: get_the_content(), 25 );
                    $cats        = get_the_category();
                    ?>

                    <article
                        id="post-<?php echo esc_attr( $post_id ); ?>"
                        class="cbs-card<?php echo $is_featured ? ' cbs-card--featured' : ''; ?>"
                        role="listitem"
                        <?php post_class( '' ); ?>
                    >

                        <!-- Thumbnail -->
                        <a href="<?php echo esc_url( $permalink ); ?>"
                           class="cbs-card__media-link"
                           tabindex="-1"
                           aria-hidden="true">
                            <div class="cbs-card__media">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php
                                    the_post_thumbnail(
                                        $is_featured ? 'cbs-single-hero' : 'cbs-card',
                                        [
                                            'alt'     => esc_attr( $title ),
                                            'loading' => $is_featured ? 'eager' : 'lazy',
                                        ]
                                    );
                                    ?>
                                <?php else : ?>
                                    <?php cbs_placeholder_image( 'cbs-placeholder cbs-card__placeholder' ); ?>
                                <?php endif; ?>
                            </div>
                        </a>

                        <!-- Body -->
                        <div class="cbs-card__body">

                            <?php if ( ! empty( $cats ) && 1==0 ) : ?>
                                <a href="<?php echo esc_url( get_category_link( $cats[0]->term_id ) ); ?>"
                                   class="cbs-card__cat">
                                    <?php echo esc_html( $cats[0]->name ); ?>
                                </a>
                            <?php endif; ?>

                            <h2 class="cbs-card__title">
                                <a href="<?php echo esc_url( $permalink ); ?>">
                                    <?php echo esc_html( $title ); ?>
                                </a>
                            </h2>

                            <p class="cbs-card__excerpt"><?php echo wp_kses_post( $excerpt ); ?></p>

                            <footer class="cbs-card__footer">
                                <div class="cbs-card__byline">
                                    <?php echo get_avatar( get_the_author_meta( 'ID' ), 28, '', '', [ 'class' => 'cbs-card__avatar' ] ); ?>
                                    <span class="cbs-card__author"><?php echo esc_html( $author ); ?></span>
                                    <span class="cbs-card__dot" aria-hidden="true">&bull;</span>
                                    <time class="cbs-card__date" datetime="<?php echo esc_attr( $date_iso ); ?>">
                                        <?php echo esc_html( $date_fmt ); ?>
                                    </time>
                                </div>

                                <a href="<?php echo esc_url( $permalink ); ?>"
                                   class="cbs-btn cbs-btn--ghost"
                                   aria-label="<?php echo esc_attr( sprintf( __( 'Read more about %s', 'custom-blog-system' ), $title ) ); ?>">
                                    <?php esc_html_e( 'Read More', 'custom-blog-system' ); ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16" aria-hidden="true"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
                                </a>
                            </footer>

                        </div><!-- .cbs-card__body -->

                    </article><!-- .cbs-card -->

                <?php endwhile; ?>

            </div><!-- .cbs-grid -->

            <?php cbs_pagination( $blog_query ); ?>

        <?php else : ?>

            <div class="cbs-empty-state">
                <div class="cbs-empty-state__icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none">
                        <rect x="6" y="8" width="36" height="32" rx="4" stroke="currentColor" stroke-width="2" fill="none"/>
                        <path d="M14 18h20M14 24h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <p class="cbs-empty-state__message">
                    <?php esc_html_e( 'No posts found. Check back soon!', 'custom-blog-system' ); ?>
                </p>
            </div>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div><!-- .cbs-container -->

</main>

<?php get_footer(); ?>
