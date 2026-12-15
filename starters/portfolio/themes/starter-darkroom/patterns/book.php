<?php
/**
 * Title: Book a shoot (booking form)
 * Slug: starter-darkroom/book
 * Categories: starter-darkroom, contact
 * Description: A Jetpack form that asks what, when and where. Replies go to the site admin email. Keep it as a Jetpack Forms block.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"book","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1600px"}} -->
<section id="book" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"className":"stack-md","style":{"spacing":{"blockGap":{"left":"clamp(24px, 5vw, 80px)"}}}} -->
	<div class="wp-block-columns stack-md">
		<!-- wp:column {"width":"43%"} -->
		<div class="wp-block-column" style="flex-basis:43%">
			<!-- wp:heading {"style":{"typography":{"fontSize":"clamp(56px, 9vw, 150px)","fontWeight":"800","lineHeight":"0.84"}}} -->
			<h2 class="wp-block-heading" style="font-size:clamp(56px, 9vw, 150px);font-weight:800;line-height:0.84">Book a shoot</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} --><p class="has-muted-color has-text-color">Tell me the date and the place. I'll confirm availability within a day and send a short questionnaire.</p><!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-label"} --><p class="is-style-label"><a href="mailto:hello@example.com">hello@example.com</a></p><!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:jetpack/contact-form {"subject":"New booking enquiry","customThankyou":"message","customThankyouHeading":"Thank you. I'll check the date and write back tomorrow.","customThankyouMessage":"Replies usually come within 24 hours."} -->
			<div class="wp-block-jetpack-contact-form">
				<!-- wp:jetpack/field-name {"label":"Your name","required":true,"width":50} /-->
				<!-- wp:jetpack/field-email {"label":"Email","required":true,"width":50} /-->
				<!-- wp:jetpack/field-select {"label":"What are we shooting?","required":true,"options":["Portrait session","Wedding","Editorial or brand"],"width":50} /-->
				<!-- wp:jetpack/field-date {"label":"Date","width":50} /-->
				<!-- wp:jetpack/field-text {"label":"Where","placeholder":"City or venue"} /-->
				<!-- wp:jetpack/field-textarea {"label":"Tell me a little more","required":true,"placeholder":"Who's in front of the camera, and what should the pictures feel like?"} /-->
				<!-- wp:buttons -->
				<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","type":"submit"} -->
				<div class="wp-block-button"><button type="submit" class="wp-block-button__link wp-element-button">Send</button></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:jetpack/contact-form -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
