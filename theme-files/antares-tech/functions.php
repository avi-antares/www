<?php
/**
 * Antares Tech child theme – matches www.antares-tech.com live design
 */

/**
 * Enqueue styles – match live site assets
 */
function antares_tech_enqueue_styles() {
	$live = 'https://antares-tech.com/wp-content/themes/antares-tech';
	$version = wp_get_theme()->get( 'Version' );

	// Live site fonts
	wp_enqueue_style( 'antares-playfair', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;900&display=swap', [], null );
	wp_enqueue_style( 'antares-poppins', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap', [], null );
	wp_enqueue_style( 'antares-roboto', 'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap', [], null );

	// Live site theme assets (Bootstrap, custom, responsive)
	wp_enqueue_style( 'antares-fontawesome', $live . '/css/font-awesome.css', [], null );
	wp_enqueue_style( 'antares-bootstrap', $live . '/css/bootstrap.css', [], null );
	wp_enqueue_style( 'antares-animate', $live . '/css/animate.css', [], null );
	wp_enqueue_style( 'antares-easy-tabs', $live . '/css/easy-responsive-tabs.css', [], null );
	wp_enqueue_style( 'antares-fancybox', $live . '/css/jquery.fancybox.css', [], null );
	wp_enqueue_style( 'antares-p-home', $live . '/css/p-home.css', [], null );
	wp_enqueue_style( 'antares-swiper', $live . '/css/swiper.css', [], null );
	wp_enqueue_style( 'antares-custom', $live . '/css/custom.css', [], null );
	wp_enqueue_style( 'antares-responsive', $live . '/css/responsive.css', [], null );

	// Our overrides for any local adjustments
	wp_enqueue_style( 'antares-tech-style', get_stylesheet_directory_uri() . '/style.css', [ 'antares-custom' ], $version );
}
add_action( 'wp_enqueue_scripts', 'antares_tech_enqueue_styles', 10 );

/**
 * Enqueue scripts
 */
function antares_tech_enqueue_scripts() {
	$live = 'https://antares-tech.com/wp-content/themes/antares-tech';
	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'antares-swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', [], '8', true );
	if ( is_front_page() ) {
		wp_enqueue_script( 'antares-home', get_stylesheet_directory_uri() . '/assets/js/home.js', [ 'antares-swiper-js' ], $version, true );
	}
}
add_action( 'wp_enqueue_scripts', 'antares_tech_enqueue_scripts', 15 );

/**
 * Register custom post types
 */
function antares_tech_register_post_types() {
	register_post_type( 'project', [
		'labels' => [
			'name' => 'Projects',
			'singular_name' => 'Project',
			'add_new' => 'Add New Project',
			'add_new_item' => 'Add New Project',
			'edit_item' => 'Edit Project',
		],
		'public' => true,
		'has_archive' => false,
		'show_in_menu' => true,
		'supports' => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
		'menu_icon' => 'dashicons-portfolio',
		'rewrite' => [ 'slug' => 'project' ],
		'menu_position' => 5,
		'show_in_rest' => true,
	] );

	register_post_type( 'craft', [
		'labels' => [
			'name' => 'Crafts',
			'singular_name' => 'Craft',
			'add_new' => 'Add New Craft',
		],
		'public' => false,
		'show_ui' => true,
		'show_in_menu' => true,
		'supports' => [ 'title', 'editor', 'thumbnail' ],
		'menu_icon' => 'dashicons-editor-ul',
		'menu_position' => 6,
		'show_in_rest' => true,
	] );

	register_post_type( 'service', [
		'labels' => [
			'name' => 'Services',
			'singular_name' => 'Service',
		],
		'public' => false,
		'show_ui' => true,
		'show_in_menu' => true,
		'supports' => [ 'title', 'editor' ],
		'menu_icon' => 'dashicons-admin-tools',
		'menu_position' => 7,
		'show_in_rest' => true,
	] );

	register_post_type( 'leadership', [
		'labels' => [
			'name' => 'Leadership',
			'singular_name' => 'Leader',
		],
		'public' => false,
		'show_ui' => true,
		'show_in_menu' => true,
		'supports' => [ 'title', 'thumbnail' ],
		'menu_icon' => 'dashicons-groups',
		'menu_position' => 8,
		'show_in_rest' => true,
	] );

	register_post_type( 'testimonial', [
		'labels' => [
			'name' => 'Testimonials',
			'singular_name' => 'Testimonial',
		],
		'public' => false,
		'show_ui' => true,
		'show_in_menu' => true,
		'supports' => [ 'title', 'editor' ],
		'menu_icon' => 'dashicons-format-quote',
		'menu_position' => 9,
		'show_in_rest' => true,
	] );
}
add_action( 'init', 'antares_tech_register_post_types' );

/**
 * Register project category taxonomy
 */
function antares_tech_register_taxonomies() {
	register_taxonomy( 'project_category', 'project', [
		'labels' => [
			'name' => 'Project Categories',
			'singular_name' => 'Project Category',
		],
		'hierarchical' => true,
		'show_ui' => true,
		'show_in_rest' => true,
		'rewrite' => [ 'slug' => 'project-category' ],
	] );
}
add_action( 'init', 'antares_tech_register_taxonomies' );

/**
 * Leadership role meta
 */
function antares_tech_add_leadership_meta() {
	add_meta_box(
		'antares_leader_role',
		'Role / Title',
		function ( $post ) {
			$role = get_post_meta( $post->ID, '_antares_leader_role', true );
			echo '<input type="text" name="antares_leader_role" value="' . esc_attr( $role ) . '" class="widefat" placeholder="e.g. CEO">';
		},
		'leadership',
		'normal'
	);
}
add_action( 'add_meta_boxes', 'antares_tech_add_leadership_meta' );

function antares_tech_save_leadership_meta( $post_id ) {
	if ( isset( $_POST['antares_leader_role'] ) ) {
		update_post_meta( $post_id, '_antares_leader_role', sanitize_text_field( $_POST['antares_leader_role'] ) );
	}
}
add_action( 'save_post_leadership', 'antares_tech_save_leadership_meta' );

function antares_tech_activation() {
	antares_tech_register_post_types();
	antares_tech_register_taxonomies();
	flush_rewrite_rules();
	$terms = [ 'webrtc' => 'WebRTC', 'web' => 'Web', 'mobile' => 'Mobile' ];
	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'project_category' ) ) {
			wp_insert_term( $name, 'project_category', [ 'slug' => $slug ] );
		}
	}
}
add_action( 'after_switch_theme', 'antares_tech_activation' );
