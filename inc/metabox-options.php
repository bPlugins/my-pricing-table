<?php if ( ! defined( 'ABSPATH' )  ) { die; } // Cannot access directly.

//
// Metabox of the PAGE
// Set a unique slug-like ID
//
$prefix = '_bpptable_';

//
// Create a metabox
//
CSF::createMetabox( $prefix, array(
  'title'        => esc_html__('Pricing Table Settings', 'my-pricing-table'),
  'post_type'    => 'bppt-pricing-table',
  'show_restore' => true,
) );


//
// section: Pricing Table section
//
CSF::createSection( $prefix, array(
  'fields' => array(
  // A Notice
  array(
    'type'    => 'notice',
    'style'   => 'info',
    'content' => '<h3>' . esc_html__('Please, Click on the "Add New Pricing Table" button to create new pricing table Items.', 'my-pricing-table') . '</h3>',
  ),
  array(
    'id'        => 'pricing_demo',
    'type'      => 'image_select',
    'title'     => esc_html__('Choose Pricing Table Style', 'my-pricing-table'),
    'options'   => array(
      'demo-1' => plugins_url( '../public/img/demo-1.png' , __FILE__ ),
      'demo-2' => plugins_url( '../public/img/demo-2.png' , __FILE__ ),
      'demo-3' => plugins_url( '../public/img/demo-3.png' , __FILE__ ),
      'demo-4' => plugins_url( '../public/img/demo-4.png' , __FILE__ ),
      'demo-5' => plugins_url( '../public/img/demo-5.png' , __FILE__ ),
    ),
    'default'   => array( 'demo-1')
  ),
 // Pricing Table controls
    array(
      'id'          => 'pricing_table',
      'type'        => 'group',
      'title'       => esc_html__('Pricing Table','my-pricing-table'),
      'button_title'=> esc_html__('Add New Pricing Table', 'my-pricing-table'),
      'accordion_title_number'  => true,
      'accordion_title_prefix'  => esc_html__('Pricing Table :: ', 'my-pricing-table'),
      'fields'      => array(
        // A Submessage

        array(
          'id'      => 'plan_name',
          'type'    => 'text',
          'title'   => esc_html__('Plan Name', 'my-pricing-table'),
          'desc'    => esc_html__('Input Your Pricing Plan Name', 'my-pricing-table'),
          'default' => esc_html__('Basic Plan', 'my-pricing-table'),
        ),
        array(
          'id'      => 'plan_price',
          'type'    => 'text',
          'title'   => esc_html__('Plan Price', 'my-pricing-table'),
          'desc'    => esc_html__('Set Your Plan Price', 'my-pricing-table'),
          'default' => 22,
        ),
        array(
          'id'       => 'plan_currency',
          'type'     => 'button_set',
          'title'    => esc_html__('Currency', 'my-pricing-table'),
          'options'  => array(
            '$'     => '$',
            '¥'    => '¥',
            '€'     => '€',
            '৳'     => '৳',
            '﷼'     => esc_html__('rial', 'my-pricing-table'),
          ),
          'default'  =>'$',
        ),
        array(
          'id'      => 'plan_price_unit',
          'type'    => 'text',
          'title'   => esc_html__('Plan Price Unit Text', 'my-pricing-table'),
          'desc'    => esc_html__('Set Your Plan Price Unit', 'my-pricing-table'),
          'default' => esc_html__('Per Month', 'my-pricing-table'),
        ),
        array(
          'id'       => 'plan_color_opt1',
          'type'     => 'button_set',
          'title'    => esc_html__('Color scheme', 'my-pricing-table'),
          'options'  => array(
            'none'      => esc_html__('default', 'my-pricing-table'),
            'basic'     => esc_html__('cyan', 'my-pricing-table'),
            'standard'  => esc_html__('Blue', 'my-pricing-table'),
            'ultimite'  => esc_html__('Red', 'my-pricing-table'),
          ),
          'default'  => 'none',
          'dependency'  => array('pricing_demo', '==', 'demo-1', 'all'),
        ),
        array(
          'id'       => 'plan_color_opt2',
          'type'     => 'button_set',
          'title'    => esc_html__('Color scheme', 'my-pricing-table'),
          'options'  => array(
            'none'    => esc_html__('default', 'my-pricing-table'),
            'pink'    => esc_html__('Pink', 'my-pricing-table'),
            'purple'  => esc_html__('Purple', 'my-pricing-table'),
            'sky'     => esc_html__('Sky blue', 'my-pricing-table'),
            'lemon'   => esc_html__('Lemon', 'my-pricing-table'),
          ),
          'default'  => 'none',
          'dependency'  => array('pricing_demo', '==', 'demo-2', 'all'),
        ),
        array(
          'id'       => 'plan_color_opt3',
          'type'     => 'button_set',
          'title'    => esc_html__('Color scheme', 'my-pricing-table'),
          'options'  => array(
            'none'    => esc_html__('default', 'my-pricing-table'),
            'purple'  => esc_html__('Purple', 'my-pricing-table'),
            'pink'    => esc_html__('Pink', 'my-pricing-table'),
          ),
          'default'  => 'none',
          'dependency'  => array('pricing_demo', '==', 'demo-3', 'all'),
        ),
        array(
          'id'       => 'plan_color_opt4',
          'type'     => 'button_set',
          'title'    => esc_html__('Color scheme', 'my-pricing-table'),
          'options'  => array(
            'none'    => esc_html__('default', 'my-pricing-table'),
            'orange'  => esc_html__('Orange', 'my-pricing-table'),
            'purple'  => esc_html__('Purple', 'my-pricing-table'),
          ),
          'default'  => 'none',
          'dependency'  => array('pricing_demo', '==', 'demo-4', 'all'),
        ),
        array(
          'id'       => 'plan_color_opt5',
          'type'     => 'button_set',
          'title'    => esc_html__('Color scheme', 'my-pricing-table'),
          'options'  => array(
            'none'   => esc_html__('default', 'my-pricing-table'),
            'green'  => esc_html__('Green', 'my-pricing-table'),
            'blue'   => esc_html__('Blue', 'my-pricing-table'),
          ),
          'default'  => 'none',
          'dependency'  => array('pricing_demo', '==', 'demo-5', 'all'),
        ),
        array(
          'id'      => 'plan_recommended',
          'type'    => 'switcher',
          'title'   => esc_html__('Recommended Plan','my-pricing-table'),
          'text_on'  => esc_html__('Yes', 'my-pricing-table'),
          'text_off' => esc_html__('No', 'my-pricing-table'),
          'default' => false,
          'dependency'  => array('pricing_demo', '==', 'demo-1', 'any'),
        ),
        array(
          'id'      => 'plan_recommded_text',
          'type'    => 'text',
          'title'   => esc_html__('Input Featured text','my-pricing-table'),
          'default' => esc_html__('Hot', 'my-pricing-table'),
          'dependency' => array( 'plan_recommended', '==', 'true' ),
        ),
        array(
          'id'      => 'plan_btn_text',
          'type'    => 'text',
          'title'   => esc_html__('Plan Button Text', 'my-pricing-table'),
          'desc'    => esc_html__('Input Your Plan Button  Label text', 'my-pricing-table'),
          'default' => esc_html__('Order Now', 'my-pricing-table'),
        ),
        array(
          'id'      => 'plan_btn_link',
          'type'    => 'text',
          'title'   => esc_html__('Plan Button Link', 'my-pricing-table'),
          'desc'    => esc_html__('Input Your Button Link', 'my-pricing-table'),
          'dependency' => array( 'plan_btn_text', '!=', '' ),
        ),

        // A Heading
        array(
          'type'    => 'subheading',
          'content' => esc_html__('Plan Features', 'my-pricing-table'),
        ),

        // Plan features
        array(
          'id'     => 'plan_features',
          'type'   => 'group',
          'title'  => esc_html__('Plan Feature Items', 'my-pricing-table'),
          'button_title'  => __('Add Features', 'my-pricing-table'),
          'accordion_title_number'  => true,
          'fields' => array(

            array(
              'id'    => 'feat_item_chk',
              'type'  => 'checkbox',
              'title' => esc_html__('Enable/Disable', 'my-pricing-table'),
              'desc'  => esc_html__('Check this box to Enable this item', 'my-pricing-table'),
              'class' => 'pt_item_check',
              'dependency' => array( 'pricing_demo', 'any', 'demo-4,demo-5', 'all'),
            ),       
            array(
              'id'    => 'feat_item',
              'type'  => 'text',
              'title' => esc_html__('Item', 'my-pricing-table'),
            ), 

          ),
        ),
    
      ),

    ),

    
  ) // End fields


) );
