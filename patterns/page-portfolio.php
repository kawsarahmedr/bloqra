<?php
/**
 * Title: Portfolio Page
 * Slug: bloqra/page-portfolio
 * Categories: bloqra, portfolio
 * Description: A portfolio page with an intro, a grid of project tiles, a featured client quote and a call to action.
 * Keywords: portfolio, work, projects, case studies, gallery, showcase
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Inserter: true
 *
 * @package Bloqra
 */

$bloqra_projects = array(
	array(
		'gradient' => 'primary',
		'category' => __( 'Branding', 'bloqra' ),
		'title'    => __( 'Harbour Coffee Co.', 'bloqra' ),
	),
	array(
		'gradient' => 'primary-accent',
		'category' => __( 'Website', 'bloqra' ),
		'title'    => __( 'Northside Dental', 'bloqra' ),
	),
	array(
		'gradient' => 'primary-dark',
		'category' => __( 'Online store', 'bloqra' ),
		'title'    => __( 'Wild Fern Botanicals', 'bloqra' ),
	),
	array(
		'gradient' => 'primary-accent',
		'category' => __( 'Website', 'bloqra' ),
		'title'    => __( 'Summit Fitness Studio', 'bloqra' ),
	),
	array(
		'gradient' => 'primary-dark',
		'category' => __( 'Branding', 'bloqra' ),
		'title'    => __( 'Little Oak Bakery', 'bloqra' ),
	),
	array(
		'gradient' => 'primary',
		'category' => __( 'Online store', 'bloqra' ),
		'title'    => __( 'Atlas Outdoor Gear', 'bloqra' ),
	),
);
?>
<!-- wp:group {"align":"full","gradient":"soft-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-light-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-subheading"} -->
		<p class="has-text-align-center is-style-subheading"><?php echo esc_html__( 'Our work', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
		<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php echo esc_html__( 'Projects we’re proud of', 'bloqra' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"neutral-600","fontSize":"large"} -->
		<p class="has-text-align-center has-neutral-600-color has-text-color has-large-font-size"><?php echo esc_html__( 'A selection of recent work for businesses big and small. Swap these tiles for photos of your own projects.', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|md"}},"layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
	<div class="wp-block-group alignwide">
		<?php foreach ( $bloqra_projects as $bloqra_project ) : ?>
		<!-- wp:group {"gradient":"<?php echo esc_attr( $bloqra_project['gradient'] ); ?>","style":{"dimensions":{"minHeight":"320px"},"spacing":{"padding":{"top":"var:preset|spacing|md","bottom":"var:preset|spacing|md","left":"var:preset|spacing|md","right":"var:preset|spacing|md"},"blockGap":"var:preset|spacing|2-xs"},"border":{"radius":"20px"}},"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group has-<?php echo esc_attr( $bloqra_project['gradient'] ); ?>-gradient-background has-background" style="border-radius:20px;min-height:320px;padding-top:var(--wp--preset--spacing--md);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--md);padding-left:var(--wp--preset--spacing--md)">
			<!-- wp:paragraph {"className":"is-style-subheading","textColor":"white"} -->
			<p class="is-style-subheading has-white-color has-text-color"><?php echo esc_html( $bloqra_project['category'] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"textColor":"white","fontSize":"x-large"} -->
			<h3 class="wp-block-heading has-white-color has-text-color has-x-large-font-size"><?php echo esc_html( $bloqra_project['title'] ); ?></h3>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"neutral-50","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"},"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"constrained","contentSize":"820px"}} -->
<div class="wp-block-group alignfull has-neutral-50-background-color has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:paragraph {"align":"center","fontSize":"xx-large","style":{"typography":{"lineHeight":"1.3"}}} -->
	<p class="has-text-align-center has-xx-large-font-size" style="line-height:1.3"><?php echo esc_html__( '“They understood our business from day one and delivered a website our customers love. Enquiries doubled in the first month.”', 'bloqra' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:paragraph {"align":"center","textColor":"neutral-600"} -->
	<p class="has-text-align-center has-neutral-600-color has-text-color"><?php echo esc_html__( 'Maria Lopez, owner of Harbour Coffee Co.', 'bloqra' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"bloqra/cta"} /-->
