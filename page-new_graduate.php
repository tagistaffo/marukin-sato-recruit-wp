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
		<div class="mv-inr inr">
			<div class="mv-txt-container">
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">New graduate</span><span class="ttl-ja">新卒採用情報</span></h2>
			</div>
		</div>
	</section>

	<article id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</article>

	<div class="newgraduate-main_contents main_contents">

		<?php

		// WP_Query arguments
		$job_args = array(
			'post_type'      => array( 'job' ),
			'posts_per_page' => '999',
			'post_status'    => 'publish',
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'tax_query'      => array(
				array(
					'taxonomy' => 'job_cat',
					'terms'    => '2',
					'field'    => 'term_id',
				),
			),
		);

		// The Query
		$job_query = new WP_Query( $job_args );

		// The Loop
		if ( $job_query->have_posts() ) {

			echo '<ul class="tab-lists">' . "\n";

			while ( $job_query->have_posts() ) {
				$job_query->the_post();

				echo '<li class="tab-item">' . "\n";
				echo '<a href="#requirement-list-' . get_the_ID() . '" class="tab-link tab-link-sales">' . get_the_title() . '</a>' . "\n";
				echo '</li>' . "\n";

			}

			echo '</ul>';

		}

		// Restore original Post Data
		wp_reset_postdata();

		?>
		<div class="newgraduate-main_contents main_contents_inr inr">
			<?php 
			// load lead
			$recruit_lead = get_field('page_lead');		
			?>
			<div class="notes-01"><?php echo $recruit_lead; ?></div>
			<section class="requirements">
				<?php

				// The Loop

				if ( $job_query->have_posts() ) {

					echo '<div class="requirements-heading">' . "\n";
					echo '<h2 class="cmn-heading-01">募集要項</h2>' . "\n";
					echo '</div>' . "\n";

					while ( $job_query->have_posts() ) {
						$job_query->the_post();

						$recruit_content = get_field_object( 'recruit_detail' );

						$recruit_content_val = $recruit_content['value'];

						echo '<section class="requirement-list requirement-list-01" id="requirement-list-' . get_the_ID() . '">' . "\n";
						echo '<div class="requirement-list-heading">' . "\n";
						echo '<h3 class="cmn-heading-02">' . get_the_title() . '</h3>' . "\n";
						echo '</div>' . "\n";
						echo '<p class="requirement-list-description">' . get_field( 'recruit_content' ) . '</p>' . "\n";
						echo '<table class="table-01">' . "\n";
						echo '<tbody>' . "\n";

						foreach ( $recruit_content_val as $recruit_content_key => $recruit_content_row ) {

							$content_object = get_field_object( $recruit_content_key );

							echo '<tr class="table-01-item">' . "\n";
							echo '<th class="table-01-item-heading">' . esc_attr( $content_object['label'] ) . '</th>' . "\n";
							echo '<td class="table-01-item-detail">' . "\n";
							echo $content_object['value'];
							echo '</td>' . "\n";
							echo '</tr>' . "\n";

						}

						echo '</tbody>' . "\n";
						echo '</table>' . "\n";
						echo '<div class="requirement-entry">' . "\n";
						echo '<a href="' . home_url( '/entry/' ) . '?jobid=' . get_the_ID() . '" class="cmn-link-btn-01">エントリー</a>' . "\n";
						echo '</div>' . "\n";
						echo '</section>' . "\n";

					}
				}

				// Restore original Post Data
				wp_reset_postdata();
				?>
			</section>
		</div>
	</div>
</div>
<?php

get_footer();