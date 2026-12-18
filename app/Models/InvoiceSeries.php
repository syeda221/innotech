<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceSeries extends Model
{
    use \App\Traits\BelongsToBranch;
    use HasFactory;

    protected $table = 'invoice_series';

    protected $guarded = [];

    const DEFAULT_QUOTATION_PREFIX = 'QUOT';

    /**
     * Register or ensure default QUOT series exists in database
     */
    public static function ensureQuotationSeries()
    {
        return self::firstOrCreate(
            ['prefix' => self::DEFAULT_QUOTATION_PREFIX],
            [
                'next_number' => 1,
                'padding' => 4,
                'is_default' => 0
            ]
        );
    }

    /**
     * Generate the next formatted invoice number for a given prefix.
     */
    public static function generateNextNo($prefix = null)
    {
        $series = null;

        if ($prefix) {
            $prefUpper = strtoupper(trim($prefix));
            $series = self::where('prefix', $prefUpper)->first();
            if (!$series && $prefUpper === self::DEFAULT_QUOTATION_PREFIX) {
                $series = self::ensureQuotationSeries();
            }
        }

        if (!$series) {
            $series = self::where('is_default', 1)->first() ?: self::first();
        }

        if (!$series) {
            $series = self::withoutGlobalScope(\App\Scopes\BranchScope::class)
                ->where('is_default', 1)
                ->first()
                ?: self::withoutGlobalScope(\App\Scopes\BranchScope::class)->first();
        }

        $pref = $series ? strtoupper($series->prefix) : ($prefix ? strtoupper(trim($prefix)) : 'INV');
        $padding = ($series && $series->padding) ? $series->padding : 4;
        $seriesNext = $series ? (int) $series->next_number : 1;

        // Check across ALL branches because sales.invoice_no has a unique constraint
        $lastSale = Sale::withoutGlobalScope(\App\Scopes\BranchScope::class)
            ->where('invoice_no', 'LIKE', $pref . '-%')
            ->orderByRaw("CAST(SUBSTRING_INDEX(invoice_no, '-', -1) AS UNSIGNED) DESC")
            ->orderBy('id', 'desc')
            ->first();

        $numFromSale = 0;
        if ($lastSale && $lastSale->invoice_no) {
            if (preg_match('/' . preg_quote($pref, '/') . '-(\d+)/i', $lastSale->invoice_no, $matches)) {
                $numFromSale = (int) $matches[1];
            }
        }

        $nextNum = max($seriesNext, $numFromSale + 1);
        $candidate = $pref . '-' . str_pad($nextNum, $padding, '0', STR_PAD_LEFT);

        while (Sale::withoutGlobalScope(\App\Scopes\BranchScope::class)->where('invoice_no', $candidate)->exists()) {
            $nextNum++;
            $candidate = $pref . '-' . str_pad($nextNum, $padding, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    /**
     * Increment series counter after sale creation if applicable
     */
    public static function incrementCounterForInvoice($invoiceNo)
    {
        if (empty($invoiceNo)) return;

        if (preg_match('/^([A-Z0-9]+)-(\d+)$/i', trim($invoiceNo), $matches)) {
            $prefix = strtoupper($matches[1]);
            $number = (int) $matches[2];

            $series = self::where('prefix', $prefix)->first();
            if ($series) {
                if ($number >= $series->next_number) {
                    $series->next_number = $number + 1;
                    $series->save();
                }
            } else {
                self::create([
                    'prefix' => $prefix,
                    'next_number' => $number + 1,
                    'padding' => strlen($matches[2]),
                    'is_default' => 0
                ]);
            }
        }
    }
}
