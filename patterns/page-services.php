<?php
/**
 * Title: Services Page
 * Slug: bloqra/page-services
 * Categories: bloqra, services
 * Description: A services page with an intro, a grid of services, a three-step process and a call to action.
 * Keywords: services, offer, what we do, process, agency, business
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Inserter: true
 *
 * @package Bloqra
 */

$bloqra_services = array(
	array(
		'icon'  => 'icon-design.svg',
		'title' => __( 'Brand & design', 'bloqra' ),
		'text'  => __( 'Logos, colour palettes and visual guidelines that make your business instantly recognisable.', 'bloqra' ),
	),
	array(
		'icon'  => 'icon-patterns.svg',
		'title' => __( 'Website design', 'bloqra' ),
		'text'  => __( 'Clean, modern websites that explain what you do and turn visitors into customers.', 'bloqra' ),
	),
	array(
		'icon'  => 'icon-speed.svg',
		'title' => __( 'Speed & SEO', 'bloqra' ),
		'text'  => __( 'Faster pages and better search rankings, so more of the right people find you.', 'bloqra' ),
	),
	array(
		'icon'  => 'icon-shop.svg',
		'title' => __( 'Online store', 'bloqra' ),
		'text'  => __( 'Sell products or bookings online with a store that is simple to run day to day.', 'bloqra' ),
	),
	array(
		'icon'  => 'icon-responsive.svg',
		'title' => __( 'Mobile friendly', 'bloqra' ),
		'text'  => __( 'Every page is tested on phones and tablets, where most of your visitors arrive.', 'bloqra' ),
	),
	array(
		'icon'  => 'icon-access.svg',
		'title' => __( 'Care & support', 'bloqra' ),
		'text'  => __( 'Updates, backups and friendly help whenever you need a hand with your site.', 'bloqra' ),
	),
);

$bloqra_steps = array(
	array(
		'number' => __( '01', 'bloqra' ),
		'title'  => __( 'Discover', 'bloqra' ),
		'text'   => __( 'We listen to your goals, your customers and what success looks like for you.', 'bloqra' ),
	),
	array(
		'number' => __( '02', 'bloqra' ),
		'title'  => __( 'Create', 'bloqra' ),
		'text'   => __( 'We design and build, sharing progress often so there are no surprises.', 'bloqra' ),
	),
	array(
		'number' => __( '03', 'bloqra' ),
		'title'  => __( 'Launch', 'bloqra' ),
		'text'   => __( 'We go live, measure results and keep improving alongside you.', 'bloqra' ),
	),
);
?>
<!-- wp:group {"align":"full","gradient":"soft-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-light-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-subheading"} -->
		<p class="has-text-align-center is-style-subheading"><?php echo esc_html__( 'Our services', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
		<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php echo esc_html__( 'Everything you need to grow online', 'bloqra' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"neutral-600","fontSize":"large"} -->
		<p class="has-text-align-center has-neutral-600-color has-text-color has-large-font-size"><?php echo esc_html__( 'From your first logo to a busy online store, we help small businesses look professional and win more customers.', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|md"}},"layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
	<div class="wp-block-group alignwide">
		<?php foreach ( $bloqra_services as $bloqra_service ) : ?>
		<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group is-style-card">
			<!-- wp:image {"width":"48px","sizeSlug":"full","linkDestination":"none"} -->
			<figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $bloqra_service['icon'] ) ); ?>" alt="" style="width:48px"/></figure>
			<!-- /wp:image -->
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $bloqra_service['title'] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"neutral-600"} -->
			<p class="has-neutral-600-color has-text-color"><?php echo esc_html( $bloqra_service['text'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"neutral-50","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"},"blockGap":"var:preset|spacing|lg"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-neutral-50-background-color has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-subheading"} -->
		<p class="has-text-align-center is-style-subheading"><?php echo esc_html__( 'How it works', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center"} -->
		<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'A simple process, start to finish', 'bloqra' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|lg"}}}} -->
	<div class="wp-block-columns alignwide">
		<?php foreach ( $bloqra_steps as $bloqra_step ) : ?>
		<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|2-xs"}}} -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"textColor":"primary-500","fontSize":"xx-large","style":{"typography":{"fontWeight":"700"}}} -->
			<p class="has-primary-500-color has-text-color has-xx-large-font-size" style="font-weight:700"><?php echo esc_html( $bloqra_step['number'] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $bloqra_step['title'] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"neutral-600"} -->
			<p class="has-neutral-600-color has-text-color"><?php echo esc_html( $bloqra_step['text'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"bloqra/cta"} /-->
