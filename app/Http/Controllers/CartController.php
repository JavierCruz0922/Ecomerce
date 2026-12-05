<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ShoppingCart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function index(ShoppingCart $shoppingCart): View
    {
        return view('cart.index', $shoppingCart->contents());
    }

    public function store(Request $request, ShoppingCart $shoppingCart): RedirectResponse
    {
        $attributes = $request->validate([
            'product_id' => ['required', 'integer', 'min:1', Rule::exists(Product::class, 'id')->withoutTrashed()],
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ], [
            'product_id.required' => 'Selecciona un producto válido.',
            'product_id.integer' => 'Selecciona un producto válido.',
            'product_id.min' => 'Selecciona un producto válido.',
            'product_id.exists' => 'El producto ya no está disponible.',
            'quantity.required' => 'Escribe una cantidad.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad debe ser de al menos una unidad.',
            'quantity.max' => 'La cantidad supera el límite permitido.',
        ]);

        $product = Product::query()->findOrFail((int) $attributes['product_id']);
        $shoppingCart->add($product, (int) $attributes['quantity']);

        return back()->with('status', 'Producto agregado al carrito.');
    }

    public function update(Request $request, Product $product, ShoppingCart $shoppingCart): RedirectResponse
    {
        $attributes = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ], [
            'quantity.required' => 'Escribe una cantidad.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad debe ser de al menos una unidad.',
            'quantity.max' => 'La cantidad supera el límite permitido.',
        ]);

        $shoppingCart->setQuantity($product, (int) $attributes['quantity']);

        return to_route('cart.index')->with('status', 'Cantidad actualizada.');
    }

    public function destroy(int $productId, ShoppingCart $shoppingCart): RedirectResponse
    {
        $shoppingCart->remove($productId);

        return to_route('cart.index')->with('status', 'Producto eliminado del carrito.');
    }
}
