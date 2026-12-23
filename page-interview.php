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
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">Interview</span><span class="ttl-ja">先輩インタビュー</span></h2>

			</div>

		</div>
	</section>

	<article id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</article>

	<div class="interview-top-main_contents main_contents">
		<div class="interview-top-main_contents main_contents_inr inr">

			<section class="interview-top-content">
				<div class="interview-top-content-inr inr">
					<div class="interview-top-content-cards">
						<a class="card team-sales" href="<?php echo get_permalink( 46 ); ?>">
							<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-yt.png" alt="Y.T"></figure>
							<div class="card-inr">
								<h3 class="card-heading text-heading-02"><span>みんなで共に成長していける会社</span></h3>
								<div class="card-profile">
									<?php /*<span class="card-name-ja">多賀 雄一郎</span> */ ?>
									<span class="card-name-en">Y.T</span>
									<p class="card-belongs"><span>2016年8月入社</span><span>営業部</span><span class="PC"> 営業チーム</span></p>
								</div>
							</div>
						</a>

						<a class="card team-sales" href="<?php echo get_permalink( 50 ); ?>">
							<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-sy.png" alt="S.Y"></figure>
							<div class="card-inr">
								<h3 class="card-heading text-heading-02"><span>CADでお客さまの要望を具現化</span></h3>
								<div class="card-profile">

									<?php /*<span class="card-name-ja">山本 沙紀</span> */ ?>
									<span class="card-name-en">S.Y</span>
									<p class="card-belongs"><span>2016年6月入社</span><span>営業部</span><span class="PC"> CADチーム</span></p>
								</div>
							</div>
						</a>
						<a class="card team-sales" href="<?php echo get_permalink( 224 ); ?>">
							<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-rs.png" alt="R.S"></figure>
							<div class="card-inr">
								<h3 class="card-heading text-heading-02"><span>フランクな職場で働きやすさを実感</span></h3>
								<div class="card-profile">

									<?php /*	<span class="card-name-ja">佐藤 里沙</span> */ ?>
									<span class="card-name-en">R.S</span>
									<p class="card-belongs"><span>2020年11月入社</span><span>業務部</span><span class="PC"> 生産補助課 生産補助係</span></p>
								</div>
							</div>
						</a>
						<a class="card team-operations" href="<?php echo get_permalink( 54 ); ?>">
							<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-kk.png" alt="K.K"></figure>
							<div class="card-inr">
								<h3 class="card-heading text-heading-02"><span>安全・確実な配送を常に心掛ける</span></h3>
								<div class="card-profile">

									<?php /*	<span class="card-name-ja">児島 健一</span> */ ?>
									<span class="card-name-en">K.K</span>
									<p class="card-belongs"><span>1995年4月入社</span><span>業務部</span><span class="PC"> 生産補助課 配送係</span></p>
								</div>
							</div>
						</a>
						<a class="card team-operations" href="<?php echo get_permalink( 56 ); ?>">
							<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-nu.png" alt="N.U"></figure>
							<div class="card-inr">

								<h3 class="card-heading text-heading-02"><span>伸びゆく業界で成長を実感できる</span></h3>
								<div class="card-profile">
									<?php /*	<span class="card-name-ja">植松 直人</span> */ ?>
									<span class="card-name-en">N.U</span>
									<p class="card-belongs"><span>2017年9月入社</span><span>業務部</span><span class="PC">鋼板2課 レーザー溶断チーム</span></p>
								</div>
							</div>
						</a>
					</div>
				</div>
			</section>
		</div>
	</div>
</div>
<?php
get_footer();
