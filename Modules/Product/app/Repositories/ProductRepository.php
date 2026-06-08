<?php

namespace Modules\Product\app\Repositories;

use Modules\Product\app\Models\Product;

class ProductRepository
{
    public function index()
    {
        return Product::with('variants')->get();
    }

    public function show($id)
    {
        return Product::find($id);
    }

    public function store($data)
    {
        return Product::create($data);
    }

}
