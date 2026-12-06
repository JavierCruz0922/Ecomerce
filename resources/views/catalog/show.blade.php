<x-store-layout :title="$product->name">
    <a href="{{ route('catalog.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded text-sm font-semibold text-pine hover:underline">
        <span aria-hidden="true">←</span> Volver al catálogo
    </a>

    <article class="mt-4 grid gap-8 md:grid-cols-2 md:items-start">
        <x-product-image :product="$product" :detail="true" />

        <div>
            <p class="text-sm font-semibold text-muted-ink">{{ $product->category->name }} <span aria-hidden="true">·</span> {{ $product->sku }}</p>
            <h1 class="mt-2 text-4xl font-semibold tracking-tight sm:text-5xl">{{ $product->name }}</h1>
            <div class="mt-5 flex flex-wrap items-center gap-4">
                <p class="text-2xl font-semibold tabular-nums">$ {{ number_format($product->price_cop, 0, ',', '.') }} <span class="text-sm">COP</span></p>
                <x-product-stock :stock="$product->stock" />
            </div>

            @if (filled($product->description))
                <p class="mt-5 max-w-prose text-lg text-muted-ink">{{ $product->description }}</p>
            @endif

            <dl class="mt-6 grid gap-3">
                @foreach (['Color' => $product->color, 'Material' => $product->material] as $label => $value)
                    @if (filled($value))
                        <div>
                            <dt class="text-sm font-semibold">{{ $label }}</dt>
                            <dd class="text-muted-ink">{{ $value }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>

            @if (session('status'))
                <p role="status" class="mt-5 rounded-lg border border-paper-line bg-white p-3 text-sm font-semibold text-pine-dark">
                    {{ session('status') }}
                </p>
            @endif

            @if ($errors->hasAny(['quantity', 'product_id']))
                <p role="alert" class="mt-5 rounded-lg border border-[#a84c33] bg-white p-3 text-sm font-semibold text-[#783e29]">
                    {{ $errors->first('quantity') ?: $errors->first('product_id') }}
                </p>
            @endif

            @if ($product->stock > 0)
                <form method="POST" action="{{ route('cart.store') }}" class="mt-6 flex max-w-sm flex-wrap items-end gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="w-28">
                        <label for="product-quantity" class="mb-1.5 block text-sm font-semibold">Cantidad</label>
                        <input id="product-quantity" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" step="1" required
                            class="min-h-11 w-full rounded-lg border border-control-line bg-paper px-3 text-sm text-ink">
                    </div>
                    <button type="submit" class="min-h-11 rounded-lg bg-pine px-5 text-sm font-semibold text-white hover:bg-pine-dark">
                        Agregar al carrito
                    </button>
                </form>
            @endif
        </div>
    </article>
</x-store-layout>
