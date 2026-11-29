<?php
/**
 * Title: Pricing Page
 * Slug: bloqra/page-pricing
 * Categories: bloqra, featured
 * Description: A pricing page with three plans, a highlighted recommended plan, common questions and a call to action.
 * Keywords: pricing, plans, packages, cost, subscription, price table
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Inserter: true
 *
 * @package Bloqra
 */

$bloqra_plans = array(
	array(
		'name'     => __( 'Starter', 'bloqra' ),
		'price'    => __( '$19', 'bloqra' ),
		'period'   => __( 'per month', 'bloqra' ),
		'text'     => __( 'For individuals getting started.', 'bloqra' ),
		'features' => array(
			__( 'One website', 'bloqra' ),
			__( 'Email support', 'bloqra' ),
			__( 'Basic analytics', 'bloqra' ),
		),
		'button'   => __( 'Choose Starter', 'bloqra' ),
		'featured' => false,
	),
	array(
		'name'     => __( 'Business', 'bloqra' ),
		'price'    => __( '$49', 'bloqra' ),
		'period'   => __( 'per month', 'bloqra' ),
		'text'     => __( 'For growing teams and small businesses.', 'bloqra' ),
		'features' => array(
			__( 'Up to five websites', 'bloqra' ),
			__( 'Priority support', 'bloqra' ),
			__( 'Advanced analytics', 'bloqra' ),
			__( 'Online store tools', 'bloqra' ),
		),
		'button'   => __( 'Choose Business', 'bloqra' ),
		'featured' => true,
	),
	array(
		'name'     => __( 'Agency', 'bloqra' ),
		'price'    => __( '$99', 'bloqra' ),
		'period'   => __( 'per month', 'bloqra' ),
		'text'     => __( 'For agencies managing many clients.', 'bloqra' ),
		'features' => array(
			__( 'Unlimited websites', 'bloqra' ),
			__( 'Dedicated account manager', 'bloqra' ),
			__( 'Client reporting', 'bloqra' ),
			__( 'White-label options', 'bloqra' ),
		),
		'button'   => __( 'Choose Agency', 'bloqra' ),
		'featured' => false,
	),
);

$bloqra_pricing_faq = array(
	__( 'Can I change plans later?', 'bloqra' )        => __( 'Yes. You can upgrade or downgrade at any time and the difference is worked out for you automatically.', 'bloqra' ),
	__( 'Is there a free trial?', 'bloqra' )           => __( 'Every plan comes with a 14-day free trial. No credit card is needed to start.', 'bloqra' ),
	__( 'What payment methods do you accept?', 'bloqra' ) => __( 'We accept all major credit and debit cards, as well as bank transfer for yearly plans.', 'bloqra' ),
	__( 'Can I cancel at any time?', 'bloqra' )        => __( 'Of course. There are no contracts, and you keep access until the end of your billing period.', 'bloqra' ),
);
?>
<!-- wp:group {"align":"full","gradient":"soft-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-light-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-subheading"} -->
		<p class="has-text-align-center is-style-subheading"><?php echo esc_html__( 'Pricing', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
		<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php echo esc_html__( 'Simple, honest pricing', 'bloqra' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"neutral-600","fontSize":"large"} -->
		<p class="has-text-align-center has-neutral-600-color has-text-color has-large-font-size"><?php echo esc_html__( 'Pick the plan that fits you today. Upgrade, downgrade or cancel whenever you like.', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|md"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<?php foreach ( $bloqra_plans as $bloqra_plan ) : ?>
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<?php if ( $bloqra_plan['featured'] ) : ?>
			<!-- wp:group {"gradient":"primary-dark","style":{"spacing":{"padding":{"top":"var:preset|spacing|lg","bottom":"var:preset|spacing|lg","left":"var:preset|spacing|md","right":"var:preset|spacing|md"},"blockGap":"var:preset|spacing|sm"},"border":{"radius":"20px"},"shadow":"var:preset|shadow|primary-glow"},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
			<div class="wp-block-group has-primary-dark-gradient-background has-background" style="border-radius:20px;padding-top:var(--wp--preset--spacing--lg);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--lg);padding-left:var(--wp--preset--spacing--md);box-shadow:var(--wp--preset--shadow--primary-glow)">
				<!-- wp:paragraph {"className":"is-style-subheading","textColor":"accent"} -->
				<p class="is-style-subheading has-accent-color has-text-color"><?php echo esc_html__( 'Most popular', 'bloqra' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":2,"textColor":"white","fontSize":"x-large"} -->
				<h2 class="wp-block-heading has-white-color has-text-color has-x-large-font-size"><?php echo esc_html( $bloqra_plan['name'] ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"primary-100"} -->
				<p class="has-primary-100-color has-text-color"><?php echo esc_html( $bloqra_plan['text'] ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"white","fontSize":"xxx-large","style":{"typography":{"fontWeight":"700","lineHeight":"1"}}} -->
				<p class="has-white-color has-text-color has-xxx-large-font-size" style="font-weight:700;line-height:1"><?php echo esc_html( $bloqra_plan['price'] ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"primary-200","fontSize":"small"} -->
				<p class="has-primary-200-color has-text-color has-small-font-size"><?php echo esc_html( $bloqra_plan['period'] ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-checklist","textColor":"white"} -->
				<ul class="wp-block-list is-style-checklist has-white-color has-text-color">
					<?php foreach ( $bloqra_plan['features'] as $bloqra_feature ) : ?>
					<!-- wp:list-item -->
					<li><?php echo esc_html( $bloqra_feature ); ?></li>
					<!-- /wp:list-item -->
					<?php endforeach; ?>
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"stretch"}} -->
				<div class="wp-block-buttons">
					<!-- wp:button {"backgroundColor":"white","textColor":"primary-700","width":100,"className":"is-style-fill"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-fill"><a class="wp-block-button__link has-primary-700-color has-white-background-color has-text-color has-background wp-element-button" href="#"><?php echo esc_html( $bloqra_plan['button'] ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
			<?php else : ?>
			<!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
			<div class="wp-block-group is-style-card">
				<!-- wp:heading {"level":2,"fontSize":"x-large"} -->
				<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html( $bloqra_plan['name'] ); ?></h2>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"neutral-600"} -->
				<p class="has-neutral-600-color has-text-color"><?php echo esc_html( $bloqra_plan['text'] ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"fontSize":"xxx-large","style":{"typography":{"fontWeight":"700","lineHeight":"1"}}} -->
				<p class="has-xxx-large-font-size" style="font-weight:700;line-height:1"><?php echo esc_html( $bloqra_plan['price'] ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"textColor":"neutral-500","fontSize":"small"} -->
				<p class="has-neutral-500-color has-text-color has-small-font-size"><?php echo esc_html( $bloqra_plan['period'] ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:list {"className":"is-style-checklist"} -->
				<ul class="wp-block-list is-style-checklist">
					<?php foreach ( $bloqra_plan['features'] as $bloqra_feature ) : ?>
					<!-- wp:list-item -->
					<li><?php echo esc_html( $bloqra_feature ); ?></li>
					<!-- /wp:list-item -->
					<?php endforeach; ?>
				</ul>
				<!-- /wp:list -->
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"stretch"}} -->
				<div class="wp-block-buttons">
					<!-- wp:button {"width":100,"className":"is-style-outline"} -->
					<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html( $bloqra_plan['button'] ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
			<?php endif; ?>
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","backgroundColor":"neutral-50","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"},"blockGap":"var:preset|spacing|md"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group alignfull has-neutral-50-background-color has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Questions about pricing', 'bloqra' ); ?></h2>
	<!-- /wp:heading -->
	<?php foreach ( $bloqra_pricing_faq as $bloqra_question => $bloqra_answer ) : ?>
	<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-card">
		<!-- wp:details {"style":{"typography":{"fontWeight":"600"}}} -->
		<details class="wp-block-details" style="font-weight:600"><summary><?php echo esc_html( $bloqra_question ); ?></summary><!-- wp:paragraph {"textColor":"neutral-600","style":{"typography":{"fontWeight":"400"}}} -->
		<p class="has-neutral-600-color has-text-color" style="font-weight:400"><?php echo esc_html( $bloqra_answer ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->
	</div>
	<!-- /wp:group -->
	<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"bloqra/cta"} /-->
