<?php
/**
 * Template: Single Blog Post
 *
 * Layout: col-8 article | col-4 sidebar.
 * Includes: featured image, author meta, full content (justified),
 *           tags, author bio, post navigation, and styled comments.
 *
 * @package Custom_Blog_System
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

if ( ! have_posts() ) {
    get_footer();
    return;
}

the_post();

$post_id   = get_the_ID();
$permalink = get_permalink();
$title     = get_the_title();
$author_id = (int) get_the_author_meta( 'ID' );
$author    = get_the_author();
$date_iso  = get_the_date( 'c' );
$date_fmt  = get_the_date();
$read_min  = max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) );
$cats      = get_the_category();
$tags      = get_the_tags();
?>

<main id="cbs-main" class="cbs-single-page">
    <div class="cbs-container">

        <div class="cbs-single-layout">

            <!-- ═══════════════════════════════════════════════════════
                 ARTICLE  (col-8)
            ═══════════════════════════════════════════════════════ -->
            <article id="post-<?php echo esc_attr( $post_id ); ?>"
                     class="cbs-article"
                     <?php post_class( '' ); ?>>

                <!-- Breadcrumb ─────────────────────────────────── -->
                <nav class="cbs-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'custom-blog-system' ); ?>">
                    <ol>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'custom-blog-system' ); ?></a></li>
                        <li aria-hidden="true" class="cbs-breadcrumb__sep">/</li>
                        <?php
                        $posts_page = (int) get_option( 'page_for_posts' );
                        if ( $posts_page ) : ?>
                            <li><a href="<?php echo esc_url( get_permalink( $posts_page ) ); ?>"><?php esc_html_e( 'Blog', 'custom-blog-system' ); ?></a></li>
                            <li aria-hidden="true" class="cbs-breadcrumb__sep">/</li>
                        <?php endif; ?>
                        <li aria-current="page"><?php echo esc_html( $title ); ?></li>
                    </ol>
                </nav>

                <!-- Category tags ──────────────────────────────── -->
                <?php if ( ! empty( $cats ) && 1==0 ) : ?>
                    <div class="cbs-article__cats">
                        <?php foreach ( $cats as $cat ) : ?>
                            <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
                               class="cbs-badge">
                                <?php echo esc_html( $cat->name ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Title ──────────────────────────────────────── -->
                <h1 class="cbs-article__title"><?php echo esc_html( $title ); ?></h1>

                <!-- Meta bar ───────────────────────────────────── -->
                <div class="cbs-article__meta">
                    <?php echo get_avatar( $author_id, 36, '', '', [ 'class' => 'cbs-article__avatar' ] ); ?>
                    <div class="cbs-article__meta-info">
                        <span class="cbs-article__author">
                            <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
                                <?php echo esc_html( $author ); ?>
                            </a>
                        </span>
                        <span class="cbs-article__meta-secondary">
                            <time datetime="<?php echo esc_attr( $date_iso ); ?>">
                                <?php echo esc_html( $date_fmt ); ?>
                            </time>
                            <span class="cbs-article__dot" aria-hidden="true">&bull;</span>
                            <?php
                            echo esc_html(
                                sprintf(
                                    /* translators: %d: estimated read time */
                                    _n( '%d min read', '%d min read', $read_min, 'custom-blog-system' ),
                                    $read_min
                                )
                            );
                            ?>
                        </span>
                    </div>
                </div>

                <!-- Featured Image ─────────────────────────────── -->
                <div class="cbs-article__hero">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php
                        the_post_thumbnail(
                            'cbs-single-hero',
                            [
                                'alt'     => esc_attr( $title ),
                                'loading' => 'eager',
                                'class'   => 'cbs-article__hero-img',
                            ]
                        );
                        ?>
                    <?php else : ?>
                        <?php cbs_placeholder_image( 'cbs-placeholder cbs-article__hero-placeholder' ); ?>
                    <?php endif; ?>
                </div>

                <!-- Content ────────────────────────────────────── -->
                <div class="cbs-article__content">
                    <?php
                    the_content(
                        sprintf(
                            '<a href="%s" class="cbs-btn cbs-btn--outline">%s</a>',
                            esc_url( $permalink ),
                            esc_html__( 'Continue reading', 'custom-blog-system' )
                        )
                    );
                    ?>

                    <?php
                    // Paginated posts.
                    wp_link_pages( [
                        'before'    => '<div class="cbs-page-links"><span>' . esc_html__( 'Pages:', 'custom-blog-system' ) . '</span>',
                        'after'     => '</div>',
                        'link_text' => '%',
                    ] );
                    ?>
                </div>

                <!-- Tags ───────────────────────────────────────── -->
                <?php if ( $tags ) : ?>
                    <div class="cbs-article__tags">
                        <span class="cbs-article__tags-label">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14" aria-hidden="true"><path fill-rule="evenodd" d="M9.493 2.852a.75.75 0 00-1.486-.204L7.545 6H4.198a.75.75 0 000 1.5h3.14l-.69 5H3.302a.75.75 0 000 1.5h3.14l-.435 3.148a.75.75 0 001.486.204L7.955 17h4.353l-.435 3.148a.75.75 0 001.486.204L13.817 17h3.347a.75.75 0 000-1.5h-3.14l.69-5h3.346a.75.75 0 000-1.5h-3.14l.435-3.148a.75.75 0 00-1.486-.204L13.407 9H9.053l.44-6.148zM8.845 10.5l-.69 5h4.353l.69-5H8.845z" clip-rule="evenodd"/></svg>
                        </span>
                        <?php foreach ( $tags as $tag ) : ?>
                            <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"
                               class="cbs-tag">
                                <?php echo esc_html( $tag->name ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Author Bio ─────────────────────────────────── -->
                <?php if ( get_the_author_meta( 'description' ) ) : ?>
                    <div class="cbs-author-card">
                        <?php echo get_avatar( $author_id, 80, '', '', [ 'class' => 'cbs-author-card__avatar' ] ); ?>
                        <div class="cbs-author-card__body">
                            <p class="cbs-author-card__eyebrow"><?php esc_html_e( 'Written by', 'custom-blog-system' ); ?></p>
                            <h3 class="cbs-author-card__name">
                                <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
                                    <?php echo esc_html( $author ); ?>
                                </a>
                            </h3>
                            <p class="cbs-author-card__bio">
                                <?php echo wp_kses_post( get_the_author_meta( 'description' ) ); ?>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Post Navigation ────────────────────────────── -->
                <?php
                $prev = get_previous_post();
                $next = get_next_post();
                if ( $prev || $next ) : ?>
                    <nav class="cbs-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'custom-blog-system' ); ?>">
                        <?php if ( $prev ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $prev->ID ) ); ?>"
                               class="cbs-post-nav__item cbs-post-nav__item--prev">
                                <span class="cbs-post-nav__dir">
                                    &#8592; <?php esc_html_e( 'Previous', 'custom-blog-system' ); ?>
                                </span>
                                <span class="cbs-post-nav__title">
                                    <?php echo esc_html( get_the_title( $prev->ID ) ); ?>
                                </span>
                            </a>
                        <?php endif; ?>
                        <?php if ( $next ) : ?>
                            <a href="<?php echo esc_url( get_permalink( $next->ID ) ); ?>"
                               class="cbs-post-nav__item cbs-post-nav__item--next">
                                <span class="cbs-post-nav__dir">
                                    <?php esc_html_e( 'Next', 'custom-blog-system' ); ?> &#8594;
                                </span>
                                <span class="cbs-post-nav__title">
                                    <?php echo esc_html( get_the_title( $next->ID ) ); ?>
                                </span>
                            </a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>

                <!-- Comments ───────────────────────────────────── -->
                <?php if ( comments_open() || get_comments_number() ) : ?>
                    <div class="cbs-comments-wrapper">
                        <?php comments_template(); ?>
                    </div>
                <?php endif; ?>

            </article><!-- .cbs-article -->

            <!-- ═══════════════════════════════════════════════════════
                 SIDEBAR  (col-4)
            ═══════════════════════════════════════════════════════ -->
            <aside class="cbs-single-sidebar"
                   aria-label="<?php esc_attr_e( 'Blog sidebar', 'custom-blog-system' ); ?>">
                <?php require CBS_TEMPLATES . 'sidebar.php'; ?>
            </aside>

        </div><!-- .cbs-single-layout -->

    </div><!-- .cbs-container -->
</main>

<?php get_footer(); ?>
