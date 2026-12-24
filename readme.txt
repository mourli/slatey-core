=== Slatey Core ===
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

== Description ==

Keeps a business's name, phone, email, address and opening hours in one place.

* Edit them under Settings > Business Details.
* The Slatey theme (0.3.0 or later) shows them in the footer and Contact page.
* The home page describes the business to search engines (schema.org). Turn this
  off on the same screen if an SEO plugin already does it.

Paragraph blocks in any theme can show a detail through a block binding to
"slatey-core/details" with one of these keys: name, phone, email, contact,
address, hours, copyright.

Deactivating the plugin keeps the saved details. Deleting it removes them.
