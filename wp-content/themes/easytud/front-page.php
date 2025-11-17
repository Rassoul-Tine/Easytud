<?php
/**
 * Template de la page d'accueil
 *
 * @package Easytud
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title"><?php _e('Bienvenue sur Easytud', 'easytud'); ?></h1>
        <p class="hero-subtitle">
            <?php _e('Votre plateforme complète d\'aide pour les étudiants internationaux en France', 'easytud'); ?>
        </p>
        <a href="#services" class="cta-button"><?php _e('Découvrir nos services', 'easytud'); ?></a>
    </div>
</section>

<main class="site-main">
    <!-- Services Section -->
    <section id="services" class="services-section">
        <h2 class="section-title"><?php _e('Nos Services', 'easytud'); ?></h2>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🏠</div>
                <h3 class="service-title"><?php _e('Logement', 'easytud'); ?></h3>
                <p class="service-description">
                    <?php _e('Trouvez votre logement étudiant en toute simplicité', 'easytud'); ?>
                </p>
            </div>

            <div class="service-card">
                <div class="service-icon">🏦</div>
                <h3 class="service-title"><?php _e('Banque', 'easytud'); ?></h3>
                <p class="service-description">
                    <?php _e('Ouvrez un compte bancaire adapté à vos besoins', 'easytud'); ?>
                </p>
            </div>

            <div class="service-card">
                <div class="service-icon">📚</div>
                <h3 class="service-title"><?php _e('Inscriptions', 'easytud'); ?></h3>
                <p class="service-description">
                    <?php _e('Guide complet pour vos inscriptions universitaires', 'easytud'); ?>
                </p>
            </div>

            <div class="service-card">
                <div class="service-icon">💼</div>
                <h3 class="service-title"><?php _e('Job Étudiant', 'easytud'); ?></h3>
                <p class="service-description">
                    <?php _e('Trouvez un emploi étudiant compatible avec vos études', 'easytud'); ?>
                </p>
            </div>

            <div class="service-card">
                <div class="service-icon">🚗</div>
                <h3 class="service-title"><?php _e('Permis de Conduire', 'easytud'); ?></h3>
                <p class="service-description">
                    <?php _e('Informations et démarches pour obtenir votre permis', 'easytud'); ?>
                </p>
            </div>

            <div class="service-card">
                <div class="service-icon">📋</div>
                <h3 class="service-title"><?php _e('Visa & Documents', 'easytud'); ?></h3>
                <p class="service-description">
                    <?php _e('Aide pour vos démarches administratives et visas', 'easytud'); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Derniers Articles -->
    <section class="latest-posts-section">
        <h2 class="section-title"><?php _e('Derniers Articles', 'easytud'); ?></h2>
        <div class="content-area">
            <div class="posts-container">
                <?php
                $recent_posts = new WP_Query(array(
                    'posts_per_page' => 3,
                    'post_status'    => 'publish',
                ));

                if ($recent_posts->have_posts()) :
                    while ($recent_posts->have_posts()) : $recent_posts->the_post();
                        ?>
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
                                    <span class="post-date"><?php echo get_the_date(); ?></span>
                                </div>

                                <div class="post-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>

                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    <?php _e('Lire la suite →', 'easytud'); ?>
                                </a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <p><?php _e('Aucun article pour le moment.', 'easytud'); ?></p>
                    <?php
                endif;
                ?>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();



