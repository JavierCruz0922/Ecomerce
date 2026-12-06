<x-store-layout title="Pedido confirmado">
    <header class="mb-6">
        <p role="status" class="text-sm font-semibold text-pine-dark">Pedido confirmado · No se realizó ningún pago</p>
        <h1 class="mt-2 text-4xl font-semibold tracking-tight sm:text-5xl">Pedido #{{ $order->id }}</h1>
    </header>

    <section class="rounded-2xl border border-paper-line bg-white p-5" aria-labelledby="confirmed-items-heading">
        <h2 id="confirmed-items-heading" class="text-lg font-semibold">Resumen del pedido</h2>
        <ul class="mt-4 divide-y divide-paper-line">
            @foreach ($order->items as $item)
                <li class="flex flex-wrap justify-between gap-3 py-3">
                    <div>
                        <p class="font-semibold">{{ $item->product_name }}</p>
                        <p class="text-sm text-muted-ink">{{ $item->product_sku }} · {{ $item->quantity }} × $ {{ number_format($item->unit_price_cop, 0, ',', '.') }} COP</p>
                    </div>
                    <p class="font-semibold tabular-nums">$ {{ number_format($item->unit_price_cop * $item->quantity, 0, ',', '.') }} COP</p>
                </li>
            @endforeach
        </ul>

        <p class="mt-3 flex justify-between gap-4 border-t border-paper-line pt-4 text-lg font-semibold">
            <span>Total</span>
            <span class="tabular-nums">$ {{ number_format($totalCop, 0, ',', '.') }} COP</span>
        </p>
    </section>

    <a href="{{ route('catalog.index') }}" class="mt-5 inline-flex min-h-11 items-center rounded-lg bg-pine px-5 text-sm font-semibold text-white hover:bg-pine-dark">
        Volver al catálogo
    </a>
</x-store-layout>
