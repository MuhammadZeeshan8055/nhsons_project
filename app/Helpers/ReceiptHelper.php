<?php

namespace App\Helpers;

use App\Payment;
use App\PendingOrder;

/**
 * Simple helpers for sale order receipts.
 * Edit this file when you want to change receipt text / WhatsApp message.
 */
class ReceiptHelper
{
    /**
     * Load one order with everything the receipt needs.
     */
    public static function getOrder($id)
    {
        return PendingOrder::with([
            'items.product',
            'items.category',
            'customer',
            'user',
            'paymentSplits',
        ])->findOrFail($id);
    }

    /**
     * Format money like 1234.50
     */
    public static function money($amount)
    {
        return number_format((float) $amount, 2);
    }

    /**
     * Date for receipt: 2026-07-22 → 22/07/2026
     */
    public static function date($value)
    {
        if (!$value) {
            return '—';
        }

        $time = strtotime($value);
        if (!$time) {
            return $value;
        }

        return date('d/m/Y', $time);
    }

    /**
     * Short product name so it does not overlap qty/price.
     * Example: "Spacer STS ( 2 mm ) Extra Long" → "Spacer STS ( 2..."
     */
    public static function shortName($name, $max = 18)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'Product';
        }

        if (mb_strlen($name) <= $max) {
            return $name;
        }

        return rtrim(mb_substr($name, 0, $max - 3)) . '...';
    }

    /**
     * Remaining balance = grand total - paid
     */
    public static function balance($order)
    {
        return (float) $order->grand_total - (float) $order->total_paid;
    }

    /**
     * Simple payment text for receipt / WhatsApp.
     * Example: "Cash" or "EasyPaisa → 03xx..."
     */
    public static function paymentText($order)
    {
        // Prefer payment split rows
        $splits = $order->paymentSplits;
        if ($splits && $splits->count() > 0) {
            $parts = [];
            foreach ($splits as $row) {
                $parts[] = self::methodLabel($row->payment_method, $row->payment_account)
                    . ' (PKR ' . self::money($row->amount) . ')';
            }
            return implode(' + ', $parts);
        }

        // Old single payment fields
        if ($order->payment_method) {
            return self::methodLabel($order->payment_method, $order->payment_account);
        }

        return '';
    }

    /**
     * Method + account label.
     */
    public static function methodLabel($method, $accountId = null)
    {
        $names = [
            'cash' => 'Cash',
            'easypaisa' => 'EasyPaisa',
            'jazzcash' => 'JazzCash',
            'bank_account' => 'Bank Account',
        ];

        if (!$method) {
            return '';
        }

        $label = isset($names[$method]) ? $names[$method] : $method;

        if ($method === 'cash' || !$accountId) {
            return $label;
        }

        $payment = Payment::find($accountId);
        if (!$payment) {
            return $label;
        }

        // displayLabel() exists on Payment model; fallback to name
        if (method_exists($payment, 'displayLabel')) {
            return $label . ' → ' . $payment->displayLabel();
        }

        return $label . ' → ' . ($payment->account_no ?: $payment->name);
    }

    /**
     * Convert local phone to WhatsApp format (Pakistan).
     * 03001234567 → 923001234567
     */
    public static function whatsappPhone($phone)
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '' || $digits === null) {
            return '';
        }

        // 03xxxxxxxxx → 923xxxxxxxxx
        if (strlen($digits) === 11 && substr($digits, 0, 1) === '0') {
            return '92' . substr($digits, 1);
        }

        // 3xxxxxxxxx → 923xxxxxxxxx
        if (strlen($digits) === 10 && substr($digits, 0, 1) === '3') {
            return '92' . $digits;
        }

        return $digits;
    }

    /**
     * Developer credit — edit once here.
     * Used on receipt print, PDF, and WhatsApp share.
     */
    public static function developerCredit()
    {
        return [
            'Software Developed by' => 'M Zeeshan',
            'Contact' => '0318-5340505',
        ];
    }

    /**
     * Plain text used for WhatsApp / share.
     * Edit the lines below to change the message format.
     */
    public static function shareText($order)
    {
        $customer = $order->customer;
        $payment = self::paymentText($order);
        $balance = self::balance($order);

        $lines = [];
        $lines[] = '*NH & Sons* — Sale Receipt';
        $lines[] = 'Bill #: ' . $order->bill_number;
        $lines[] = 'Date: ' . self::date($order->tanggal);
        $lines[] = 'Customer: ' . ($customer ? $customer->nama : '—');
        $lines[] = '';

        foreach ($order->items as $item) {
            $name = $item->product ? $item->product->nama : 'Item';
            $lines[] = '• ' . self::shortName($name, 28)
                . ' x' . $item->qty
                . ' @ ' . self::money($item->price)
                . ' = ' . self::money($item->total);
        }

        $lines[] = '';
        $lines[] = 'Grand Total: PKR ' . self::money($order->grand_total);
        $lines[] = 'Paid: PKR ' . self::money($order->total_paid);
        $lines[] = 'Balance: PKR ' . self::money($balance);

        if ($payment !== '') {
            $lines[] = 'Payment: ' . $payment;
        }

        $lines[] = '';
        $lines[] = 'Thank you for shopping with NH & Sons!';
        $lines[] = '';

        foreach (self::developerCredit() as $label => $value) {
            $lines[] = $label . ': ' . $value;
        }

        return implode("\n", $lines);
    }

    /**
     * WhatsApp link for this order.
     */
    public static function whatsappUrl($order)
    {
        $text = self::shareText($order);
        $phone = '';

        if ($order->customer && $order->customer->telepon) {
            $phone = self::whatsappPhone($order->customer->telepon);
        }

        if ($phone !== '') {
            return 'https://wa.me/' . $phone . '?text=' . rawurlencode($text);
        }

        return 'https://wa.me/?text=' . rawurlencode($text);
    }
}
