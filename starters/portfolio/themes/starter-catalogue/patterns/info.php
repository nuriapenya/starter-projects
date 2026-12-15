<?php
/**
 * Title: Info, shows, studio letter and commissions
 * Slug: starter-catalogue/info
 * Categories: starter-catalogue, about
 * Description: Three ruled columns: a studio photo and short bio; a CV of shows and a newsletter signup; and a commission form. Both forms are Jetpack Forms blocks.
 */
$studio = esc_url( get_theme_file_uri( 'assets/images/studio.jpg' ) );
$shows  = array(
	array( '2026', 'Offcuts, solo, Mill Yard Gallery, Leeds' ),
	array( '2025', 'Northern Paper Fair, group, Newcastle' ),
	array( '2025', 'Paper Weight, group, Riverside Project Space' ),
	array( '2024', 'Riso Club Annual, group, Manchester' ),
	array( '2023', 'Graduate award, printmaking' ),
);
?>
<!-- wp:columns {"align":"full","anchor":"info","className":"info is-style-ruled","style":{"spacing":{"blockGap":{"left":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
<div id="info" class="wp-block-columns alignfull info is-style-ruled" style="margin-top:0;margin-bottom:0">
	<!-- wp:column {"className":"info-col cell-r"} -->
	<div class="wp-block-column info-col cell-r">
		<!-- wp:image {"sizeSlug":"full","className":"portrait"} -->
		<figure class="wp-block-image size-full portrait"><img src="<?php echo $studio; ?>" alt="A paint-covered work table in the studio"/></figure>
		<!-- /wp:image -->
		<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Info</h3><!-- /wp:heading -->
		<!-- wp:paragraph --><p>Wren Halloway (b. 1991) studied printmaking in Leeds. Her paintings start as screenprint offcuts, scaled up until they stop looking like anything.</p><!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column {"className":"info-col cell-r"} -->
	<div class="wp-block-column info-col cell-r">
		<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Shows</h3><!-- /wp:heading -->
		<!-- wp:list {"className":"is-style-cv"} -->
		<ul class="wp-block-list is-style-cv"><?php foreach ( $shows as $s ) : ?><!-- wp:list-item --><li><strong><?php echo esc_html( $s[0] ); ?></strong> <?php echo esc_html( $s[1] ); ?></li><!-- /wp:list-item --><?php endforeach; ?></ul>
		<!-- /wp:list -->
		<!-- wp:heading {"level":3,"style":{"spacing":{"margin":{"top":"28px"}}}} --><h3 class="wp-block-heading" style="margin-top:28px">Studio letter</h3><!-- /wp:heading -->
		<!-- wp:paragraph {"className":"is-style-label","textColor":"muted"} --><p class="is-style-label has-muted-color has-text-color">New editions go to the list a day early. Four emails a year.</p><!-- /wp:paragraph -->
		<!-- wp:group {"className":"letter-form","layout":{"type":"default"}} -->
		<div class="wp-block-group letter-form">
			<!-- wp:jetpack/contact-form {"subject":"Studio letter signup","customThankyou":"message","customThankyouHeading":"You're on the list.","customThankyouMessage":"The next edition goes out a day early to you."} -->
			<div class="wp-block-jetpack-contact-form">
				<!-- wp:jetpack/field-email {"label":"Email address","required":true,"placeholder":"you@example.com"} /-->
				<!-- wp:buttons -->
				<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","type":"submit"} -->
				<div class="wp-block-button"><button type="submit" class="wp-block-button__link wp-element-button">Join</button></div>
				<!-- /wp:button --></div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:jetpack/contact-form -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
	<!-- wp:column {"className":"info-col"} -->
	<div class="wp-block-column info-col">
		<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Commissions</h3><!-- /wp:heading -->
		<!-- wp:jetpack/contact-form {"subject":"New commission enquiry","customThankyou":"message","customThankyouHeading":"Thanks. I'll reply within a week with a sketch and a price.","customThankyouMessage":"Commissions usually take eight to twelve weeks."} -->
		<div class="wp-block-jetpack-contact-form">
			<!-- wp:jetpack/field-name {"label":"Name","required":true,"width":50} /-->
			<!-- wp:jetpack/field-email {"label":"Email","required":true,"width":50} /-->
			<!-- wp:jetpack/field-select {"label":"Size","options":["Up to 60 cm","60 to 120 cm","Over 120 cm"],"width":50} /-->
			<!-- wp:jetpack/field-date {"label":"Needed by","width":50} /-->
			<!-- wp:jetpack/field-textarea {"label":"The room, the colours, the idea","required":true} /-->
			<!-- wp:buttons -->
			<div class="wp-block-buttons"><!-- wp:button {"tagName":"button","type":"submit"} -->
			<div class="wp-block-button"><button type="submit" class="wp-block-button__link wp-element-button">Send enquiry</button></div>
			<!-- /wp:button --></div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:jetpack/contact-form -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
