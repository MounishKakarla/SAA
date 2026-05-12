<?php

namespace App\Models\Company;

use Illuminate\Database\Eloquent\Model;

/**
 * GL Account master record with GBR/RGS classification hierarchy.
 */
class GlAccount extends Model
{
    protected $fillable = [
        'code',
        'name',
        'standard',
        'report_type',
        'category',
        'subcategory',
        'sub_subcategory',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Returns the full classification path as array.
     * GBR: [category, subcategory, code]
     * RGS: [category, subcategory, sub_subcategory, code]
     */
    public function classificationPath(): array
    {
        $path = array_filter([
            $this->category,
            $this->subcategory,
            $this->sub_subcategory,
            $this->code,
        ]);

        return array_values($path);
    }
}
