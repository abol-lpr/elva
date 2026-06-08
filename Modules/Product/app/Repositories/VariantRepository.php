<?php

namespace Modules\Product\app\Repositories;

use Modules\Product\app\Models\ProductVariant;

class VariantRepository
{
    public function store($request)
    {
        ProductVariant::create($request);
    }
}
