<?php
/**
 * Starter Catalogue: a portfolio and print shop for painters and printmakers.
 *
 * theme.json holds the palette, type and spacing. This file loads style.css, registers the
 * block styles the patterns use, and the "work_no" field (the catalogue number on each
 * work's label card). Prints are WooCommerce products.
 */

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'starter-catalogue', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );
} );

add_action( 'after_setup_theme', function () {
	add_editor_style( 'style.css' );
	add_theme_support( 'woocommerce' );
} );

add_action( 'init', function () {
	register_post_meta( 'post', 'work_no', array(
		'type'          => 'string',
		'single'        => true,
		'show_in_rest'  => true,
		'description'   => 'Catalogue number shown on the work\'s label card, for example 021.',
		'auth_callback' => function () { return current_user_can( 'edit_posts' ); },
	) );

	register_block_style( 'core/paragraph', array( 'name' => 'label', 'label' => 'Label' ) );
	register_block_style( 'core/post-template', array( 'name' => 'label-cards', 'label' => 'Label cards' ) );
	register_block_style( 'core/post-template', array( 'name' => 'index', 'label' => 'Index rows' ) );
	register_block_style( 'core/group', array( 'name' => 'ruled', 'label' => 'Ruled cells' ) );
	register_block_style( 'core/button', array( 'name' => 'alt', 'label' => 'Paper' ) );
	register_block_style( 'core/list', array( 'name' => 'cv', 'label' => 'CV rows' ) );

	register_block_pattern_category( 'starter-catalogue', array( 'label' => 'Artist portfolio and shop' ) );
} );
