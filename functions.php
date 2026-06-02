<?php
/**
 * Studio60 Challenge functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Studio60_Challenge
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.9' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function studio60_challenge_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Studio60 Challenge, use a find and replace
		* to change 'studio60-challenge' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'studio60-challenge', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'studio60-challenge' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'studio60_challenge_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'studio60_challenge_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function studio60_challenge_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'studio60_challenge_content_width', 640 );
}
add_action( 'after_setup_theme', 'studio60_challenge_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function studio60_challenge_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'studio60-challenge' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'studio60-challenge' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'studio60_challenge_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function studio60_challenge_scripts() {
	wp_enqueue_style( 'studio60-challenge-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'studio60-challenge-style', 'rtl', 'replace' );

	wp_enqueue_script( 'studio60-challenge-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'studio60_challenge_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

// Création des Custom Post Types pour Studio60
add_action( 'init', 'studio60_register_custom_post_types' );

/**
 * Register and retrieve theme strings for WPML String Translation.
 */
function studio60_translate_theme_string( $name, $value ) {
	if ( has_filter( 'wpml_translate_single_string' ) ) {
		return apply_filters( 'wpml_translate_single_string', $value, 'Studio60 Challenge', $name );
	}

	return $value;
}

function studio60_get_featured_image_id( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( ! $post_id ) {
		return 0;
	}

	$thumbnail_id = get_post_thumbnail_id( $post_id );

	if ( $thumbnail_id ) {
		return $thumbnail_id;
	}

	$post_type = get_post_type( $post_id );

	if ( ! $post_type || ! has_filter( 'wpml_element_trid' ) || ! has_filter( 'wpml_get_element_translations' ) ) {
		return 0;
	}

	$element_type = 'post_' . $post_type;
	$trid         = apply_filters( 'wpml_element_trid', null, $post_id, $element_type );

	if ( ! $trid ) {
		return 0;
	}

	$translations = apply_filters( 'wpml_get_element_translations', null, $trid, $element_type );

	if ( empty( $translations ) || ! is_array( $translations ) ) {
		return 0;
	}

	foreach ( $translations as $translation ) {
		if ( empty( $translation->element_id ) || (int) $translation->element_id === (int) $post_id ) {
			continue;
		}

		$translated_thumbnail_id = get_post_thumbnail_id( $translation->element_id );

		if ( $translated_thumbnail_id ) {
			return $translated_thumbnail_id;
		}
	}

	return 0;
}

function studio60_register_wpml_theme_strings() {
	if ( ! has_action( 'wpml_register_single_string' ) ) {
		return;
	}

	$strings = array(
		'hero_subtitle_fallback'     => 'Studio60 conçoit des expériences digitales claires, rapides et adaptées aux besoins des marques.',
		'hero_button_fallback'       => 'Découvrir nos services',
		'about_text_fallback'        => 'Studio60 accompagne ses clients dans la création de sites web, d’identités digitales et de solutions WordPress robustes.',
		'section_about_title'        => 'À propos de Studio60',
		'section_services_title'     => 'Nos Services',
		'section_projects_title'     => 'Nos Réalisations',
		'section_contact_title'      => 'Contactez-nous',
		'footer_rights'              => 'Tous droits réservés.',
		'empty_services'             => 'Aucun service n’est encore publié.',
		'empty_projects'             => 'Aucun projet n’est encore publié.',
		'project_tech_label'         => 'Tech:',
		'project_link_label'         => 'Voir le projet',
		'service_link_label'         => 'Voir le service',
		'gravity_form_fallback_text' => 'Ajoutez un formulaire Gravity Forms dans le contenu de la page Accueil.',
	);

	foreach ( $strings as $name => $value ) {
		do_action( 'wpml_register_single_string', 'Studio60 Challenge', $name, $value );
	}
}
add_action( 'init', 'studio60_register_wpml_theme_strings' );

function studio60_register_custom_post_types() {
    
    // CPT : Services
    register_post_type( 'service', array(
        'labels'      => array(
            'name'          => 'Services',
            'singular_name' => 'Service',
            'menu_name'     => 'Services',
            'all_items'     => 'Tous les services',
            'add_new_item'  => 'Ajouter un service',
        ),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-hammer',
        'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'     => array( 'slug' => 'services' ),
    ));

    // CPT : Projets
    register_post_type( 'projet', array(
        'labels'      => array(
            'name'          => 'Projets',
            'singular_name' => 'Projet',
            'menu_name'     => 'Projets',
            'all_items'     => 'Tous les projets',
            'add_new_item'  => 'Ajouter un projet',
        ),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-portfolio',
        'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'     => array( 'slug' => 'projets' ),
    ));
}
