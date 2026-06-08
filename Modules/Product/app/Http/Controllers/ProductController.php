<?php

namespace Modules\Product\app\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Product\app\Http\Requests\ProductRequest;
use Modules\Product\app\Http\Requests\VariantRequest;
use Modules\Product\app\Repositories\ProductRepository;
use Modules\Product\app\Repositories\VariantRepository;

class ProductController extends \App\Http\Controllers\Controller
{
    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;
    }
    public function index()
    {
        return $this->repository->index();
    }

    public function show($id)
    {
        return $this->repository->show($id);
    }

    //////////////////////////////////////////////////////

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $this->repository->store($data);
        return response()->json(
            [
                'message' => 'Product created successfully. please insert variant',
            ],200);
    }

    public function update($id)
    {
    }

    public function destroy($id)
    {
    }
}
