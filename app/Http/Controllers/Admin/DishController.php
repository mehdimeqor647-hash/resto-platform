<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DishController extends Controller
{
    public function index(): View
    {
        $dishes = Dish::orderBy('id', 'desc')->get();

        return view('admin.dishes.index', compact('dishes'));
    }

    public function toggle(Dish $dish): RedirectResponse
    {
        $dish->update([
            'is_available' => ! (bool) $dish->is_available,
        ]);

        return back()->with('status', 'Disponibilité du plat mise à jour.');
    }
}