<?php

namespace App\Models\ProductsSystem;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GlobalCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'image'];

    public function marketCategories()
    {
        return $this->hasMany(MarketCategory::class);
    }
}
