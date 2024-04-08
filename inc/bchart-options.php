<?php if ( ! defined( 'ABSPATH' )  ) { die; } // Cannot access directly.

//
// Metabox of the PAGE
// Set a unique slug-like ID
//
$prefix = '_bpbcbchart_';

CSF::createMetabox( $prefix, array(
  'title'        => 'B Chart Options',
  'post_type'    => 'bchart',
  'show_restore' => true,
) );

//
// Create a section
//
CSF::createSection( $prefix, array(
  'title'  => 'b-Chart Settings',
  'icon'   => 'fas fa-cofig',
  'fields' => array(
    array(
      'id'    => 'bchart_width',
      'type'  => 'dimensions',
      'title' => 'Chart Width',
      'desc' => 'Set Chart Width, Default Value "100%" ',
      'height' => false,
      'default'  => array(
        'width'  => '100',
        'unit'   => '%',
      ),
      'units'   => array('%')
    ), 
    array(
      'id'    => 'chart_type',
      'type'  => 'select',
      'title' => 'Chart Type',
      'desc' => 'Select Chart Type From The List',
      'options'     => array(
        'line' => 'Line',
        'bar' => 'Bar',
        'radar' => 'Radar',
        'doughnut' => 'Doughnut',
        'polarArea' => 'PolarArea',
      ),
      'default'     => 'line',
    ), 
    array(
      'id'    => 'chart_label_name',
      'type'  => 'text',
      'title' => 'Chart Labels',
      'desc' => 'Input List of Label Name by comma(\',\') separate',
      'default'=> 'January, February, March,'
    ), 

    // Data Group
    array(
      'id'        => 'data_chart_opt',
      'type'      => 'group',
      'title'     => 'Chart Data',
      'button_title'=> 'Add New Chart Data',
      'fields'    => array(

        array(
          'id'    => 'chart_label',
          'type'  => 'text',
          'title' => 'Data Label',
          'default'=> 'T-Shirt'
        ), 
        
        // Chart Data
        array(
          'id'        => 'chart_datas',
          'type'      => 'group',
          'title'     => 'Data',
          'button_title'=> ' Add New Data',
          'fields'    => array(
            array(
              'id'    => 'data',
              'type'  => 'text',
              'title' => 'Chart Data',
              'default'=> 2,
            ),
    
          ),
        ), // End of Data
        array(
          'id'    => 'data_bg',
          'type'  => 'color',
          'title' => 'Data Background',
          'default'=> 'rgba(30,115,190,0.92)',
        ),
        array(
          'id'    => 'data_bder_color',
          'type'  => 'color',
          'title' => 'Border Background',
          'default'=> 'rgba(30,115,190,0.2)',
        ),
        array(
          'id'    => 'chart_border',
          'type'  => 'spinner',
          'title' => 'Border Width',
          'desc'  => 'Show border Width in px',
          'default'=> 2,
        ), 
        // End of Data Option
      ),
    ),

    // Chart Title and Config
    array(
      'id'    => 'chart_point_style',
      'type'  => 'select',
      'title' => 'Chart Pointer Style',
      'desc' => 'Choose Pointer Style From The List, Leave Blank for Default Value',
      'options'  => array(
        'circle' => 'Circle',
        'cross' => 'Cross',
        'crossRot' => 'CrossRot',
        'dash' => 'Dash',
        'line' => 'Line',
        'rect' => 'Rect',
        'rectRounded' => 'RectRounded',
        'rectRot' => 'RectRot',
        'star' => 'star',
        'triangle' => 'Triangle'
      ),
      'default'     => 'line'
    ),
    array(
      'id'    => 'pointer_size',
      'type'  => 'spinner',
      'title' => 'Pointer Size',
      'desc' => 'Input Pointer Size',
      'default'=> 2,
    ),
    array(
      'id'    => 'pointer_hover_radius',
      'type'  => 'spinner',
      'title' => 'Pointer Hover Size',
      'desc' => 'Input Pointer  Size On Hover',
      'default'=> 4,
    ),
    //End Chart Pointer Style and Config
    array(
      'id'    => 'chart_grid_color',
      'type'  => 'color',
      'title' => 'Chart Grid Color',
      'desc' => 'Choose Custom Grid Color, Leave Blank for Default Value',
      'default'=> '#ddd',
    ),
    array(
      'id'    => 'chart_label_color',
      'type'  => 'color',
      'title' => 'Chart Grid Label Color',
      'desc' => 'Choose Grid Label Color, Leave Blank for Default Value',
      'default'=> '#555',
    ),
    // End oF Chart Grid and Label
    array(
      'id'    => 'legend_position',
      'type'  => 'select',
      'title' => 'Legend Position',
      'desc' => 'Choose Legend Position From The List',
      'options'     => array(
        'top' => 'Top',
        'left' => 'Left',
        'bottom' => 'Bottom',
        'right' => 'Right',
      ),
      'default'     => 'top'
    ), 
    array(
      'id'    => 'legend_color',
      'type'  => 'color',
      'title' => 'legend Color',
      'desc' => 'Choose legend Color',
      'default'=> '#222'
    ), 
    array(
      'id'    => 'legend_pstyle',
      'type'  => 'switcher',
      'title' => 'legend Point Style',
      'desc' => 'Enable or Disable legend Point Style',
      'default'=> true,
    ), 
    // End Legend and Config

    //Title and  Subtitle
    // Sub-heading
    array(
      'type'    => 'notice',
      'style'   => 'success',
      'content' => 'Chart Title and Subtitle Options : ',
      'class' => 'option_title',
    ),
    array(
      'id'    => 'chart_title_opt',
      'type'  => 'switcher',
      'title' => 'Title Content',
      'desc'  => 'Show or Hide Chart Title',
      'text_on'  => 'Show',
      'text_off' => 'Hide',
      'text_width' => 70,
      'default'=> true,
    ),   
    array(
      'id'    => 'chart_title',
      'type'  => 'text',
      'title' => 'Title',
      'desc' => 'Input Chart Name/Title Here',
      'default'=> 'Selling Report of Company',
      'dependency' => array( 'chart_title_opt', '==', '1' )
    ), 
    array(
      'id'    => 'title_color',
      'type'  => 'color',
      'title' => 'Title Color',
      'desc' => 'Choose Title Color',
      'default'=> '#000',
      'dependency' => array( 'chart_title_opt', '==', '1' )
    ), 
    array(
      'id'    => 'title_font_size',
      'type'  => 'number',
      'title' => 'Title Font-Size',
      'desc' => 'Input Title Font-Size, No Need to use (px or em) Just Use Number',
      'default'=> '16',
      'dependency' => array( 'chart_title_opt', '==', '1' )
    ), 
    // Chart Sub-Title and Config
    array(
      'id'    => 'chart_subtitle_opt',
      'type'  => 'switcher',
      'title' => 'SubTitle Content',
      'desc'  => 'Show or Hide Chart Sub-Title',
      'text_on'  => 'Show',
      'text_off' => 'Hide',
      'text_width' => 70,
      'default'=> true,
    ),  
    array(
      'id'    => 'chart_subtitle',
      'type'  => 'text',
      'title' => 'Subtitle',
      'desc' => 'Input Chart Subtitle Here',
      'default'=> 'Subtitle',
      'dependency' => array( 'chart_subtitle_opt', '==', '1' )
    ), 
    array(
      'id'    => 'subtitle_color',
      'type'  => 'color',
      'title' => 'Subtitle Color',
      'desc' => 'Choose Subtitle Color',
      'default'=> '#333',
      'dependency' => array( 'chart_subtitle_opt', '==', '1' )
    ), 
    array(
      'id'    => 'subtitle_font_size',
      'type'  => 'number',
      'title' => 'Subtitle Font-Size',
      'desc' => 'Input Subtitle Font-Size, No Need to use (px or em) Just Use Number',
      'default'=> '14',
      'dependency' => array( 'chart_subtitle_opt', '==', '1' )
    ), 

  // End Title and Sub-Title area

  // Sub-heading
  array(
    'type'    => 'notice',
    'style'   => 'success',
    'content' => 'Chart Animation Options : ',
    'class' => 'option_title',
  ),
  array(
    'id'    => 'animation_loop',
    'type'  => 'switcher',
    'title' => 'Animation Loop',
    'desc' => 'Enable or Disable Animation Loop',
    'default'=> false,
  ), 
  array(
    'id'    => 'animation_type',
    'type'  => 'select',
    'title' => 'Animation Type',
    'subtitle' => 'Chart Border Animation',
    'desc' => 'Choose Animation Type From The List',
    'options'     => array(
    'linear' => 'Linear',
    'easeInQuad' => 'EaseInQuad',
    'easeOutQuad' => 'EaseOutQuad',
    'easeInOutQuad' => 'EaseInOutQuad',
    'easeInCubic' => 'EaseInCubic',
    ),
    'default'     => 'Linear'
  ), 
  array(
    'id'    => 'animation_duration',
    'type'  => 'number',
    'title' => 'Animation Duration',
    'desc' => 'Input Animation Duration Here',
    'default'=> 1000,
  ), 



  )

) );





