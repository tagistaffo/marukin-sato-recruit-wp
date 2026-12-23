<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package basetheme
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<?php echo basetheme_seo_setting::meta_description(); ?>
	<?php echo basetheme_seo_setting::meta_key_word(); ?>
	<meta name="author" content="株式会社マルキンサトー">
	<meta name="robots" content="index,follow">
	<meta http-equiv="X-UA-Compatible" content="IE=Edge">
	<meta name="format-detection" content="telephone=no">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/_assets/img/favicon.ico">
	<?php wp_head(); ?>
</head>

<body <?php echo besetheme_body_id(); ?> <?php body_class(); ?>>
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MTFHVDW" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<header id="header">
		<div class="header-inr inr">
			<h1 class="top-logo">
				<a href="<?php echo home_url(); ?>">
					<?php if (is_front_page() ) { ?>
					<img src="<?php echo get_template_directory_uri(); ?>/_assets/img/logo.svg" alt="<?php bloginfo('name'); ?>" class="header-logo">
					<?php } else { ?>
					<img src="<?php echo get_template_directory_uri(); ?>/_assets/img/logo-02.png" alt="<?php bloginfo('name'); ?>" class="header-logo">
					<?php } ?>
				</a>
			</h1>
			<!--side-nav-->
			<div class="nav_bg"></div>
			<nav class="NavMenu">
				<div class="inr-NavMenu">
					<ul class="nav-menu-lists" id="nav_area">
						<li class="lists link"><a href="<?php echo home_url(); ?>">TOP</a></li>
						<li class="lists link"><a href="<?php echo home_url('message/'); ?>">代表メッセージ</a></li>
						<li class="lists link"><a href="<?php echo home_url('job_introduction/'); ?>">職種紹介</a></li>
						<li class="lists link"><a href="<?php echo home_url('interview/'); ?>">先輩インタビュー</a></li>
						<li class="lists link"><a href="<?php echo home_url('welfare/'); ?>">制度・福利厚生</a></li>
						<li class="lists link"><a href="<?php echo home_url('new_graduate/'); ?>">新卒採用</a></li>
						<li class="lists link"><a href="<?php echo home_url('mid_career_professional/'); ?>">中途採用</a></li>
						<li class="lists link"><a href="https://sato.marukin-grp.jp/" target="_blank">コーポレートサイト</a></li>
					</ul>
					<a href="<?php echo home_url('entry/'); ?>" class="cmn-link-btn-01">エントリー</a>
				</div>
			</nav>
			<!--side-nav-->
			<div class="Toggle">
				<p class="Toggle-heading">MENU</p>
				<span></span><span></span>
			</div>
		</div>
	</header>

	<main>
