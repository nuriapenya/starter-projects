<?php
/**
 * Starter Studio: a portfolio for designers and small studios.
 *
 * Everything visual lives in theme.json and style.css. This file only loads the stylesheet
 * and registers the block styles the patterns use, so the Site Editor and agents can apply them.
 */

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'starter-studio', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );
} );

add_action( 'after_setup_theme', function () {
	add_editor_style( 'style.css' );
} );

add_action( 'init', function () {
	register_block_style( 'core/paragraph', array( 'name' => 'label', 'label' => 'Label' ) );
	register_block_style( 'core/site-title', array( 'name' => 'wordmark', 'label' => 'Wordmark' ) );
	register_block_style( 'core/post-template', array( 'name' => 'numbered', 'label' => 'Numbered cards' ) );
	register_block_style( 'core/columns', array( 'name' => 'ruled', 'label' => 'Ruled' ) );

	register_block_pattern_category( 'starter-studio', array( 'label' => 'Studio portfolio' ) );
} );
