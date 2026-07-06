=== KK-SEO ===
Contributors: Khairinkamarizal
Tags: seo, audit, schema, metadata, reports
Requires at least: 6.0
Requires PHP: 8.1
Tested up to: 6.6
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

KK-SEO is a modular WordPress SEO command center by Khairinkamarizal.

Project links: https://www.khairin.xyz, https://www.khair.ink, https://www.khairin.baby

== Description ==

The current MVP foundation includes:

* Plugin activation and deactivation hooks.
* Admin menu named KK-SEO.
* Dashboard page.
* Settings page.
* Modular feature toggles.
* Database installer for audit, issue, redirect, 404, and internal link tables.
* Security-focused sanitization and capability checks.
* Page-level SEO title, description, canonical, robots, Open Graph, and Twitter/X fields.
* Global title and description templates.
* Frontend metadata output with companion-mode safeguards.
* Basic batch audit scanner for titles, descriptions, H1 headings, image alt text, and internal links.
* Audit scores, issue storage, dashboard summaries, and CSV issue export.
* Basic Organization, WebSite, WebPage, Article, and BreadcrumbList JSON-LD schema.
* Basic reports page with JSON and developer CSV exports.

Frontend SEO output is limited to singular content and is disabled when a known SEO plugin is active in Companion Mode unless a page override is enabled.

== Installation ==

Upload this folder to wp-content/plugins/kk-seo, then activate KK-SEO from the WordPress Plugins screen.

== Changelog ==

= 1.0.0 =
* Completed MVP schema and reports foundation.
* Added Phase 3 basic audit scanner and CSV export.
* Added Phase 2 meta engine foundation.
* Added initial Phase 1 foundation.
