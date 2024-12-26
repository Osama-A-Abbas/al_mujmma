<?php

namespace App\Models\ProductsSystem;

use App\Models\Market;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MarketCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'market_id',
        'global_category_id',
        'custom_name',
        'custom_description',
        'custom_image',
        'is_active',
    ];

    public function globalCategory()
    {
        return $this->belongsTo(GlobalCategory::class);
    }

    public function market()
    {
        return $this->belongsTo(Market::class);
    }

    public function subcategories()
    {
        return $this->hasMany(MarketSubcategory::class);
    }
}
