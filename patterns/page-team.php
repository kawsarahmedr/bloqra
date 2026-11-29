<?php
/**
 * Title: Team Page
 * Slug: bloqra/page-team
 * Categories: bloqra, team
 * Description: A team page with an intro, a grid of team members with photos and roles, and a hiring call to action.
 * Keywords: team, people, staff, members, about, careers
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Inserter: true
 *
 * @package Bloqra
 */

$bloqra_members = array(
	array(
		'name' => __( 'Alex Morgan', 'bloqra' ),
		'role' => __( 'Founder & CEO', 'bloqra' ),
	),
	array(
		'name' => __( 'Sam Rivera', 'bloqra' ),
		'role' => __( 'Head of Design', 'bloqra' ),
	),
	array(
		'name' => __( 'Jordan Lee', 'bloqra' ),
		'role' => __( 'Lead Developer', 'bloqra' ),
	),
	array(
		'name' => __( 'Taylor Brooks', 'bloqra' ),
		'role' => __( 'Marketing Manager', 'bloqra' ),
	),
	array(
		'name' => __( 'Casey Patel', 'bloqra' ),
		'role' => __( 'Customer Success', 'bloqra' ),
	),
	array(
		'name' => __( 'Robin Chen', 'bloqra' ),
		'role' => __( 'Operations', 'bloqra' ),
	),
	array(
		'name' => __( 'Jamie Novak', 'bloqra' ),
		'role' => __( 'Content Writer', 'bloqra' ),
	),
	array(
		'name' => __( 'Drew Santos', 'bloqra' ),
		'role' => __( 'Support Specialist', 'bloqra' ),
	),
);

$bloqra_avatar = get_theme_file_uri( 'assets/images/placeholder-avatar.svg' );
?>
<!-- wp:group {"align":"full","gradient":"soft-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-light-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-subheading"} -->
		<p class="has-text-align-center is-style-subheading"><?php echo esc_html__( 'Our team', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
		<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php echo esc_html__( 'Meet the people behind the work', 'bloqra' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"neutral-600","fontSize":"large"} -->
		<p class="has-text-align-center has-neutral-600-color has-text-color has-large-font-size"><?php echo esc_html__( 'A small, friendly team that cares about doing great work and looking after every customer.', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|lg"}},"layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
	<div class="wp-block-group alignwide">
		<?php foreach ( $bloqra_members as $bloqra_member ) : ?>
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2-xs"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"16px"}}} -->
			<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( $bloqra_avatar ); ?>" alt="" style="border-radius:16px;aspect-ratio:1;object-fit:cover"/></figure>
			<!-- /wp:image -->
			<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|xs"}}}} -->
			<h3 class="wp-block-heading has-text-align-center has-large-font-size" style="margin-top:var(--wp--preset--spacing--xs)"><?php echo esc_html( $bloqra_member['name'] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"align":"center","textColor":"neutral-600"} -->
			<p class="has-text-align-center has-neutral-600-color has-text-color"><?php echo esc_html( $bloqra_member['role'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"align":"wide","backgroundColor":"primary-50","style":{"spacing":{"padding":{"top":"var:preset|spacing|lg","bottom":"var:preset|spacing|lg","left":"var:preset|spacing|lg","right":"var:preset|spacing|lg"}},"border":{"radius":"20px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide has-primary-50-background-color has-background" style="border-radius:20px;padding-top:var(--wp--preset--spacing--lg);padding-right:var(--wp--preset--spacing--lg);padding-bottom:var(--wp--preset--spacing--lg);padding-left:var(--wp--preset--spacing--lg)">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|2-xs"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Want to join us?', 'bloqra' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"neutral-600"} -->
			<p class="has-neutral-600-color has-text-color"><?php echo esc_html__( 'We’re always happy to hear from talented, kind people.', 'bloqra' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-fill"} -->
			<div class="wp-block-button is-style-fill"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'See open roles', 'bloqra' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
