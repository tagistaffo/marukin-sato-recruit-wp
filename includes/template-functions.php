<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package basetheme
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function basetheme_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'basetheme_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function basetheme_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'basetheme_pingback_header' );

/**
 * basetheme_title_filter
 *
 * @param   string $title
 *
 * @return  string $title
 */
function basetheme_title_filter( $title ) {

	$title['site'] = '採用情報 | 株式会社マルキンサトー';

	if ( is_front_page() || is_home() ) {

		unset( $title['tagline'] );
		// $title = get_bloginfo( 'name', 'display' );

		$title['title'] = '';

	}

	if ( is_page() ) {

		global $post;

		if ( $post->post_parent ) {

			$title['title'] .= ' | ' . esc_attr( get_the_title( $post->post_parent ) );

		}
	}

	if ( is_singular( 'job' ) && is_single() ) {

		$taxonomies = get_object_taxonomies( get_post_type() );

		$category_term = '';

		foreach ( $taxonomies as $taxonomy ) {
			$taxonomy_obj = get_taxonomy( $taxonomy );
			if ( true == $taxonomy_obj->hierarchical ) {
				$category_term = $taxonomy_obj;
				break;
			}
		}

		if ( $category_term ) {

			$terms = get_the_terms( $post->ID, $category_term->name );

			if ( $terms[0]->term_id == 3 ) {

				$title['title'] .= ' | ' . '中途採用情報';
			}
		}
	}

	return $title;

}

add_filter( 'document_title_parts', 'basetheme_title_filter', 10, 1 );

/**
 * basetheme_title_separator
 *
 * @param   string $sep
 *
 * @return  string  $sep
 */

function basetheme_title_separator( $sep ) {

	$sep = '|';

	return $sep;

}

add_filter( 'document_title_separator', 'basetheme_title_separator', 10, 1 );

/**
 * basetheme_remove_menus
 *
 * @return  void
 */
function basetheme_remove_menus() {

	if ( ! current_user_can( 'administrator' ) ) { // 管理者ではない場合

		remove_menu_page( 'tools.php' );
		remove_menu_page( 'edit.php?post_type=page' );
	}

	// remove menu comment
	remove_menu_page( 'edit-comments.php' );

}

add_action( 'admin_menu', 'basetheme_remove_menus' );

/**
 * basetheme_admin_bar_render
 *
 * @return  void
 */
function basetheme_admin_bar_render() {

	global $wp_admin_bar;

	$wp_admin_bar->remove_menu( 'wp-logo' );

	// remove admin bar comments
	$wp_admin_bar->remove_menu( 'comments' );

}

add_action( 'wp_before_admin_bar_render', 'basetheme_admin_bar_render' );


/**
 * basetheme_post_labels
 *
 * @param   array $labels
 *
 * @return  array $labels
 */
function basetheme_post_labels( $labels ) {

	$labels->name          = __( 'Topix', 'basetheme' );
	$labels->singular_name = __( 'Topix', 'basetheme' );

	$labels->menu_name      = __( 'Topix', 'basetheme' );
	$labels->name_admin_bar = __( 'Topix', 'basetheme' );

	return $labels;

}

add_filter( 'post_type_labels_post', 'basetheme_post_labels' );

/**
 * basetheme_remove_post_type_support
 *
 * @return  void
 */
function basetheme_remove_post_type_support() {

	remove_post_type_support( 'post', 'thumbnail' );
	remove_post_type_support( 'post', 'excerpt' );
	remove_post_type_support( 'post', 'comments' );

	remove_post_type_support( 'page', 'thumbnail' );
	remove_post_type_support( 'page', 'excerpt' );
	remove_post_type_support( 'page', 'comments' );

}
add_action( 'init', 'basetheme_remove_post_type_support' );

/**
 * basetheme_remove_metabox
 *
 * @return  void
 */
function basetheme_remove_metabox() {

	if ( ! current_user_can( 'delete_others_pages' ) ) {

		remove_meta_box( 'pageparentdiv', 'page', 'side' );
		remove_meta_box( 'slugdiv', 'page', 'normal' );
		remove_meta_box( 'authordiv', 'page', 'normal' );

	}

}

add_action( 'admin_menu', 'basetheme_remove_metabox' );

/**
 * basetheme_remove_dashboard_widgets
 *
 * @return  void
 */
function basetheme_remove_dashboard_widgets() {

	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );
	remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );

}

add_action( 'wp_dashboard_setup', 'basetheme_remove_dashboard_widgets' );


/**
 * ac_filter_column_value
 *
 * @param   string    $value
 * @param   int       $id
 * @param   AC\Column $column
 *
 * @return  string    $value
 */
function ac_filter_column_value( $value, $id, $column ) {

	if ( $column instanceof AC\Column\CustomField ) {

		$meta_key = $column->get_meta_key(); // This gets the ACF field key

		if ( 'recruit_location_icon' == $meta_key ) {

			$get_value = get_field( $meta_key, $id );

			// Alter the display $value
			$value = esc_attr( $get_value['label'] );

		}

		$value = esc_attr( $get_value['label'] );

	}

	return $value;

}
// add_filter( 'ac/column/value', 'ac_filter_column_value', 99, 3 );

/**
 * basetheme_admin_hidden_css
 *
 * @return  void
 */
function basetheme_admin_hidden_css() {

	if ( ! current_user_can( 'administrator' ) ) {

		echo '<style>';
		echo 'body.post-type-page a.page-title-action {display: none;}';
		echo '</style>';

	}

}
add_action( 'admin_enqueue_scripts', 'basetheme_admin_hidden_css' );


add_filter( 'basetheme_breadcrumb_list', 'custom_basetheme_breadcrumb', 11, 1 );

function custom_basetheme_breadcrumb( $breadcrumb ) {

	// $breadcrumb;

	if ( is_singular( 'job' ) && is_single() ) {

		$breadcrumb = array(
			array(
				'name' => __( 'HOME', 'basetheme' ),
				'url'  => home_url(),
			),
			array(
				'name' => get_the_title( 62 ),
				'url'  => get_permalink( 62 ),
			),
			array(
				'name' => get_the_title(),
				'url'  => get_permalink(),
			),
		);
	}

	return $breadcrumb;

}

/**
 * remove_wp_nodes
 *
 * @return  void
 */

function remove_wp_nodes() {

	global $wp_admin_bar;

	$all_nodes = $wp_admin_bar->get_nodes();

	$wp_admin_bar->remove_node( 'edit-profile' ); // プロフィール編集
	$wp_admin_bar->remove_node( 'user-info' ); // ユーザー

}

add_action( 'admin_bar_menu', 'remove_wp_nodes', 999 );

/**
 * modify_profile_url_wpse_94075
 *
 * @param   string $url
 * @param   int    $user_id
 * @param   string $scheme
 *
 * @return  strintg $url
 */
function modify_profile_url_wpse_94075( $url, $user_id, $scheme ) {
	 // Makes the link to http://example.com/custom-profile
	if ( ! current_user_can( 'administrator' ) ) {

		$url = '#';

	}

	return $url;
}

add_filter( 'edit_profile_url', 'modify_profile_url_wpse_94075', 10, 3 );


/**
 * basetheme_update_message_admin_only
 *
 * @return  [type]  [return description]
 */

function basetheme_update_message_admin_only() {

	if ( ! current_user_can( 'administrator' ) ) {

		add_filter( 'pre_site_transient_update_core', '__return_zero' );
		remove_action( 'wp_version_check', 'wp_version_check' );
		remove_action( 'admin_init', '_maybe_update_core' );

	}
}
add_action( 'admin_init', 'basetheme_update_message_admin_only' );