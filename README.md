# Whats360 Order Alerts for October CMS

Sends a WhatsApp message to the store owner when an order is created or its
status changes, using the Whats360 API. Free and open source, GPL-3.0-or-later.

One plugin, `whats360/orderalerts` (`Whats360.OrderAlerts`). It holds the
settings, the message templates, the send queue with retries, the read-only
message log, and both store adapters.

## This is not the official WhatsApp Business Platform

Whats360 sends through a WhatsApp number that you connect to your own Whats360
account. That connection is unofficial: it is not Meta's WhatsApp Business
Platform, and WhatsApp does not allow it. WhatsApp can restrict or ban the
number you use, at any time and without warning. Use a number you can afford to
lose, and only message people who expect to hear from you.

## Adapters

The adapters are part of this plugin and switch themselves on only when the
store plugin they talk to is installed:

| Store plugin | Adapter | Switched on when |
| --- | --- | --- |
| Shopaholic | `Classes\Adapters\Shopaholic` | `Lovata.OrdersShopaholic` is installed |
| OFFLINE Mall | `Classes\Adapters\Mall` | `OFFLINE.Mall` is installed |

A site with neither still installs and boots the plugin: the settings, the
queue, the log and the guide work, and nothing listens for orders. No adapter
needs RainLab.User, and the plugin never adds a column to another plugin's
table.

## Requirements

- October CMS 4.x (tested on v4.4.15) and PHP 8.2 or newer.
- A Whats360 account with a connected device, its API token and the device id.
- Optionally Shopaholic (`Lovata.Shopaholic` + `Lovata.OrdersShopaholic`) or
  OFFLINE Mall (`OFFLINE.Mall`).

## Installation

Copy the plugin folder into the project:

```
plugins/whats360/orderalerts
```

then run:

```
php artisan october:migrate
```

The plugin appears under **Settings → Whats360**. Only `order_created` is
switched on after install, and sending during the order save is off.

## Settings

**Connection** — API token, device, service address (default
`https://whats360.live/api/v1`), country code, timeout (default 5 seconds).

The device is the `instance_id` the API expects, which is the instance name the
API lists for the account (`GET /instances`), for example `whats360user`. It is
not the phone number and not the name on the device card; a phone number there
comes back as `instance not found`.

**Delivery** — send immediately (off by default), attempts per message, minutes
between attempts, and how many days the log is kept.

**Events** — one switch per event.

**Messages** — one template per event. Placeholders: `{order_number}`,
`{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}`,
`{order_status}`, `{order_url}`. An empty box uses the built-in default.

**Order status map** — one line per store status, as `code=event_key`:

```
in_progress=order_confirmed
complete=order_delivered
canceled=order_cancelled
```

A status with no line sends nothing. The Shopaholic adapter matches on the
status `code` (falling back to its name). The Mall adapter matches
`mall:id:<state id>` first, then `mall:flag:<flag>`, then `mall:name:<name>`.

## Recipients

**Whats360 → Recipients** saves the WhatsApp number that belongs to one store
account, keyed by the store user id, in the plugin's own table
(`whats360_order_alerts_recipients`). An order's own phone field wins over this
entry; the customer record is the last fallback.

## The six events

| Event key | Switch | Fires when |
| --- | --- | --- |
| `order_created` | `enable_created` (on by default) | The order is saved for the first time |
| `order_confirmed` | `enable_confirmed` | The mapped status is set |
| `order_shipped` | `enable_shipped` | The mapped status is set |
| `order_delivered` | `enable_delivered` | The mapped status is set |
| `order_cancelled` | `enable_cancelled` | The mapped status is set |
| `order_refunded` | `enable_refunded` | The mapped status is set |

## Sending

Every alert is a row in `whats360_order_alerts_messages`, with its status,
attempts, the HTTP code and the answer the service gave. The scheduler runs:

```
php artisan whats360:alerts:send      # every minute
php artisan whats360:alerts:prune     # once a day
```

The usual October cron entry is enough. A refusal leaves the next attempt free;
a send the service accepted is never repeated, and the same event, order,
recipient and text is never queued twice. A row that failed or was skipped is
reused when the same alert comes back, so the unique `dedupe_key` is never hit
twice. Nothing an alert does can stop an order from saving: every adapter and
the dispatcher catch and log their own failures.

The message log is read only, under **Settings → Whats360 → Whats360 Message
Log**. It keeps recipient numbers and message text, so rows older than the
retention setting (90 days by default, 0 = keep) are deleted daily.

## Guards

The send path refuses an address that is not `https`, an address that resolves
to a loopback, private or reserved host, and it never follows a redirect. The
API token is stripped from anything the plugin stores or shows. The "allow a
local service address" switch exists for testing only and turns those address
checks off.

## What leaves the site

The recipient, the message text and the device id, with the account token, go
to the service address. Nothing else leaves the site.

## Tested

October CMS v4.4.15, PHP 8.3, Shopaholic 1.33.0, Orders for Shopaholic 1.33.2,
OFFLINE Mall 3.x. See `docs/TESTING.md` for the exact runs, including the
single-plugin install with no store plugin and no RainLab.User, and the
duplicate-key case that used to throw during an order save.

## More documentation

- `manifest.json` — the plugin's identity, requirements, events and the service
  contract, in one file.
- `docs/en/` — screens, shared hosting, live walkthrough.
- `docs/TESTING.md` — what was run, and what it answered.
- The Arabic guide ships inside the plugin (**Whats360 → Usage Guide** in an
  Arabic backend, `lang/ar`), so the marketplace listing and its documentation
  stay English.

## Licence

GPL-3.0-or-later. See `LICENSE.md`.
