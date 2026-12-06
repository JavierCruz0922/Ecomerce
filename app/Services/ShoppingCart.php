<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ShoppingCart
{
    private const SESSION_KEY = 'shopping_cart';

    private const CHECKOUT_TOKEN = 'shopping_cart_checkout_token';

    /**
     * @return array{
     *     items: list<array{product: Product, quantity: int, lineTotalCop: ?int}>,
     *     unavailableProductIds: list<int>,
     *     totalCop: ?int,
     *     canCheckout: bool
     * }
     */
    public function contents(): array
    {
        $quantities = $this->quantities();
        $products = Product::query()
            ->whereKey(array_keys($quantities))
            ->orderBy('sku')
            ->get()
            ->keyBy('id');
        $items = [];
        $unavailableProductIds = [];
        $totalCop = 0;
        $totalIsRepresentable = true;
        $hasInsufficientStock = false;

        foreach ($quantities as $productId => $quantity) {
            $product = $products->get($productId);

            if ($product === null) {
                $unavailableProductIds[] = (int) $productId;
                $totalIsRepresentable = false;

                continue;
            }

            $lineTotalCop = $this->lineTotalCop($product, $quantity);

            if ($lineTotalCop === null || $lineTotalCop > PHP_INT_MAX - $totalCop) {
                $totalIsRepresentable = false;
            } elseif ($totalIsRepresentable) {
                $totalCop += $lineTotalCop;
            }

            if ($quantity > $product->stock) {
                $hasInsufficientStock = true;
            }

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'lineTotalCop' => $lineTotalCop,
            ];
        }

        return [
            'items' => $items,
            'unavailableProductIds' => $unavailableProductIds,
            'totalCop' => $totalIsRepresentable ? $totalCop : null,
            'canCheckout' => $unavailableProductIds === [] && ! $hasInsufficientStock && $totalIsRepresentable,
        ];
    }

    public function add(Product $product, int $quantity): void
    {
        $quantities = $this->quantities();
        $currentQuantity = $quantities[$product->id] ?? 0;

        if ($currentQuantity > $product->stock || $quantity > $product->stock - $currentQuantity) {
            throw ValidationException::withMessages([
                'quantity' => "Solo hay {$product->stock} unidades disponibles de {$product->name}.",
            ]);
        }

        $quantities[$product->id] = $currentQuantity + $quantity;
        $this->replaceQuantities($quantities);
    }

    public function setQuantity(Product $product, int $quantity): void
    {
        $quantities = $this->quantities();

        if (! array_key_exists($product->id, $quantities)) {
            throw ValidationException::withMessages([
                'quantity' => 'El producto no está en el carrito.',
            ]);
        }

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Solo hay {$product->stock} unidades disponibles de {$product->name}.",
            ]);
        }

        if ($quantities[$product->id] !== $quantity) {
            $quantities[$product->id] = $quantity;
            $this->replaceQuantities($quantities);
        }
    }

    public function remove(int $productId): void
    {
        $quantities = $this->quantities();
        if (isset($quantities[$productId])) {
            unset($quantities[$productId]);
            $this->replaceQuantities($quantities);
        }
    }

    public function checkoutToken(): string
    {
        $token = session()->get(self::CHECKOUT_TOKEN);
        if (! is_string($token)) {
            $token = (string) Str::uuid();
            session()->put(self::CHECKOUT_TOKEN, $token);
        }

        return $token;
    }

    public function checkout(int $userId, string $token): Order
    {
        $quantities = $this->quantities();
        $orderAttributes = ['user_id' => $userId, 'checkout_token' => $token];

        if ($quantities === [] || session()->get(self::CHECKOUT_TOKEN) !== $token) {
            $previousOrder = Order::query()->where($orderAttributes)->first();
            if ($previousOrder !== null) {
                return $previousOrder;
            }

            throw ValidationException::withMessages([
                'cart' => 'Revisa el carrito antes de volver a confirmar el pedido.',
            ]);
        }

        $order = DB::transaction(function () use ($quantities, $orderAttributes): Order {
            $order = Order::query()->createOrFirst($orderAttributes);
            if (! $order->wasRecentlyCreated) {
                return $order;
            }

            $products = Product::query()
                ->whereKey(array_keys($quantities))
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($products->count() !== count($quantities)) {
                throw ValidationException::withMessages([
                    'cart' => 'Uno o más productos ya no están disponibles. Revisa el carrito.',
                ]);
            }

            $totalCop = 0;
            foreach ($products as $product) {
                $quantity = $quantities[$product->id];
                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "El inventario de {$product->name} cambió. Quedan {$product->stock} unidades; ajusta el carrito.",
                    ]);
                }

                $lineTotalCop = $this->lineTotalCop($product, $quantity);
                if ($lineTotalCop === null || $lineTotalCop > PHP_INT_MAX - $totalCop) {
                    throw ValidationException::withMessages([
                        'cart' => 'No se puede confirmar el pedido porque el total supera el límite permitido.',
                    ]);
                }

                $totalCop += $lineTotalCop;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_sku' => $product->sku,
                    'product_name' => $product->name,
                    'quantity' => $quantity,
                    'unit_price_cop' => $product->price_cop,
                ]);
                $product->stock -= $quantity;
                $product->save();
            }

            return $order;
        }, attempts: 3);

        $this->replaceQuantities([]);

        return $order;
    }

    /** @param array<int, int> $quantities */
    private function replaceQuantities(array $quantities): void
    {
        session()->forget(self::CHECKOUT_TOKEN);

        if ($quantities === []) {
            session()->forget(self::SESSION_KEY);

            return;
        }

        session()->put(self::SESSION_KEY, $quantities);
    }

    /**
     * @return array<int, int>
     */
    private function quantities(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    private function lineTotalCop(Product $product, int $quantity): ?int
    {
        if ($quantity < 1 || $product->price_cop < 1 || $product->price_cop > intdiv(PHP_INT_MAX, $quantity)) {
            return null;
        }

        return $product->price_cop * $quantity;
    }
}
