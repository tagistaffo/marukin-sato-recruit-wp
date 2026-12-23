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
	<div class="mv">
		<div class="mv-inr inr">
			<figure class="mv-img"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/sato/sato-mv.jpg" alt=""></figure>
			<div class="mv-profile">
				<?php /*	<span class="profile-name-ja">佐藤 里沙</span>*/ ?>
				<span class="profile-name-en">R.S</span>
				<p class="profile-belongs"><span>2020年11月入社</span><span>業務部</span><span class="PC"> 生産補助課 生産補助係</span></p>
			</div>
			<div class="mv-coments">
				<p>社内をつなぎ、会社の窓口となる存在。</p>
				<p>豊富な知識と対応力を磨いていきたいです。</p>
			</div>
		</div>
	</div>
	<div id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</div>
	<div class="main_contents_interview_list">
		<div class="main_contents_interview_list_coments">
			<figure class="main_contents_interview_list_bg PC"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/main-bg-03.jpg" alt=""></figure>

			<section class="main_contents_interview_list_01 main_contents_interview_list_01_01 main_contents_interview_list_01_01_right cmn-contents-box inr">
				<div class="cmn-text-box">
					<h2 class="cmn-text-box-heading">仕事の広がりや接客を通して<br>
						成長とやりがいを感じています。</h2>
					<p class="cmn-text-box-txt">私が担当しているのは、発寒事業所の受付および事務処理です。受付業務では、鋼材などを引き取りに来られたお客さまに入口で伝票を渡し、敷地内のどこで積み込めるかをご案内しています。事務処理では、本社から発行される配達や引き取り、買い継ぎに関する伝票を、それぞれにファイリング。ルールや処理の仕方が細かく分けられているので、間違わないよう内容をしっかり判断しながら整理することを日々心掛けています。
					</p>
					<p class="cmn-text-box-txt">前任者から業務を引き継いで1年半。最初は鋼材や鋼板の名称も種類も分からなかった私も、今では前任者や先輩社員のおかげで知識が増え、スムーズに対応できるようになりました。いつも来られる方に名前を覚えてもらったり、本社から送られてくる伝票を待っている間に雑談をしたり、お客さまと過ごす時間も楽しく、任される仕事が増えれば増えるほど、自分自身の成長を感じられて、やりがいを感じています。
					</p>
				</div>
				<figure class="cmn-contents-box-img"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/sato/sato-img-01.jpg" alt=""></figure>
			</section>
			<section class="main_contents_interview_list_01 main_contents_interview_list_01_03 cmn-contents-box inr">
				<figure class="cmn-contents-box-img"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/sato/sato-img-02.jpg" alt=""></figure>
				<div class="cmn-text-box">
					<h2 class="cmn-text-box-heading">優しい先輩たちと一緒に<br>
						自分らしく働ける職場です。</h2>
					<p class="cmn-text-box-txt">入社して思うのは、マルキンサトーはアットホームな会社だということ。当社には勤続年数の長い社員も多くいますが、皆さん年齢差や上下関係を感じさせない人たちばかりで、最初の頃は敬語を使うことなくフランクに会話をしている人間関係に驚きました。思ったことや感じたことを臆することなく伝えられて、どのような話も親身になって聞いてくれる先輩たちばかりの職場環境はとてもありがたく、働きやすさを実感しています。
					</p>
					<p class="cmn-text-box-txt">私が所属する生産補助課は、本社と工場をつなぐ部署。双方が仕事をしやすくなるよう、これからも積極的に知識を吸収し、あらゆる業務を迅速に行えるよう取り組んでいきたいです。そして、「R.Sさんがいれば大丈夫」と頼られる存在になっていけたらうれしいです。
					</p>
					<p class="cmn-text-box-txt">なにより受付はお客さまと最初に接する仕事でもありますから、会社の顔としての自覚を持ち、すべての人にとって心地よい接客応対ができるように努めていきたいです。
					</p>
				</div>
			</section>
		</div>
	</div>
	<div class="main_contents_interview_list_schedule">
		<section class="day-schedule inr">
			<div class="day-schedule-heading">
				<h2 class="cmn-heading-01">１日の流れ</h2>
			</div>
			<div class="day-schedule-inr">
				<div class="day-schedule-detail">

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time day-schedule-detail-item-heading-time-single">7:50</span><span class="day-schedule-detail-item-heading-action">出社</span></dt>
						<dd class="day-schedule-detail-description">出社後はまず掃除から。事務所の入口のドアとデスクを拭くのが、毎朝のルーティン。その後、前日の退社後に届いた伝票を整理し、処理する優先順位を決めます。</dd>
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time day-schedule-detail-item-heading-time-single">8:05</span><span class="day-schedule-detail-item-heading-action">ラジオ体操</span></dt>
						<dd class="day-schedule-detail-description">事務所裏に集まり、全員で準備運動。身体を動かすことで、一日のスイッチが入ります。</dd>
						<dd class="SP">
							<figure class="day-schedule-img-item-sp"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/sato/sato-img-03.jpg" alt=""></figure>
						</dd>
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time day-schedule-detail-item-heading-time-single">8:10</span><span class="day-schedule-detail-item-heading-action">受付、伝票業務</span></dt>
						<dd class="day-schedule-detail-description">引き取りにいらしたお客さまに伝票を渡し、積み場を案内します。本社から発行された伝票を各工場や配送係へ仕分けし、在庫確認、その他の問い合わせ、事務処理なども行います。</dd>
						<dd class="SP">
							<figure class="day-schedule-img-item-sp"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/sato/sato-img-04.jpg" alt=""></figure>
						</dd>
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time">12:00</span><span class="day-schedule-detail-item-heading-action">昼休み</span></dt>
						<dd class="day-schedule-detail-description">お昼はお弁当をつくることもあれば、出社前にコンビニで買ってくることも。食べながらYouTubeや海外ドラマを見て過ごしています。</dd>
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time">13:00</span><span class="day-schedule-detail-item-heading-action">
								受付業務</span></dt>
						<dd class="day-schedule-detail-description">午前同様にお客さまの対応や伝票仕分け、電話対応など行います。また、積み込みや作業が終了した伝票の事務処理などを行います。</dd>
						<!--
						<dd class="SP">
							<figure class="day-schedule-img-item-sp"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/sato/sato-img-06.jpg" alt=""></figure>
						</dd>
-->
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time">17:10</span><span class="day-schedule-detail-item-heading-action">退社</span></dt>
						<dd class="day-schedule-detail-description">伝票の最終確認や、次の日の伝票を準備して退社します。</dd>
					</dl>
				</div>

				<div class="day-schedule-img PC">
					<figure class="day-schedule-img-item"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/sato/sato-img-03.jpg" alt=""></figure>
					<figure class="day-schedule-img-item"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/sato/sato-img-04.jpg" alt=""></figure>
				</div>
			</div>
		</section>
		<div class="cmn-link-btn-01-outline">
			<a href="<?php echo get_permalink( 44 ); ?>" class="cmn-link-btn-01">インタビュー一覧へ</a>
		</div>

	</div>
</div>
<?php

get_footer();
