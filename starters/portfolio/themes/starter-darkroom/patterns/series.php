<?php
/**
 * Title: Series mosaic
 * Slug: starter-darkroom/series
 * Categories: starter-darkroom, query
 * Description: Posts in the Series category as a mosaic, newest one large. Each series is a post: featured image, the kind of work as its excerpt, frames in the content.
 */
$term = get_category_by_slug( 'series' );
$tax  = $term ? ',"taxQuery":{"category":[' . (int) $term->term_id . ']}' : '';
?>
<!-- wp:group {"tagName":"section","anchor":"work","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1600px"}} -->
<section id="work" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"bottom","className":"stack-md","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-bottom stack-md" style="margin-bottom:var(--wp--preset--spacing--40)">
		<!-- wp:column {"verticalAlignment":"bottom","width":"33.33%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:33.33%"><!-- wp:heading --><h2 class="wp-block-heading">Series</h2><!-- /wp:heading --></div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"bottom"} -->
		<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph {"textColor":"muted","fontSize":"medium","style":{"layout":{"selfStretch":"fit"}}} --><p class="has-muted-color has-text-color has-medium-font-size">Ongoing bodies of work. Most of it is shot on a medium-format digital camera, some on film, all in available light.</p><!-- /wp:paragraph --></div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<!-- wp:query {"queryId":2,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false<?php echo $tax; ?>}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"is-style-mosaic","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
			<!-- wp:post-featured-image {"aspectRatio":"4/5","sizeSlug":"large","className":"is-style-mono"} /-->
			<!-- wp:group {"style":{"spacing":{"padding":{"top":"12px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
			<div class="wp-block-group" style="padding-top:12px">
				<!-- wp:post-title {"level":3,"isLink":true} /-->
				<!-- wp:post-excerpt {"excerptLength":3,"className":"is-style-label","style":{"spacing":{"margin":{"top":"0"}}}} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->
