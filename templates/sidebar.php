<?php
/**
 * Template Part: Sidebar
 *
 * Shows:
 *  1. Latest 3 posts — excludes current post + all its Polylang translations.
 *  2. Category list widget.
 *
 * Called via require inside single-blog.php after the_post() has run,
 * so get_the_ID() returns the current post's ID.
 *
 * @package Custom_Blog_System
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ── Collect IDs to exclude (current + all Polylang translations) ─────────────
$exclude_ids = cbs_sidebar_excluded_ids( (int) get_the_ID() );

// ── Latest Posts Query ────────────────────────────────────────────────────────
$sidebar_query = new WP_Query(
    cbs_query_args( [
        'posts_per_page'         => 3,
        'post__not_in'           => $exclude_ids,
        'no_found_rows'          => true,   // Performance: skip COUNT(*) query.
        'update_post_meta_cache' => false,  // We only need thumbnails + title.
        'update_post_term_cache' => false,
    ] )
);
?>

<div class="cbs-sidebar">

    <!-- ── Latest Posts ─────────────────────────────────────────────── -->
    <section class="cbs-sidebar__widget">

        <h2 class="cbs-sidebar__title">
            <?php esc_html_e( 'Latest Posts', 'custom-blog-system' ); ?>
        </h2>

        <?php if ( $sidebar_query->have_posts() ) : ?>

            <ul class="cbs-sidebar__post-list" role="list">

                <?php while ( $sidebar_query->have_posts() ) : $sidebar_query->the_post(); ?>

                    <li class="cbs-sidebar__post-item">
                        <a href="<?php the_permalink(); ?>"
                           class="cbs-sidebar__post-link"
                           aria-label="<?php echo esc_attr( get_the_title() ); ?>">

                            <div class="cbs-sidebar__post-thumb">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php
                                    the_post_thumbnail(
                                        'cbs-sidebar-thumb',
                                        [
                                            'alt'     => esc_attr( get_the_title() ),
                                            'loading' => 'lazy',
                                        ]
                                    );
                                    ?>
                                <?php else : ?>
                                    <?php cbs_placeholder_image( 'cbs-placeholder cbs-sidebar__post-placeholder' ); ?>
                                <?php endif; ?>
                            </div>

                            <div class="cbs-sidebar__post-info">
                                <p class="cbs-sidebar__post-title"><?php the_title(); ?></p>
                                <time class="cbs-sidebar__post-date"
                                      datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                    <?php echo esc_html( get_the_date() ); ?>
                                </time>
                            </div>

                        </a>
                    </li>

                <?php endwhile; ?>

            </ul>

        <?php else : ?>

            <p class="cbs-sidebar__empty">
                <?php esc_html_e( 'No other posts available.', 'custom-blog-system' ); ?>
            </p>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </section>

    <!-- ── Categories ───────────────────────────────────────────────── -->
    <?php
    $categories = get_categories( [
        'orderby'    => 'count',
        'order'      => 'DESC',
        'hide_empty' => true,
        'number'     => 10,
    ] );

    if ( ! empty( $categories ) && 1==0 ) : ?>

        <section class="cbs-sidebar__widget">

            <h2 class="cbs-sidebar__title">
                <?php esc_html_e( 'Categories', 'custom-blog-system' ); ?>
            </h2>

            <ul class="cbs-sidebar__cat-list" role="list">
                <?php foreach ( $categories as $cat ) : ?>
                    <li class="cbs-sidebar__cat-item">
                        <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
                           class="cbs-sidebar__cat-link">
                            <span><?php echo esc_html( $cat->name ); ?></span>
                            <span class="cbs-sidebar__cat-count">
                                <?php echo absint( $cat->count ); ?>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

        </section>

    <?php endif; ?>

</div><!-- .cbs-sidebar -->
