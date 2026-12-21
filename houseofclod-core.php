<?php
/**
 * Plugin Name: House of Clod Core
 * Description: Custom content for the House of Clod: Earthen Yoga site.
 * Version: 1.0
 * Author: Essence Ferguson
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Stop if this file is opened directly.
}

add_action( 'init', 'houseofclod_register_content' );

function houseofclod_register_content() {

	// 1. Post type
	register_post_type( 'yoga_class', array(
		'labels'       => array(
			'name'          => 'Classes',
			'singular_name' => 'Class',
			'add_new_item'  => 'Add New Class',
		),
		'public'       => true,
		'has_archive'  => true,
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'rewrite'      => array( 'slug' => 'yoga-classes' ),
		'menu_icon'    => 'dashicons-heart',
	) );

	// 2. Taxonomy
	register_taxonomy( 'class_style', 'yoga_class', array(
		'labels'       => array(
			'name'          => 'Class Styles',
			'singular_name' => 'Class Style',
		),
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'class-style' ),
	) );

	// 3. Custom fields
	foreach ( array( 'price', 'duration', 'instructor' ) as $key ) {
		register_post_meta( 'yoga_class', $key, array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
		) );
	}
}