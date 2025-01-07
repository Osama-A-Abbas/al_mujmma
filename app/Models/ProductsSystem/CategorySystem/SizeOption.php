<?php

namespace App\Models\ProductsSystem\CategorySystem;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SizeOption
 *
 * Represents individual size options linked to a size category.
 * Each SizeOption belongs to one SizeCategory.
 */
class SizeOption extends Model
{
    use HasFactory;

    // Attributes that can be mass assigned
    protected $fillable = ['size_name', 'sort_order', 'size_category_id'];

    /**
     * Relationship: SizeOption belongs to a SizeCategory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function sizeCategory()
    {
        return $this->belongsTo(SizeCategory::class);
    }
}
