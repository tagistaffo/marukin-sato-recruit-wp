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
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">Job introduction</span><span class="ttl-ja">職種紹介</span></h2>
			</div>
		</div>
	</section>

	<article id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</article>

	<div class="jobintroduction-top-main_contents main_contents">
		<div class="jobintroduction-top-main_contents main_contents_inr inr">

			<div class="jobintroduction-top-content">
				<div class="jobintroduction-top-content-inr inr">

					<ul class="card-02-lists">
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-01.png" alt="営業(社外)(社内)"></figure>
							<h2 class="card-02-heading card-02-heading-color-green matchHeight">営業(社外)(社内)</h2>
							<p class="card-02-detail">お客さまを訪問し、相場の状況や案件などをヒアリングして受注につなげます。特殊な加工の受注・手配も行います。</p>
							<span class="card-02-icon card-02-icon-color-green">本社</span>
						</li>

						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-02.png" alt="データ処理(CAD)"></figure>
							<h2 class="card-02-heading card-02-heading-color-green matchHeight">データ処理(CAD)</h2>
							<p class="card-02-detail">お客さまより受領した、さまざまな形式の切板のCADデータを切断機で使えるよう下処理し、工場へ伝送します。</p>
							<span class="card-02-icon card-02-icon-color-green">本社</span>
						</li>
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-03.png" alt="配車・ドライバー"></figure>
							<h2 class="card-02-heading card-02-heading-color-blue matchHeight">配車・ドライバー</h2>
							<p class="card-02-detail">配車担当は出荷状況を確認しながら自社トラックと運送会社を調整して手配。自社便は札幌近郊の配達を担当します。</p>
							<span class="card-02-icon card-02-icon-color-blue">発寒</span>
						</li>
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-04.png" alt="倉庫管理"></figure>
							<h2 class="card-02-heading card-02-heading-color-blue matchHeight">倉庫管理</h2>
							<p class="card-02-detail">100種類近い鋼材・鋼板の入庫と在庫を管理。出荷の際の積み込みも担うため、クレーンの資格が必須となります。</p>
							<span class="card-02-icon card-02-icon-color-blue">発寒</span>
						</li>
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-05.png" alt="切断作業"></figure>
							<h2 class="card-02-heading card-02-heading-color-blue matchHeight">切断作業</h2>
							<p class="card-02-detail">シャーリングマシンを使った切断作業（切板加工）を担当。作業は人力で行われ、素早さと正確さが求められます。</p>
							<span class="card-02-icon card-02-icon-color-blue">発寒</span>
						</li>

						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-06.png" alt="データ処理(CAD)"></figure>
							<h2 class="card-02-heading card-02-heading-color-purple matchHeight">データ処理(CAD)</h2>
							<p class="card-02-detail">本社のデータ処理から伝送される切断データを、専用ソフトを使い、切断機械で読み取りできる形式に処理します。</p>
							<span class="card-02-icon card-02-icon-color-purple">石狩</span>
						</li>
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-07.png" alt="切断作業"></figure>
							<h2 class="card-02-heading card-02-heading-color-purple matchHeight">切断作業</h2>
							<p class="card-02-detail">マルキンサトーが有するガス、プラズマ、レーザーの3種類の切断機械を使って鉄板の切断（切板加工）を行います。</p>
							<span class="card-02-icon card-02-icon-color-purple">石狩</span>
						</li>
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-08.png" alt="切断補助作業"></figure>
							<h2 class="card-02-heading card-02-heading-color-purple matchHeight">切断補助作業</h2>
							<p class="card-02-detail">切断機を操作する人が切断に専念できるよう、作業後の後片づけや製品（切板）の最終仕上げ処理を行います。</p>
							<span class="card-02-icon card-02-icon-color-purple">石狩</span>
						</li>
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-09.png" alt="荷扱い作業"></figure>
							<h2 class="card-02-heading card-02-heading-color-purple matchHeight">荷扱い作業</h2>
							<p class="card-02-detail">100種類を超える鉄板の入庫・在庫管理、切断機械へのセッティング、出荷を担当。発寒同様、クレーンの資格が必須です。</p>
							<span class="card-02-icon card-02-icon-color-purple">石狩</span>
						</li>
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-10.png" alt="スクラップ引き取り・スクラップ解体・金属屑仕分け"></figure>
							<h2 class="card-02-heading card-02-heading-color-purple matchHeight">スクラップ引き取り・スクラップ解体・金属屑仕分け</h2>
							<p class="card-02-detail">現場での下解体から積み込み、石狩での本解体、鋼種ごとの仕分け、在庫まで、多種多様な業務を担当します。</p>
							<span class="card-02-icon card-02-icon-color-purple">石狩</span>
						</li>
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-11.png" alt="コイルセンター操作作業員"></figure>
							<h2 class="card-02-heading card-02-heading-color-purple matchHeight">コイルセンター操作作業員</h2>
							<p class="card-02-detail">ロール状に巻かれた鉄板を専用の加工ラインで成形します。丸まっている状態を平らに矯正し、切断や裁断の作業を行います。</p>
							<span class="card-02-icon card-02-icon-color-purple">石狩</span>
						</li>
						<li class="card-02-item">
							<figure class="card-02-thumbnail"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/job_introduction/jouintroduction-img-12.png" alt="事務（出荷）"></figure>
							<h2 class="card-02-heading card-02-heading-color-purple matchHeight">事務（出荷）</h2>
							<p class="card-02-detail">営業部からの伝票をまとめ、配車担当や工場と出荷情報を共有。工場に直接お越しになったお客さまの出荷手続きも行います。</p>
							<span class="card-02-icon card-02-icon-color-purple">石狩</span>
							<span class="card-02-icon card-02-icon-double card-02-icon-color-blue">発寒</span>
						</li>
					</ul>
				</div>
			</div>

		</div>
	</div>
</div>
<?php

get_footer();