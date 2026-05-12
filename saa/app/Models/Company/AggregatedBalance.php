<?php

namespace App\Models\Company;

use Illuminate\Database\Eloquent\Model;

class AggregatedBalance extends Model
{
    protected $fillable = [
        'gl_account_code',
        'financial_year',
        'period',
        'total_credit',
        'total_debit',
        'net_balance',
        'computed_at',
    ];

    protected function casts(): array
    {
        return [
            'total_credit'   => 'decimal:2',
            'total_debit'    => 'decimal:2',
            'net_balance'    => 'decimal:2',
            'computed_at'    => 'datetime',
        ];
    }

    public function scopeForPeriod($query, int $year, int $period)
    {
        return $query->where('financial_year', $year)->where('period', $period);
    }
}
