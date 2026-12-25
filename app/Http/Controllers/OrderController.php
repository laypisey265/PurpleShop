<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Display all orders
    public function index()
    {
        $orders = Order::with('customer')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // Show create form
    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('status', true)
            ->where('stock', '>', 0)
            ->get();

        return view('orders.create', compact('customers', 'products'));
    }

    // Store new order
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'shipping_address' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|distinct|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($data) {

            $total = 0;
            $orderItems = [];

            foreach ($data['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$product->status) {
                    throw new \Exception(
                        $product->name . ' is inactive.'
                    );
                }

                if ($product->stock < $item['quantity']) {
                    throw new \Exception(
                        'Not enough stock for ' . $product->name
                    );
                }

                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];

                $product->decrement('stock', $item['quantity']);
            }

            $order = Order::create([
                'customer_id' => $data['customer_id'],
                'order_number' => 'ORD-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(4)),
                'total_amount' => $total,
                'status' => 'pending',
                'shipping_address' => $data['shipping_address'] ?? null,
            ]);

            $order->items()->createMany($orderItems);
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order created successfully!');
    }

    // Display order details
    public function show(Order $order)
    {
        $order->load(['customer', 'items.product']);

        return view('orders.show', compact('order'));
    }

    // Show edit form
    public function edit(Order $order)
    {
        return view('orders.edit', compact('order'));
    }

    // Update order status and shipping address
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            'shipping_address' => 'nullable|string',
        ]);

        $order->update($data);

        return redirect()->route('orders.index')
            ->with('success', 'Order updated successfully!');
    }

    // Delete order and restore product stock
    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {

            $order->load('items');

            foreach ($order->items as $item) {
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $order->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully!');
    }
}
