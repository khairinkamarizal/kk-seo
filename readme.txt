=== KK-SEO ===
Contributors: Khairinkamarizal
Tags: seo, automation, schema, metadata, sitemap, llms
Requires at least: 6.0
Requires PHP: 8.1
Tested up to: 6.6
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

KK-SEO is an automation-first WordPress SEO plugin by Khairinkamarizal.

Project links: https://www.khairin.xyz, https://www.khair.ink, https://www.khairin.baby

== Description ==

The current automation foundation includes:

* Plugin activation and deactivation hooks.
* Professional SEO Automation Console.
* Automation, Metadata, Schema, Images, Sitemap, llms.txt, Coverage, Settings, and Reports admin pages.
* Modular feature toggles.
* Database installer for audit, issue, redirect, 404, and internal link tables.
* Security-focused sanitization and capability checks.
* Page-level SEO title, description, canonical, robots, Open Graph, and Twitter/X fields.
* Global title and description templates.
* Frontend metadata output with companion-mode safeguards.
* Metadata automation for missing meta descriptions and social fields.
* Image alt text automation for Media Library coverage gaps.
* Coverage and quality scanner for metadata, images, schema, sitemap exclusions, and plugin conflicts.
* Audit scores, issue storage, dashboard summaries, and CSV issue export.
* Organization, WebSite, WebPage, Article, BreadcrumbList, and FAQ JSON-LD schema.
* XML sitemap index and post type sitemaps.
* Robots.txt sitemap integration and configurable disallow paths.
* Generated llms.txt with site summary, AI crawler policy, and important pages.
* Basic reports page with JSON and developer CSV exports.
* Professional automation-focused admin dashboard with coverage status and review queues.

Frontend SEO output is available in Standalone Mode and is disabled when a known SEO plugin is active in Companion Mode unless a page override is enabled.

== Installation ==

Upload this folder to wp-content/plugins/kk-seo, then activate KK-SEO from the WordPress Plugins screen.

== Changelog ==

= 1.2.0 =
* Reframed KK-SEO as a standalone SEO automation plugin.
* Added Automation, Metadata, Schema, Images, Sitemap, and llms.txt admin pages.
* Added bulk metadata generation with preview and selected apply.
* Added Media Library image alt generation with preview and selected apply.
* Added XML sitemap and robots.txt integration.
* Added generated llms.txt output.
* Reworked audit language into Coverage & Quality Checks.
* Added FAQ schema detection for FAQ-like content.
* Updated dashboard and settings for automation-first workflows.

= 1.0.1 =
* Fixed admin stylesheet cache-busting and loading on KK-SEO screens.
* Upgraded the admin UI with a polished color system, priority workflow, and clearer action cards.
* Redesigned the admin dashboard, audit, and reports screens.
* Completed MVP schema and reports foundation.
* Added Phase 3 audit scanner and CSV export.
* Added Phase 2 meta engine foundation.
* Added initial Phase 1 foundation.
