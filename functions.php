<?php
/**
 * basetheme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package basetheme
 */

if ( ! function_exists( 'basetheme_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function basetheme_setup() {

		// remove version from head
		remove_action( 'wp_head', 'wp_generator' );

		/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on basetheme, use a find and replace
		* to change 'basetheme' to the name of your theme in all the template files.
		*/
		load_theme_textdomain( 'basetheme', get_template_directory() . '/languages' );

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
				'menu-1' => esc_html__( 'Primary', 'basetheme' ),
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
			)
		);

		// Set up the WordPress core custom background feature.
		add_theme_support(
			'custom-background',
			apply_filters(
				'basetheme_custom_background_args',
				array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)
			)
		);

		// Add support for editor styles.
		add_theme_support( 'editor-styles' );

		// Enqueue editor styles.
		// add_editor_style( array( '_assets/css/editor-style.css', 'https://fonts.googleapis.com/css?family=Noto+Sans+JP:300,400,500,700&display=swap&subset=japanese' ) );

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

		// javaScriptとcssを読みこませない設定
		// add_filter( 'wpcf7_load_js', '__return_false' );
		// add_filter( 'wpcf7_load_css', '__return_false' );
	}
endif;
add_action( 'after_setup_theme', 'basetheme_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function basetheme_content_width() {
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters( 'basetheme_content_width', 640 );
}
add_action( 'after_setup_theme', 'basetheme_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function basetheme_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'basetheme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'basetheme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'basetheme_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function basetheme_scripts() {
	// wp_enqueue_style( 'basetheme-style', get_stylesheet_uri() );

	wp_enqueue_style( 'google-fonts', '///fonts.googleapis.com/css?family=Inknut+Antiqua:100,200,300,400,500,600,700|Asap+Condensed:400,500,600,700&display=swap' );

	wp_enqueue_style( 'reset-style', get_template_directory_uri() . '/_assets/css/reset.css', array(), '' );
	wp_enqueue_style( 'basic-style', get_template_directory_uri() . '/_assets/css/basic.css', array(), '' );
	wp_enqueue_style( 'slick', get_template_directory_uri() . '/_assets/css/slick.css', array(), '' );
	wp_enqueue_style( 'slick-theme', get_template_directory_uri() . '/_assets/css/slick-theme.css', array(), '' );
	wp_enqueue_style( 'common-style', get_template_directory_uri() . '/_assets/css/common.css', array(), '20221006' );
	wp_enqueue_style( 'style', get_template_directory_uri() . '/_assets/css/style.css', array(), '' );
	wp_enqueue_style( 'mdd', get_template_directory_uri() . '/_assets/css/mdd.css', array(), '' );

	wp_enqueue_style( 'fix', get_template_directory_uri() . '/_assets/css/fix.css', array(), '' );

	// jQueryを登録解除
	wp_deregister_script( 'jquery' );

	wp_register_script( 'jquery', '//ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js', false, '1.11.2', true );
	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'jquery-easing', get_template_directory_uri() . '/_assets/js/jquery.easing.1.3.js', array( 'jquery' ), '1.3', true );
	wp_enqueue_script( 'matchHeight', get_template_directory_uri() . '/_assets/js/jquery.matchHeight.js', array(), '', true );
	wp_enqueue_script( 'slick', get_template_directory_uri() . '/_assets/js/slick.min.js', array(), '', true );

	wp_enqueue_script( 'sp-menu', get_template_directory_uri() . '/_assets/js/sp-menu.js', array(), '', true );
	wp_enqueue_script( 'mdd', get_template_directory_uri() . '/_assets/js/mdd.js', array(), '', true );

	wp_enqueue_script( 'viewport-extra', get_template_directory_uri() . '/_assets/js/viewport-extra.min.js', array(), '', true );

	wp_enqueue_script( 'basic', get_template_directory_uri() . '/_assets/js/basic.js', array( 'viewport-extra' ), '', true );

	wp_enqueue_script( 'entry-form', get_template_directory_uri() . '/_assets/js/entry-form.js', array(), '', true );

	wp_localize_script(
		'entry-form',
		'entry_form_config',
		array(
			'admin_ajax_url' => admin_url( 'admin-ajax.php' ),
			'secure'         => wp_create_nonce( 'entry_form' ),
			'thanks_url'     => get_permalink( 156 ),
		)
	);

	// if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
	// wp_enqueue_script( 'comment-reply' );
	// }
}
add_action( 'wp_enqueue_scripts', 'basetheme_scripts' );


/**
 * basetheme_ga_head
 *
 * @return void
 */
function basetheme_ga_head() {
	echo "<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-MTFHVDW');</script>
	<!-- End Google Tag Manager -->" . "\n";
}
add_action( 'wp_head', 'basetheme_ga_head', 10 );

/**
 * basetheme_login_scripts
 *
 * @return void
 */
function basetheme_login_scripts() {
	// load custom login css
	wp_enqueue_style( 'custom-login', get_template_directory_uri() . '/_assets/css/custom-login.css', array(), '20200114' );

}

add_action( 'login_enqueue_scripts', 'basetheme_login_scripts' );

// load recaptcha js
function load_recaptcha_js() {
	if ( ! is_page( 'entry' ) ) {
		wp_deregister_script( 'google-recaptcha' );
	}
}
add_action( 'wp_enqueue_scripts', 'load_recaptcha_js',100 );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/includes/custom-header.php';

/**
 * include the breadcrumb.
 */
require get_template_directory() . '/includes/breadcrumb.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/includes/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/includes/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/includes/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	include get_template_directory() . '/includes/jetpack.php';
}

/**
 * load cf7 custom
 */

require get_template_directory() . '/includes/custom-cf7.php';


/**
 * load basetheme seo setting
 */

require get_template_directory() . '/includes/seo-setting.php';
