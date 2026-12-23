<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package basetheme
 */

get_header();
?>
<div class="main-inr">
	<section class="mv">
		<div class="mv-inr">
			<div class="mv-txt-container">
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">Entry</span><span class="ttl-ja">エントリー</span></h2>
			</div>
		</div>
	</section>

	<article id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</article>

	<?php

	$job_cats = get_terms(
		'job_cat',
		array(
			'orderby' => 'id',
			'order'   => 'DESC',
		)
	);

	$active_job = filter_input( INPUT_GET, 'jobid' );

	$active_cat = wp_get_post_terms( $active_job, 'job_cat' );

	$active_job_id[ $active_cat[0]->term_id ] = $active_job;

			// WP_Query arguments
	$job_args = array(
		'post_type'      => array( 'job' ),
		'posts_per_page' => '999',
		'post_status'    => 'publish',
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	);

	$job_list_details = array();

	foreach ( $job_cats as $job_cat ) {

		$job_args['tax_query'] = array(
			array(
				'taxonomy' => 'job_cat',
				'terms'    => $job_cat->term_id,
				'field'    => 'term_id',
			),
		);

		// The Query
		$job_query = new WP_Query( $job_args );

		// The Loop
		if ( $job_query->have_posts() ) {

			while ( $job_query->have_posts() ) {
				$job_query->the_post();

				if ( $job_query->current_post == 0 ) {

					$active_class = ' active';

				} else {

					$active_class = '';

				}

				$job_list_details[ $job_cat->term_id ][] = array(
					'id'    => get_the_ID(),
					'title' => get_the_title(),
				);

			}
		}
	}

	?>

	<h2 class="main_contents_lead">
		<?php echo ( $job_list_details ) ? '以下のフォームよりご応募ください。' : '現在、募集しておりません。'; ?>
	</h2>

	<div class="entry-main_contents main_contents">
		<div class="entry-main_contents main_contents_inr inr">
			<!-- タブメニューactiveクラスに、クリック済のデザインを設定したcssを指定 -->
			<?php

			if ( $job_cats ) {

				echo '<ul id="job_cat">';

				foreach ( $job_cats as $job_cat ) {

					if ( $active_job ) {

						$active_class = ( $job_cat->term_id == $active_cat[0]->term_id ) ? ' select' : '';

					} else {

						$active_class = ( $job_cat === reset( $job_cats ) ) ? ' select' : '';

					}

					echo '<li>';
					echo '<a href="' . get_permalink() . '#job-cat-' . $job_cat->term_id . '" class="tab-cat ' . $active_class . '" data-job-cat="' . $job_cat->term_id . '">';
					echo esc_attr( $job_cat->name );
					echo '</a>';
					echo '</li>';
				}

				echo '</ul>';

			}

			foreach ( $job_list_details as $key => $job_list_detail_row ) {

				if ( $active_cat[0]->term_id ) {

					$tab_display = ( $active_cat[0]->term_id == $key ) ? 'show' : 'hide';

				} else {

					$tab_display = ( $key == 3 ) ? 'show' : 'hide';

				}

				echo '<ul id="job-lists-' . $key . '" class="tab-job-lists tab-lists inr" data-tab="' . $tab_display . '">' . "\n";

				$content = '';

				foreach ( $job_list_detail_row as $job_list_detail ) {

					if ( $active_job_id[ $key ] ) {

						if ( $job_list_detail['id'] == $active_job_id[ $key ] ) {

							$active_class = ' active';
							$content      = get_field( 'recruit_content', $job_list_detail['id'] );

						} else {

							$active_class = '';

						}
					} else {

						if ( $job_list_detail === reset( $job_list_detail_row ) ) {

							$active_class = ' active';

							$content = get_field( 'recruit_content', $job_list_detail['id'] );

						} else {

							$active_class = '';

						}
					}

					echo '<li class="tab-item' . $active_class . '">' . "\n";
					echo '<a href="#tab' . $job_list_detail['id'] . '" data-job-id="' . $job_list_detail['id'] . '" class="tab-link">' . $job_list_detail['title'] . '</a>' . "\n";
					echo '</li>' . "\n";

				}

				echo '</ul>' . "\n";
				echo '<p id="job_desctiption_' . $key . '" class="job_description">' . $content . '</p>';

			}
			?>
			<!-- コンテンツ全体を非表示にし、showクラスが付いたコンテンツのみ表示 -->
			<div class="area">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
				<section class="show">
					<div class="form_box inr">
						<?php

						if ( $job_list_details ) {

							the_content();

						}
						?>
					</div>
				</section><!-- /section.show -->
			</div><!-- /.area -->
		</div><!-- /.entry-main_contents.main_contents_inr.inr -->
	</div>
	<?php

	endwhile; // End of the loop.
				?>
</div>
<?php
get_footer();