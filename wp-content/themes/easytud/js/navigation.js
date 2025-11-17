/**
 * Navigation mobile
 */
(function() {
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mainNavigation = document.getElementById('main-navigation');

    if (mobileMenuToggle && mainNavigation) {
        mobileMenuToggle.addEventListener('click', function() {
            mainNavigation.classList.toggle('active');
        });

        // Fermer le menu en cliquant à l'extérieur
        document.addEventListener('click', function(event) {
            if (!mainNavigation.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                mainNavigation.classList.remove('active');
            }
        });
    }
})();



