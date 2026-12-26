# What was tested

Two runs: the logic under a small October stand-in with a real SQLite database,
and the plugin's structure and language files.

## 1. The logic (PHP 8.3, SQLite)

The plugin's own classes were loaded with the October framework stood in for by
the same class names (`Model`, `Schema`, `Event`, `Lang`, `PluginManager`,
`PluginBase`, `Blueprint`, `Migration`, `Http`), and the migrations were run for
real against SQLite. 46 checks, all passing.

**Migrations**

- `whats360_order_alerts_messages` and `whats360_order_alerts_recipients` are
  created on a database with no `users` table at all.
- `dedupe_key` still carries a unique index.
- Running the migrations a second time does not fail.

**The duplicate that used to throw during an order save (point 2)**

- An order with no number and no recipient phone, set to Shipped twice: the
  second dispatch returns the existing `skipped` row instead of throwing, and
  the log keeps one row.
- The same alert after a failed send: the `failed` row is reused, not
  duplicated, and goes back to `queued`.
- A broken log table: dispatch returns null, the failure is logged, and nothing
  is thrown at the store.
- A different recipient is a different alert, as designed (the recipient is part
  of the dedupe key).

**Sending (point 3)**

- With the shipped defaults, a dispatch makes no HTTP call at all: the alert
  waits in the queue.
- With "Send immediately" on and a 20-second setting, the inline attempt runs
  with a 5-second timeout, and a sent alert is never sent twice.

**One plugin (point 1)**

- No shop installed: `boot()` registers zero order listeners and RainLab.User is
  not present.
- `Lovata.OrdersShopaholic` installed: the Shopaholic listeners register.
- `OFFLINE.Mall` installed: the Mall listeners register.
- Both installed: both register.
- Recipients are saved and updated by user id with no RainLab.User table.

**Retention**

- A 200-day-old `sent` and `failed` row are deleted; an old `queued` row and a
  recent row are kept; retention 0 deletes nothing.

**Language and disclosure (points 4 and 5)**

- The guide title comes from the language files, English first.
- `controllers/guide/en.htm` is the default page and `ar.htm` is the
  translation, chosen by the backend language.
- The unofficial-connection wording is in `lang/en`, `lang/ar`, the plugin
  description and the guide.

**Small things**

- `composer.json` requires `composer/installers: ^1.0 || ^2.0`.
- `manifest.json` lists one plugin and no required adapter.

## 2. What was not run here

No live October install was booted for this version, and no message was sent to
the real Whats360 API. The earlier 1.0.1 run (October CMS v4.4.15, PHP 8.3,
Shopaholic 1.33.0, Orders for Shopaholic 1.33.2, one real send answered HTTP
200) still stands for the base plugin's send path, which did not change.
