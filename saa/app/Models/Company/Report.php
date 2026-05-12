<?php

namespace App\Models\Company;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Report extends Model
{
    protected $fillable = [
        'company_id',
        'title',
        'periods_compared',
        'threshold_used',
        'status',
        'report_body',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'periods_compared' => 'array',
            'threshold_used'   => 'decimal:2',
            'generated_at'     => 'datetime',
        ];
    }

    public function flags(): HasMany
    {
        return $this->hasMany(Flag::class);
    }

    public function summaries(): HasMany
    {
        return $this->hasMany(ReportSummary::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['pending', 'fetching_documents', 'generating']);
    }
}
