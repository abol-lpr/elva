<?php

namespace Modules\Product\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Product\app\Http\Requests\VariantRequest;
use Modules\Product\app\Repositories\VariantRepository;

class VariantController extends Controller
{
    public function __construct(VariantRepository $repository)
    {
        $this->repository = $repository;
    }
    public function store(VariantRequest $request){
        $data = $request->validated();
        $this->repository->store($data);
        return response()->json([
            'message' => __('Product Variant created successfully!'),
        ], 200);
    }
}
