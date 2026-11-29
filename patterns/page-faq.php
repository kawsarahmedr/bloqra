<?php
/**
 * Title: FAQ Page
 * Slug: bloqra/page-faq
 * Categories: bloqra, text
 * Description: A frequently asked questions page with grouped, expandable answers and a help box.
 * Keywords: faq, questions, answers, help, support, accordion
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Inserter: true
 *
 * @package Bloqra
 */

$bloqra_faq_groups = array(
	__( 'Getting started', 'bloqra' ) => array(
		__( 'How do I place an order?', 'bloqra' )           => __( 'Choose what you need, add it to your basket and follow the checkout steps. You will receive a confirmation email straight away.', 'bloqra' ),
		__( 'Do I need to create an account?', 'bloqra' )    => __( 'No. You can check out as a guest, but an account makes it easier to track orders and save your details.', 'bloqra' ),
		__( 'How long does it take to get started?', 'bloqra' ) => __( 'Most customers are up and running the same day. We will guide you through every step.', 'bloqra' ),
	),
	__( 'Payments & billing', 'bloqra' ) => array(
		__( 'Which payment methods do you accept?', 'bloqra' ) => __( 'We accept all major credit and debit cards. Other options may be shown at checkout depending on your country.', 'bloqra' ),
		__( 'Is my payment information secure?', 'bloqra' )  => __( 'Yes. Payments are handled by a trusted provider over an encrypted connection, and we never store your card details.', 'bloqra' ),
		__( 'Can I get a refund?', 'bloqra' )                => __( 'If you are not happy, contact us within 30 days and we will make it right or refund you in full.', 'bloqra' ),
	),
	__( 'Support', 'bloqra' ) => array(
		__( 'How can I contact you?', 'bloqra' )            => __( 'Use the form on our Contact page or send us an email. We reply within one working day.', 'bloqra' ),
		__( 'What are your opening hours?', 'bloqra' )      => __( 'Our team is available Monday to Friday, 9am to 5pm.', 'bloqra' ),
	),
);
?>
<!-- wp:group {"align":"full","gradient":"soft-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-light-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-subheading"} -->
		<p class="has-text-align-center is-style-subheading"><?php echo esc_html__( 'Help centre', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xxx-large"} -->
		<h1 class="wp-block-heading has-text-align-center has-xxx-large-font-size"><?php echo esc_html__( 'Frequently asked questions', 'bloqra' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"neutral-600","fontSize":"large"} -->
		<p class="has-text-align-center has-neutral-600-color has-text-color has-large-font-size"><?php echo esc_html__( 'Quick answers to the questions we hear most. Can’t find what you’re looking for? Just ask.', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl"},"blockGap":"var:preset|spacing|lg"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--2-xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<?php foreach ( $bloqra_faq_groups as $bloqra_group_title => $bloqra_questions ) : ?>
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group">
		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html( $bloqra_group_title ); ?></h2>
		<!-- /wp:heading -->
		<?php foreach ( $bloqra_questions as $bloqra_question => $bloqra_answer ) : ?>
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
	<?php endforeach; ?>

	<!-- wp:group {"backgroundColor":"primary-50","style":{"spacing":{"padding":{"top":"var:preset|spacing|md","bottom":"var:preset|spacing|md","left":"var:preset|spacing|md","right":"var:preset|spacing|md"},"blockGap":"var:preset|spacing|xs"},"border":{"radius":"16px"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group has-primary-50-background-color has-background" style="border-radius:16px;padding-top:var(--wp--preset--spacing--md);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--md);padding-left:var(--wp--preset--spacing--md)">
		<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"x-large"} -->
		<h3 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php echo esc_html__( 'Still have questions?', 'bloqra' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"neutral-600"} -->
		<p class="has-text-align-center has-neutral-600-color has-text-color"><?php echo esc_html__( 'Our friendly team is happy to help. Get in touch and we’ll answer within one working day.', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-fill"} -->
			<div class="wp-block-button is-style-fill"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Contact us', 'bloqra' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
