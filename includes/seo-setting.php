<?php

class basetheme_seo_setting {


	function __construct() {

	}

	public static function meta_description() {

		if ( is_front_page() ) {

			$site_description = '鋼材販売・剪断・溶断・スクラップなど、鉄鋼に関するあらゆる分野の加工と取扱を得意とし、常に高品質な製品を北海道札幌から展開しているマルキンサトーの採用サイトです。';

		} else {

			$base_description = '鋼材販売・剪断・溶断・スクラップなど、鉄鋼に関するあらゆる分野の加工と取扱を得意としているマルキンサトー採用サイトの%sです。';

			if ( is_page() || is_single() ) {

				 $site_description = sprintf( $base_description, get_the_title() );

				/*
				} elseif ( is_category() ) {

				$site_description = sprintf( $base_description, single_cat_title( '', false ) );

				} elseif ( is_post_type_archive() ) {

				$post_type_object = get_post_type_object( 'post' );

				$site_description = sprintf( $base_description, esc_attr( $post_type_object->label ) );
				*/
			}
		}

		if ( $site_description ) {

			return '<meta name="description" content="' . esc_attr( $site_description ) . '">' . "\n";

		}
	}

	public static function meta_key_word() {

		if ( is_front_page() ) {

			 $site_keywords = '北海道,札幌,マルキンサトー,鋼材販売,鉄,採用,コイルセンター,スクラップ,ファイバーレーザー';

		} else {

			$base_keywords = array( '北海道', '札幌', 'マルキンサトー', '鋼材販売', '鉄', '採用', 'コイルセンター', 'スクラップ', 'ファイバーレーザー' );

			if ( is_page() || is_single() ) {

				array_unshift( $base_keywords, get_the_title() );

				/*
				} elseif ( is_category() ) {

				array_unshift( $base_keywords, single_cat_title( '', false ) );

				} elseif ( is_post_type_archive() ) {

				$post_type_object = get_post_type_object( 'post' );

				array_unshift( $base_keywords, esc_attr( $post_type_object->label ) );
				*/
			}

			$base_keywords = array_unique( $base_keywords );

			$site_keywords = implode( ',', $base_keywords );
		}

		if ( $site_keywords ) {

			return '<meta name="keywords" content="' . esc_attr( $site_keywords ) . '">' . "\n";

		}

	}

}