# Schema - All In One Schema Rich Snippets #
**Contributors:** [brainstormforce](https://profiles.wordpress.org/brainstormforce)  
**Donate link:** https://www.paypal.me/BrainstormForce  
**Tags:** schema markup, rich snippets, wordpress seo, structured data, google search  
**Requires at least:** 3.7  
**Tested up to:** 7.1  
**Stable tag:** 1.7.10  
**Requires PHP:** 7.4  
**License:** GPLv2 or later  
**License URI:** http://www.gnu.org/licenses/gpl-2.0.html  

Improve SEO, elevate rankings and Boost CTR. Supports different types of content and works well with Google, Bing, Yahoo, and Facebook.

## Description ##
Get eye-catching results in search engines with the most popular schema markup plugin. Easy implementation of schema types like Review, Events, Recipes, Article, Products, Services etc

[Try Live Demo of All In One Schema Rich Snippets](https://zipwp.org/plugins/all-in-one-schemaorg-rich-snippets/)

### What is a Rich Snippet? ###
It is basically a short summary of your page in the search results of Google, Yahoo, Bing and sometimes in the News feed of Facebook in nice format with star ratings, author photo, image, etc.

[See Examples of Rich Snippets Here.](https://wpschema.com/free-rich-snippets-schema-plugin-for-wordpress/?utm_source=wp-org-readme&utm_medium=rich-snippet-example "Rich Snippets Examples")

### How does a Rich Snippet help you? ###
* It provides only the essential and accurate information for search engines to display in search result snippets.
* Rich snippets are highly interactive, featuring photos, star ratings, prices, authors, and more, helping you stand out from the competition.
* Helps you rank higher in search results
* Helps Facebook display proper information when users share your links on Facebook
* **[Check the difference it makes](https://wpschema.com/free-rich-snippets-schema-plugin-for-wordpress/ "See the difference")** in Click Through Rate (CTR)

### Supported Content Types: ###
This plugin supports the following types of Schemas:

* Review – Show star ratings and reviews in Google results.
* Event – Display event dates, times, and locations directly in search.
* Person – Highlight author or person details with rich snippets.
* Product – Add product info like price, availability, and ratings.
* Recipe – Show cooking time, ingredients, and ratings in search.
* Software Application – Display app name, pricing, and download info.
* Video – Enhance video results with thumbnails and descriptions.
* Article – Improve blog/article visibility with author and publish date.

👉 Need advanced schema types and automation? Upgrade to [Schema Pro](https://wpschema.com/).

### Unlock these schema types with Schema Pro ###
* Article Schema (Pro) – Boost articles with author, publisher, and publish date details.
* Book Schema (Pro) – Share book details, including title, author, and ISBN.
* Course Schema (Pro) – Showcase courses with provider, description, and ratings.
* Custom Markup Schema (Pro) – Add your own custom JSON-LD schema markup to any page.
* Dataset Schema (Pro) – Describe datasets with name, license, and creator details.
* Discussion Forum Schema (Pro) – Mark up forum threads with posts, authors, and replies.
* Event Schema (Pro) – Display event dates, times, venues, and ticket info in search.
* FAQ Schema (Pro) – Show frequently asked questions directly in search results.
* How-To Schema (Pro) – Show step-by-step instructions with images and videos.
* Image License Schema (Pro) – Add license details so images qualify for the Licensable badge.
* Job Posting Schema (Pro) – Promote job listings with role, description, and application info.
* Local Business Schema (Pro) – Show business details like address, hours, and contacts.
* Movie Carousel Schema (Pro) – Enhance movie listings with cast, release date, and ratings.
* Person Schema (Pro) – Highlight personal details like name, job title, and social profiles.
* Podcast Schema (Pro) – Feature podcast episodes with title, description, and links.
* Product Schema (Pro) – Add product info like price, availability, brand, and ratings.
* Profile Page Schema (Pro) – Mark up author and member profile pages for search.
* Q&A Page Schema (Pro) – Display questions and answers with upvotes in search results.
* Recipe Schema (Pro) – Show cooking time, ingredients, nutrition, and ratings in search.
* Review Schema (Pro) – Display customer reviews and ratings directly in search.
* Service Schema (Pro) – Highlight services with descriptions, providers, and pricing info.
* Software Application Schema (Pro) – Display app name, pricing, ratings, and download info.
* Vehicle Listing Schema (Pro) – Showcase vehicles with make, model, price, and mileage.
* Video Object Schema (Pro) – Enhance video results with thumbnails, duration, and descriptions.
* WebPage Schema (Pro) – Define page type, author, and publisher details for any page.

### Site-wide schemas included with Schema Pro ###
* About Page Schema (Pro) – Mark up your About page for better search understanding.
* Breadcrumb Schema (Pro) – Show breadcrumb navigation paths in search results.
* Contact Page Schema (Pro) – Mark up your Contact page with business contact details.
* Organization Schema (Pro) – Add your company name, logo, and social profiles site-wide.
* Person Schema (Pro) – Represent a personal brand or portfolio site-wide.
* Site Navigation Schema (Pro) – Help search engines understand your site's menu structure.
* Sitelinks Search Box Schema (Pro) – Enable a search box for your site in Google results.

### Want to contribute to the plugin? ###
You may now contribute to the plugin on Github: [All in one Schema.org Rich Snippets on Github](https://github.com/brainstormforce/All-In-One-Schema.org-Rich-Snippets "Contribute on Github")

## Installation ##
### Through Dashboard ###
1. Go to Plugins 
1. Add New 
1. Search for "All in One Schema.org Rich Snippets" Or Upload the plugins zip file

### Through FTP ###
1. Upload the plugin into `wp-content/plugins` directory
1. Activate the plugin through the 'Plugins' menu in WordPress
1. That's It.

Now go ahead and create a new post. Select the post type from the dropdown in the meta box, fill in the details, and publish it.

Google will start showing rich snippets in the search results, as soon as your post is crawled.

You can test the rich snippet on Google Webmasters Rich Snippets Testing Tool

## Frequently Asked Questions ##
### What is a Rich Snippet? ###
The All in One Schema Rich Snippets plugin helps you add structured data markup to your WordPress website, enabling search engines to display rich snippets like star ratings, reviews, recipes, events, and more in search results.

### How does this plugin improve SEO? ###
By adding schema markup, the plugin enhances search engine understanding of your content, increasing the chances of rich snippets appearing in search results, which can improve click-through rates (CTR) and SEO performance.

### Which Content Types are Supported? ###
This plugin currently supports almost all of the content types that are released by Schema.org at one place.

### Do I need coding knowledge to use this plugin?###
No, the plugin provides an easy-to-use interface where you can add schema markup without any coding.

### Visitors behind my CDN all share one star rating. How do I fix it? ###
Each visitor can rate an item once, identified by their IP address. Sites served directly, through the host's own proxy or load balancer, or through Cloudflare need no setup. If your site is behind another CDN or proxy (for example CloudFront, Fastly, Sucuri or Akamai) and your host does not pass the visitor's real IP to WordPress, add that provider's published IP ranges with the `bsf_rating_trusted_proxies` filter, for example: `add_filter( 'bsf_rating_trusted_proxies', function ( $proxies ) { $proxies[] = '203.0.113.0/24'; return $proxies; } );`

### My site uses a TCP load balancer or Docker port publishing. Do I need to change anything? ###
Probably. Forwarding headers from private network addresses are trusted on the assumption that the proxy at that address adds the visitor's IP to `X-Forwarded-For`, as nginx, Apache and most host load balancers do. A TCP or TLS-passthrough load balancer, Docker's userland proxy (172.17.0.1) or a Tailscale peer (100.64.0.0/10) passes the visitor's own header through unchanged, so remove that range with the `bsf_rating_trusted_proxies` filter, for example: `add_filter( 'bsf_rating_trusted_proxies', function ( $proxies ) { return array_values( array_diff( $proxies, array( '172.16.0.0/12' ) ) ); } );`

## Screenshots ##
1. Meta box in post-new under the editor screen.
2. Select content type from dropdown
3. Fill the details as much as you can
4. Test the post or page URL in Google Rich Snippets Testing

## Changelog ##
### 1.7.10 ###
- Security: Improved how the post rating feature identifies visitors. Forwarding headers are now read only from trusted proxies (private networks and Cloudflare), so a header sent by the visitor is no longer used to identify them. Sites behind another CDN can add its IP ranges with the `bsf_rating_trusted_proxies` filter (see the FAQ); until then, visitors behind that CDN share one rating. Sites with a pass-through TCP load balancer or Docker port publishing should remove that private range with the same filter (see the FAQ). IPv6 visitors are now identified by their /64 network.
- Fix: Resolved a PHP warning ("Attempt to read property ID on null") logged when the content filter runs outside a post, such as in widgets, REST responses, or WP-CLI.
- Fix: Resolved an issue where the schema type toggle script could hide the entire product edit screen.
- Fix: The "Enable schema on WooCommerce products" setting now works as expected — the rich snippet meta box and its scripts load together on product edit screens when the setting is enabled.
- Fix: Schema fields on WooCommerce products no longer appear all at once; each section now shows only when its snippet type is selected.
- Fix: Saving a post no longer copies its schema fields onto, or removes them from, other posts that a translation, duplicator or similar plugin saves at the same time.
- Fix: Resolved PHP warnings logged on every view of a Software Application post that has a description.
- Fix: Video upload dates are now output in the correct ISO 8601 format, and an empty upload date is left out of the schema instead of being output as null.
- Fix: The Product "Author Rating" label now uses its own setting instead of the Brand Name label setting.
- Fix: A returning visitor's previous star rating is now pre-selected.
- Fix: An expired rating form now shows "Security check failed. Please reload the page and try again." instead of "undefined".

### 1.7.9 ###
- Improvement: Compatibility with WordPress 7.1.
- Fix: Saving a settings form without changes now shows a clear "No changes to save" notice instead of a false error.
- Fix: Re-submitting the same star rating now reports it was already given instead of showing an update error.
- Security: Hardened the post rating feature by validating the rated post, deriving the visitor IP server-side, enforcing one rating per visitor, and rejecting out-of-range rating values.
- Security: Removed a hidden field from the rating form whose value was output without escaping.

### 1.7.8 ###
- Improvement: Compatibility with WordPress 7.0.
- Security: Hardened the build toolchain by resolving dependency advisories.

### 1.7.7 ###
- Security Enhancements: Strengthened overall plugin security with improved authorization checks, robust nonce verification, thorough input sanitization, and enhanced error handling.

### 1.7.6 ###
- Improvement: Updated readme.txt.

### 1.7.5 ###
- Improvement: Compatibility with PHP version 8.3.
- Fixed: Resolved undefined array key warnings in plugin.

### 1.7.4 ###
- Fixed: WooCommerce product editor compatibility - Added exclusions for WooCommerce post types.

### 1.7.3 ###
- Improvement: Refactored and optimized the codebase to improve code quality.

### 1.7.2 ###
- Fixed: Resolved the issue for function _load_textdomain_just_in_time was called incorrectly in WP 6.8.

### 1.7.1 ###
- Improved security and updated the slug for better compatibility.
- This update includes important security fixes, improved accessibility compliance, and ensures a consistent text domain throughout the plugin.

### 1.7.0 ###
- New: Added NPS Survey to gather your valuable feedback for All In One Schema Rich Snippets.
- Improvement: Enhanced the codebase to strengthen security measures.

### 1.6.13 ###
* Improvement: Compatibility with WordPress 6.7.
* Improvement: Updated the video uploadDate field to use the d-m-y format.

### 1.6.12 ###
* Improvement: Added Product Image field in Review Schema.
* Improvement: Updated plugin metadata tags to improve search optimization.

### 1.6.11 ###
* Fixed: Improved code quality syntax and security checks for better coding standards and practices.
* Fixed: Recipe - Author type fix.
* Fixed: Video Upload Date issue.

### 1.6.10 ###
* Fixed: Corrected the uploadDate format as per ISO 8601 standards with timezone.
* Fixed: Resolved url redirect issue for Test Rich Snippets button.

### 1.6.9 ###
* Improvement: Improved plugin codebase for better security.

### 1.6.8 ###
* Fixed: Ratings not visible on single product pages with Divi theme.

### 1.6.7 ###
* Fixed: Customizer not loading when All In One Schema Rich Snippets plugin is active.

### 1.6.6 ###
* Props to Patchstack for reporting security issues. Those are fixed in this release. Plus we've hardened security in other areas of the plugin.

### 1.6.5 ###
* Fixed: Code updated according to coding standard.

### 1.6.4 ###
* Improvement - Hardened the security of the plugin.
* Fixed: Reset functionality was not working in the backend settings.
* Fixed: Console warning jquery-fn-load-is-deprecated.

### 1.6.3 ###
* Improvement: Compatibility with WordPress 5.5.
* Improvement: Updated the Hashchange jquery.
* Fixed: Tabs UI breaks in the backend.

### 1.6.2 ###
* New: Users can now share non-personal usage data to help us test and develop better products. (https://store.brainstormforce.com/usage-tracking/?utm_source=wp_dashboard&utm_medium=general_settings&utm_campaign=usage_tracking)

### 1.6.1 ###
* Improvement: Compatibility with the latest WordPress PHP_CodeSniffer rules.
* Improvement: Updated the Schema URL to the https instead of HTTP.
* Fixed: Tabs conflict with the Astra theme.
* Fixed: Image field is required error showing in the Recipe schema.
* Fixed: Remove the support for Rating in the service schema as per the new Google update.

### 1.6.0 ###
* New: Added ItemReviewed types in Review schema.
* Fixed: error "Thing is not a known valid target type for the item reviewed the property" in the review schema.

### 1.5.6 ###
* Improvement: Updated plugin name - `All In One Schema Rich Snippets` to `Schema - All In One Schema Rich Snippets`.
*  Improvement: Updated product availability strings according to the Google requirement.
*  Improvement: Added alt tag to the publisher image for SEMrush plugin compatibility.

### 1.5.5 ###
*  Fixed: Schema markup displayed before the post content or hidden when page content is built using a page builder plugin.

### 1.5.4 ###
*  Improvement: Dashboard UI Updated.
*  Fixed: Removed publisher logo width-height meta tags.
* Fixed: Removed default border CSS for images in frontend.

### 1.5.3 ###
* Improvement: Updated schema exiting action and enqueue files function.

### 1.5.2 ###
* Fixed: Frontend Summary box structure validation issue.
* Fixed: Editor object undefined issue lead js issue in the page.

### 1.5.1 ###
* Fixed: Plugin outputting extra output causing Ajax calls to break after last update.

### 1.5.0 ###
* Improvement: Improved overall the security of the plugin by using sanitization and escaping the attributes wherever possible, checking nounce and user capabilities before any actions are performed.
* Fixed: XSS Vulnerability in the settings page, Thanks for the report Neven Biruski (DefenseCode).
* Fixed: Missing closing div tag in the generated schema markup breaking style for some themes.
* Fixed: Load the external scripts without protocol to prevent it from breaking on https sites.

### 1.4.4 ###
* Fixed: PHP fatal error to older version of PHP

### 1.4.3 ###
* Fixed: WooCommerce Support Added

### 1.4.2 ###
* Improvement: Added company/organization and address in people schema.
* Improvement: Added nutrition & ingredients in recipe schema.
* Improvement: Added software image & operating system in software application schema.
* Improvement: Added video description in software application schema.
* Improvement: Added author, publisher organization and publisher logo in article schema.
* Improvement: Added provider location, provider location image, and telephone in service schema.
* Improvement: Changes admin bar test rich snippet redirect link to the structured data testing tool.
* Fixed: removed all error in schema according to structured data testing tool.

### 1.4.1 ###
* Fixed: Compatibility Fix WordPress 4.7.

### 1.4.0 ###
* Added new service schema
* Minor CSS fixes

### 1.3.0 ###
* Improvement: Updated markup data to meet Google Structured data guidelines
* Fixed: WordPress 4.4 compatibility
* Fixed: Admin UI on small screens

### 1.2.0 ###
* Improvement: WordPress 4.0 compatibility
* Fixed: Colorpicker breaking other plugins colorpicker settings.

### 1.1.9 ###
* Fixed: Image uploading in meta issue resolved.
* Fixed: Compatibility with WordPress 3.9

### 1.1.8 ###
* Fixed: CSS and JS now loads on the page / post where rich snippets are configured.

### 1.1.7 ###
* Improvement: Added "Test Rich Snippets" menu in admin bar for testing rich snippets in Google Webmasters Tools
* Fixed: retina.js issue resolved
* Removed unnecessary code

### 1.1.6 ###
* Improvement: Compatibility with WordPres 3.8
* Fixed: Admin CSS breaking tabs in WP 3.8
* Added: reference post url field in "contact developers" form on settings page

### 1.1.5 ###
* Improvement: Replaced rating 'count' with 'votes' on products - as directed by Google
* Fixed: Article snippet not displaying accurate when snippet title is blank
* Fixed: Recipe string 'Published on' can be changed.

### 1.1.4 ###
* Fixed:  Illegal string offset `user_rating` Warning

### 1.1.3 ###
* Improvement : Network Activation

### 1.1.2 ###
* Fixed: Edit media functionality.

### 1.1.1 ###
* Added: Article type
* Added: Compatibility with WooThemes Plugins and themes
* Added: New Media Manager for uploading images in metabox

### 1.1.0 ###
* Added: Admin options
* Fixed: Ratings on recipe, products and software application
* Improvement: Admin options for customizing everything
* Improvement: New snippet box design with responsive layout

### 1.0.4 ###
* Fixed: Rating on Comments
* Fixed: On deleting any deactivated plugin
* Fixed: Error message comming on commenting
* Fixed: On post save draft

### 1.0.3 ###
* Clean up the code
* Fixed: Plugin activation error
* Fixed: Error on editing theme and plugin files.
* Removed : Breadcrumbs

### 1.0.2 ###
* Added: RDFa Breadcrumbs Plugin is now a part of All in One Schema.org Rich Snippets !
* Added: Star rating and review for recipe
* Fixed: Recipe type
* Fixed: Post update error

### 1.0.1 ###
* Fixed: Minor Bugs

### 1.0 ###
* Initial Release.