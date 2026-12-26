=== WorldWeatherWeb Climate Widget ===
Contributors: hozyali
Tags: weather, climate, travel, widget, embed
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a free month-by-month climate card for 158 travel destinations to any post or page.

== Description ==

This is the official plugin from WorldWeatherWeb (worldweatherweb.com), published by the site's owner.

Planning content about when to visit a destination? This plugin adds an interactive climate card showing, for every month of the year:

* Average daytime high and night-time low temperatures
* Average rain days
* A plain-English verdict and a 1–10 "visit score"

Data covers 158 destinations — cities, US states and countries — and comes from 30-year climate averages (NASA POWER / Meteostat), the same figures published in the guides at [worldweatherweb.com](https://worldweatherweb.com/).

**Two ways to add it**

* **Block:** insert the "Climate Widget" block and pick a destination and size in the block settings.
* **Shortcode:** `[worldweatherweb destination="bali" size="article"]`

**Three sizes:** in-article (600px, interactive month picker), sidebar (300px), and a compact strip for under a headline or above a booking button.

**Free, credit link optional.** When enabled (Settings → Climate Widget, per block, or `credit="yes"` in the shortcode), the card shows a small "Data: WorldWeatherWeb" credit link to the matching destination guide. It is appreciated, never required, and can be turned off anytime.

**Lightweight.** No account, no API key, no cookies, no tracking. The widget script and data load only on pages that contain the widget, asynchronously, so it never blocks your page.

== External services ==

This plugin is an interface to the WorldWeatherWeb widget service, which provides the climate data and card rendering.

* **What is loaded:** when a visitor views a page containing the widget, their browser requests `https://worldweatherweb.com/widget.js` and `https://worldweatherweb.com/widget-data/<destination>.json` (for example `.../widget-data/bali.json`).
* **What data is sent:** the destination slug in the data URL, plus the standard request information any web request carries (visitor IP address and browser user-agent, as seen by the server). No personal data, no WordPress user data, and no site content is sent. Nothing is sent from your WordPress admin, and nothing loads on pages without the widget.
* **Cookies/tracking:** none. The service sets no cookies and does no tracking or fingerprinting.
* **Consent:** adding the block or shortcode to a page is the site owner's opt-in to loading the service on that page. Removing the widget stops all requests.
* **Service terms:** [Terms of Use](https://worldweatherweb.com/terms/)
* **Service privacy policy:** [Privacy Policy](https://worldweatherweb.com/privacy/)

The destination list used by the editor dropdown is bundled with the plugin, so configuring the widget does not contact the service.

== Installation ==

1. Install and activate the plugin.
2. Edit a post or page and insert the **Climate Widget** block, then choose a destination and size in the block settings. Or paste the shortcode `[worldweatherweb destination="bali" size="article"]` anywhere shortcodes work.
3. Optional: set your default destination, size and credit-link preference under **Settings → Climate Widget**.

== Frequently Asked Questions ==

= Which destinations are covered? =

158 cities, US states and countries — from Bali and Paris to California and Japan. The full list is in the block/settings dropdown, and you can preview any of them at [worldweatherweb.com/widget](https://worldweatherweb.com/widget/).

= Where does the data come from? =

30-year climate averages computed from NASA POWER (MERRA-2) daily records and Meteostat station normals. They describe what a month is typically like; they are not a forecast. Methodology: https://worldweatherweb.com/methodology/

= Is there a credit link? =

You control it in Settings → Climate Widget, in the block settings, or with `credit="yes"` / `credit="no"` in the shortcode. The widget is free either way; keeping the credit helps other site owners find it.

= Does it slow down my site or set cookies? =

No cookies, no tracking. The script loads asynchronously and only on pages containing the widget; the data file for one destination is a few kilobytes.

= What if JavaScript is disabled? =

Visitors see plain fallback text naming the destination (plus a guide link when the credit link is enabled) instead of the interactive card.

== Changelog ==

= 1.0.2 =
* Added a one-time dismissible admin notice about the optional credit link, with a link to the settings page.
* Credit-link default is now filterable (`www_climate_widget_credit_default`).

= 1.0.1 =
* Clarified official-plugin ownership in the description.

= 1.0.0 =
* Initial release: Gutenberg block, `[worldweatherweb]` shortcode, settings page with defaults, 158 destinations, three sizes.
