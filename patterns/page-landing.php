<?php
/**
 * Title: Landing Page
 * Slug: bloqra/page-landing
 * Categories: bloqra, featured
 * Description: A complete single-page landing page with its own slim brand bar and footer. Pair it with the Bloqra Canvas template for a page without the site header and footer.
 * Keywords: landing, sales page, product, launch, campaign, canvas, one page
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Inserter: true
 *
 * @package Bloqra
 */

$bloqra_landing_reviews = array(
	array(
		'quote' => __( 'Setting up took minutes, and our sign-ups doubled in the first week.', 'bloqra' ),
		'name'  => __( 'Priya Shah, café owner', 'bloqra' ),
	),
	array(
		'quote' => __( 'Exactly what we needed. Simple, reliable and great value for money.', 'bloqra' ),
		'name'  => __( 'Tom Becker, consultant', 'bloqra' ),
	),
	array(
		'quote' => __( 'Our customers keep telling us how easy it is to book with us now.', 'bloqra' ),
		'name'  => __( 'Grace Kim, salon owner', 'bloqra' ),
	),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|sm","bottom":"var:preset|spacing|sm"}},"border":{"bottom":{"color":"var:preset|color|neutral-200","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-bottom-color:var(--wp--preset--color--neutral-200);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--sm)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group">
			<!-- wp:site-logo {"width":40} /-->
			<!-- wp:site-title {"level":0,"fontSize":"large"} /-->
		</div>
		<!-- /wp:group -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-fill"} -->
			<div class="wp-block-button is-style-fill"><a class="wp-block-button__link wp-element-button" href="#get-started"><?php echo esc_html__( 'Get started', 'bloqra' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","gradient":"soft-light","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-light-gradient-background has-background" style="margin-top:0;padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|xl"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%","style":{"spacing":{"blockGap":"var:preset|spacing|sm"}}} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:paragraph {"className":"is-style-subheading"} -->
			<p class="is-style-subheading"><?php echo esc_html__( 'New for this season', 'bloqra' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":1,"fontSize":"huge"} -->
			<h1 class="wp-block-heading has-huge-font-size"><?php echo esc_html__( 'The easiest way to grow your business', 'bloqra' ); ?></h1>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"neutral-600","fontSize":"large"} -->
			<p class="has-neutral-600-color has-text-color has-large-font-size"><?php echo esc_html__( 'Everything you need to attract customers, take bookings and get paid, all in one simple place.', 'bloqra' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|xs"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--xs)">
				<!-- wp:button {"className":"is-style-fill"} -->
				<div class="wp-block-button is-style-fill"><a class="wp-block-button__link wp-element-button" href="#get-started"><?php echo esc_html__( 'Start free trial', 'bloqra' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#features"><?php echo esc_html__( 'See how it works', 'bloqra' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
			<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|sm"},"shadow":"var:preset|shadow|large"},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-card" style="box-shadow:var(--wp--preset--shadow--large)">
				<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
				<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'What you get', 'bloqra' ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:list {"className":"is-style-checklist"} -->
				<ul class="wp-block-list is-style-checklist">
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Free 14-day trial, no card needed', 'bloqra' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Set up in under ten minutes', 'bloqra' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Friendly support from real people', 'bloqra' ); ?></li>
					<!-- /wp:list-item -->
					<!-- wp:list-item -->
					<li><?php echo esc_html__( 'Cancel anytime, no questions asked', 'bloqra' ); ?></li>
					<!-- /wp:list-item -->
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"bloqra/logos"} /-->

<!-- wp:group {"align":"full","layout":{"type":"default"}} -->
<div id="features" class="wp-block-group alignfull">
	<!-- wp:pattern {"slug":"bloqra/features"} /-->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"neutral-50","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"},"blockGap":"var:preset|spacing|lg"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-neutral-50-background-color has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Loved by customers everywhere', 'bloqra' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|md"}}}} -->
	<div class="wp-block-columns alignwide">
		<?php foreach ( $bloqra_landing_reviews as $bloqra_review ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:paragraph {"textColor":"primary-500","style":{"typography":{"letterSpacing":"0.15em"}}} -->
				<p class="has-primary-500-color has-text-color" style="letter-spacing:0.15em"><?php echo esc_html_x( '★★★★★', 'five-star rating', 'bloqra' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><?php echo esc_html( $bloqra_review['quote'] ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"neutral-500","fontSize":"small"} -->
				<p class="has-neutral-500-color has-text-color has-small-font-size"><?php echo esc_html( $bloqra_review['name'] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","layout":{"type":"default"}} -->
<div id="get-started" class="wp-block-group alignfull">
	<!-- wp:pattern {"slug":"bloqra/cta"} /-->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|md","bottom":"var:preset|spacing|md"}},"border":{"top":{"color":"var:preset|color|neutral-200","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--neutral-200);border-top-width:1px;padding-top:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--md)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:site-title {"level":0,"fontSize":"medium"} /-->
		<!-- wp:paragraph {"textColor":"neutral-500","fontSize":"small"} -->
		<p class="has-neutral-500-color has-text-color has-small-font-size"><?php echo esc_html__( 'All rights reserved.', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
