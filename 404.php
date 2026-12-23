<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package basetheme
 */

get_header();
?>
<div class="main-inr">
	<section class="mv">
		<div class="mv-inr">
			<div class="mv-txt-container">
				<h2 class="mv-heading txt-heading-01"><span class="ttl-en">404 Nothing Found.</span><span class="ttl-ja">ページが見つかりませんでした。</span></h2>
			</div>
		</div>
	</section>

	<article id="breadcrumb" class="breadcrumb">
		<ol>
			<li><a href="<?php echo home_url(); ?>" class="blue">HOME</a></li>
			<li><span>エントリー</span></li>
		</ol>
	</article>

	<div class="entry-main_contents main_contents">
		<div class="entry-main_contents main_contents_inr inr">
			<p>お探しのページが見つかりませんでした。削除されたか、名前が変更されたか、または最初から存在しなかった可能性があります。</p>
		</div>
	</div>

</div>

<?php
get_footer();