<?php
/**
 * Title: Services with starting prices
 * Slug: starter-studio/services
 * Categories: starter-studio, services
 * Description: Three services, each with a 'from' price and what's included.
 */
$starter_services = array(
	array( '01', 'Brand identity', 'from €12,000', array( 'Strategy workshop', 'Logo and wordmark', 'Type and colour system', 'Guidelines your team will read' ) ),
	array( '02', 'Packaging', 'from €8,000', array( 'Range architecture', 'Labels, boxes, tins', 'Print-ready artwork', 'On-press checks' ) ),
	array( '03', 'Type and lettering', 'from €4,000', array( 'Custom wordmarks', 'Display typefaces', 'Signage lettering', 'Licensing included' ) ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"services","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"1440px"}} -->
<section id="services" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60)">
	<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"},"style":{"spacing":{"margin":{"bottom":"20px"}}}} -->
	<div class="wp-block-group" style="margin-bottom:20px">
		<!-- wp:heading -->
		<h2 class="wp-block-heading">What we do, and what it costs</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} -->
		<p class="is-style-label has-muted-color has-text-color">Fixed fees, agreed up front</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:columns {"className":"is-style-ruled"} -->
	<div class="wp-block-columns is-style-ruled">
	<?php foreach ( $starter_services as $s ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} -->
			<p class="is-style-label has-muted-color has-text-color"><?php echo esc_html( $s[0] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"24px","letterSpacing":"-0.02em"}}} -->
			<h3 class="wp-block-heading" style="font-size:24px;letter-spacing:-0.02em"><?php echo esc_html( $s[1] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"className":"price"} -->
			<p class="price"><?php echo esc_html( $s[2] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:list -->
			<ul class="wp-block-list"><?php foreach ( $s[3] as $item ) : ?><!-- wp:list-item --><li><?php echo esc_html( $item ); ?></li><!-- /wp:list-item --><?php endforeach; ?></ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
