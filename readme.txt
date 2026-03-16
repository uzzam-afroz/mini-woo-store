=== WooSingle ===
Contributors: yourusername
Tags: e-commerce, custom-logo, custom-header, custom-background, custom-menu, featured-images, translation-ready
Requires at least: 5.0
Tested up to: 6.7
Requires PHP: 5.6
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A single-page WooCommerce theme with full AJAX functionality. Perfect for small stores with up to 10 products.

== Description ==

WooSingle is a modern, single-page WooCommerce theme designed for small stores with maximum 10 products. Everything happens without page reloads - products, cart, and checkout all work via AJAX for a seamless shopping experience.

= Features =

* Full AJAX functionality - no page reloads
* Product quick view in modal
* AJAX add to cart
* Slide-out cart modal
* AJAX checkout form
* Single-page layout: Hero, Products, Case Studies, FAQs
* Customizable hero section via Customizer
* WooCommerce integrated
* Case Studies custom post type
* FAQs custom post type
* Responsive design
* BEM CSS methodology
* Vanilla JavaScript (no jQuery dependency)
* WordPress coding standards compliant
* Translation ready

= Child Theme Support =

WooSingle supports child themes. To create a child theme:

1. Create a folder in wp-content/themes named woosingle-child
2. Create style.css with:
   /*
   Theme Name: WooSingle Child
   Template: woosingle
   */
3. Create functions.php and enqueue parent styles

== Installation ==

1. Upload the theme folder to your wp-content/themes directory
2. Activate the theme through the Appearance > Themes menu in WordPress
3. Install and activate WooCommerce plugin
4. Add your products (recommended: max 10 products)
5. Create Case Studies (post type: case_study)
6. Create FAQs (post type: faq)
7. Customize the hero section via Appearance > Customize > Hero Section

== Frequently Asked Questions ==

= Does this theme require WooCommerce? =

Yes, WooCommerce is required for the e-commerce functionality.

= How many products can I have? =

The theme is optimized for up to 10 products. It will work with more, but for optimal performance, we recommend 10 or fewer.

= How do I add Case Studies? =

Go to Case Studies > Add New in your WordPress admin panel.

= How do I add FAQs? =

Go to FAQs > Add New in your WordPress admin panel.

= Can I customize the hero section? =

Yes, go to Appearance > Customize > Hero Section to change the title, subtitle, and CTA button.

== Changelog ==

= 1.0.0 =
* Initial release

== Credits ==

* Based on Underscores https://underscores.me/ (GPLv2)
* normalize.css https://necolas.github.io/normalize.css/ (MIT)
* WooCommerce https://woocommerce.com/ (GPLv3)

== License ==

This theme is licensed under the GPL v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
