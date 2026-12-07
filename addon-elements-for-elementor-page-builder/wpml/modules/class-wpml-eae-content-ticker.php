<?php
namespace WTS_EAE;

use WPML_Elementor_Module_With_Items;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPML_EAE_Content_Ticker extends WPML_Elementor_Module_With_Items {

	public function get_items_field() {
		return 'content_list_add';
	}

	public function get_fields() {
		return [ 'list_content', 'content_list_link' => [ 'url' ] ];
	}

	protected function get_title( $field ) {

		switch ( $field ) {

			case 'list_content':
				return esc_html__( 'Content Ticker: Content', 'wts-eae' );

			case 'url':
				return esc_html__( 'Content Ticker: Link', 'wts-eae' );

			default:
				return '';
		}
	}

	protected function get_editor_type( $field ) {

		switch ( $field ) {

			case 'list_content':
				return 'AREA';

			case 'url':
				return 'LINK';

			default:
				return '';
		}
	}
}
