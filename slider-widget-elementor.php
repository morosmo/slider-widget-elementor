<?php

/**
 * Plugin Name: Slider Elementor Addon
 * Description: Customized elementor widgets developed specifically for slider.
 * Version:     1.0.0
 * Author:      Mohsin Shakeel
 * Text Domain: unqork-elementor-addon
 *
 * Requires Plugins: elementor
 * Elementor tested up to: 3.25.0
 * Elementor Pro tested up to: 3.25.0
 */

//Register widgets....

function register_slider_widgets($widgets_manager)
{
	//Widget Files
	require_once(__DIR__ . '/widgets/grid-slider.php');


	//Widget Registrations
	$widgets_manager->register(new \Grid_Animated_Slides());
}
add_action('elementor/widgets/register', 'register_slider_widgets');


//Register scripts and styles for widgets....

function elementor_test_widgets_dependencies()
{	
	/* Scripts */
	wp_register_script('grid-slides-script', plugins_url('assets/js/grid-slider.js', __FILE__), ['jquery', 'elementor-frontend'], '1.0.0', true);
	// ✅ Enqueue the Script
	wp_enqueue_script('grid-slides-script');

	/* Styles */
	wp_register_style('grid-slides-style', plugins_url('assets/css/grid-slider.css', __FILE__));
	// ✅ Enqueue the style
	wp_enqueue_style('grid-slides-style');
}
add_action('elementor/frontend/before_enqueue_scripts', 'elementor_test_widgets_dependencies');

function enqueue_swiper_assets() {
    // Swiper JS
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        array(),
        '11.0.0',
        true
    );

    // Swiper CSS
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        array(),
        '11.0.0'
    );
}
add_action('wp_enqueue_scripts', 'enqueue_swiper_assets');