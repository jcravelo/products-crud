<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProductType;
use Illuminate\Http\JsonResponse;

class ProductTypeController extends Controller
{
    public function index(): JsonResponse
    {
        $types = ProductType::all(['id', 'name']);

        return response()->json($types);
    }
}
