<x-store-layout title="Confirmar pedido">
    <a href="{{ route('cart.index') }}" class="inline-flex min-h-11 items-center rounded-lg text-sm font-semibold text-pine underline underline-offset-4">
        Volver al carrito
    </a>

    <header class="mt-4 mb-6">
        <h1 class="text-4xl font-semibold tracking-tight sm:text-5xl">Confirmar pedido</h1>
        <p class="mt-3 max-w-prose text-muted-ink">Verificaremos nuevamente el inventario al confirmar. Esta demostración no realiza pagos.</p>
    </header>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
        <section class="rounded-2xl border border-paper-line bg-white p-5" aria-labelledby="order-items-heading">
            <h2 id="order-items-heading" class="text-lg font-semibold">Productos</h2>
            <ul class="mt-4 divide-y divide-paper-line">
                @foreach ($cart['items'] as $item)
                    <li class="flex flex-wrap justify-between gap-3 py-3">
                        <div>
                            <p class="font-semibold">{{ $item['product']->name }}</p>
                            <p class="text-sm text-muted-ink">{{ $item['quantity'] }} × $ {{ number_format($item['product']->price_cop, 0, ',', '.') }} COP</p>
                        </div>
                        <p class="font-semibold tabular-nums">$ {{ number_format($item['lineTotalCop'], 0, ',', '.') }} COP</p>
                    </li>
                @endforeach
            </ul>
        </section>

        <aside class="rounded-2xl border border-paper-line bg-white p-5" aria-label="Confirmación">
            <h2 class="text-lg font-semibold">Total del pedido</h2>
            <p class="mt-3 border-t border-paper-line pt-3 text-xl font-semibold tabular-nums">
                $ {{ number_format($cart['totalCop'], 0, ',', '.') }} COP
            </p>
            <p class="mt-3 text-sm text-muted-ink">El precio final se obtiene del catálogo al confirmar.</p>

            @error('cart')
                <p role="alert" class="mt-3 text-sm text-red-800">{{ $message }}</p>
            @enderror
            @error('checkout_token')
                <p role="alert" class="mt-3 text-sm text-red-800">{{ $message }}</p>
            @enderror

            <form method="POST" action="{{ route('orders.store') }}" class="mt-5">
                @csrf
                <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
                <button type="submit" class="min-h-11 w-full rounded-lg bg-pine px-5 text-sm font-semibold text-white hover:bg-pine-dark">
                    Confirmar pedido
                </button>
            </form>
        </aside>
    </div>
</x-store-layout>
