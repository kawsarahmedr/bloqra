=== Bloqra ===
Contributors: beautifulplugins
Requires at least: 6.7
Tested up to: 7.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Bloqra is a modern, professional WordPress block theme designed for full site editing.

== Description ==

Bloqra is a fast, modern block theme (full site editing) that looks polished the moment you activate it. It ships with ready-made page patterns — a complete homepage (hero, feature grid, highlight, blog and call-to-action sections) plus About and Contact — and styled WooCommerce support.

Everything is driven by theme.json, so you can restyle the whole site (colors, typography, spacing) in seconds from the Site Editor. Bloqra is built entirely with core WordPress blocks — no plugins are required.

Features:

* Full Site Editing with the WordPress Site Editor
* A complete Home Page pattern you apply to a page of your own, so Settings > Reading stays in your control
* Curated block patterns: header, footer, hero, features, highlight, blog, CTA, and Home, About and Contact page patterns
* Vibrant, professional violet color palette with a complete tonal scale
* Style variations: Midnight (dark), Emerald, Sunset and an Editorial typography preset
* Section block styles (Dark and Soft) for richer, full-width layouts
* Optional sidebar: an editable Sidebar template part with "Single Post (With Sidebar)" and "Page (With Sidebar)" templates
* Fluid typography and spacing driven by theme.json
* Custom block styles: Subheading, Card, Checklist, Pill and Gradient separator
* Post formats support with a post-format block binding
* WooCommerce support, styled to match the theme
* Sticky header with a full-screen mobile menu overlay
* Back-to-top button (a lightweight, accessible progressive enhancement)
* Translation ready and clean, lightweight markup
* No page builder and no required plugins

== Installation ==

1. In your WordPress dashboard, go to Appearance > Themes > Add New.
2. Search for "Bloqra", then click Install and Activate.
3. Open Appearance > Editor to customize templates, styles and patterns.
4. To build the designed homepage, see "How do I set up the homepage?" below.

== Frequently Asked Questions ==

= Does Bloqra require any plugins? =

No. Bloqra is a standalone block theme built entirely with core WordPress
blocks — everything works out of the box.

= How do I set up the homepage? =

Bloqra deliberately ships no Front Page template, so Settings > Reading always
decides what your homepage shows. To use the designed homepage:

1. Go to Pages > Add New and name the page (for example "Home").
2. In the pattern chooser, pick "Home Page" — or insert it from the inserter,
   under Patterns > Bloqra.
3. In the sidebar under Page > Template, choose "Page (No Title)" so the
   sections run full width with no page title above them.
4. Publish, then go to Settings > Reading, choose "A static page" and select
   your new page.

Every section is a normal block group you can edit, reorder or remove.

= I edited the Front Page template in an older version. What now? =

Your edit was saved to the database, so it still overrides Settings > Reading
after updating. To clear it, go to Appearance > Editor > Templates, open the
"Front Page" entry and delete it. Then follow the steps above.

= Does it work with WooCommerce? =

Yes. When WooCommerce is active, Bloqra loads matching styles for the shop,
product, cart, checkout and account pages.

== Copyright ==

Bloqra WordPress Theme, (C) 2026 BeautifulPlugins.
Bloqra is distributed under the terms of the GNU GPL.

This theme bundles no third-party images, fonts or libraries. It uses only
WordPress core blocks and system font stacks, so there are no external assets to
attribute.

The SVG icons in assets/images are original works created for this theme and
are released under the same license as the theme (GPLv2 or later).

== Changelog ==

= 1.0.7 - 2026-12-06 =
* [New] Account and cart icons in the header when WooCommerce is active, with a slide-out mini-cart. They replace the placeholder header button on store sites.
* [New] Block-based shop, product category, product search, single product and cart templates, designed to match the rest of the theme.
* [Improvement] Store styling now covers WooCommerce blocks — product grids, sale badges, add-to-cart buttons, the block cart and checkout — and loads wherever a product grid appears, not only on shop pages.
* [Fix] WooCommerce no longer adds a second account icon to the Bloqra header.

= 1.0.6 - 2026-11-29 =
* [New] Bloqra Canvas template: a blank page with no header or footer, only your block content. Choose it in the Template panel when editing a page or post to build a standalone landing page.
* [New] Nine ready-made page layouts offered when you add a new page: Services, Pricing, FAQ, Team, Portfolio, Testimonials, Landing Page, Coming Soon and Privacy Policy.

= 1.0.5 - 2026-09-22 =
* [New] Home Page pattern, so the designed homepage can be applied to a page of your own.
* [New] Starter Templates tab under Appearance > Bloqra, with one-click install of the free Bloqra Starter Templates plugin.
* [Improvement] Removed the Front Page template. Settings > Reading now decides what the homepage shows, whether that is your latest posts or a static page of your choosing. See the FAQ if you had customized the old template.

= 1.0.4 - 2026-09-09 =
* [New] Theme dashboard under Appearance > Bloqra with Dashboard, Useful Plugins and Changelog tabs.
* [New] Site Editor shortcut cards and a next-steps checklist that reflects the state of your site.
* [New] Useful Plugins tab with one-click install and activate for a curated list of free plugins.
* [New] Changelog tab rendered straight from readme.txt.
* [New] Dismissible welcome notice shown once after the theme is activated.

= 1.0.3 - 2026-08-12 =
* [Fix] Corrected internationalization of the logos and contact page patterns.
* [Fix] Replaced the theme screenshot with one at the correct dimensions.

= 1.0.2 - 2026-07-31 =
* [Improvement] Prefixed the back-to-top script functions and remaining PHP variables with the theme prefix.

= 1.0.1 - 2026-07-23 =
* [Improvement] Prefixed every PHP function name with bloqra_.
* [Improvement] Updated the theme screenshot.
* [Fix] Removed the accessibility-ready tag, which had not been through the accessibility review.

= 1.0.0 - 2026-07-04 =
* Initial release.
