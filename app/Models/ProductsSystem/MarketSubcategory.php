<?php

namespace App\Models\ProductsSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MarketSubcategory extends Model
{
    use HasFactory;

    protected $fillable = ['market_category_id', 'name', 'description'];

    public function marketCategory()
    {
        return $this->belongsTo(MarketCategory::class);
    }
}
