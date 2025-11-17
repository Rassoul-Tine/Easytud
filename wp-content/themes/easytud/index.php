<?php
/**
 * Template principal pour afficher les articles
 *
 * @package Easytud
 */

get_header();
?>

<main class="site-main">
    <?php if (have_posts()) : ?>
        
        <?php if (is_home() && !is_front_page()) : ?>
            <header class="page-header">
                <h1 class="page-title"><?php single_post_title(); ?></h1>
            </header>
        <?php endif; ?>

        <div class="content-area">
            <div class="posts-container">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('large'); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="post-content">
                            <h2 class="post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>

                            <div class="post-meta">
                                <span class="post-date">
                                    <?php echo get_the_date(); ?>
                                </span>
                                <span class="post-author">
                                    <?php _e('par', 'easytud'); ?> <?php the_author(); ?>
                                </span>
                            </div>

                            <div class="post-excerpt">
                                <?php the_excerpt(); ?>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="read-more">
                                <?php _e('Lire la suite →', 'easytud'); ?>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>

                <div class="pagination">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => __('← Précédent', 'easytud'),
                        'next_text' => __('Suivant →', 'easytud'),
                    ));
                    ?>
                </div>
            </div>

            <?php get_sidebar(); ?>
        </div>

    <?php else : ?>
        <div class="no-posts">
            <h2><?php _e('Aucun article trouvé', 'easytud'); ?></h2>
            <p><?php _e('Désolé, aucun contenu n\'a été trouvé.', 'easytud'); ?></p>
        </div>
    <?php endif; ?>
</main>

<?php
get_footer();



