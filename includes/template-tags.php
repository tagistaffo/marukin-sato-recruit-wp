<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package basetheme
 */

if ( ! function_exists( 'basetheme_posted_on' ) ) :

	/**
	 * basetheme_posted_on
	 *
	 * Prints HTML with meta information for the current post-date/time.
	 *
	 * @return  string
	 */
	function basetheme_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		// $posted_on = sprintf(
			/*
			 translators: %s: post date. */
		// esc_html_x( 'Posted on %s', 'post date', 'basetheme' ),
		// $time_string
		// );

		$posted_on = $time_string;

		return '<span class="posted-on">' . $posted_on . '</span>'; // WPCS: XSS OK.

	}

endif;

if ( ! function_exists( 'basetheme_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function basetheme_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'basetheme' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // WPCS: XSS OK.

	}
endif;

if ( ! function_exists( 'basetheme_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function basetheme_entry_footer() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( esc_html__( ', ', 'basetheme' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'basetheme' ) . '</span>', $categories_list ); // WPCS: XSS OK.
			}

			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'basetheme' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'basetheme' ) . '</span>', $tags_list ); // WPCS: XSS OK.
			}
		}

		if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				sprintf(
					wp_kses(
						/* translators: %s: post title */
						__( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'basetheme' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					get_the_title()
				)
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'basetheme' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				get_the_title()
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
endif;

if ( ! function_exists( 'basetheme_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function basetheme_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>
<div class="post-thumbnail">
	<?php the_post_thumbnail(); ?>
</div><!-- .post-thumbnail -->

<?php else : ?>

<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
	<?php
			the_post_thumbnail(
				'post-thumbnail',
				array(
					'alt' => the_title_attribute(
						array(
							'echo' => false,
						)
					),
				)
			);
	?>
</a>

<?php
		endif; // End is_singular().
	}
endif;



if ( ! function_exists( 'basetheme_page_navi' ) ) {

	/**
	 * basetheme_page_navi description
	 *
	 * @param   array $wp_query
	 * @param   int   $range
	 *
	 * @return  string
	 */
	function basetheme_page_navi( $wp_query, $range = 2 ) {

		// display page
		$showitems = ( $range * 2 ) + 1;

		$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;

		// get all pages
		$pages = ( $wp_query->max_num_pages ) ? $wp_query->max_num_pages : 1;

		if ( 1 != $pages ) {
			?>
<div class="pagination">
	<ul class="pagination">
		<?php
			// Prev：現在のページ値が１より大きい場合は表示
			if ( $paged > 1 ) {
				?>
		<li class="prev">
			<a href="<?php echo get_pagenum_link( $paged - 1, false ); ?>">
				<svg version="1.1" id="news_prev_arrow" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 22 4.9" style="enable-background:new 0 0 22 4.9;" xml:space="preserve">
					<path id="news_prev_arrow_shape" style="fill-rule:evenodd;clip-rule:evenodd;" d="M5,4.9h17v-1H5V4.9z M0,4.9L5,0v4.9H0z" />
				</svg>
			</a>
		</li>
		<?php
			}

			for ( $i = 1; $i <= $pages; $i++ ) {
				if ( 1 != $pages && ( ! ( $i >= $paged + $range + 1 || $i <= $paged - $range - 1 ) || $pages <= $showitems ) ) {

					// 三項演算子での条件分岐

					if ( $paged == $i ) {
						?>
		<li class="active">
			<span class="current"><?php echo sprintf( '%02d', $i ); ?></span>
		</li>
		<?php } else { ?>
		<li>
			<a href="<?php echo get_pagenum_link( $i ); ?>"><?php echo sprintf( '%02d', $i ); ?></a>
		</li>
		<?php
		}
				}
			}
			// Next：総ページ数より現在のページ値が小さい場合は表示
			if ( $paged < $pages ) {
				?>
		<li class="next">
			<a href="<?php echo get_pagenum_link( $paged + 1 ); ?>">
				<svg version="1.1" id="news_next_arrow" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 22 4.9" style="enable-background:new 0 0 22 4.9;" xml:space="preserve">
					<path id="news_next_arrow_shape" style="fill-rule:evenodd;clip-rule:evenodd;" d="M17,4.9H0v-1h17V4.9z M22,4.9L17,0v4.9H22z" />
				</svg>
			</a>
		</li>
		<?php } ?>
	</ul>
</div>
<?php
		}

	}
}



/**
 * besetheme_body_class_names
 *
 * @param   array $classes
 *
 * @return  array $classes
 */

function besetheme_body_class_names( $classes ) {

	global $post;

	if ( is_front_page() ) {

	} elseif ( is_page() && $post->post_parent != '44' ) {

		switch ( $post->post_name ) {

			case 'message':
				$classes[] = 'MessageTop';
				break;

			case 'job_introduction':
				$classes[] = 'jobintroduction-top';
				break;

			case 'welfare':
				$classes[] = 'welfare-top';
				break;

			case 'interview-top':
				$classes[] = 'interview-top';
				break;

			case 'mid_career_professional':
				$classes[] = 'midcareerprofessional';
				break;

			case 'new_graduate':
				$classes[] = 'new-graduate';
				break;

			case 'entry':
				$classes[] = 'entry';
				break;

			case 'thanks':
				$classes[] = 'entry_thanks';
				break;

			// default:

		}
	} elseif ( is_page() && $post->post_parent == '44' ) {

		$classes[] = 'interview-list';

	} elseif ( is_singular( 'job' ) && is_single() ) {

		$classes[] = 'midCareerprofessional_each';

	}

	// return the $classes array
	return $classes;

}

add_filter( 'body_class', 'besetheme_body_class_names' );


/**
 * besetheme_body_id
 *
 * @return  $body_id string
 */
function besetheme_body_id() {

	global $post;

	if ( is_front_page() ) {

		$body_id_name = 'RecruitTop';

	} elseif ( is_page() && $post->post_parent != '44' ) {

		switch ( $post->post_name ) {

			case 'message':
				$body_id_name = 'MessageTop';
				break;

			case 'job_introduction':
				$body_id_name = 'JobintroductionTop';
				break;

			case 'welfare':
				$body_id_name = 'WelfareTop';
				break;

			case 'interview':
				$body_id_name = 'InterviewTop';
				break;

			case 'mid_career_professional':
				$body_id_name = 'MidCareerProfessional';
				break;

			case 'new_graduate':
				$body_id_name = 'NewGraduate';
				break;

			case 'entry':
				$body_id_name = 'Entry';
				break;

			case 'thanks':
				$body_id_name = 'EntryThanks';
				break;

			default:
				$body_id_name = esc_attr( $post->post_name );
		}
	} elseif ( is_page() && $post->post_parent == '44' ) {

		$body_id_name = 'Interview-list';

	} elseif ( is_post_type_archive( 'post' ) || is_category() ) {

		$body_id_name = 'topics';

	} elseif ( is_singular( 'job' ) && is_single() ) {

		$body_id_name = 'MidCareerProfessional_each';

	}

	if ( $body_id_name ) {

		$body_id = 'id="' . esc_attr( $body_id_name ) . '"';

		return $body_id;

	}

}