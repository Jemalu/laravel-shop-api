<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $q = Order::query()->with('items.product')->orderByDesc('id');

        if (!$user->isAdmin()) {
            $q->where('user_id', $user->id);
        }

        $orders = $q->paginate(10);

        return ApiResponse::ok(['orders' => $orders]);
    }

    public function show(Request $request, Order $order)
    {
        $user = $request->user();

        if (!$user->isAdmin() && $order->user_id !== $user->id) {
            return ApiResponse::fail('Forbidden', 403);
        }

        $order->load('items.product');

        return ApiResponse::ok(['order' => $order]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => ['required','array','min:1'],
            'items.*.product_id' => ['required','integer','exists:products,id'],
            'items.*.qty' => ['required','integer','min:1'],
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($data, $user) {
            $productIds = collect($data['items'])->pluck('product_id')->unique()->values();
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            $total = 0;

            foreach ($data['items'] as $it) {
                $p = $products->get($it['product_id']);
                if (!$p) abort(422, 'Product not found.');
                if ($p->stock < $it['qty']) abort(422, "Insufficient stock for SKU {$p->sku}");
                $total += $p->price * $it['qty'];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($data['items'] as $it) {
                $p = $products->get($it['product_id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'qty' => $it['qty'],
                    'price' => $p->price,
                ]);

                $p->decrement('stock', $it['qty']);
            }

            $order->load('items.product');
            return $order;
        });

        return ApiResponse::ok(['order' => $order], 'Order created', 201);
    }
}