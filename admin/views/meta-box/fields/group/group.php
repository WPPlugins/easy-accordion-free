<?php if ( ! defined( 'ABSPATH' ) ) {
	die; } // Cannot access pages directly.
/**
 *
 * Field: Group
 *
 * @since 1.0.0
 * @version 1.0.0
 */
class SP_EAP_Framework_Option_group extends SP_EAP_Framework_Options {

	public function __construct( $field, $value = '', $unique = '' ) {
		parent::__construct( $field, $value, $unique );
	}

	public function output() {

		echo $this->element_before();

		$last_id     = ( is_array( $this->value ) ) ? max( array_keys( $this->value ) ) : 0;
		$acc_title   = ( isset( $this->field['accordion_title'] ) ) ? $this->field['accordion_title'] : __( 'Adding', 'easy-accordion-free' );
		$field_title = ( isset( $this->field['fields'][0]['title'] ) ) ? $this->field['fields'][0]['title'] : $this->field['fields'][0]['title'];
		$field_id    = ( isset( $this->field['fields'][0]['id'] ) ) ? $this->field['fields'][0]['id'] : $this->field['fields'][1]['id'];
		$search_id   = sp_array_search( $this->field['fields'], 'id', $acc_title );

		if ( ! empty( $search_id ) ) {

			$acc_title = ( isset( $search_id[0]['title'] ) ) ? $search_id[0]['title'] : $acc_title;
			$field_id  = ( isset( $search_id[0]['id'] ) ) ? $search_id[0]['id'] : $field_id;

		}

		echo '<div class="sp-group hidden">';
			echo '<h4 class="sp-group-title"> ' . $acc_title . ' #<span class="numbering"></span>  <span class="aa-title"></span><a href="#" class="sp-remove-group" title="Remove"><i class="fa fa-trash-o"></i></a></h4>';
				/* echo '<h4 class="sp-group-title"> ' . $acc_title . '#<span class="numbering"></span><a href="#" class="sp-remove-group" title="Remove"><i class="fa fa-trash-o"></i></a></h4>'; */
			echo '<div class="sp-group-content">';
		foreach ( $this->field['fields'] as $field_key => $field ) {
			$field['sub']  = true;
			$unique        = $this->unique . '[_nonce][' . $this->field['id'] . '][' . $last_id . ']';
			$field_default = ( isset( $field['default'] ) ) ? $field['default'] : '';
			echo sp_eap_add_element( $field, $field_default, $unique );
		}
			// echo '<div class="sp-element sp-text-right"><a href="#" class="button sp-warning-primary sp-remove-group">'. __( 'Remove', 'easy-accordion-free' ) .'</a></div>';
			echo '</div>';

		echo '</div>';

		echo '<div class="sp-groups sp-accordion">';

		if ( ! empty( $this->value ) ) {
			$accordion_item_num = 1;
			foreach ( $this->value as $key => $value ) {

				$title = ( isset( $this->value[ $key ][ $field_id ] ) ) ? $this->value[ $key ][ $field_id ] : '';

				if ( is_array( $title ) && isset( $this->multilang ) ) {
					$lang  = sp_language_defaults();
					$title = $title[ $lang['current'] ];
					$title = is_array( $title ) ? $title[0] : $title;
				}

				$field_title = ( ! empty( $search_id ) ) ? $acc_title : $field_title;

				echo '<div class="sp-group">';
				echo '<h4 class="sp-group-title">' . $acc_title . '  #<span class="numbering">' . $accordion_item_num++ . '</span> <span class="aa-title"></span> <a href="#" class="sp-remove-group" title="Remove"><i class="fa fa-trash-o"></i></a></h4>';
				echo '<div class="sp-group-content">';

				foreach ( $this->field['fields'] as $field_key => $field ) {
					$field['sub'] = true;
					$unique       = $this->unique . '[' . $this->field['id'] . '][' . $key . ']';
					$value        = ( isset( $field['id'] ) && isset( $this->value[ $key ][ $field['id'] ] ) ) ? $this->value[ $key ][ $field['id'] ] : '';
					echo sp_eap_add_element( $field, $value, $unique );
				}

				// echo '<div class="sp-element sp-text-right"><a href="#" class="button sp-warning-primary sp-remove-group">'. __( 'Remove', 'easy-accordion-free' ) .'</a></div>';
				echo '</div>';
				echo '</div>';

			}
		}

		echo '</div>';

		echo '<a href="#" class="button button-primary sp-add-group">' . $this->field['button_title'] . '</a>';

		echo $this->element_after();

	}

}

?>
