<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package basetheme
 */

get_header();

?>
<div class="main-inr">
	<div class="mv" id="Top">
		<figure class="SP"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/sp/recruit-top-mv-bg-sp.png" alt=""></figure>
		<div class="mv-inr inr">
			<h2 class="mv-heading">｢北海道｣と｢鉄｣の未来を、ともに描こう。</h2>
		</div>
	</div>
	<section class="news-list">
		<div class="news-list-inr inr">
			<h2 class="news-heading">NEWS</h2>

			<?php
				// WP_Query arguments
			$args = array(
				'post_type'      => array( 'news' ),
				'post_status'    => array( 'publish' ),
				'posts_per_page' => '1',
			);

			// The Query
			$news_query = new WP_Query( $args );

			// The Loop
			if ( $news_query->have_posts() ) {
				while ( $news_query->have_posts() ) {
					$news_query->the_post();
					// do something

					// echo '<a href="'.get_permalink().'">';
					echo '<ul class="acl">';
					echo '<li class="post-date">' . basetheme_posted_on() . '</li>';
					echo '<li class="acl-heading">';
					the_title();
					echo '</li>';
					echo '</ul>';
					// echo '</a>';

				}
			} else {
				// no posts found
			}

			// Restore original Post Data
			wp_reset_postdata();

			?>

		</div>
	</section>

	<section class="message" id="Message">
		<figure class="message-bg PC"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/top-message-bg-01.jpg" alt=""></figure>
		<figure class="message-bg-sp SP"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/sp/recruit-top-message-bg-sp.jpg" alt="">
		</figure>
		<div class="message-inr inr">

			<div class="container-heading">
				<h2 class="message-heading txt-heading-01"><span class="ttl-en">Message</span><span class="ttl-ja">代表メッセージ</span></h2>
				<a href="message/" class="cmn-link-btn-01">詳細を見る</a>
			</div>

			<div class="container-detail">
				<p class="txt-sub-heading-01">先訓人との出会いを楽しみにしています</p>
				<p class="txt-detail-01">求めているのは、常にその先にあることを想像できる人。<br class="PC">当社には皆さんの力を発揮できる環境が整っています。<br class="PC">仲間と、会社と、一緒に成長していきましょう。</p>
			</div>

			<firure class="message-img"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/top-message-img-01.jpg" alt=""></firure>

		</div>
	</section>

	<section class="placement" id="Placement">
		<div class="placement-inr">
			<firure class="img-message"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/top-placement-img-01.jpg" alt=""></firure>
			<div class="container-txt">
				<div class="container-heading">
					<h2 class="placement-heading txt-heading-01"><span class="ttl-en">Placement</span><span class="ttl-ja">職種紹介</span></h2>
				</div>
				<div class="container-detail">
					<p class="txt-detail-01">
						札幌市にある本社と発寒工場、石狩市の工場の3拠点で、鉄板の在庫管理から受注、各種加工、配達、スクラップの回収まで、多岐にわたる業務を行っており、さまざまな職種の社員が活躍しています。
					</p>
					<a href="job_introduction/" class="cmn-link-btn-01">詳細を見る</a>
				</div>
			</div>
		</div>
	</section>

	<section class="interview" id="Interview">
		<div class="interview-inr">
			<h2 class="interview-heading txt-heading-01"><span class="ttl-en">Interview</span><span class="ttl-ja">インタビュー</span></h2>
			<div class="slick">

				<a class="card team-sales" href="<?php echo get_permalink( 46 ); ?>">
					<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-yt.png" alt="">
					</figure>
					<div class="card-inr">

						<h3 class="card-heading text-heading-02"><span>みんなでともに成長していける会社</span></h3>
						<div class="card-profile">
							<?php /*<span class="card-name-ja">多賀 雄一郎</span>*/ ?>
							<span class="card-name-en">Y.T</span>
							<p class="card-belongs"><span>2016年8月入社</span><span>営業部</span><span class="PC">
									営業チーム</span></p>
						</div>
					</div>
				</a>

				<a class="card team-sales" href="<?php echo get_permalink( 50 ); ?>">
					<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-sy.png" alt="">
					</figure>
					<div class="card-inr">
						<h3 class="card-heading text-heading-02"><span>CADでお客さまの要望を具現化</span></h3>
						<div class="card-profile">
							<?php /*	<span class="card-name-ja">山本 沙紀</span> */ ?>
							<span class="card-name-en">S.Y</span>
							<p class="card-belongs"><span>2016年6月入社</span><span>営業部</span><span class="PC">
									CADチーム</span></p>
						</div>
					</div>
				</a>

				<a class="card team-sales" href="<?php echo get_permalink( 224 ); ?>">
					<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-rs.png" alt=""></figure>
					<div class="card-inr">
						<h3 class="card-heading text-heading-02"><span>フランクな職場で働きやすさを実感</span></h3>
						<div class="card-profile">

							<?php /*	<span class="card-name-ja">佐藤 里沙</span> */ ?>
							<span class="card-name-en">R.S</span>
							<p class="card-belongs"><span>2020年11月入社</span><span>業務部</span><span class="PC"> 生産補助課
									生産補助係</span></p>
						</div>
					</div>
				</a>
				<a class="card team-operations" href="<?php echo get_permalink( 54 ); ?>">
					<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-kk.png" alt="">
					</figure>
					<div class="card-inr">
						<h3 class="card-heading text-heading-02"><span>安全・確実な配送を常に心掛ける</span></h3>
						<div class="card-profile">

							<?php /*	<span class="card-name-ja">児島 健一</span> */ ?>
							<span class="card-name-en">K.K</span>
							<p class="card-belongs"><span>1995年4月入社</span><span>業務部</span><span class="PC"> 生産補助課
									配送係</span></p>
						</div>
					</div>
				</a>
				<a class="card team-operations" href="<?php echo get_permalink( 56 ); ?>">
					<figure class="card-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview-img-nu.png" alt="">
					</figure>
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
			<div class="slick-arrow-container">
				<!--                    <button class="arrow_prev"></button>-->
				<a href="interview/">
					<firure class="icon slick-icon"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/sample-11.png" alt=""></firure>
				</a>
				<!--                    <button class="arrow_next"></button>-->
			</div>
		</div>
	</section>

	<div class="info" id="Info">
		<div class="info-inr inr">
			<a href="new_graduate/" class="info-btn-link info-new">
				<figure class="info-btn-link-thumnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/top-new-img-01.jpg" alt="">
				</figure>
				<p class="info-btn-link-heading">新卒採用情報</p>
			</a>
			<a href="mid_career_professional/" class="info-btn-link info-mid">
				<figure class="info-btn-link-thumnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/top-mid-img-01.jpg" alt="">
				</figure>
				<p class="info-btn-link-heading">中途採用情報</p>
			</a>
		</div>
	</div>
</div>

<?php
get_footer();
