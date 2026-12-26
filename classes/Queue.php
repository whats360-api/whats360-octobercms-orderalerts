<?php namespace Whats360\OrderAlerts\Classes;

use Whats360\OrderAlerts\Models\Message;
use Whats360\OrderAlerts\Models\Settings;

/**
 * The send queue and the log. Every alert is a row, and the console command
 * (run every minute by the scheduler) works through the rows that are due.
 */
final class Queue
{
    /**
     * Send the messages that are due. Returns ['sent' => int, 'failed' => int, 'left' => int].
     */
    public static function process(int $iLimit = 25): array
    {
        $arResult = ['sent' => 0, 'failed' => 0, 'left' => 0];

        $obMessageList = Message::query()
            ->where('status', Message::STATUS_QUEUED)
            ->where(function ($obQuery) {
                $obQuery->whereNull('next_attempt_at')->orWhere('next_attempt_at', '<=', date('Y-m-d H:i:s'));
            })
            ->orderBy('id')
            ->limit($iLimit)
            ->get();

        foreach ($obMessageList as $obMessage) {
            if (Sender::send($obMessage)) {
                $arResult['sent']++;
            }
            else {
                $arResult['failed']++;
            }
        }

        $arResult['left'] = Message::query()->where('status', Message::STATUS_QUEUED)->count();

        return $arResult;
    }

    /**
     * Delete log rows older than the retention setting. A row still waiting to
     * be sent is never deleted: the log is the queue, so only finished rows
     * leave. A retention of 0 keeps everything.
     */
    public static function prune(?int $iDays = null): int
    {
        $iDays = $iDays === null ? (int) Settings::get('retention_days', 90) : $iDays;

        if ($iDays <= 0) {
            return 0;
        }

        $sCutoff = date('Y-m-d H:i:s', strtotime('-' . $iDays . ' days'));

        return (int) Message::query()
            ->where('created_at', '<', $sCutoff)
            ->whereIn('status', [Message::STATUS_SENT, Message::STATUS_FAILED, Message::STATUS_SKIPPED])
            ->delete();
    }
}
