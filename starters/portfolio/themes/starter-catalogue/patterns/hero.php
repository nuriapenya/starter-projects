<?php
/**
 * Title: Hero: statement, feature work and index
 * Slug: starter-catalogue/hero
 * Categories: starter-catalogue, banner
 * Description: A big statement with two buttons on the left; on the right a featured painting and the four newest works as index rows.
 */
$feature = esc_url( get_theme_file_uri( 'assets/images/feature.jpg' ) );
$term    = get_category_by_slug( 'works' );
$tax     = $term ? ',"taxQuery":{"category":[' . (int) $term->term_id . ']}' : '';
?>
<!-- wp:columns {"align":"full","className":"hero is-style-ruled","style":{"spacing":{"blockGap":{"left":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-columns alignfull hero is-style-ruled" style="margin-top:0;margin-bottom:0">
	<!-- wp:column {"width":"56.5%","className":"cell-r","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
	<div class="wp-block-column cell-r" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40);flex-basis:56.5%">
		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading">Paintings, <span class="pk">prints</span> and the occasional <span class="bl">mess</span>.</h1>
		<!-- /wp:heading -->
		<!-- wp:group {"className":"hero-lede","layout":{"type":"default"}} -->
		<div class="wp-block-group hero-lede">
			<!-- wp:paragraph {"fontSize":"medium"} -->
			<p class="has-medium-font-size">I make large abstract paintings and small-edition screenprints in a shared studio in Leeds. Prints ship flat, signed and numbered.</p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"22px"},"blockGap":"10px"}}} -->
			<div class="wp-block-buttons" style="margin-top:22px"><!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#shop">Shop prints</a></div>
			<!-- /wp:button --><!-- wp:button {"className":"is-style-alt"} -->
			<div class="wp-block-button is-style-alt"><a class="wp-block-button__link wp-element-button" href="#info">Commission a painting</a></div>
			<!-- /wp:button --></div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:image {"sizeSlug":"full","className":"feature","style":{"spacing":{"margin":{"bottom":"0"}}}} -->
		<figure class="wp-block-image size-full feature" style="margin-bottom:0"><img src="<?php echo $feature; ?>" alt="Large abstract painting in red and blue blocks"/></figure>
		<!-- /wp:image -->
		<!-- wp:query {"queryId":3,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false<?php echo $tax; ?>},"style":{"spacing":{"margin":{"top":"0"}}}} -->
		<div class="wp-block-query" style="margin-top:0">
			<!-- wp:post-template {"className":"is-style-index"} -->
				<!-- wp:group {"style":{"spacing":{"padding":{"top":"12px","bottom":"12px","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":null},"className":"index-row"} -->
				<div class="wp-block-group index-row" style="padding-top:12px;padding-right:var(--wp--preset--spacing--40);padding-bottom:12px;padding-left:var(--wp--preset--spacing--40)">
					<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"work_no"}}}},"className":"work-no"} --><p class="work-no"></p><!-- /wp:paragraph -->
					<!-- wp:post-title {"isLink":true} /-->
					<!-- wp:post-date {"format":"Y","className":"is-style-label","textColor":"muted"} /-->
				</div>
				<!-- /wp:group -->
			<!-- /wp:post-template -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
