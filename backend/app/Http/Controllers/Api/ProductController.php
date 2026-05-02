<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::with(['productType', 'television', 'laptop', 'shoe'])->get();

        $data = $products->map(function (Product $product) {
            return [
                'id'         => $product->id,
                'name'       => $product->name,
                'sku'        => $product->sku,
                'brand'      => $product->brand,
                'cost'       => $product->cost,
                'sale_price' => $product->sale_price,
                'type'       => $product->productType,
                'attributes' => $product->getSpecificAttributes(),
            ];
        });

        return response()->json($data);
    }

    public function store(Request $request): JsonResponse
    {
        $base = $request->validate([
            'name'    => 'required|string|max:255',
            'sku'     => 'required|string|max:100|unique:products,sku',
            'brand'   => 'required|string|max:100',
            'cost'    => 'required|numeric|min:0',
            'type_id' => 'required|exists:product_type,id',
        ]);

        $productType = ProductType::findOrFail($base['type_id']);
        $typeName    = strtolower($productType->name);

        $specificRules = match ($typeName) {
            'televisor' => [
                'screen_type' => ['required', Rule::in(['LED', 'LCD', 'OLED'])],
                'screen_size' => 'required|numeric|min:0',
            ],
            'laptop' => [
                'processor'  => ['required', Rule::in(['Intel', 'AMD'])],
                'ram_memory' => 'required|string|max:50',
            ],
            'zapato' => [
                'material' => ['required', Rule::in(['Piel', 'Plástico'])],
                'size'     => 'required|string|max:20',
            ],
            default => [],
        };

        $request->validate($specificRules);

        $product = DB::transaction(function () use ($base, $request, $typeName) {
            $margin = Product::MARGINS[$typeName] ?? 0;

            $product = Product::create([
                'name'       => $base['name'],
                'sku'        => $base['sku'],
                'brand'      => $base['brand'],
                'cost'       => $base['cost'],
                'sale_price' => round($base['cost'] * (1 + $margin), 2),
                'type_id'    => $base['type_id'],
            ]);

            match ($typeName) {
                'televisor' => $product->television()->create([
                    'screen_type' => $request->screen_type,
                    'screen_size' => $request->screen_size,
                ]),
                'laptop' => $product->laptop()->create([
                    'processor'  => $request->processor,
                    'ram_memory' => $request->ram_memory,
                ]),
                'zapato' => $product->shoe()->create([
                    'material' => $request->material,
                    'size'     => $request->size,
                ]),
                default => null,
            };

            return $product;
        });

        $product->load(['productType', 'television', 'laptop', 'shoe']);

        return response()->json([
            'id'         => $product->id,
            'name'       => $product->name,
            'sku'        => $product->sku,
            'brand'      => $product->brand,
            'cost'       => $product->cost,
            'sale_price' => $product->sale_price,
            'type'       => $product->productType,
            'attributes' => $product->getSpecificAttributes(),
        ], 201);
    }
}
