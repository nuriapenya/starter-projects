<?php
/**
 * Title: Hero: wordmark, promise and facts
 * Slug: starter-studio/hero
 * Categories: starter-studio, header
 * Description: The site title at poster size, a one-line promise, three numbers and availability.
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"clamp(24px, 6vw, 72px)"}}},"layout":{"type":"constrained","contentSize":"1440px"}} -->
<div class="wp-block-group alignfull" style="padding-top:clamp(24px, 6vw, 72px)">
	<!-- wp:site-title {"level":1,"className":"is-style-wordmark"} /-->
	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"clamp(28px, 4vw, 48px)"},"padding":{"top":"16px"}},"border":{"top":{"color":"var:preset|color|ink","width":"1px"}}}} -->
	<div class="wp-block-columns" style="border-top-color:var(--wp--preset--color--ink);border-top-width:1px;margin-top:clamp(28px, 4vw, 48px);padding-top:16px">
		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:paragraph {"fontSize":"large","style":{"typography":{"letterSpacing":"-0.02em","lineHeight":"1.15"}}} -->
			<p class="has-large-font-size" style="letter-spacing:-0.02em;line-height:1.15">Brand identities that <em>stay put</em> for a decade.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"28px"}}} -->
			<div class="wp-block-group">
				<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"4px"}}} -->
				<div class="wp-block-group"><!-- wp:paragraph {"className":"stat-num"} --><p class="stat-num">11</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">Years</p><!-- /wp:paragraph --></div>
				<!-- /wp:group -->
				<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"4px"}}} -->
				<div class="wp-block-group"><!-- wp:paragraph {"className":"stat-num"} --><p class="stat-num">64</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">Identities</p><!-- /wp:paragraph --></div>
				<!-- /wp:group -->
				<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"4px"}}} -->
				<div class="wp-block-group"><!-- wp:paragraph {"className":"stat-num"} --><p class="stat-num">3</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">People</p><!-- /wp:paragraph --></div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"className":"is-style-label"} -->
			<p class="is-style-label">Independent design studio<br>Copenhagen, working everywhere</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-label avail"} -->
			<p class="is-style-label avail">Booking projects from March 2027</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
