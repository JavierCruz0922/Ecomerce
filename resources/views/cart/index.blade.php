<x-store-layout title="Carrito de compras">
    <header class="mb-6">
        <h1 class="text-4xl font-semibold tracking-tight sm:text-5xl">Carrito de compras</h1>
        <p class="mt-3 text-muted-ink">Revisa cantidades y disponibilidad antes de confirmar el pedido.</p>
    </header>

    @if (session('status'))
        <p role="status" class="mb-4 rounded-lg border border-paper-line bg-white p-3 text-sm font-semibold text-pine-dark">
            {{ session('status') }}
        </p>
    @endif

    @if ($errors->hasAny(['cart', 'quantity']))
        <p role="alert" class="mb-4 rounded-lg border border-[#a84c33] bg-white p-3 text-sm font-semibold text-[#783e29]">
            {{ $errors->first('cart') ?: $errors->first('quantity') }}
        </p>
    @endif

    @if ($items === [] && $unavailableProductIds === [])
        <section class="rounded-2xl border border-paper-line bg-white p-6">
            <p class="text-muted-ink">Tu carrito está vacío.</p>
            <a href="{{ route('catalog.index') }}" class="mt-4 inline-flex min-h-11 items-center rounded-lg bg-pine px-5 text-sm font-semibold text-white hover:bg-pine-dark">
                Explorar catálogo
            </a>
        </section>
    @else
        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
            <ul class="grid gap-4" aria-label="Productos en el carrito">
                @foreach ($items as $item)
                    @php($product = $item['product'])
                    <li class="grid gap-4 rounded-2xl border border-paper-line bg-white p-4 sm:grid-cols-[9rem_minmax(0,1fr)]">
                        <x-product-image :product="$product" />

                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-muted-ink">{{ $product->sku }}</p>
                            <h2 class="mt-1 text-lg font-semibold">{{ $product->name }}</h2>
                            <p class="mt-2 font-semibold tabular-nums">$ {{ number_format($product->price_cop, 0, ',', '.') }} COP por unidad</p>

                            @if ($item['quantity'] > $product->stock)
                                <p role="alert" class="mt-2 text-sm font-semibold text-[#783e29]">
                                    Quedan {{ $product->stock }} unidades. Reduce la cantidad para continuar.
                                </p>
                            @endif

                            <div class="mt-4 flex flex-wrap items-end gap-3">
                                <form method="POST" action="{{ route('cart.update', $product->sku) }}" class="flex flex-wrap items-end gap-2">
                                    @csrf
                                    @method('PUT')
                                    <div class="w-28">
                                        <label for="cart-quantity-{{ $product->id }}" class="mb-1 block text-sm font-semibold">Cantidad</label>
                                        <input id="cart-quantity-{{ $product->id }}" type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max($product->stock, 1) }}" step="1" required
                                            class="min-h-11 w-full rounded-lg border border-control-line bg-paper px-3 text-sm text-ink">
                                    </div>
                                    <button type="submit" class="min-h-11 rounded-lg border border-paper-line px-4 text-sm font-semibold text-ink hover:bg-paper-shade">
                                        Actualizar
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('cart.destroy', $product->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="min-h-11 rounded-lg px-3 text-sm font-semibold text-[#783e29] underline underline-offset-4">
                                        Quitar
                                    </button>
                                </form>
                            </div>

                            <p class="mt-3 text-sm text-muted-ink">
                                Subtotal:
                                @if ($item['lineTotalCop'] !== null)
                                    <span class="font-semibold tabular-nums">$ {{ number_format($item['lineTotalCop'], 0, ',', '.') }} COP</span>
                                @else
                                    <span class="font-semibold text-[#783e29]">No disponible para este total</span>
                                @endif
                            </p>
                        </div>
                    </li>
                @endforeach

                @foreach ($unavailableProductIds as $productId)
                    <li class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#a84c33] bg-white p-4">
                        <p class="text-sm font-semibold text-[#783e29]">El producto #{{ $productId }} ya no está disponible.</p>
                        <form method="POST" action="{{ route('cart.destroy', $productId) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="min-h-11 rounded-lg px-3 text-sm font-semibold text-[#783e29] underline underline-offset-4">
                                Quitar
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <aside class="rounded-2xl border border-paper-line bg-white p-5" aria-label="Resumen del carrito">
                <h2 class="text-lg font-semibold">Resumen</h2>
                <p class="mt-3 flex items-center justify-between gap-4 border-t border-paper-line pt-3">
                    <span>Total</span>
                    @if ($totalCop !== null)
                        <span class="font-semibold tabular-nums">$ {{ number_format($totalCop, 0, ',', '.') }} COP</span>
                    @else
                        <span class="text-right text-sm font-semibold text-[#783e29]">No disponible con el carrito actual</span>
                    @endif
                </p>

                @if ($canCheckout)
                    <a href="{{ route('orders.create') }}" class="mt-5 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-pine px-5 text-center text-sm font-semibold text-white hover:bg-pine-dark">
                        Continuar al pedido
                    </a>
                @else
                    <p class="mt-4 text-sm text-muted-ink">Corrige los productos o cantidades para continuar.</p>
                @endif

                <a href="{{ route('catalog.index') }}" class="mt-3 inline-flex min-h-11 w-full items-center justify-center rounded-lg px-4 text-sm font-semibold text-pine underline underline-offset-4">
                    Volver al catálogo
                </a>
            </aside>
        </div>
    @endif
</x-store-layout>
