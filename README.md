# Whats360 Order Alerts for October CMS

Sends a Whats360 WhatsApp alert when a shop order is created or when its status changes.
This is the base engine: it owns the settings, the message queue with retries, the message
log and the API call. Store plugins (Shopaholic, Mall) only translate their own events into
this one.

- **Plugin code:** `Whats360.OrderAlerts`
- **Author code:** `Whats360`
- **Version:** 1.0.1
- **License:** GPL-3.0-or-later

## Install

1. `git clone` this repository into `plugins/whats360/orderalerts`.
2. Run `php artisan october:migrate`.
3. Open **Settings → Whats360 → Whats360 Order Alerts** and save your API token and device id.
4. Read the in-plugin guide at **Whats360 → Usage Guide** in the backend.

## Documentation

- [Arabic walkthrough](docs/ar/live-walkthrough.md) and the [PDF](docs/whats360-order-alerts-ar.pdf)
- [English walkthrough](docs/en/live-walkthrough.md)
- Screenshots live in `docs/images/`.

## Sending

The plugin sends a GET request to `https://whats360.live/api/v1/send-text` with `instance_id`, `jid`,
`msg` and `token`. Messages are free text: no Meta templates, no Phone Number ID.
