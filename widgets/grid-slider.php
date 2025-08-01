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
      'query_id',
      [
        'label' => __('Query ID', 'ms-ms-elementor-addon-addon'),
        'type' => \Elementor\Controls_Manager::NUMBER,
        // 'frontend_available' => true,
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
    $this->add_responsive_control(
      'layout_content',
      [
        'label' => esc_html__('Layout', 'ms-elementor-addon'),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => '',
        'options' => [
          '' => esc_html__('Default', 'ms-elementor-addon'),
          '1fr' => esc_html__('One Column', 'ms-elementor-addon'),
        ],
        'selectors' => [
          '{{WRAPPER}} .unqork-slides-wrapper' => 'grid-template-columns: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'gap_between_layers',
      [
        'label' => esc_html__('Items Gap', 'ms-elementor-addon'),
        'type' => \Elementor\Controls_Manager::NUMBER,
        'selectors' => [
          '{{WRAPPER}} .unqork-slides-content' => 'gap: {{VALUE}}px',
        ],
      ]
    );
    $this->add_control(
      'image_opacity',
      [
        'label' => esc_html__('Opacity', 'ms-elementor-addon'),
        'type' => Controls_Manager::SLIDER,
        'range' => [
          'px' => [
            'max' => 1,
            'min' => 0.10,
            'step' => 0.01,
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} .uq-slide-layer img' => 'opacity: {{SIZE}};',
        ],
      ]
    );
    $this->end_controls_section();
  }


  protected function render(): void
  {
    $settings = $this->get_settings_for_display();
    $query_id = $settings['query_id'] ? $settings['query_id'] : 0;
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
            echo '<div class="swiper-slide"><a href="'. esc_url($link) .'"><img src="http://slider.local/wp-content/uploads/2025/07/img-scaled.jpg" /></a></div>';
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
