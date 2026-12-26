# WorldWeatherWeb Climate Widget — WordPress.org SVN deploy

Approved plugin, version 1.0.1. This repo only deploys to the
WordPress.org SVN repository:
https://plugins.svn.wordpress.org/worldweatherweb-climate-widget

## Two steps (repo owner)

1. Add the secret: repo **Settings > Secrets and variables > Actions >
   New repository secret** — name `SVN_PASSWORD`, value = the
   WordPress.org SVN password set in the profile's Account & Security
   section.
2. Run it: **Actions > Deploy to WordPress.org SVN > Run workflow**.

The workflow copies `plugin/` to SVN `trunk/`, `assets/` to SVN
`assets/`, commits, and tags `tags/1.0.1`. The public page
https://wordpress.org/plugins/worldweatherweb-climate-widget goes live
within ~15 minutes of the tag commit.
