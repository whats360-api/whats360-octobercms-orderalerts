<?php namespace Whats360\OrderAlerts\Classes\Adapters;

use Event;
use Illuminate\Support\Facades\Log;
use OFFLINE\Mall\Classes\PaymentState\RefundedState;
use OFFLINE\Mall\Models\Order;
use OFFLINE\Mall\Models\OrderState;
use Whats360\OrderAlerts\Classes\Dispatcher;
use Whats360\OrderAlerts\Classes\Events;
use Whats360\OrderAlerts\Classes\Recipients;
use Whats360\OrderAlerts\Models\Settings;

/**
 * Connects Whats360 Order Alerts to OFFLINE Mall.
 *
 * The recipient phone comes from the order's own field first, then from the
 * plugin's recipients table for that customer account, then from the customer
 * record. The plugin adds nothing to RainLab.User and needs no RainLab.User
 * table of its own, so it installs on a Mall site either way.
 */
final class Mall
{
    public static function register(): void
    {
        if (!class_exists(Order::class)) {
            return;
        }

        Event::listen('mall.order.created', function ($obOrder) {
            self::quietly(function () use ($obOrder) {
                if ($obOrder instanceof Order) {
                    self::send(Events::ORDER_CREATED, $obOrder);
                }
            });
        });

        Event::listen('mall.order.state.changed', function ($obOrder) {
            self::quietly(function () use ($obOrder) {
                if (!$obOrder instanceof Order) {
                    return;
                }

                if ((string) $obOrder->order_state_id === (string) $obOrder->getOriginal('order_state_id')) {
                    return;
                }

                $sKey = self::mappedEvent($obOrder);

                if ($sKey === null && self::state($obOrder)?->flag === OrderState::FLAG_CANCELLED) {
                    $sKey = Events::ORDER_CANCELLED;
                }

                if ($sKey !== null) {
                    self::send($sKey, $obOrder);
                }
            });
        });

        Event::listen('mall.order.shipped', function ($obOrder) {
            self::quietly(function () use ($obOrder) {
                if ($obOrder instanceof Order) {
                    self::send(Events::ORDER_SHIPPED, $obOrder);
                }
            });
        });

        Event::listen('mall.order.payment_state.changed', function ($obOrder) {
            self::quietly(function () use ($obOrder) {
                if (!$obOrder instanceof Order) {
                    return;
                }

                if ($obOrder->payment_state === RefundedState::class
                    && $obOrder->getOriginal('payment_state') !== RefundedState::class
                ) {
                    self::send(Events::ORDER_REFUNDED, $obOrder);
                }
            });
        });
    }

    public static function state(Order $obOrder): ?OrderState
    {
        return $obOrder->order_state()->first();
    }

    public static function mappedEvent(Order $obOrder): ?string
    {
        $obState = self::state($obOrder);
        $arMap = Settings::statusMap();

        $arKeys = [
            'mall:id:' . $obOrder->order_state_id,
            'mall:flag:' . strtolower(trim((string) $obState?->flag)),
            'mall:name:' . strtolower(trim((string) $obState?->name)),
        ];

        foreach ($arKeys as $sKey) {
            if (isset($arMap[$sKey]) && $arMap[$sKey] !== Events::ORDER_CREATED) {
                return $arMap[$sKey];
            }
        }

        return null;
    }

    public static function send(string $sEvent, Order $obOrder): void
    {
        Dispatcher::dispatch($sEvent, self::data($obOrder));
    }

    public static function data(Order $obOrder): array
    {
        $arFields = is_array($obOrder->custom_fields) ? $obOrder->custom_fields : [];
        $obUser = $obOrder->customer?->user;

        $sPhone = '';

        $arCandidates = [
            $arFields['whats360_phone'] ?? null,
            Recipients::phoneForUser($obUser->id ?? null),
            $obUser?->phone,
        ];

        foreach ($arCandidates as $sCandidate) {
            if (is_string($sCandidate) && preg_match('/^\+?[0-9][0-9 ().-]{5,23}[0-9]$/D', trim($sCandidate))) {
                $sPhone = trim($sCandidate);
                break;
            }
        }

        $arCurrency = is_array($obOrder->currency) ? $obOrder->currency : [];
        $iDecimals = min(6, max(0, (int) ($arCurrency['decimals'] ?? 2)));
        $arAttributes = $obOrder->getAttributes();
        $obState = self::state($obOrder);

        return [
            'order_number'   => (string) $obOrder->order_number,
            'order_total'    => number_format(((int) ($arAttributes['total_post_taxes'] ?? 0)) / (10 ** $iDecimals), $iDecimals, '.', ''),
            'order_currency' => (string) ($arCurrency['code'] ?? ''),
            'customer_name'  => trim((string) ($obOrder->customer?->name ?? '')),
            'phone'          => $sPhone,
            'order_status'   => trim((string) ($obState?->name ?: $obState?->flag)),
            'site_name'      => (string) (config('app.name') ?: 'October CMS'),
            'order_url'      => '',
            'language'       => (string) ($obOrder->lang ?: (class_exists(\App::class) ? \App::getLocale() : '')),
        ];
    }

    /**
     * An adapter runs inside the store's own save. Nothing it does may come
     * back at the store as an exception.
     */
    protected static function quietly(callable $fnCallback): void
    {
        try {
            $fnCallback();
        }
        catch (\Throwable $obException) {
            try {
                Log::warning('Whats360 Order Alerts (Mall): ' . $obException->getMessage());
            }
            catch (\Throwable $obLogException) {
            }
        }
    }
}
