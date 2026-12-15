<?php
/**
 * Starter Darkroom: a dark, image-first portfolio for photographers.
 *
 * theme.json holds the palette, type and spacing. This file loads style.css, registers the
 * block styles the patterns use, and adds one small script so the header turns solid once
 * the full-screen cover has scrolled away.
 */

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'starter-darkroom', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );
	wp_register_script( 'starter-darkroom-header', '', array(), false, array( 'in_footer' => true ) );
	wp_enqueue_script( 'starter-darkroom-header' );
	wp_add_inline_script( 'starter-darkroom-header', "(function(){var h=document.querySelector('.site-header');if(!h)return;var c=document.querySelector('.hero-cover');function f(){h.classList.toggle('is-solid',!c||scrollY>c.offsetHeight-80)}addEventListener('scroll',f,{passive:true});f()})();" );
} );

add_action( 'after_setup_theme', function () {
	add_editor_style( 'style.css' );
} );

add_action( 'init', function () {
	register_block_style( 'core/paragraph', array( 'name' => 'label', 'label' => 'Label' ) );
	register_block_style( 'core/heading', array( 'name' => 'serif', 'label' => 'Serif italic' ) );
	register_block_style( 'core/group', array( 'name' => 'card', 'label' => 'Card' ) );
	register_block_style( 'core/group', array( 'name' => 'card-featured', 'label' => 'Card, featured' ) );
	register_block_style( 'core/post-template', array( 'name' => 'mosaic', 'label' => 'Mosaic (first one large)' ) );
	register_block_style( 'core/image', array( 'name' => 'mono', 'label' => 'Black and white' ) );
	register_block_style( 'core/cover', array( 'name' => 'mono', 'label' => 'Black and white' ) );

	register_block_pattern_category( 'starter-darkroom', array( 'label' => 'Photographer portfolio' ) );
} );
