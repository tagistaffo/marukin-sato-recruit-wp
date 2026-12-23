<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package basetheme
 */

get_header();
?>
<div class="main-inr">
	<section class="mv">
		<div class="mv-inr">
			<div class="mv-txt-container">
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">Mid-career professional</span><span class="ttl-ja">中途採用情報 / 募集要項</span></h2>
			</div>
		</div>
	</section>

	<article id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</article>
	<div class="entry-main_contents main_contents">
		<div class="entry-main_contents main_contents_inr inr">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
			<div class="flow-heading">
				<h2 class="cmn-heading-01"><?php the_title(); ?></h2>
			</div>

			<section class="job_description_area">
				<p class="job_description">
					<?php the_field( 'recruit_content' ); ?>
				</p>

				<div class="inr">
					<table class="table-01">
						<tbody>
							<?php

							// load recruit detail
							$recruit_content = get_field_object( 'recruit_detail' );

							$recruit_content_val = $recruit_content['value'];

							foreach ( $recruit_content_val as $recruit_content_key => $recruit_content_row ) {

								// load recruit content object
								$content_object = get_field_object( $recruit_content_key );

								echo '<tr class="table-01-item">' . "\n";
								echo '<th class="table-01-item-heading">' . esc_attr( $content_object['label'] ) . '</th>' . "\n";
								echo '<td class="table-01-item-detail">' . "\n";
								echo $recruit_content_val[ $recruit_content_key ];
								echo '</td>' . "\n";
								echo '</tr>' . "\n";

							}
							?>
						</tbody>
					</table>
					<div class="requirement-entry">
						<a href="<?php echo home_url( '/entry/' ); ?>?jobid=<?php the_ID(); ?>" class="cmn-link-btn-01">エントリー</a>
					</div>
				</div>
			</section>
			<?php
			endwhile; // End of the loop.
			?>
		</div>
	</div>
</div>
<?php
get_footer();