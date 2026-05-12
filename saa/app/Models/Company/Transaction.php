<?php

namespace App\Models\Company;

use Illuminate\Database\Eloquent\Model;

/**
 * Represents a raw transaction line fetched from Exact Online.
 * Stored in the company's dedicated database.
 */
class Transaction extends Model
{
    protected $fillable = [
        'financial_year',
        'period',
        'gl_account_code',
        'amount',
        'type',
        'report_type',
        'journal',
        'vat_code',
        'vat_amount',
        'document_number',
        'document_reference',
        'exact_entry_id',
        'fetched_at',
    ];

    protected function casts(): array
    {
        return [
            'financial_year' => 'integer',
            'period'         => 'integer',
            'amount'         => 'decimal:2',
            'vat_amount'     => 'decimal:2',
            'fetched_at'     => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeForPeriod($query, int $year, int $period)
    {
        return $query->where('financial_year', $year)->where('period', $period);
    }

    public function scopeForGlAccount($query, string $code)
    {
        return $query->where('gl_account_code', $code);
    }
}
