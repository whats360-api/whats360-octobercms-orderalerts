<?php namespace Whats360\OrderAlerts\Classes;

use Whats360\OrderAlerts\Models\Recipient;

/**
 * The recipient phone numbers this store keeps per customer account.
 *
 * They live in the plugin's own table, keyed by the store's user id, so the
 * plugin never adds a column to another plugin's table and installs on a site
 * that has no RainLab.User at all.
 */
final class Recipients
{
    public static function phoneForUser($iUserId): string
    {
        if (empty($iUserId)) {
            return '';
        }

        $obRecipient = Recipient::query()->where('user_id', (int) $iUserId)->first();

        return $obRecipient ? trim((string) $obRecipient->phone) : '';
    }

    public static function remember($iUserId, string $sPhone): void
    {
        if (empty($iUserId)) {
            return;
        }

        $obRecipient = Recipient::query()->where('user_id', (int) $iUserId)->first();

        if (!$obRecipient) {
            Recipient::create(['user_id' => (int) $iUserId, 'phone' => trim($sPhone)]);

            return;
        }

        $obRecipient->phone = trim($sPhone);
        $obRecipient->save();
    }
}
