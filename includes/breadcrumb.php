<?php
// WordPress Breadcrumb Function
// This code add into your theme function file.

class basetheme_breadcrumb {

	/**
	 * breadcrumb
	 *
	 * @return  string $breadcrumb_html
	 */
	public static function breadcrumb() {

		global $post;

		$breadcrumb_list = array(
			array(
				'name' => __( 'HOME', 'basetheme' ),
				'url'  => home_url(),
			),
		);

		if ( is_home() && ! is_front_page() ) {

			// $home_ID          = get_option( 'page_for_posts' );
			// $breadcrumb_html .= current_crumb_tag( get_the_permalink( $home_ID ), get_the_title( $home_ID ), $current_microdata );

		} elseif ( is_category() ) {

			$cat = get_queried_object();

			if ( $cat->parent != 0 ) {

				$ancestors = array_reverse( get_ancestors( $cat->cat_ID, 'category' ) );

				foreach ( $ancestors as $ancestor ) {

					$breadcrumb_list[] = array(
						'name' => get_cat_name( $ancestor ),
						'url'  => get_category_link( $ancestor ),
					);

					// $breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_category_link( $ancestor ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_cat_name( $ancestor ) . '</span></a></li>' . $args->delimiter;
				}
			}

			$breadcrumb_list[] = array(
				'name' => single_cat_title( '', false ),
				'url'  => get_category_link( $cat->term_id ),
			);

			// $breadcrumb_html .= current_crumb_tag( get_category_link( $cat->term_id ), single_cat_title( '', false ), $current_microdata );

		} elseif ( is_day() ) {

			$breadcrumb_list[] = array(
				'name' => get_the_time( _x( 'Y', 'yearly archives date format', 'basetheme' ) ),
				'url'  => get_year_link( get_the_time( 'Y' ) ),
			);

			// $breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_year_link( get_the_time( 'Y' ) ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_the_time( 'Y' ) . '年</span></a></li>' . $args->delimiter;

			$breadcrumb_list[] = array(
				'name' => get_the_time( _x( 'F', 'yearly archives date format', 'basetheme' ) ),
				'url'  => get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ),
			);

			// $breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_the_time( 'F' ) . '</span></a></li>' . $args->delimiter;

			$breadcrumb_list[] = array(
				'name' => get_the_time( _x( 'j', 'yearly archives date format', 'basetheme' ) ),
				'url'  => get_day_link( get_the_time( 'Y' ), get_the_time( 'm' ), get_the_time( 'd' ) ),
			);

			// $breadcrumb_html .= current_crumb_tag( get_day_link( get_the_time( 'Y' ), get_the_time( 'm' ), get_the_time( 'd' ) ), get_the_time( 'd' ) . '日', $current_microdata );

		} elseif ( is_month() ) {

			$breadcrumb_list[] = array(
				'name' => get_the_time( _x( 'Y', 'yearly archives date format', 'basetheme' ) ),
				'url'  => get_year_link( get_the_time( 'Y' ) ),
			);

			$breadcrumb_list[] = array(
				'name' => get_the_time( _x( 'F', 'yearly archives date format', 'basetheme' ) ),
				'url'  => get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ),
			);

			// $breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_year_link( get_the_time( 'Y' ) ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_the_time( 'Y' ) . '年</span></a></li>' . $args->delimiter;
			// $breadcrumb_html .= current_crumb_tag( get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ), get_the_time( 'F' ), $current_microdata );

		} elseif ( is_year() ) {

			$breadcrumb_list[] = array(
				'name' => get_the_time( _x( 'Y', 'yearly archives date format', 'basetheme' ) ),
				'url'  => get_year_link( get_the_time( 'Y' ) ),
			);

			// $breadcrumb_html .= current_crumb_tag( get_year_link( get_the_time( 'Y' ) ), get_the_time( 'Y' ) . '年', $current_microdata );

		} elseif ( is_single() && ! is_attachment() ) {

			$single = get_queried_object();

			if ( get_post_type() == 'post' ) {

				if ( get_option( 'page_for_posts' ) ) {

					$page_for_posts = get_option( 'page_for_posts' );
					// $breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_page_link( get_option( 'page_for_posts' ) ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_the_title( get_option( 'page_for_posts' ) ) . '</span></a></li>' . $args->delimiter;

					$breadcrumb_list[] = array(
						'name' => get_the_title( $page_for_posts ),
						'url'  => get_page_link( $page_for_posts ),
					);

				}

				$categories = get_the_category( $post->ID );
				$cat        = $categories[0];

				if ( $cat->parent != 0 ) {

					$ancestors = array_reverse( get_ancestors( $cat->cat_ID, 'category' ) );

					foreach ( $ancestors as $ancestor ) {

						$breadcrumb_list[] = array(
							'name' => get_cat_name( $ancestor ),
							'url'  => get_category_link( $ancestor ),
						);

						// $breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_category_link( $ancestor ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_cat_name( $ancestor ) . '</span></a></li>' . $args->delimiter;
					}
				}

				$breadcrumb_list[] = array(
					'name' => get_the_title( $single->ID ),
					'url'  => get_the_permalink( $single->ID ),
				);

				// $breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_category_link( $cat->cat_ID ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_cat_name( $cat->cat_ID ) . '</span></a></li>' . $args->delimiter;
				// $breadcrumb_html .= current_crumb_tag( get_the_permalink( $single->ID ), get_the_title( $single->ID ), $current_microdata );

			} else {

				$post_type_object = get_post_type_object( get_post_type() );

				$breadcrumb_list[] = array(
					'name' => $post_type_object->label,
					'url'  => get_post_type_archive_link( get_post_type() ),
				);

				$taxonomies    = get_object_taxonomies( get_post_type() );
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

					if ( $terms ) {
						if ( ! $terms || is_wp_error( $terms ) ) {
							$terms = array();
						}

						$terms = array_values( $terms );
						$term  = $terms[0];

						if ( $term->parent != 0 ) {

							$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );

							foreach ( $ancestors as $ancestor ) {

								$breadcrumb_list[] = array(
									'name' => get_term( $ancestor, $term->taxonomy )->name,
									'url'  => get_term_link( $ancestor, $term->taxonomy ),
								);

							}
						}

						$breadcrumb_list[] = array(
							'name' => esc_attr( $term->name ),
							'url'  => get_term_link( $term, $term->taxonomy ),
						);

					}
				}

				$breadcrumb_list[] = array(
					'name' => get_the_title( $single->ID ),
					'url'  => get_the_permalink( $single->ID ),
				);

			}
		} elseif ( is_attachment() ) {

			$attachment = get_queried_object();

			if ( ! empty( $post->post_parent ) ) {

				$breadcrumb_list[] = array(
					'name' => get_the_title( $post->post_parent ),
					'url'  => get_permalink( $post->post_parent ),
				);

				// $breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_permalink( $post->post_parent ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_the_title( $post->post_parent ) . '</span></a></li>' . $args->delimiter;
			}

			// $breadcrumb_html .= current_crumb_tag( get_the_permalink( $attachment->ID ), get_the_title( $attachment->ID ), $current_microdata );

		} elseif ( is_page() ) {

			$page = get_queried_object();

			if ( $post->post_parent ) {

				$ancestors = array_reverse( get_post_ancestors( $post->ID ) );

				foreach ( $ancestors as $ancestor ) {

					$breadcrumb_list[] = array(
						'name' => get_the_title( $ancestor ),
						'url'  => get_permalink( $ancestor ),
					);

				}
			}

			$breadcrumb_list[] = array(
				'name' => get_the_title( $page->ID ),
				'url'  => get_the_permalink( $page->ID ),
			);

		} elseif ( is_search() ) {

			$breadcrumb_list[] = array(
				'name' => sprintf( __( 'Search results for %s', 'basetheme' ), get_search_query() ),
				'url'  => get_search_link(),
			);

		} elseif ( is_tag() ) {

			$tag = get_queried_object();

			$breadcrumb_list[] = array(
				'name' => single_tag_title( '', false ),
				'url'  => get_term_link( $tag->term_id, $tag->taxonomy ),
			);

		} elseif ( is_tax() ) {

			$taxonomy_name    = get_query_var( 'taxonomy' );
			$post_types       = get_taxonomy( $taxonomy_name )->object_type;
			$breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_post_type_archive_link( $post_types[0] ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_post_type_object( $post_types[0] )->label . '</span></a></li>' . $args->delimiter;
			$tax              = get_queried_object();

			if ( $tax->parent != 0 ) {
				$ancestors = array_reverse( get_ancestors( $tax->term_id, $tax->taxonomy ) );
				foreach ( $ancestors as $ancestor ) {
					$breadcrumb_html .= '<li' . $li_microdata . '><a href="' . get_term_link( $ancestor, $tax->taxonomy ) . '"' . $url_microdata . '><span' . $title_microdata . '>' . get_term( $ancestor, $tax->taxonomy )->name . '</span></a></li>' . $args->delimiter;
				}
			}

			$breadcrumb_html .= current_crumb_tag( get_term_link( $tax->term_id, $tax->taxonomy ), single_tag_title( '', false ), $current_microdata );

		} elseif ( is_author() ) {

			$author = get_queried_object();

			$breadcrumb_list[] = array(
				'name' => get_the_author_meta( 'display_name' ),
				'url'  => get_author_posts_url( $author->ID ),
			);

		} elseif ( is_404() ) {

			$breadcrumb_list[] = array(
				'name' => __( '404 Not found', 'basetheme' ),
				'url'  => '',
			);

		} elseif ( is_post_type_archive( get_post_type() ) ) {

			if ( false == get_post_type() ) {

				$post_type_obj = get_queried_object();

				$breadcrumb_list[] = array(
					'name' => esc_attr( $post_type_obj->label ),
					'url'  => '',
				);

			} else {

				$post_type_obj = get_post_type_object( get_post_type() );

				$breadcrumb_list[] = array(
					'name' => esc_attr( $post_type_obj->label ),
					'url'  => get_post_type_archive_link( get_post_type() ),
				);

			}
		} else {

			$breadcrumb_html .= current_crumb_tag( site_url(), wp_title( '', true ), $current_microdata );

		}

		if ( is_paged() ) {

			if ( 'post' == get_post_type() ) {

				$breadcrumb_list[] = array(
					'name' => sprintf( __( '%s page', 'basetheme' ) ),
					'url'  => get_pagenum_link( get_query_var( 'paged' ) ),
				);

			} elseif ( 'page' == get_post_type() ) {

				$breadcrumb_list[] = array(
					'name' => sprintf( __( '%s page', 'basetheme' ) ),
					'url'  => get_pagenum_link( get_query_var( 'paged' ) ),
				);

			}
		}

		$breadcrumb_list = apply_filters( 'basetheme_breadcrumb_list', $breadcrumb_list );

		if ( $breadcrumb_list ) {

			$breadcrumb_html = '<ol itemscope itemtype="http://schema.org/BreadcrumbList">' . "\n";

			foreach ( $breadcrumb_list as $breadcrumb_list_key => $breadcrumb_list_row ) {

				$breadcrumb_html .= '<li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">' . "\n";

				if ( $breadcrumb_list_row === end( $breadcrumb_list ) ) {

					$breadcrumb_html .= '<span itemprop="name">' . $breadcrumb_list_row['name'] . '</span>' . "\n";

				} else {

					$breadcrumb_html .= '<a itemprop="item" href="' . $breadcrumb_list_row['url'] . '">' . "\n";
					$breadcrumb_html .= '<span itemprop="name">' . $breadcrumb_list_row['name'] . '</span>' . "\n";
					$breadcrumb_html .= '</a>' . "\n";
				}

				$breadcrumb_html .= '<meta itemprop="position" content="' . ( $breadcrumb_list_key + 1 ) . '" />' . "\n";

				$breadcrumb_html .= '</li>' . "\n";

			}

			$breadcrumb_html .= '</ol>' . "\n";

		}

		$breadcrumb_html = apply_filters( 'basetheme_breadcrumb_list_html', $breadcrumb_html );

		return $breadcrumb_html;
	}

}