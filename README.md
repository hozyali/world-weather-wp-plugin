# World Weather WP Plugin — WorldWeatherWeb Climate Widget

![WorldWeatherWeb Climate Widget](assets/banner-772x250.png)

**Add a free month-by-month climate card for 158 travel destinations to any WordPress post or page** — average daytime highs, night-time lows, rain days, and a plain-English 1–10 "visit score" for every month of the year, so your readers can see at a glance when a place is best to visit.

This is the official plugin from **[WorldWeatherWeb](https://worldweatherweb.com)** — free travel climate guides built on 30-year climate averages.

- 🌐 Website: https://worldweatherweb.com
- 🧩 WordPress.org plugin page: https://wordpress.org/plugins/worldweatherweb-climate-widget/
- 👀 Live widget picker & preview: https://worldweatherweb.com/widget/
- 📊 Data methodology: https://worldweatherweb.com/methodology/

## What it does

Writing a "best time to visit Bali" post, a destination guide, or a travel itinerary? Drop the climate card into the article and readers get, for all 12 months:

- **Average daytime high** and **night-time low** temperatures
- **Average rain days** per month
- A **plain-English verdict** for the month (e.g. hot and dry, cool and wet)
- A **1–10 visit score** summarising how comfortable that month typically is

Coverage: **158 destinations** — cities, US states, and countries, from Bali and Paris to California and Japan. Preview any of them in the [widget picker](https://worldweatherweb.com/widget/).

## Features

- **Gutenberg block** — insert the "Climate Widget" block and pick destination + size in the block settings
- **Shortcode** — `[worldweatherweb destination="bali" size="article"]` works anywhere shortcodes work (classic editor, widgets, page builders)
- **Three sizes**
  - `article` — in-article card (600px) with an interactive month picker
  - `sidebar` — compact 300px card for sidebars
  - `strip` — slim strip for under a headline or above a booking button
- **Settings page** — set your default destination, size, and credit-link preference under **Settings → Climate Widget**
- **Free, no account, no API key**
- **Credit link ON by default in this GitHub build** — a small "Data: WorldWeatherWeb" credit linking to the matching destination guide on [worldweatherweb.com](https://worldweatherweb.com). Turn it off anytime in **Settings → Climate Widget**, per block, or with `credit="no"`. (The WordPress.org build is opt-in/off by default, per directory guidelines.)
- **Lightweight & private** — no cookies, no tracking, no fingerprinting. The widget script and data load asynchronously, only on pages that contain the widget, so it never blocks your page
- **Graceful fallback** — visitors with JavaScript disabled see plain fallback text naming the destination

## Installation

### Option 1 — WordPress.org (recommended, auto-updates)

1. In your WordPress admin, go to **Plugins → Add New**
2. Search for **"WorldWeatherWeb Climate Widget"** (or install from https://wordpress.org/plugins/worldweatherweb-climate-widget/)
3. Click **Install Now**, then **Activate**

### Option 2 — GitHub zip

1. Download this repository as a zip (green **Code** button → **Download ZIP**), or grab the plugin zip from the WordPress.org page
2. In WordPress admin: **Plugins → Add New → Upload Plugin**, choose the zip, install and activate
3. Note: manual installs don't auto-update — the WordPress.org version is recommended

Requirements: WordPress 6.0+, PHP 7.4+.

## Usage

### Block editor

Edit a post or page, add the **Climate Widget** block, then choose the destination, size, and credit-link option in the block settings sidebar.

### Shortcode

```
[worldweatherweb destination="bali" size="article"]
```

| Attribute | Values | Default |
|---|---|---|
| `destination` | Any of the 158 destination slugs (e.g. `bali`, `paris`, `california`, `japan`) | Your settings default (`bali` out of the box) |
| `size` | `article`, `sidebar`, `strip` | Your settings default (`article`) |
| `credit` | `yes` / `no` | `yes` (on in the GitHub build; off/opt-in in the WordPress.org build) |

Examples:

```
[worldweatherweb destination="paris" size="sidebar"]
[worldweatherweb destination="japan" size="strip" credit="yes"]
```

Not sure of a destination slug? Browse and preview all 158 in the [widget picker](https://worldweatherweb.com/widget/) — the full list is also in the block/settings dropdown.

### Settings

Under **Settings → Climate Widget** you can set the default destination, size, and credit-link preference used whenever a block or shortcode doesn't specify its own values.

## Data sources

Figures are **30-year climate averages** computed from **NASA POWER** (MERRA-2) daily records and **Meteostat** station normals — the same data published in the guides at [worldweatherweb.com](https://worldweatherweb.com). They describe what a month is *typically* like; they are not a weather forecast. Full methodology: https://worldweatherweb.com/methodology/

## External service disclosure

When a visitor views a page containing the widget, their browser requests `https://worldweatherweb.com/widget.js` and `https://worldweatherweb.com/widget-data/<destination>.json`. Only the destination slug and standard web-request information (IP address, user-agent) are involved — no personal data, no WordPress user data, no site content, no cookies, no tracking. Nothing loads on pages without the widget, and removing the widget stops all requests. Terms: https://worldweatherweb.com/terms/ · Privacy: https://worldweatherweb.com/privacy/

## FAQ

**Is it really free?**
Yes — the plugin and the climate data service are free, with no account or API key. In this GitHub build the small credit link is on by default and can be turned off anytime; the WordPress.org build leaves it off unless you opt in.

**Which destinations are covered?**
158 cities, US states, and countries. See the dropdown in the block/settings, or preview them all at https://worldweatherweb.com/widget/

**Does it slow down my site or set cookies?**
No cookies, no tracking. The script loads asynchronously and only on pages containing the widget; one destination's data file is a few kilobytes.

**Can I use it in a sidebar or page builder?**
Yes — use the `sidebar` size, via the block or the shortcode in a text/widget area.

**Where can I see the full climate guides?**
Every destination has a full month-by-month guide at [worldweatherweb.com](https://worldweatherweb.com).

## License

GPLv2 or later — see https://www.gnu.org/licenses/gpl-2.0.html

## Development / deployment

Plugin source lives in `plugin/`, WordPress.org listing assets in `assets/`. Releases are deployed to the WordPress.org SVN repository (`https://plugins.svn.wordpress.org/worldweatherweb-climate-widget`) by the **Deploy to WordPress.org SVN** GitHub Action (`workflow_dispatch`, requires the `SVN_PASSWORD` repository secret).
