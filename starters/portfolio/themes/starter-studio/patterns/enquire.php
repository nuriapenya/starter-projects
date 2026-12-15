<?php
/**
 * Title: Start a project (enquiry form)
 * Slug: starter-studio/enquire
 * Categories: starter-studio, contact
 * Description: A Jetpack form that asks for project type, start date, budget and a brief. Replies go to the site admin email. Keep it as a Jetpack Forms block.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"enquire","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1440px"}} -->
<section id="enquire" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"clamp(24px, 5vw, 80px)"}}}} -->
	<div class="wp-block-columns">
		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:heading {"className":"enquire-title"} -->
			<h2 class="wp-block-heading enquire-title">Start a<br><em>project</em></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted","style":{"layout":{"selfStretch":"fit"}}} -->
			<p class="has-muted-color has-text-color">Tell us what you're making and when. We reply within two working days, usually with a few questions and a fee range.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"className":"is-style-label"} -->
			<p class="is-style-label"><a href="mailto:studio@example.com">studio@example.com</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:jetpack/contact-form {"subject":"New project enquiry","customThankyou":"message","customThankyouHeading":"Thanks. We'll be in touch within two working days.","customThankyouMessage":"We read every enquiry ourselves."} -->
			<div class="wp-block-jetpack-contact-form">
				<!-- wp:jetpack/field-name {"label":"Your name","required":true,"width":50} /-->
				<!-- wp:jetpack/field-email {"label":"Email","required":true,"width":50} /-->
				<!-- wp:jetpack/field-select {"label":"Project type","required":true,"options":["Brand identity","Packaging","Type or lettering","Something else"],"width":50} /-->
				<!-- wp:jetpack/field-date {"label":"Ideal start","width":50} /-->
				<!-- wp:jetpack/field-radio {"label":"Budget","options":["Under €8k","€8k to €15k","€15k to €30k","€30k+"]} /-->
				<!-- wp:jetpack/field-textarea {"label":"About the project","required":true,"placeholder":"What are you launching, who is it for, and what's the deadline?"} /-->
				<!-- wp:buttons -->
				<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","type":"submit"} -->
				<div class="wp-block-button"><button type="submit" class="wp-block-button__link wp-element-button">Send enquiry →</button></div>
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
