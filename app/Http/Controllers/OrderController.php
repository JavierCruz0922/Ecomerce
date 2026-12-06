<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\ShoppingCart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create(ShoppingCart $shoppingCart): View|RedirectResponse
    {
        $cart = $shoppingCart->contents();

        if ($cart['items'] === [] && $cart['unavailableProductIds'] === []) {
            return to_route('cart.index')->withErrors([
                'cart' => 'Agrega al menos un producto antes de confirmar el pedido.',
            ]);
        }

        if (! $cart['canCheckout']) {
            return to_route('cart.index')->withErrors([
                'cart' => 'Revisa las cantidades y la disponibilidad antes de confirmar el pedido.',
            ]);
        }

        return view('orders.create', [
            'cart' => $cart,
            'checkoutToken' => $shoppingCart->checkoutToken(),
        ]);
    }

    public function store(Request $request, ShoppingCart $shoppingCart): RedirectResponse
    {
        $userId = (int) $request->user()->getAuthIdentifier();
        $validated = $request->validate([
            'checkout_token' => ['required', 'uuid:4'],
        ], [
            'checkout_token.required' => 'Abre la confirmación desde el carrito.',
            'checkout_token.uuid' => 'La confirmación no es válida. Vuelve al carrito e inténtalo de nuevo.',
        ]);
        $order = $shoppingCart->checkout($userId, $validated['checkout_token']);

        return to_route('orders.show', $order)->with('status', 'Pedido confirmado. No se realizó ningún pago.');
    }

    public function show(Request $request, Order $order): View
    {
        if ($order->user_id !== (int) $request->user()->getAuthIdentifier()) {
            abort(404);
        }

        $order->load('items');
        $totalCop = $order->items->sum(
            static fn (OrderItem $item): int => $item->unit_price_cop * $item->quantity
        );

        return view('orders.show', [
            'order' => $order,
            'totalCop' => $totalCop,
        ]);
    }
}
