=== Kitlet – Banners, Countdowns and Forms ===
Contributors: Kiskin Vladyslav
Tags: banner, countdown, popup, email signup, faq
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add banners, countdown bars, FAQ accordions and signup forms to your site with no code. Cookie-free: no visitor tracking.

== Description ==

Kitlet is a visual builder for the small interactive pieces a website needs: a sale banner, a "order in the next 2 hours" countdown, an email signup with a discount, an FAQ accordion, a feedback form.

You build the widget in the Kitlet editor, pick when and where it shows, and publish. This plugin puts it on your WordPress site: paste the widget's install code into Settings → Kitlet and it shows on every page. Later changes you publish in Kitlet appear on your site by themselves, with no need to touch WordPress again.

* Ready-made designs for promotions, holidays, signups and FAQs.
* Change words, colours and fonts to match your brand.
* Show it on certain pages, after a delay, or on scroll.
* See views, clicks and form sends in a simple dashboard.
* The widget runs in its own isolated box (Shadow DOM), so it won't clash with your theme's styles.
* Privacy built in: the widget sets no cookies and does not identify or track your visitors.

Kitlet has a free plan with one live widget. Paid plans add more widgets and views.

== External services ==

This plugin connects your site to Kitlet, the service where your widgets are built and stored. Without it, the plugin does nothing.

On every public page, while a widget key is saved in Settings → Kitlet, your visitor's browser:

* loads the widget script from https://getkitlet.com/embed/v1/kitlet.js;
* fetches the published widget from https://getkitlet.com/api/v1, sending the widget key;
* reports anonymous events (the widget was viewed, clicked, closed or voted on) with the widget key and the page address without its query string, so you can see counts in your dashboard. No cookies are set and no visitor identifier is sent;
* when a visitor fills in a form widget and presses its button, sends what they typed (for example an email address) to Kitlet, which stores it for you, the site owner, and can forward it to the destinations you set (such as your email).

Like any web request, these reach Kitlet's servers with the visitor's IP address and browser user agent.

The service is provided by Kitlet: [Terms of Service](https://getkitlet.com/legal/terms), [Privacy Policy](https://getkitlet.com/legal/privacy), [Data Processing Agreement](https://getkitlet.com/legal/dpa).

The plugin itself sends nothing from the WordPress admin.

== Installation ==

1. Install and activate the plugin.
2. Create a free account at https://getkitlet.com/register and build a widget in the editor.
3. Press Publish, then copy the install code.
4. In WordPress, open Settings → Kitlet, paste the code and save.

To show more than one widget, paste each one's install code on its own line. To remove a widget, delete its line and save.

== Frequently Asked Questions ==

= Does it slow my site down? =

The script loads asynchronously, so it never blocks your page from showing.

= Does it work with my theme and page builder? =

It adds one script tag per widget to your pages, so it works with any theme that calls `wp_head()`, which nearly all do. The widget draws in an isolated box, so your theme's CSS can't break it, and it can't break your theme.

= Do I need a cookie banner for it? =

The widget sets no cookies and stores nothing on your visitors' devices, and it doesn't identify them. Whether your site needs a banner depends on your other tools; ask your own adviser if unsure.

= Where do form sends go? =

To your Kitlet account, where you see them on the Leads page. Kitlet can also email them to you.

== Screenshots ==

1. Settings → Kitlet: paste the install code.
2. Pick a ready-made design in the Kitlet editor.
3. Change the words and colours.
4. See views and clicks in the dashboard.
5. The countdown bar live on a WooCommerce shop.

== Changelog ==

= 0.1.0 =
* First release: show Kitlet widgets on your site from Settings → Kitlet.
