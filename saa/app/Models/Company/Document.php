<?php

namespace App\Models\Company;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
        'flag_id',
        'gl_account_code',
        'exact_document_id',
        'document_type',
        'subject',
        'content',
        'fetched_at',
    ];

    protected function casts(): array
    {
        return [
            'content'    => 'array',
            'fetched_at' => 'datetime',
        ];
    }

    public function flag(): BelongsTo
    {
        return $this->belongsTo(Flag::class);
    }
}
