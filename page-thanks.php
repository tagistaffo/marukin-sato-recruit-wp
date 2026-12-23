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
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">Entry</span><span class="ttl-ja">エントリー</span></h2>
			</div>
		</div>
	</section>

	<article id="breadcrumb" class="breadcrumb">
		<?php echo basetheme_breadcrumb::breadcrumb(); ?>
	</article>

	<div class="entry-main_contents main_contents">
		<div class="entry-main_contents main_contents_inr inr">

			<div class="flow-heading">
				<h2 class="cmn-heading-01">エントリー頂きありがとうございました。</h2>
			</div>
			<div class="thanks_message">
				<p class="notes-01">入力内容にお間違いがないかご確認の上、<br class="PC">「送信する」ボタンを押してください。</p>
				<p class="notes-02">メールフィルタをご利用されている場合は<br class="PC">【marukin-grp.jp】ドメインからメールを受信できるように設定してください。</p>
				<div class="btn-box">
					<a href="<?php echo home_url('/'); ?>" class="cmn-link-btn-01 back-home">HOMEへ戻る</a>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
get_footer();
