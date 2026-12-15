<?php
/**
 * Title: Clients and a quote
 * Slug: starter-studio/proof
 * Categories: starter-studio, testimonials
 * Description: A row of client names set as wordmarks, then one client quote. Use real clients and real words only.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"about","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1440px"}} -->
<section id="about" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} -->
	<p class="is-style-label has-muted-color has-text-color">Trusted by</p>
	<!-- /wp:paragraph -->
	<!-- wp:group {"className":"clients","layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"14px 44px"}}} -->
	<div class="wp-block-group clients">
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} --><p style="font-weight:700">Kilde</p><!-- /wp:paragraph -->
		<!-- wp:paragraph --><p><em>Halv</em></p><!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","letterSpacing":"0.12em","fontWeight":"500"}}} --><p style="font-size:16px;font-weight:500;letter-spacing:0.12em">STOL FURNITURE</p><!-- /wp:paragraph -->
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} --><p style="font-weight:600">one savings</p><!-- /wp:paragraph -->
		<!-- wp:paragraph --><p><em>Ume Ceramics</em></p><!-- /wp:paragraph -->
		<!-- wp:paragraph {"fontFamily":"mono","style":{"typography":{"fontSize":"16px"}}} --><p class="has-mono-font-family" style="font-size:16px">FORMLAB/KBH</p><!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:columns {"style":{"spacing":{"margin":{"top":"clamp(40px, 6vw, 80px)"}}}} -->
	<div class="wp-block-columns" style="margin-top:clamp(40px, 6vw, 80px)">
		<!-- wp:column {"width":"33%"} -->
		<div class="wp-block-column" style="flex-basis:33%"><!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">From a client</p><!-- /wp:paragraph --></div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:quote -->
			<blockquote class="wp-block-quote"><!-- wp:paragraph --><p>Noa gave us an identity we haven't wanted to touch in five years. The tins still stop people in the shop.</p><!-- /wp:paragraph --><cite>Signe Holm · Founder, Kilde Ferments</cite></blockquote>
			<!-- /wp:quote -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
