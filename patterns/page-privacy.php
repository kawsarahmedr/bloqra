<?php
/**
 * Title: Privacy Policy Page
 * Slug: bloqra/page-privacy
 * Categories: bloqra, text
 * Description: A privacy policy page with a table of contents and ready-to-edit sections. Review it with your own legal advice before publishing.
 * Keywords: privacy, policy, legal, gdpr, terms, cookies
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Inserter: true
 *
 * @package Bloqra
 */

$bloqra_policy_sections = array(
	'who-we-are'   => array(
		'title' => __( 'Who we are', 'bloqra' ),
		'text'  => __( 'Describe your business here: its name, address and how people can reach you about privacy questions.', 'bloqra' ),
	),
	'data-we-collect' => array(
		'title' => __( 'What information we collect', 'bloqra' ),
		'text'  => __( 'Explain what personal information you collect, such as names and email addresses from contact forms, order details, or comments left on your site.', 'bloqra' ),
	),
	'how-we-use'   => array(
		'title' => __( 'How we use your information', 'bloqra' ),
		'text'  => __( 'List the reasons you use the information, for example to reply to enquiries, process orders, send newsletters you signed up for, or improve the website.', 'bloqra' ),
	),
	'cookies'      => array(
		'title' => __( 'Cookies', 'bloqra' ),
		'text'  => __( 'Explain which cookies your site sets, what they are used for, and how visitors can control or delete them in their browser.', 'bloqra' ),
	),
	'sharing'      => array(
		'title' => __( 'Who we share your information with', 'bloqra' ),
		'text'  => __( 'Name any third parties that receive personal information, such as payment providers, email services or analytics tools.', 'bloqra' ),
	),
	'your-rights'  => array(
		'title' => __( 'Your rights', 'bloqra' ),
		'text'  => __( 'Tell visitors how they can request a copy of their data, ask for it to be corrected or deleted, or withdraw consent.', 'bloqra' ),
	),
	'contact'      => array(
		'title' => __( 'Contact us', 'bloqra' ),
		'text'  => __( 'Give an email address or postal address where people can send privacy requests.', 'bloqra' ),
	),
);
?>
<!-- wp:group {"align":"full","gradient":"soft-light","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-soft-light-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xs"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"className":"is-style-subheading"} -->
		<p class="is-style-subheading"><?php echo esc_html__( 'Legal', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"fontSize":"xxx-large"} -->
		<h1 class="wp-block-heading has-xxx-large-font-size"><?php echo esc_html__( 'Privacy Policy', 'bloqra' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"neutral-600"} -->
		<p class="has-neutral-600-color has-text-color"><?php echo esc_html__( 'Last updated: January 1, 2026', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|2-xl"},"blockGap":"var:preset|spacing|md"}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--2-xl)">
	<!-- wp:paragraph {"fontSize":"large"} -->
	<p class="has-large-font-size"><?php echo esc_html__( 'Your privacy matters to us. This page explains what information we collect when you use our website, why we collect it, and how you can control it.', 'bloqra' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"backgroundColor":"neutral-50","style":{"spacing":{"padding":{"top":"var:preset|spacing|sm","bottom":"var:preset|spacing|sm","left":"var:preset|spacing|md","right":"var:preset|spacing|md"},"blockGap":"var:preset|spacing|2-xs"},"border":{"radius":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group has-neutral-50-background-color has-background" style="border-radius:12px;padding-top:var(--wp--preset--spacing--sm);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--sm);padding-left:var(--wp--preset--spacing--md)">
		<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
		<p style="font-weight:600"><?php echo esc_html__( 'On this page', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:list {"ordered":true} -->
		<ol class="wp-block-list">
			<?php foreach ( $bloqra_policy_sections as $bloqra_anchor => $bloqra_section ) : ?>
			<!-- wp:list-item -->
			<li><a href="#<?php echo esc_attr( $bloqra_anchor ); ?>"><?php echo esc_html( $bloqra_section['title'] ); ?></a></li>
			<!-- /wp:list-item -->
			<?php endforeach; ?>
		</ol>
		<!-- /wp:list -->
	</div>
	<!-- /wp:group -->

	<?php foreach ( $bloqra_policy_sections as $bloqra_anchor => $bloqra_section ) : ?>
	<!-- wp:heading {"fontSize":"x-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
	<h2 class="wp-block-heading has-x-large-font-size" id="<?php echo esc_attr( $bloqra_anchor ); ?>" style="margin-top:var(--wp--preset--spacing--md)"><?php echo esc_html( $bloqra_section['title'] ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph -->
	<p><?php echo esc_html( $bloqra_section['text'] ); ?></p>
	<!-- /wp:paragraph -->
	<?php endforeach; ?>
</div>
<!-- /wp:group -->
