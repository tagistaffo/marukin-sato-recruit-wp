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
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">Mid-career professional</span><span class="ttl-ja">中途採用情報</span></h2>
			</div>
		</div>
	</section>

	<article id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</article>

	<div class="midcareerprofessional-main_contents main_contents">
		<section class="midcareerprofessional-main_contents main_contents_inr inr">

			<section class="flow">
				<div class="flow-heading">
					<h2 class="cmn-heading-01">採用の流れ</h2>
				</div>
				<ol class="flow-diagram">
					<li class="flow-diagram-item">1<br><span>エントリー</span></li>
					<li class="flow-diagram-item flow-diagram-item-02">2<span>個別会社説明</span></li>
					<li class="flow-diagram-item">3<span>面接</span></li>
					<li class="flow-diagram-item flow-diagram-item-last flow-diagram-item-bg-orange">
						4<span>内定</span></li>
				</ol>

				<?php 
			// load lead
			$recruit_lead = get_field('page_lead');		
			?>

				<div class="notes-01"><?php echo $recruit_lead; ?></div>
			</section>

			<section class="opening">
				<div class="opening-heading">
					<h2 class="cmn-heading-01">現在募集中の職種</h2>
				</div>

				<?php
					// load last update
					$latest_jog_args = new WP_Query(
						array(
							'post_type'      => array( 'job' ),
							'post_status'    => 'publish',
							'posts_per_page' => 1,
							'orderby'        => 'modified',
							'order'          => 'DESC',
						)
					);

					echo '<p class="notes-02">' . date_i18n( __( 'Y年n月d日更新', 'basethemme' ), strtotime( $latest_jog_args->posts[0]->post_modified ) ) . '</p>';

					wp_reset_query();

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
									'terms'    => '3',
									'field'    => 'term_id',
								),
							),
						);

						// The Query
						$job_query = new WP_Query( $job_args );

						// The Loop
						if ( $job_query->have_posts() ) {

							echo '<table class="table-02">' . "\n";
							echo '<tbody>' . "\n";

							while ( $job_query->have_posts() ) {
								$job_query->the_post();

								// load location icon

								$location_icon = get_field( 'recruit_location_icon' );

								$icon_class = sprintf( 'table-02-item-heading-bg-%s', $location_icon['value'] );

								echo '<tr class="table-02-item">' . "\n";
								echo '<th class="table-02-item-heading">' . "\n";
								echo '<a href="' . get_permalink() . '"><span class="table-02-item-heading-bg ' . $icon_class . '">' . esc_attr( $location_icon['label'] ) . '</span></a>' . "\n";
								echo '</th>' . "\n";
								echo '<td class="table-02-item-detail"><a href="' . get_permalink() . '">' . get_the_title() . '</a></td>' . "\n";
								echo '</tr>' . "\n";

							}

							echo '</tbody>' . "\n";
							echo '</table>' . "\n";

						} else {
							// no posts found
						}

						// Restore original Post Data
						wp_reset_postdata();

						?>
			</section>
		</section>
	</div>
</div>
<?php
get_footer();