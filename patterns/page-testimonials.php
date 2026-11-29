<?php
/**
 * Title: Testimonials Page
 * Slug: bloqra/page-testimonials
 * Categories: bloqra, testimonials
 * Description: A testimonials page with customer stats and a grid of reviews with star ratings.
 * Keywords: testimonials, reviews, customers, feedback, quotes, ratings
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Inserter: true
 *
 * @package Bloqra
 */

$bloqra_reviews = array(
	array(
		'quote' => __( 'Friendly, fast and genuinely helpful. They answered every question and made the whole process feel easy.', 'bloqra' ),
		'name'  => __( 'Emma Wilson', 'bloqra' ),
		'role'  => __( 'Small business owner', 'bloqra' ),
	),
	array(
		'quote' => __( 'The best decision we made this year. Our new site looks fantastic and brings in new customers every week.', 'bloqra' ),
		'name'  => __( 'David Okafor', 'bloqra' ),
		'role'  => __( 'Restaurant manager', 'bloqra' ),
	),
	array(
		'quote' => __( 'Clear pricing, no jargon and great results. I would recommend them to anyone without hesitation.', 'bloqra' ),
		'name'  => __( 'Sophie Martin', 'bloqra' ),
		'role'  => __( 'Freelance photographer', 'bloqra' ),
	),
	array(
		'quote' => __( 'They took the time to understand what we needed and delivered ahead of schedule. Outstanding service.', 'bloqra' ),
		'name'  => __( 'Liam Murphy', 'bloqra' ),
		'role'  => __( 'Clinic director', 'bloqra' ),
	),
	array(
		'quote' => __( 'Whenever I need a change, it’s done the same day. It feels like having our own team in house.', 'bloqra' ),
		'name'  => __( 'Aisha Khan', 'bloqra' ),
		'role'  => __( 'Online shop founder', 'bloqra' ),
	),
	array(
		'quote' => __( 'Professional from start to finish. Our bookings went up as soon as the new site went live.', 'bloqra' ),
		'name'  => __( 'Noah Fischer', 'bloqra' ),
		'role'  => __( 'Fitness coach', 'bloqra' ),
	),
);

$bloqra_stats = array(
	__( '4.9/5', 'bloqra' ) => __( 'Average rating', 'bloqra' ),
	__( '1,200+', 'bloqra' ) => __( 'Happy customers', 'bloqra' ),
	__( '98%', 'bloqra' )   => __( 'Would recommend us', 'bloqra' ),
);
?>
<!-- wp:group {"align":"full","gradient":"soft-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-light-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-subheading"} -->
		<p class="has-text-align-center is-style-subheading"><?php echo esc_html__( 'Testimonials', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
		<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php echo esc_html__( 'What our customers say', 'bloqra' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"neutral-600","fontSize":"large"} -->
		<p class="has-text-align-center has-neutral-600-color has-text-color has-large-font-size"><?php echo esc_html__( 'Don’t just take our word for it. Here’s what real customers have to say about working with us.', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"primary-900","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-900-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<?php foreach ( $bloqra_stats as $bloqra_stat_value => $bloqra_stat_label ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"textAlign":"center","textColor":"white","fontSize":"xxx-large"} -->
			<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-xxx-large-font-size"><?php echo esc_html( $bloqra_stat_value ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","textColor":"primary-200"} -->
			<p class="has-text-align-center has-primary-200-color has-text-color"><?php echo esc_html( $bloqra_stat_label ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|md"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
	<div class="wp-block-group alignwide">
		<?php foreach ( $bloqra_reviews as $bloqra_review ) : ?>
		<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group is-style-card">
			<!-- wp:paragraph {"textColor":"primary-500","style":{"typography":{"letterSpacing":"0.15em"}}} -->
			<p class="has-primary-500-color has-text-color" style="letter-spacing:0.15em"><?php echo esc_html_x( '★★★★★', 'five-star rating', 'bloqra' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size"><?php echo esc_html( $bloqra_review['quote'] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
				<p style="font-weight:600"><?php echo esc_html( $bloqra_review['name'] ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"neutral-500","fontSize":"small"} -->
				<p class="has-neutral-500-color has-text-color has-small-font-size"><?php echo esc_html( $bloqra_review['role'] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"bloqra/cta"} /-->
