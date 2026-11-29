<?php
/**
 * Title: Coming Soon Page
 * Slug: bloqra/page-coming-soon
 * Categories: bloqra, banner
 * Description: A full-screen coming soon page with a launch message, email sign-up and social links. Pair it with the Bloqra Canvas template.
 * Keywords: coming soon, launch, under construction, maintenance, waitlist, canvas
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Inserter: true
 *
 * @package Bloqra
 */

?>
<!-- wp:group {"align":"full","gradient":"primary-dark","style":{"dimensions":{"minHeight":"100vh"},"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl","left":"var:preset|spacing|md","right":"var:preset|spacing|md"},"blockGap":"var:preset|spacing|md"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group alignfull has-primary-dark-gradient-background has-background" style="min-height:100vh;padding-top:var(--wp--preset--spacing--xl);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--xl);padding-left:var(--wp--preset--spacing--md)">
	<!-- wp:site-logo {"width":64,"align":"center"} /-->

	<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"constrained","contentSize":"680px"}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph {"align":"center","className":"is-style-subheading","textColor":"accent"} -->
		<p class="has-text-align-center is-style-subheading has-accent-color has-text-color"><?php echo esc_html__( 'Coming soon', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"textAlign":"center","level":1,"textColor":"white","fontSize":"huge"} -->
		<h1 class="wp-block-heading has-text-align-center has-white-color has-text-color has-huge-font-size"><?php echo esc_html__( 'Something new is on the way', 'bloqra' ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"primary-100","fontSize":"large"} -->
		<p class="has-text-align-center has-primary-100-color has-text-color has-large-font-size"><?php echo esc_html__( 'We’re putting the finishing touches on our new website. Leave your email and we’ll let you know the moment we launch.', 'bloqra' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:html -->
	<form class="bloqra-signup-form" method="post" action="#" style="display:flex;flex-wrap:wrap;justify-content:center;gap:.75rem;width:100%;max-width:520px;">
		<label for="bloqra-signup-email" class="screen-reader-text"><?php echo esc_html__( 'Email address', 'bloqra' ); ?></label>
		<input id="bloqra-signup-email" name="bloqra-signup-email" type="email" autocomplete="email" required placeholder="<?php echo esc_attr__( 'Your email address', 'bloqra' ); ?>" style="flex:1 1 260px;padding:.8rem 1rem;border:0;border-radius:var(--wp--custom--radius--small);font:inherit;" />
		<button type="submit" style="background:var(--wp--preset--color--accent);color:var(--wp--preset--color--primary-900);border:0;border-radius:var(--wp--custom--radius--small);padding:.8rem 1.9rem;font:inherit;font-weight:600;cursor:pointer;"><?php echo esc_html__( 'Notify me', 'bloqra' ); ?></button>
	</form>
	<!-- /wp:html -->

	<!-- wp:paragraph {"align":"center","textColor":"primary-200","fontSize":"small"} -->
	<p class="has-text-align-center has-primary-200-color has-text-color has-small-font-size"><?php echo esc_html__( 'Tip: connect this form to your favourite email or forms plugin to start collecting sign-ups.', 'bloqra' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:social-links {"iconColor":"white","iconColorValue":"#FFFFFF","className":"is-style-logos-only","layout":{"type":"flex","justifyContent":"center"}} -->
	<ul class="wp-block-social-links has-icon-color is-style-logos-only">
		<!-- wp:social-link {"url":"#","service":"facebook"} /-->
		<!-- wp:social-link {"url":"#","service":"instagram"} /-->
		<!-- wp:social-link {"url":"#","service":"x"} /-->
		<!-- wp:social-link {"url":"#","service":"linkedin"} /-->
	</ul>
	<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
