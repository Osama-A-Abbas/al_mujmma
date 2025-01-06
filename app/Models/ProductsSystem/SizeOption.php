<?php

namespace App\Models\ProductsSystem;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SizeOption extends Model
{
    use HasFactory;

    protected $fillable = ['size_name', 'sort_order', 'size_category_id'];


    public function sizeCategory()
    {
        return $this->belongsTo(SizeCategory::class);
    }
}
