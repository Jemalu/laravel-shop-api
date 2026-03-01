<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = Product::query();

        if ($request->filled('search')) {
            $s = $request->string('search')->toString();
            $q->where('name', 'like', "%{$s}%")
              ->orWhere('sku', 'like', "%{$s}%");
        }

        $products = $q->orderByDesc('id')->paginate(10);

        return ApiResponse::ok(['products' => $products]);
    }

    public function show(Product $product)
    {
        return ApiResponse::ok(['product' => $product]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $data = $request->validate([
            'name' => ['required','string','max:150'],
            'sku' => ['required','string','max:80','unique:products,sku'],
            'price' => ['required','integer','min:0'],
            'stock' => ['required','integer','min:0'],
        ]);

        $product = Product::create($data);

        return ApiResponse::ok(['product' => $product], 'Created', 201);
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $data = $request->validate([
            'name' => ['sometimes','required','string','max:150'],
            'sku' => ['sometimes','required','string','max:80','unique:products,sku,' . $product->id],
            'price' => ['sometimes','required','integer','min:0'],
            'stock' => ['sometimes','required','integer','min:0'],
        ]);

        $product->update($data);

        return ApiResponse::ok(['product' => $product], 'Updated');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        $product->delete();

        return ApiResponse::ok([], 'Deleted');
    }
}