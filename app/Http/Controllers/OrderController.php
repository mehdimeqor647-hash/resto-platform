<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.dish')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('status', 'Votre panier est vide.');
        }

        $validated = $request->validate([
            'delivery_address' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($cart, $validated) {
            $subtotal = 0;

            foreach ($cart as $item) {
                $subtotal += (float) $item['price'] * (int) $item['quantity'];
            }

            $taxRate = 0.10;
            $taxAmount = round($subtotal * $taxRate, 2);
            $deliveryFee = $subtotal >= 150 ? 0.0 : 15.0;
            $total = round($subtotal + $taxAmount + $deliveryFee, 2);

            $order = Order::create([
                'user_id' => auth()->id(),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $total,
                'delivery_address' => $validated['delivery_address'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart as $item) {
                $dish = Dish::find($item['id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'dish_id' => $dish ? $dish->id : null,
                    'dish_name' => $item['name'],
                    'unit_price' => (float) $item['price'],
                    'quantity' => (int) $item['quantity'],
                    'line_total' => round((float) $item['price'] * (int) $item['quantity'], 2),
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.index')->with('status', 'Commande #' . $order->id . ' enregistrée.');
    }
}