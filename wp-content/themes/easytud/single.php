<?php
/**
 * Template pour afficher un article unique
 *
 * @package Easytud
 */

get_header();
?>

<main class="site-main">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
            <header class="entry-header">
                <h1 class="entry-title"><?php the_title(); ?></h1>
                
                <div class="entry-meta">
                    <span class="posted-on">
                        <?php echo get_the_date(); ?>
                    </span>
                    <span class="byline">
                        <?php _e('par', 'easytud'); ?> <span class="author"><?php the_author(); ?></span>
                    </span>
                    <?php if (has_category()) : ?>
                        <span class="cat-links">
                            <?php _e('dans', 'easytud'); ?> <?php the_category(', '); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </header>

            <?php if (has_post_thumbnail()) : ?>
                <div class="post-thumbnail">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content">
                <?php
                the_content();

                wp_link_pages(array(
                    'before' => '<div class="page-links">' . __('Pages:', 'easytud'),
                    'after'  => '</div>',
                ));
                ?>
            </div>

            <footer class="entry-footer">
                <?php if (has_tag()) : ?>
                    <div class="tags-links">
                        <?php _e('Tags:', 'easytud'); ?> <?php the_tags('', ', ', ''); ?>
                    </div>
                <?php endif; ?>
            </footer>
        </article>

        <?php
        // Navigation entre articles
        the_post_navigation(array(
            'prev_text' => '<span class="nav-subtitle">' . __('Article précédent', 'easytud') . '</span> <span class="nav-title">%title</span>',
            'next_text' => '<span class="nav-subtitle">' . __('Article suivant', 'easytud') . '</span> <span class="nav-title">%title</span>',
        ));

        // Commentaires
        if (comments_open() || get_comments_number()) {
            comments_template();
        }
        ?>

    <?php endwhile; ?>
</main>

<?php
get_footer();



