<?php
/**
 * alentijo_coffee functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package alentijo_coffee
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function alentijo_coffee_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on alentijo_coffee, use a find and replace
		* to change 'alentijo_coffee' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'alentijo_coffee', get_template_directory() . '/languages' );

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
			'menu-1' => esc_html__( 'Primary', 'alentijo_coffee' ),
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
			'alentijo_coffee_custom_background_args',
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
add_action( 'after_setup_theme', 'alentijo_coffee_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function alentijo_coffee_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'alentijo_coffee_content_width', 640 );
}
add_action( 'after_setup_theme', 'alentijo_coffee_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function alentijo_coffee_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'alentijo_coffee' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'alentijo_coffee' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'alentijo_coffee_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function alentijo_coffee_scripts() {
	// wp_enqueue_style( 'boiser_coffee-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'boiser_coffee-style', 'rtl', 'replace' );

	wp_enqueue_style('google-fonts-poppins', 'https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700', false, null);
	wp_enqueue_style('linearicons', get_template_directory_uri() . '/assets/css/linearicons.css', false, null);
	wp_enqueue_style('font-awesome', get_template_directory_uri() . '/assets/css/font-awesome.min.css', false, null);
	wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.css', false, null);
	wp_enqueue_style('magnific-popup', get_template_directory_uri() . '/assets/css/magnific-popup.css', false, null);
	wp_enqueue_style('nice-select', get_template_directory_uri() . '/assets/css/nice-select.css', false, null);
	wp_enqueue_style('animate', get_template_directory_uri() . '/assets/css/animate.min.css', false, null);
	wp_enqueue_style('owl-carousel', get_template_directory_uri() . '/assets/css/owl.carousel.css', false, null);
	wp_enqueue_style('main', get_template_directory_uri() . '/assets/css/main.css', false, null);

	wp_enqueue_script( 'boiser_coffee-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	wp_enqueue_script('jquery-2', get_template_directory_uri() . '/assets/js/vendor/jquery-2.2.4.min.js', array(), null, true);
	wp_enqueue_script('popper', 'https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js', array('jquery'), null, true);
	wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/vendor/bootstrap.min.js', array('jquery', 'popper'), null, true);
	wp_enqueue_script('google-maps', 'https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA', array(), null, true);
	wp_enqueue_script('easing', get_template_directory_uri() . '/assets/js/easing.min.js', array('jquery'), null, true);
	wp_enqueue_script('hoverintent', get_template_directory_uri() . '/assets/js/hoverIntent.js', array('jquery'), null, true);
	wp_enqueue_script('superfish', get_template_directory_uri() . '/assets/js/superfish.min.js', array('jquery'), null, true);
	wp_enqueue_script('ajaxchimp', get_template_directory_uri() . '/assets/js/jquery.ajaxchimp.min.js', array('jquery'), null, true);
	wp_enqueue_script('magnific-popup', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array('jquery'), null, true);
	wp_enqueue_script('owl-carousel', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), null, true);
	wp_enqueue_script('sticky', get_template_directory_uri() . '/assets/js/jquery.sticky.js', array('jquery'), null, true);
	wp_enqueue_script('nice-select', get_template_directory_uri() . '/assets/js/jquery.nice-select.min.js', array('jquery'), null, true);
	wp_enqueue_script('parallax', get_template_directory_uri() . '/assets/js/parallax.min.js', array('jquery'), null, true);
	wp_enqueue_script('waypoints', get_template_directory_uri() . '/assets/js/waypoints.min.js', array('jquery'), null, true);
	wp_enqueue_script('counterup', get_template_directory_uri() . '/assets/js/jquery.counterup.min.js', array('jquery', 'waypoints'), null, true);
	wp_enqueue_script('mail-script', get_template_directory_uri() . '/assets/js/mail-script.js', array('jquery'), null, true);
	wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), null, true);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'alentijo_coffee_scripts' );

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

function coffeeShortCode() {
	ob_start();
	$args = array(
		'post_type'      => 'coffee',   // your CPT name
		'posts_per_page' => -1,          // number of posts to show
		'order'          => 'ASC',      // or ASC
		'orderby'        => 'date'       // sort by date, title, etc.
	);

	$query = new WP_Query($args);

	if ($query->have_posts()) :
		while ($query->have_posts()) : $query->the_post(); ?>
			
			<div class="col-lg-4">
				<div class="single-menu">
				<div class="title-div justify-content-between d-flex">
					<h4><?php the_title() ?></h4>
					<p class="price float-right">$<?php the_field('price') ?></p>
				</div>
				<p>
					<?php the_content() ?>
				</p>
				</div>
			</div>

		<?php endwhile;
		wp_reset_postdata();
	else :
		echo '<p>No products found.</p>';
	endif;
	return ob_get_clean();
}

add_shortcode('coffeeFunction', 'coffeeShortCode');

function difinition() {
	ob_start();
	?>
	<div class="section-top-border">				
		<h3 class="mb-30">Definition</h3>
		<div class="row">
			<div class="col-md-4">
				<div class="single-defination">
					<h4 class="mb-20">Definition 01</h4>
					<p>1</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="single-defination">
					<h4 class="mb-20">Definition 02</h4>
					<p>2</p>
				</div>
			</div>
			<div class="col-md-4">
				<div class="single-defination">
					<h4 class="mb-20">Definition 03</h4>
					<p>3</p>
				</div>
			</div>
		</div>
	</div>
	<?php
	ob_get_contents();
}

add_shortcode('difinitions_name', 'difinition');


