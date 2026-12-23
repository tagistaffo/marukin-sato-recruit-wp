<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package basetheme
 */

?>
</main>
<footer>
	<div class="f_nav inr">
		<firure class="footer-logo"><a href="#RecruitTop"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/logo-03.svg" alt="<?php bloginfo( 'name' ); ?>"></a></firure>
		<nav>
			<ul>
				<li><a href="<?php echo home_url( 'message/' ); ?>">代表メッセージ</a></li>
				<li><a href="<?php echo home_url( 'job_introduction/' ); ?>">職種紹介</a></li>
				<li><a href="<?php echo home_url( 'welfare/' ); ?>">制度・福利厚生</a></li>
				<li><a href="<?php echo home_url( 'new_graduate/' ); ?>">新卒採用</a></li>
				<li><a href="<?php echo home_url( 'mid_career_professional/' ); ?>">中途採用</a></li>
			</ul>
			<ul>
				<li><span>先輩インタビュー</span>
					<ul class="interview_column">
						<li><a href="<?php echo get_permalink( 46 ); ?>">- Y.T(営業チーム)</a></li>
						<li><a href="<?php echo get_permalink( 50 ); ?>">- S.Y(CADチーム)</a></li>
						<li><a href="<?php echo get_permalink( 224 ); ?>">- R.S(生産補助係)</a></li>
						<li><a href="<?php echo get_permalink( 54 ); ?>">- K.K(配送係)</a></li>
						<li><a href="<?php echo get_permalink( 56 ); ?>">- N.U(レーザー溶断チーム)</a></li>
					</ul>
				</li>
			</ul>
			<ul class="link-btn-container PC">
				<li><a href="https://www.marukin-grp.jp/" class="cmn-link-btn-01 group-btn">グループサイト</a></li>
				<li><a href="https://sato.marukin-grp.jp/" class="cmn-link-btn-01 corp-btn">コーポレートサイト</a></li>
			</ul>
		</nav>
		<div class="link-btn-container-sp SP">
			<a href="https://marukin-grp.jp/" target="_blank" class="cmn-link-btn-01 group-btn">グループサイト</a>
			<a href="https://sato.marukin-grp.jp/" target="_blank" class="cmn-link-btn-01 corp-btn">コーポレートサイト</a>
		</div>
	</div>
	<a href="#header" class="gotop"><img src="<?php echo get_template_directory_uri(); ?>/_assets/img/go-top.jpg" alt="TOPへ"></a>
	<p class="copy">&copy; 2005 MARUKIN GROUP</p>
</footer>
<?php wp_footer(); ?>
</body>

</html>
