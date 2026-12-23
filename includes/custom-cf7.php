<?php
class basetheme_cf7_custom {

	function __construct() {

		add_action( 'wpcf7_init', array( $this, 'wpcf7c_add_shortcode_confirm' ) );

		add_filter( 'wpcf7_form_tag', array( $this, 'entry_form_tag_filter' ), 11, 1 );

		add_action( 'wp_ajax_ajax_load_job_detail', array( $this, 'ajax_load_job_detail' ) );
		add_action( 'wp_ajax_nopriv_ajax_load_job_detail', array( $this, 'ajax_load_job_detail' ) );

		wpcf7_add_form_tag( 'show_mytheme_url', array( $this, 'get_mytheme_url' ), true );

	}

	/**
	 * wpcf7c_add_shortcode_confirm
	 *
	 * @return void
	 */
	public function wpcf7c_add_shortcode_confirm() {

		if ( function_exists( 'wpcf7_add_form_tag' ) ) {

			wpcf7_add_form_tag( 'custom_confirm', array( $this, 'wpcf7c_confirm_shortcode_handler' ) );

		} else {

			wpcf7_add_shortcode( 'custom_confirm', array( $this, 'wpcf7c_confirm_shortcode_handler' ) );

		}

	}

	/**
	 * wpcf7c_confirm_shortcode_handler
	 *
	 * @param   object $tag
	 *
	 * @return  string $html
	 */
	public function wpcf7c_confirm_shortcode_handler( $tag ) {

		if ( version_compare( WPCF7_VERSION, '4.6', '>=' ) ) {

			$tag = new WPCF7_FormTag( $tag );

		} else {

			$tag = new WPCF7_Shortcode( $tag );

		}

		$class = wpcf7_form_controls_class( $tag->type );

		$atts = array();

		$atts['class']    = $tag->get_class_option( $class ) . ' wpcf7c-elm-step1 wpcf7c-btn-confirm';
		$atts['id']       = $tag->get_option( 'id', 'id', true );
		$atts['tabindex'] = $tag->get_option( 'tabindex', 'int', true );

		$value = isset( $tag->values[0] ) ? $tag->values[0] : '';

		if ( empty( $value ) ) {

			$value = __( 'Confirm', 'contact-form-7-add-confirm' );

		}

		$atts['type']     = 'submit';
		$atts['value']    = $value;
		$atts['disabled'] = 'disabled';

		$atts = wpcf7_format_atts( $atts );

		$html = sprintf( '<input %1$s />', $atts );

		return $html;
	}

	/**
	 * entry_form_tag_filter
	 *
	 * @param   array $tag
	 *
	 * @return  array $tag
	 */
	public function entry_form_tag_filter( $tag ) {

		global $active_job,$active_cat,$job_query,$job_cats,$job_list_details;

		if ( ! is_array( $tag ) ) {

			return $tag;

		}

		if ( $tag['name'] == 'your-occupation' ) {

			if ( $active_job ) {

				$select_job = '【' . $active_cat[0]->name . '】' . get_the_title( $active_job );

			} else {

				$select_job = '【' . $job_cats[0]->name . '】' . $job_list_details[ $job_cats[0]->term_id ][0]['title'];

			}

			$tag['values'] = (array) $select_job;

		}

		return $tag;

	}

	/**
	 * ajax_load_job_detail
	 *
	 * @return  void
	 */
	public function ajax_load_job_detail() {

		check_ajax_referer( 'entry_form', 'secure' );

		$return = array();

		$jobid = filter_input( INPUT_POST, 'jobid' );

		$job_cat_object = get_field_object( 'recruit_cat', $jobid );

		$job_cat = get_term( $job_cat_object['value'], $job_cat_object['taxonomy'] );

		$return['job_id']          = $jobid;
		$return['job_cat_id']      = $job_cat->term_id;
		$return['job_cat']         = $job_cat->name;
		$return['job_title']       = get_the_title( $jobid );
		$return['job_description'] = get_field( 'recruit_content', $jobid );

		wp_send_json( $return );

		wp_die();

	}

	/**
	 * get_mytheme_url
	 *
	 * @return  string $directory_uri
	 */
	public function get_mytheme_url() {

		$directory_uri = get_template_directory_uri();

		return $directory_uri;
	}

}

new basetheme_cf7_custom();