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
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">Message</span><span class="ttl-ja">代表メッセージ</span></h2>
				<p class="mv-sub-heading txt-sub-heading-01">先訓人との出会いを楽しみにしています</p>
			</div>
			<firure class="mv-bg"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/message/message-top-mv-bg.png" alt=""></firure>
		</div>
	</section>

	<article id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</article>

	<div class="message-main_contents main_contents">
		<div class="message-main_contents main_contents_inr inr">
			<section class="message-main_content-01 cmn-contents-box">
				<div class="cmn-text-box">
					<h3 class="cmn-text-box-heading">皆さんはその先にあることを、<br>
						どれだけ想像することができますか？</h3>
					<p class="cmn-text-box-txt">今、時代は大きな転換期を迎えています。価値観が多様化し、いかに適応していくかが求められる時代。それは鉄鋼業界も同じです。超高齢化社会に向かっていく今後、鉄の需要が今以上に爆発的に増えることは現実的に難しいでしょう。その中でどのように売上を伸ばしていくかとなると、単に「モノ」を売るのではなく、いかに付加価値や機能をプラスしていけるかが重要となります。当社では、そうした時代を一緒に生きていく人として「先訓人（さきよみびと）」という人材像を掲げています。</p>
					<p class="cmn-text-box-txt">「先訓人」には３つの意味があります。1つは常に先を読んで「変化できる人」であること。人は歳をとっていきますが、肉体的に老いても心まで老いる必要はありません。過去を引きずるのではなく、いくつになっても新しいことを受け入れられる心を持てることは、これからを生き抜く上で必須の力であると考えます。さらに「協調できる人」であることも大切です。仕事は一人では完結せず、その先には必ず人がいます。相手の思いや考えを読み解き、その上で行動できる力は決して欠かすことができません。そして最後の1つは「秩序を守る人」であることです。物事はさまざまな順序や因果関係の上に成り立っています。その優先順位を理解する力を持っている人は、必然的にやるべきこと、やってはいけないことの社会のルールやマナーの線引きが分かっている人だと思います。
					</p>
				</div>
				<figure class="cmn-contents-box-img"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/message/message-top-img-01.png" alt="皆さんはその先にあることを、どれだけ想像することができますか？"></figure>
			</section>

			<section class="message-main_content-02 cmn-contents-box">
				<figure class="cmn-contents-box-img"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/message/message-top-img-02.png" alt="マルキンサトーはともに支え合い、一緒に成長していける会社です。"></figure>
				<div class="cmn-text-box">
					<h3 class="cmn-text-box-heading">マルキンサトーはともに支え合い、<br>一緒に成長していける会社です。</h3>
					<p class="cmn-text-box-txt">「鉄」を扱っているからといって、「鉄」に詳しい必要はありません。当社の社員は新卒者だけでなく、転職者も鉄鋼業界は初めてという人たちがほとんど。入社後にしっかり学べる環境が整っていますし、今後もより体系的に学べる動画を活用したマニュアルの作成を予定しています。なにより先輩たちが“鉄の初心者”だったからこそ、皆さんの気持ちを自身の経験として理解し、強い味方となってくれます。
					</p>
					<p class="cmn-text-box-txt">「鉄」に関わる多岐にわたる業務を一貫して展開している当社が最も大切にしているのは、社員が一丸となって、チームワークで業務を遂行していくことです。どんな人でも独りで生きていくことができないように、会社もどんなに優秀な人であっても独りで仕事を完結することはできません。販売から加工、リサイクルまでワンストップで行う当社だからこそ、自分が仲間を支え、仲間が自分を支えてくれることを強く実感することができます。そして、お互いに支え合い、刺激し合うことで、より一層成長していける職場です。皆さんとともに働き、ともに成長していけることを楽しみにしています。
					</p>
				</div>
			</section>
		</div>
	</div>
</div>
<?php

get_footer();