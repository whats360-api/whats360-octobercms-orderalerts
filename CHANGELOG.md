# Changelog

## 1.1.0

One plugin, and the fixes from the October CMS review.

- **One plugin.** The Shopaholic and OFFLINE Mall adapters are part of this
  plugin (`classes/Adapters/`). `boot()` switches each one on only when its shop
  is installed, and neither shop is in `$require`.
- **No RainLab.User column.** The recipient phone lives in the plugin's own
  table (`whats360_order_alerts_recipients`), keyed by user id, with a
  Recipients screen under Whats360. The migration that added a column to
  `users` is gone.
- **Duplicates in every status.** `Dispatcher::dispatch()` looks a `dedupe_key`
  up in every status, not only `queued` and `sent`. A `failed` or `skipped` row
  is reused instead of inserted again, and a racing insert is caught. Nothing an
  alert does can throw into the order save.
- **No send during the order save.** "Send immediately" is off by default and
  the scheduler sends the queue. When it is on, the attempt is capped at 5
  seconds and the default timeout is 5 seconds instead of 20.
- **English by default.** The Usage Guide title and page come from the language
  files, English first with Arabic as `lang/ar`, and the page follows the
  backend language. The repository documentation is English only.
- **The unofficial connection, in plain words.** The plugin description, the
  settings page and the guide all say that messages leave from a connected
  WhatsApp number, not Meta's WhatsApp Business Platform, and that WhatsApp can
  restrict or ban that number.
- **`composer/installers`** is `^1.0 || ^2.0`.
- **Log retention.** "Keep log rows for (days)" (90 by default, 0 = keep) with
  `php artisan whats360:alerts:prune`, scheduled daily.

## 1.0.1

First version.
