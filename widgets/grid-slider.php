<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Grid_Animated_Slides extends \Elementor\Widget_Base
{

  public function get_name(): string
  {
    return 'grid_animated_slides';
  }

  public function get_title(): string
  {
    return esc_html__('Animated Slides', 'ms-ms-elementor-addon-addon');
  }

  public function get_icon(): string
  {
    return 'eicon-upgrade-crown';
  }

  public function get_categories(): array
  {
    return ['basic'];
  }

  public function get_keywords(): array
  {
    return ['slides', 'grid', 'animated'];
  }

  public function get_script_depends(): array
  {
    return ['grid-slides-script'];
  }

  public function get_style_depends(): array
  {
    return ['grid-slides-style'];
  }

  // Register Controls
  protected function register_controls(): void
  {
    //Content Area-----------------------------------

    $this->start_controls_section(
      'slides_image_section',
      [
        'label' => esc_html__('Query Settings', 'ms-elementor-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
      ]
    );
    $this->add_control(
			'fallback_image',
			[
				'label' => esc_html__( 'Choose Image', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);
    $this->add_control(
      'query_id',
      [
        'label' => __('Query ID', 'ms-elementor-addon'),
        'type' => \Elementor\Controls_Manager::NUMBER,
        // 'frontend_available' => true,
      ]
    );
    $this->add_control(
      'slide_gap',
      [
        'label' => __('Slide Gap', 'ms-elementor-addon'),
        'type' => \Elementor\Controls_Manager::NUMBER,
        'default' => 10,
        'frontend_available' => true,
      ]
    );
    $this->add_control(
      'delay',
      [
        'label' => __('Slide Delay', 'ms-elementor-addon'),
        'type' => \Elementor\Controls_Manager::NUMBER,
        'default' => 2500,
        'frontend_available' => true,
      ]
    );
    $this->add_control(
      'scroll_speed',
      [
        'label' => __('Scroll Speed', 'ms-elementor-addon'),
        'type' => \Elementor\Controls_Manager::NUMBER,
        'default' => 2000,
        'frontend_available' => true,
      ]
    );
    $this->end_controls_section();

    //Style Area-------------------------------
    //Image Styles
    $this->start_controls_section(
      'slide_image_styles',
      [
        'label' => esc_html__('Image Styles', 'ms-elementor-addon'),
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_control(
			'width',
			[
				'label' => esc_html__( 'Width', 'ms-elementor-addon' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => '%',
					'size' => 50,
				],
				'selectors' => [
					'{{WRAPPER}} .swiper-slide' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
    $this->add_control(
      'height',
      [
        'label' => esc_html__('Height', 'ms-elementor-addon'),
        'type' => \Elementor\Controls_Manager::SLIDER, 
        'frontend_available' => true,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range' => [
          'px' => [
            'min' => 0,
            'max' => 1000,
            'step' => 5,
          ],
          '%' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'default' => [
          'unit' => 'px',
          'size' => 219,
        ],
        'selectors' => [
          '{{WRAPPER}} .swiper-slide img' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_control(
      'border_radius',
      [
        'label' => esc_html__('Border Radius', 'ms-elementor-addon'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'frontend_available' => true,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range' => [
          'px' => [
            'min' => 0,
            'max' => 100,
            'step' => 1,
          ],
          '%' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'default' => [
          'unit' => '%',
          'size' => 10,
        ],
        'selectors' => [
          '{{WRAPPER}} .swiper-slide' => 'border-radius: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }


  protected function render(): void
  {
    $settings = $this->get_settings_for_display();
    $query_id = $settings['query_id'] ? $settings['query_id'] : 0;
    $fallback_image = $settings['fallback_image']['url'] ? $settings['fallback_image']['url'] : '';
    $queries = \Jet_Engine\Query_Builder\Manager::instance()->get_queries_for_options();
    $query = \Jet_Engine\Query_Builder\Manager::instance()->get_query_by_id( $query_id );
    $query_items = $query->get_items();
    // echo '<pre>';
    // print_r($settings);
    // print_r($query_items);
    // echo '</pre>';
?>
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <?php
        foreach ($query_items as $item) {
          $imageID = get_post_thumbnail_id( $item->ID );
          $link = get_permalink( $item->ID );
          $image = wp_get_attachment_image_src($imageID, 'full');
          if (!$image) {
            echo '<div class="swiper-slide"><a href="'. esc_url($link) .'"><img src="' . esc_url($fallback_image) . '" /></a></div>';
          }else{
            $image = $image[0];
            echo '<div class="swiper-slide"><a href="'. esc_url($link) .'"><img src="' . esc_url($image) . '" /></a></div>';

          }
        }
        ?>
      </div>
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>
    </div>
<?php
  }

  protected function content_template(): void {}
}
