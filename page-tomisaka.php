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
			<figure class="mv-img"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/tomisaka/tomisaka-mv.png" alt=""></figure>
			<div class="mv-profile">
				<span class="profile-name-ja">富坂 智代</span>
				<span class="profile-name-en">TOMOYO TOMISAKA</span>
				<p class="profile-belongs"><span>1990年3月入社</span><span>業務部</span><span class="PC"> 生産補助課 生産補助係</span></p>
			</div>
			<div class="mv-coments">
				<p>本社と現場、現場とお客さまを結ぶ仕事。</p>
				<p>常にスピード感と正確さが要求されます。</p>
			</div>
		</div>
	</div>
	<div id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</div>
	<div class="main_contents_interview_list">
		<div class="main_contents_interview_list_coments">
			<figure class="main_contents_interview_list_bg PC"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/main-bg-03.png" alt=""></figure>

			<section class="main_contents_interview_list_01 main_contents_interview_list_01_01 main_contents_interview_list_01_01_right cmn-contents-box inr">
				<div class="cmn-text-box">
					<h2 class="cmn-text-box-heading">待たせない。ミスをしない。<br>
						緊張感を持って試行錯誤の日々。</h2>
					<p class="cmn-text-box-txt">生産補助課での私の業務は、主に発寒事業所内の受付および事務処理です。受付は引き取りに来られたお客さまに伝票を渡して工場へご案内するため、なるべくお待たせしないよう気を付けています。現金支払いのお客さまの場合は品物の説明や価格計算などを行いますので、ミスは特に許されません。こればかりは何年やっていても緊張します。
					</p>
					<p class="cmn-text-box-txt">主な業務は本社やお客さまから受け取った伝票を処理し、工場や配送係に手配を行う、いわば橋渡し的な役割。1日に200枚近くの伝票を処理しますが、配達や引き取り、鋼材、加工品、買い継ぎなど伝票によって処理の仕方が異なるので、全て個別の判断が必要になります。
					</p>
					<p class="cmn-text-box-txt">入社当時は鋼材、切板などなじみのない商品ばかりで、同じ部署の人たちと手分けしてこなしながら徐々に仕事を覚えていきました。主任になってからは、いっそう気を引き締め、スピーディーかつ正確に作業することを意識して、毎日試行錯誤しています。
					</p>
				</div>
				<figure class="cmn-contents-box-img"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/tomisaka/tomisaka-img-01.png" alt=""></figure>
			</section>
			<section class="main_contents_interview_list_01 main_contents_interview_list_01_03 cmn-contents-box inr">
				<figure class="cmn-contents-box-img"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/tomisaka/tomisaka-img-02.png" alt=""></figure>
				<div class="cmn-text-box">
					<h2 class="cmn-text-box-heading">アットホームな雰囲気と結束力が、<br>
						マルキンサトーの強みです。</h2>
					<p class="cmn-text-box-txt">この仕事をしていてうれしいのは、やっぱりお客さまから笑顔で「ありがとう」と声を掛けていただいたりしたとき。とても励みになります。私自身も、日ごろから人に感謝の言葉を伝えるようにしていますし、お客さまと接する際、いつも清潔感と笑顔の対応を心掛け、会話も大切にしています。
					</p>
					<p class="cmn-text-box-txt">マルキンサトーはアットホームで働きやすく明るい職場環境が魅力です。これは私が面接した際に受けた印象からずっと変わっていません。同じ事業所の人たちと忘年会をしたり、年に3、4回、全社合同で宴会を行う「欽友会」などもあり、社員同士の交流も盛んです。こうした雰囲気が当社の結束力につながっているのではないでしょうか。
					</p>
					<p class="cmn-text-box-txt">そんな会社だからこそ、明るく前向きで積極性がある人、自分で考えて臨機応変に動ける人が来てほしいと思っています。皆さん一緒に頑張りませんか？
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
						<dd class="day-schedule-detail-description">始業時間より少し早めに出社して、事務所の掃除をします。きれいな職場で気持ちよく一日をスタート！</dd>
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time day-schedule-detail-item-heading-time-single">8:05</span><span class="day-schedule-detail-item-heading-action">ラジオ体操</span></dt>
						<dd class="day-schedule-detail-description">一日の始まりに準備運動をします。体を動かしてやる気をチャージ！</dd>
						<dd class="SP">
							<figure class="day-schedule-img-item-sp"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/tomisaka/tomisaka-img-03.png" alt=""></figure>
						</dd>
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time day-schedule-detail-item-heading-time-single">8:10</span><span class="day-schedule-detail-item-heading-action">受付業務</span></dt>
						<dd class="day-schedule-detail-description">引き取りにいらしたお客さまの対応をしながら、本社から発行された伝票を各工場、配送係へ仕分けします。お客さまからの電話対応や、本社からの在庫確認その他の問い合わせ、事務処理なども行います。</dd>
						<dd class="SP">
							<figure class="day-schedule-img-item-sp"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/tomisaka/tomisaka-img-04.png" alt=""></figure>
						</dd>
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time">12:00</span><span class="day-schedule-detail-item-heading-action">昼休み</span></dt>
						<dd class="day-schedule-detail-description">ほっと一息。休憩室でお弁当を食べながら、一人でのんびりと静かに過ごします。</dd>
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time">13:00</span><span class="day-schedule-detail-item-heading-action">
								受付業務</span></dt>
						<dd class="day-schedule-detail-description">午前同様にお客さまの対応や伝票仕分け、電話対応など行います。また積み込みや作業が終了した伝票の事務処理なども済ませます。</dd>
						<dd class="SP">
							<figure class="day-schedule-img-item-sp"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/tomisaka/tomisaka-img-06.png" alt=""></figure>
						</dd>
					</dl>

					<dl class="day-schedule-detail-item">
						<dt class="day-schedule-detail-item-heading"><span class="day-schedule-detail-item-heading-time">17:10</span><span class="day-schedule-detail-item-heading-action">退社</span></dt>
						<dd class="day-schedule-detail-description">伝票を最終確認して報告書を本社へ提出したら、一日の業務は終了。お疲れさまでした！</dd>
					</dl>
				</div>


				<div class="day-schedule-img PC">
					<figure class="day-schedule-img-item"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/tomisaka/tomisaka-img-03.png" alt=""></figure>
					<figure class="day-schedule-img-item"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/interview/tomisaka/tomisaka-img-04.png" alt=""></figure>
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