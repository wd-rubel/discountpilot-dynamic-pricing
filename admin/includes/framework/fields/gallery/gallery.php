<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: gallery
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'DSPILOT_Field_gallery' ) ) {
  class DSPILOT_Field_gallery extends DSPILOT_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $args = wp_parse_args( $this->field, array(
        'add_title'   => esc_html__( 'Add Gallery', 'discountpilot-dynamic-pricing' ),
        'edit_title'  => esc_html__( 'Edit Gallery', 'discountpilot-dynamic-pricing' ),
        'clear_title' => esc_html__( 'Clear', 'discountpilot-dynamic-pricing' ),
      ) );

        $gal = $this->value;

    


      $hidden = ( empty( $this->value ) ) ? ' hidden' : '';

      echo wp_kses_post($this->field_before());

      echo '<ul>';
      if ( ! empty( $this->value ) ) {

        $values = explode( ',', $this->value );

        foreach ( $values as $id ) {
          $attachment = wp_get_attachment_image_src( $id, 'thumbnail' );
          echo '<li><img src="'. esc_url( $attachment[0] ) .'" /></li>';
        }

      }
      echo '</ul>';

      echo '<a href="#" class="button button-primary dspilot-button">'. esc_html($args['add_title']) .'</a>';
      echo '<a href="#" class="button dspilot-edit-gallery'. esc_attr( $hidden ) .'">'. esc_html($args['edit_title']) .'</a>';
      echo '<a href="#" class="button dspilot-warning-primary dspilot-clear-gallery'. esc_attr( $hidden ) .'">'. esc_html($args['clear_title']) .'</a>';
      echo '<input type="hidden" name="'. esc_attr( $this->field_name() ) .'" value="'. esc_attr( $this->value ) .'"'. esc_attr($this->field_attributes()) .'/>';

      echo wp_kses_post($this->field_after());

    }

  }
}
