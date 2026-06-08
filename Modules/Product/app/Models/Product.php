<?php

namespace Modules\Product\app\Models;
class Product extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'name',
        'description',
        'size_description',
        'price',
        'wholesale_price',
        'age_group',
        'ester_genus',
        'category_id',
        'status'
    ];

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
