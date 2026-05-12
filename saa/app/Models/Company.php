<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'division_id',
        'business_type',
        'address',
        'contact_name',
        'contact_phone',
        'exact_administration_code',
        'accounting_standard',
        'variance_threshold',
        'assigned_user_ids',
        'database_name',
        'db_provisioned',
        'status_label',
        'last_transaction_fetch',
    ];

    protected function casts(): array
    {
        return [
            'assigned_user_ids'      => 'array',
            'db_provisioned'         => 'boolean',
            'variance_threshold'     => 'decimal:2',
            'last_transaction_fetch' => 'datetime',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function getDatabaseName(): string
    {
        return $this->database_name ?? 'company_' . $this->id;
    }

    public function isGbr(): bool
    {
        return $this->accounting_standard === 'GBR';
    }

    public function isRgs(): bool
    {
        return $this->accounting_standard === 'RGS';
    }

    /**
     * Check whether the logged-in user can access this company.
     */
    public function isAccessibleBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $this->users()->where('user_id', $user->id)->exists();
    }
}
