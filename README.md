# Plandalf for Drupal

Add a Buy button, inline Checkout or Deadline timer to Drupal 11 or 12.
Sellers need a Plandalf account and the slug of the Checkout or Deadline
timer they want to display. Checkouts are **Free for your first $2k in sales**.

## Install and configure

1. Download `plandalf-drupal.zip` from the
   [latest release](https://github.com/plandalf/plandalf-drupal/releases/latest)
   and unzip it into `modules/custom` under the Drupal web root, so you have
   `modules/custom/plandalf`. Tick Plandalf on Extend and click Install.
2. With the Administer site configuration permission, visit
   `/admin/config/services/plandalf`. Keep `admin.plandalf.dev` for Checkouts
   or enter your shop's host under `plandalf.dev` without a scheme or path.
   Deadline timers require your shop's own host.
3. Set the default mode to Test while checking your setup. The initial
   default is Live. Save the configuration.
4. Use Place block in Block layout or Add block in a Layout Builder section.
   Choose a block under Plandalf, enter the slug and save the block and layout.
   Limit visibility to the pages where you need the block.
   - **Buy button** takes a Checkout slug, button text, frame (modal,
     slideout, bottom or fullscreen), optional size and optional Deadline
     timer slug.
   - **Inline Checkout** takes a Checkout slug. Both Checkout blocks can
     override the site's default mode.
   - **Deadline timer** takes a timer slug and an inline, bar or banner frame.
5. Check the page as a visitor. Confirm the Checkout is in Test mode before
   trying it. Switch to Live when ready and check any block overrides.

## External script

The visitor's browser requests `https://<host>/js/plandalf-sdk.js` from
Plandalf asynchronously once on pages with a configured block. Turning on
**Load on every page** requests it across the site, including pages without
blocks. This setting starts off. The module uses Drupal's asset library
system and leaves the site's content security policy in place. Review
your script policy for the selected host. The module stores no account
credentials and makes no server requests to Plandalf.

## Test before you sell

Test needs your site's address in Plandalf under **Settings → Advanced → Test domains**, and a Stripe test account. Without both, buyers get a live checkout even when the mode is Test. Look for the yellow **Test mode** strip before you pay with a test card. See [Test mode](https://plandalf.com/docs/get-started/test-mode).

## Removal and development

Remove placements from your layouts and uninstall Plandalf on Extend
before deleting its files.

Run `PLANDALF_VENDOR=/path/to/vendor ./test.sh` for PHPUnit and the Drupal
and DrupalPractice coding standards. The path is the vendor directory of a
Drupal project with PHPUnit and drupal/coder installed.

The setup guide with screenshots is at
[plandalf.com/docs/websites/drupal](https://plandalf.com/docs/websites/drupal).

## Licence

GPL-2.0-or-later. See [LICENSE](LICENSE).
