<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-widget">
            <?php
            if (is_active_sidebar('footer-1')) {
                dynamic_sidebar('footer-1');
            } else {
                ?>
                <h3><?php _e('À propos', 'easytud'); ?></h3>
                <p><?php _e('Easytud est votre plateforme d\'aide complète pour les étudiants internationaux en France.', 'easytud'); ?></p>
                <?php
            }
            ?>
        </div>

        <div class="footer-widget">
            <?php
            if (is_active_sidebar('footer-2')) {
                dynamic_sidebar('footer-2');
            } else {
                ?>
                <h3><?php _e('Liens utiles', 'easytud'); ?></h3>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'fallback_cb'    => false,
                ));
                ?>
                <?php
            }
            ?>
        </div>

        <div class="footer-widget">
            <?php
            if (is_active_sidebar('footer-3')) {
                dynamic_sidebar('footer-3');
            } else {
                ?>
                <h3><?php _e('Contact', 'easytud'); ?></h3>
                <p><?php _e('Email: contact@easytud.com', 'easytud'); ?></p>
                <p><?php _e('Téléphone: +33 X XX XX XX XX', 'easytud'); ?></p>
                <?php
            }
            ?>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('Tous droits réservés.', 'easytud'); ?></p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>



