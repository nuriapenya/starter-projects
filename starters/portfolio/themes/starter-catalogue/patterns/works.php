<?php
/**
 * Title: Works as label cards
 * Slug: starter-catalogue/works
 * Categories: starter-catalogue, query
 * Description: Posts in the Works category as gallery label cards: catalogue number (the work_no field), title, medium and size (the excerpt), and status (tag the post Available or Sold).
 */
$term = get_category_by_slug( 'works' );
$tax  = $term ? ',"taxQuery":{"category":[' . (int) $term->term_id . ']}' : '';
?>
<!-- wp:group {"tagName":"section","anchor":"works","align":"full","layout":{"type":"default"}} -->
<section id="works" class="wp-block-group alignfull">
	<!-- wp:group {"className":"sec-bar","style":{"spacing":{"padding":{"top":"16px","bottom":"16px","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group sec-bar" style="padding-top:16px;padding-right:var(--wp--preset--spacing--40);padding-bottom:16px;padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:heading --><h2 class="wp-block-heading">Works</h2><!-- /wp:heading -->
		<!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">Paintings 2024 to 2026 · <span class="dot"></span>Available <span class="dot sold"></span>Sold</p><!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:query {"queryId":4,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false<?php echo $tax; ?>}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"is-style-label-cards","layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:post-featured-image {"aspectRatio":"1","sizeSlug":"large"} /-->
			<!-- wp:group {"className":"label-card","layout":{"type":"default"}} -->
			<div class="wp-block-group label-card">
				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"work_no"}}}},"className":"work-no"} --><p class="work-no"></p><!-- /wp:paragraph -->
				<!-- wp:post-title {"level":3,"isLink":true} /-->
				<!-- wp:post-excerpt {"excerptLength":20} /-->
				<!-- wp:post-terms {"term":"post_tag"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->
