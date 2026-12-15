<?php
/**
 * Title: About, with press and a client quote
 * Slug: starter-darkroom/about
 * Categories: starter-darkroom, about
 * Description: A portrait, a short first-person bio, where the work has appeared, and one quote from a client. Replace the press names with your own, or remove the row.
 */
$portrait = esc_url( get_theme_file_uri( 'assets/images/portrait.jpg' ) );
?>
<!-- wp:group {"tagName":"section","anchor":"about","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1600px"}} -->
<section id="about" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","className":"stack-md","style":{"spacing":{"blockGap":{"left":"clamp(24px, 5vw, 80px)"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center stack-md">
		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
			<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","className":"is-style-mono"} -->
			<figure class="wp-block-image size-full is-style-mono"><img src="<?php echo $portrait; ?>" alt="Portrait of Elio Marsh" style="aspect-ratio:4/5;object-fit:cover"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">About</p><!-- /wp:paragraph -->
			<!-- wp:heading {"className":"is-style-serif","style":{"typography":{"fontSize":"clamp(32px, 3.6vw, 52px)"}}} -->
			<h2 class="wp-block-heading is-style-serif" style="font-size:clamp(32px, 3.6vw, 52px)">I like the quiet minute after everyone stops posing.</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"soft","fontSize":"medium"} --><p class="has-soft-color has-text-color has-medium-font-size">I've been photographing people for twelve years, first for newspapers, now for couples, magazines and the odd book cover. I work with very little kit and a lot of patience.</p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"textColor":"soft","fontSize":"medium"} --><p class="has-soft-color has-text-color has-medium-font-size">Based in Lisbon. Happy to travel, and I speak English, Portuguese and some Spanish.</p><!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"margin":{"top":"28px"},"padding":{"top":"18px"},"blockGap":"10px 28px"},"border":{"top":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
			<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;margin-top:28px;padding-top:18px">
				<!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">As seen in</p><!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-label"} --><p class="is-style-label">Harbour Quarterly</p><!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-label"} --><p class="is-style-label">The Sunday Review</p><!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"is-style-label"} --><p class="is-style-label">Norte Journal</p><!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:columns {"className":"stack-md","style":{"spacing":{"margin":{"top":"clamp(56px, 8vw, 110px)"},"padding":{"top":"clamp(28px, 4vw, 48px)","bottom":"clamp(28px, 4vw, 48px)"}},"border":{"top":{"color":"var:preset|color|line","width":"1px"},"bottom":{"color":"var:preset|color|line","width":"1px"}}}} -->
	<div class="wp-block-columns stack-md" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px;margin-top:clamp(56px, 8vw, 110px);padding-top:clamp(28px, 4vw, 48px);padding-bottom:clamp(28px, 4vw, 48px)">
		<!-- wp:column {"width":"25%"} -->
		<div class="wp-block-column" style="flex-basis:25%"><!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">Ana &amp; Tomás, 2026</p><!-- /wp:paragraph --></div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column"><!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>We barely noticed him all day, then the photos arrived and we cried at the kitchen table.</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote --></div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
