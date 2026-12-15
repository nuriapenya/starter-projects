<?php
/**
 * Title: Print shop (WooCommerce)
 * Slug: starter-catalogue/shop
 * Categories: starter-catalogue, woo-commerce
 * Description: Prints for sale as WooCommerce products, framed on a ruled wall. Add a print by adding a product with a price, stock and an image; the short description is the edition line.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"shop","align":"full","layout":{"type":"default"}} -->
<section id="shop" class="wp-block-group alignfull">
	<!-- wp:group {"className":"sec-bar","style":{"spacing":{"padding":{"top":"16px","bottom":"16px","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group sec-bar" style="padding-top:16px;padding-right:var(--wp--preset--spacing--40);padding-bottom:16px;padding-left:var(--wp--preset--spacing--40)">
		<!-- wp:heading --><h2 class="wp-block-heading">Print shop</h2><!-- /wp:heading -->
		<!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">Screenprints on 300gsm cotton paper · Free UK shipping over £80</p><!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:woocommerce/product-collection {"queryId":5,"query":{"perPage":8,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"menu_order","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"className":"print-shop","queryContextIncludes":["collection"]} -->
	<div class="wp-block-woocommerce-product-collection print-shop">
		<!-- wp:woocommerce/product-template -->
			<!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"single","isDescendentOfQueryLoop":true} /-->
			<!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->
			<!-- wp:post-excerpt {"excerptLength":12,"__woocommerceNamespace":"woocommerce/product-collection/product-summary"} /-->
			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
			<div class="wp-block-group">
				<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true} /-->
				<!-- wp:woocommerce/product-stock-indicator {"isDescendentOfQueryLoop":true} /-->
			</div>
			<!-- /wp:group -->
			<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true} /-->
		<!-- /wp:woocommerce/product-template -->
	</div>
	<!-- /wp:woocommerce/product-collection -->
</section>
<!-- /wp:group -->
