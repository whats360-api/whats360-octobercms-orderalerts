<?php namespace Whats360\OrderAlerts\Classes;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Whats360\OrderAlerts\Models\Message;
use Whats360\OrderAlerts\Models\Settings;

/**
 * What an adapter calls: one event key and the order data. Everything a store
 * plugin has to know about Whats360 ends here.
 *
 * Two promises hold this class together:
 *
 * 1. An alert never breaks the order. The order is already saved when an
 *    adapter dispatches, so anything that goes wrong here is logged and
 *    dropped, never thrown back into the store's save.
 * 2. One alert per event, order, recipient and text. dedupe_key is unique, so
 *    the row is looked up in every status before a new one is inserted: a
 *    failed or skipped row is reused, not duplicated.
 */
final class Dispatcher
{
    /**
     * Queue one alert. Returns the log row, or null when the event is unknown,
     * switched off, or the alert could not be recorded at all.
     */
    public static function dispatch(string $sEventKey, array $arData): ?Message
    {
        try {
            return self::queue($sEventKey, $arData);
        }
        catch (\Throwable $obException) {
            self::logFailure($obException);

            return null;
        }
    }

    protected static function queue(string $sEventKey, array $arData): ?Message
    {
        if (!Events::isKnown($sEventKey) || !Settings::enabled($sEventKey)) {
            return null;
        }

        $sRecipient = Phone::normalize(
            (string) ($arData['phone'] ?? ''),
            (string) Settings::get('country_code', '')
        );

        $sMessage = Template::render($sEventKey, $arData);

        $sDedupe = sha1(implode('|', [
            $sEventKey,
            (string) ($arData['order_number'] ?? ''),
            $sRecipient,
            $sMessage,
        ]));

        // Every status is looked at, not only the two that still send: a row
        // that failed or was skipped still owns the key.
        $obExisting = Message::query()->where('dedupe_key', $sDedupe)->first();

        if ($obExisting) {
            return self::reuse($obExisting, $sRecipient);
        }

        try {
            $obMessage = Message::create([
                'event_key'       => $sEventKey,
                'order_number'    => (string) ($arData['order_number'] ?? ''),
                'recipient'       => $sRecipient,
                'message'         => $sMessage,
                'language'        => (string) ($arData['language'] ?? ''),
                'status'          => $sRecipient === '' ? Message::STATUS_SKIPPED : Message::STATUS_QUEUED,
                'attempts'        => 0,
                'next_attempt_at' => $sRecipient === '' ? null : date('Y-m-d H:i:s'),
                'error'           => $sRecipient === '' ? 'No recipient phone for this order.' : null,
                'dedupe_key'      => $sDedupe,
            ]);
        }
        catch (QueryException $obException) {
            // Two saves at the same moment: the other request wrote the row
            // between the lookup and the insert. Nothing is lost, and nothing
            // is thrown back at the store.
            $obExisting = Message::query()->where('dedupe_key', $sDedupe)->first();

            return $obExisting ? self::reuse($obExisting, $sRecipient) : null;
        }

        self::sendIfImmediate($obMessage);

        return $obMessage;
    }

    /**
     * The row with this key already exists. Queued or sent means the alert is
     * already in hand. Failed or skipped means the row goes back into the queue
     * instead of a second insert that the unique index would refuse.
     */
    protected static function reuse(Message $obMessage, string $sRecipient): Message
    {
        if (in_array($obMessage->status, [Message::STATUS_QUEUED, Message::STATUS_SENT], true)) {
            return $obMessage;
        }

        if ($sRecipient === '') {
            $obMessage->status = Message::STATUS_SKIPPED;
            $obMessage->error = 'No recipient phone for this order.';
            $obMessage->next_attempt_at = null;
            $obMessage->save();

            return $obMessage;
        }

        $obMessage->recipient = $sRecipient;
        $obMessage->status = Message::STATUS_QUEUED;
        $obMessage->attempts = 0;
        $obMessage->http_code = null;
        $obMessage->response = null;
        $obMessage->error = null;
        $obMessage->sent_at = null;
        $obMessage->next_attempt_at = date('Y-m-d H:i:s');
        $obMessage->save();

        self::sendIfImmediate($obMessage);

        return $obMessage;
    }

    /**
     * Sending during the order save is off by default: the request that saves
     * an order never waits for another server. When a store owner turns it on,
     * the attempt is short and a failure still only touches the queue.
     */
    protected static function sendIfImmediate(Message $obMessage): void
    {
        if ($obMessage->status !== Message::STATUS_QUEUED) {
            return;
        }

        if (!(bool) Settings::get('send_immediately', false)) {
            return;
        }

        try {
            Sender::send($obMessage, Sender::INLINE_TIMEOUT);
        }
        catch (\Throwable $obException) {
            self::logFailure($obException);
        }
    }

    protected static function logFailure(\Throwable $obException): void
    {
        try {
            Log::warning('Whats360 Order Alerts: an alert could not be queued: ' . $obException->getMessage());
        }
        catch (\Throwable $obLogException) {
            // Logging is not worth a second failure.
        }
    }
}
