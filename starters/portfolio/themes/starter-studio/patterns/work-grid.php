<?php
/**
 * Title: Selected work grid
 * Slug: starter-studio/work-grid
 * Categories: starter-studio, query
 * Description: Six projects from the Work category as numbered 4:3 cards. Add a project by publishing a post in Work with a featured image; the excerpt is the line under the title.
 */
$starter_work    = get_category_by_slug( 'work' );
$starter_work_id = $starter_work ? (int) $starter_work->term_id : 0;
$starter_tax     = $starter_work_id ? ',"taxQuery":{"category":[' . $starter_work_id . ']}' : '';
?>
<!-- wp:group {"tagName":"section","anchor":"work","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1440px"}} -->
<section id="work" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"},"style":{"spacing":{"margin":{"bottom":"20px"}}}} -->
	<div class="wp-block-group" style="margin-bottom:20px">
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Selected work</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} -->
		<p class="is-style-label has-muted-color has-text-color">2023 to 2026</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:query {"queryId":1,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false<?php echo $starter_tax; ?>}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"is-style-numbered","layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"22rem"},"style":{"spacing":{"blockGap":"clamp(14px, 1.6vw, 24px)"}}} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","sizeSlug":"large"} /-->
			<!-- wp:group {"className":"card-cap","style":{"spacing":{"margin":{"top":"12px"}}},"layout":{"type":"default"}} -->
			<div class="wp-block-group card-cap" style="margin-top:12px">
				<!-- wp:post-title {"level":3,"isLink":true} /-->
				<!-- wp:post-date {"format":"Y"} /-->
				<!-- wp:post-excerpt {"excerptLength":12} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->
