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
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">Welfare</span><span class="ttl-ja">制度・福利厚生</span></h2>
			</div>
		</div>
	</section>
	<article id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</article>
	<div class="welfare-top-main_contents main_contents">
		<div class="welfare-top-main_contents main_contents_inr inr">
			<?php
			while ( have_posts() ) :
				the_post();

				// load internal events
				$internal_events = get_field( 'internal_events' );

				?>
			<section class="welfare-event">
				<div class="welfare-event-heading">
					<h2 class="cmn-heading-01">社内イベント</h2>
				</div>
				<ul class="welfare-event-lists card-02-lists">
					<li class="welfare-event-item  card-02-item">
						<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/welfare/welfare-img-01.jpg" alt="新年総会"></figure>
						<h2 class="card-02-heading matchHeight">新年総会</h2>
						<p class="card-02-detail"><?php echo $internal_events['event_newyear']; ?></p>
					</li>

					<li class="welfare-event-item  card-02-item">
						<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/welfare/welfare-img-02.jpg" alt="欽友会"></figure>
						<h2 class="card-02-heading matchHeight">欽友会</h2>
						<p class="card-02-detail"><?php echo $internal_events['event_kinyu']; ?></p>
					</li>

					<li class="welfare-event-item  card-02-item">
						<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/welfare/welfare-img-03.jpg" alt="忘年会"></figure>
						<h2 class="card-02-heading matchHeight">忘年会</h2>
						<p class="card-02-detail"><?php echo $internal_events['event_year_end']; ?></p>
					</li>
				</ul>
			</section>
			<section class="welfare-evaluate">
				<div class="welfare-evaluate-heading">
					<h2 class="cmn-heading-01">評価・制度など</h2>
				</div>
				<?php
				// load internal events
				$rating_system = get_field( 'rating_system' );
				?>
				<ul class="welfare-evaluate-lists card-02-lists">
					<li class="welfare-evaluate-item  card-02-item">
						<div class="card-02-thumbnail">
							<figure><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/welfare/welfare-icn-01.png" alt="人事制度"></figure>
						</div>
						<h2 class="card-02-heading matchHeight">人事制度</h2>
						<p class="card-02-detail"><?php echo $rating_system['system_human']; ?></p>
					</li>

					<li class="welfare-evaluate-item  card-02-item">
						<div class="card-02-thumbnail">
							<figure><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/welfare/welfare-icn-02.png" alt="評価制度"></figure>
						</div>
						<h2 class="card-02-heading matchHeight">評価制度</h2>
						<p class="card-02-detail"><?php echo $rating_system['system_evaluation']; ?></p>
					</li>

					<li class="welfare-evaluate-item  card-02-item">
						<div class="card-02-thumbnail">
							<figure><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/welfare/welfare-icn-03.png" alt="教育制度"></figure>
						</div>
						<h2 class="card-02-heading matchHeight">教育制度</h2>
						<p class="card-02-detail"><?php echo $rating_system['system_education']; ?></p>
					</li>
				</ul>
			</section>
			<?php
			endwhile; // End of the loop.
			?>
		</div>
	</div>
</div>
<?php

get_footer();