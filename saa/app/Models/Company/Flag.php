<?php

namespace App\Models\Company;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Flag extends Model
{
    protected $fillable = [
        'report_id',
        'gl_account_code',
        'period_a_year',
        'period_a',
        'period_b_year',
        'period_b',
        'balance_a',
        'balance_b',
        'variance',
        'threshold',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'balance_a' => 'decimal:2',
            'balance_b' => 'decimal:2',
            'variance'  => 'decimal:2',
            'threshold' => 'decimal:2',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function summary(): HasOne
    {
        return $this->hasOne(ReportSummary::class);
    }

    public function varianceFormatted(): string
    {
        return '€ ' . number_format($this->variance, 2, ',', '.');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
