<?php
/**
 * Fonctions du thème Easytud
 *
 * @package Easytud
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Configuration du thème
 */
function easytud_setup() {
    // Support des traductions
    load_theme_textdomain('easytud', get_template_directory() . '/languages');

    // Support des images à la une
    add_theme_support('post-thumbnails');

    // Support des titres automatiques
    add_theme_support('title-tag');

    // Support du HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // Support des menus
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'easytud'),
        'footer' => __('Menu Footer', 'easytud'),
    ));

    // Support des formats de publication
    add_theme_support('post-formats', array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
    ));

    // Support de la personnalisation sélective du thème
    add_theme_support('customize-selective-refresh-widgets');

    // Support des logos personnalisés
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
}
add_action('after_setup_theme', 'easytud_setup');

/**
 * Enregistrement des zones de widgets
 */
function easytud_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar Principale', 'easytud'),
        'id'            => 'sidebar-1',
        'description'   => __('Widgets affichés dans la sidebar', 'easytud'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));

    register_sidebar(array(
        'name'          => __('Footer 1', 'easytud'),
        'id'            => 'footer-1',
        'description'   => __('Première colonne du footer', 'easytud'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer 2', 'easytud'),
        'id'            => 'footer-2',
        'description'   => __('Deuxième colonne du footer', 'easytud'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer 3', 'easytud'),
        'id'            => 'footer-3',
        'description'   => __('Troisième colonne du footer', 'easytud'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'easytud_widgets_init');

/**
 * Enregistrement des scripts et styles
 */
function easytud_scripts() {
    // Styles
    wp_enqueue_style('easytud-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Scripts
    wp_enqueue_script('easytud-navigation', get_template_directory_uri() . '/js/navigation.js', array(), '1.0.0', true);
    
    // Commentaires
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'easytud_scripts');

/**
 * Personnalisation de la longueur des extraits
 */
function easytud_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'easytud_excerpt_length');

/**
 * Personnalisation du texte "Lire la suite"
 */
function easytud_excerpt_more($more) {
    return '... <a class="read-more" href="' . get_permalink() . '">' . __('Lire la suite', 'easytud') . '</a>';
}
add_filter('excerpt_more', 'easytud_excerpt_more');

/**
 * Ajout de classes personnalisées au body
 */
function easytud_body_classes($classes) {
    if (!is_singular()) {
        $classes[] = 'hfeed';
    }
    return $classes;
}
add_filter('body_class', 'easytud_body_classes');

/**
 * Personnalisation du logo
 */
function easytud_custom_logo_setup() {
    $defaults = array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    );
    add_theme_support('custom-logo', $defaults);
}
add_action('after_setup_theme', 'easytud_custom_logo_setup');



