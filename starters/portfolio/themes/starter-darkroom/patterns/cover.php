<?php
/**
 * Title: Full-screen cover with name
 * Slug: starter-darkroom/cover
 * Categories: starter-darkroom, banner
 * Description: One photograph, full screen, in black and white, with the photographer's name at poster size. Swap the image for your strongest frame.
 */
$cover = esc_url( get_theme_file_uri( 'assets/images/cover.jpg' ) );
?>
<!-- wp:cover {"url":"<?php echo $cover; ?>","dimRatio":0,"focalPoint":{"x":0.5,"y":0.3},"minHeight":100,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"align":"full","className":"hero-cover is-style-mono","style":{"spacing":{"padding":{"bottom":"clamp(24px, 5vw, 56px)","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}}} -->
<div class="wp-block-cover alignfull is-dark has-custom-content-position is-position-bottom-left hero-cover is-style-mono" style="padding-right:var(--wp--preset--spacing--50);padding-bottom:clamp(24px, 5vw, 56px);padding-left:var(--wp--preset--spacing--50);min-height:100vh"><img class="wp-block-cover__image-background" alt="Black and white portrait of a woman looking up into window light" src="<?php echo $cover; ?>" style="object-position:50% 30%" data-object-fit="cover" data-object-position="50% 30%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
	<!-- wp:columns {"verticalAlignment":"bottom","className":"stack-md"} -->
	<div class="wp-block-columns are-vertically-aligned-bottom stack-md">
		<!-- wp:column {"verticalAlignment":"bottom","width":"75%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:75%">
			<!-- wp:heading {"level":1,"className":"hero-title"} -->
			<h1 class="wp-block-heading hero-title"><em>Portraits, weddings and weather by</em>Elio Marsh</h1>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom">
			<!-- wp:paragraph {"align":"right","className":"is-style-label","style":{"spacing":{"margin":{"bottom":"4px"}}}} -->
			<p class="has-text-align-right is-style-label" style="margin-bottom:4px">Lisbon · Booking across Europe</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"align":"right","className":"is-style-label","textColor":"muted","style":{"spacing":{"margin":{"top":"0"}}}} -->
			<p class="has-text-align-right is-style-label has-muted-color has-text-color" style="margin-top:0">Now booking summer 2027</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div></div>
<!-- /wp:cover -->
