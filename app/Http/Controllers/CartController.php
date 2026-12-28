<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'subtotal'));
    }

    public function add(Request $request, Dish $dish)
    {
        $qty = max(1, (int) $request->input('quantity', 1));
        $cart = session()->get('cart', []);

        if (isset($cart[$dish->id])) {
            $cart[$dish->id]['quantity'] += $qty;
        } else {
            $cart[$dish->id] = [
                'id' => $dish->id,
                'name' => $dish->name,
                'price' => (float) $dish->price,
                'quantity' => $qty,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('status', 'Plat ajouté au panier.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('status', 'Panier vidé.');
    }
}