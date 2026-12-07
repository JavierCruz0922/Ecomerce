<x-store-layout title="Administración de productos">
    @php($previous = static fn (string $field): string => is_scalar(old($field)) ? (string) old($field) : '')
    <h1 class="text-2xl font-bold sm:text-3xl">Administración de productos</h1>

    @if (session('status'))
        <p role="status" class="mt-4 rounded-lg border border-paper-line bg-white p-3 text-sm">{{ session('status') }}</p>
    @endif

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-2">
        <section class="min-w-0 rounded-xl border border-paper-line bg-white p-4 sm:p-6">
            <h2 class="text-lg font-semibold">Agregar producto</h2>
            @if ($errors->any())
                <ul role="alert" class="mt-3 list-inside list-disc rounded-lg border border-red-200 p-3 text-sm text-red-800">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif

            @if ($categories->isEmpty())
                <p class="mt-3 text-sm">El catálogo necesita al menos una categoría para agregar productos.</p>
            @else
                <form method="POST" action="{{ route('admin.products.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf

                    @foreach (['sku' => 'SKU', 'name' => 'Nombre', 'color' => 'Color', 'material' => 'Material'] as $field => $label)
                        <div>
                            <label for="{{ $field }}" class="block text-sm font-semibold">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" value="{{ $previous($field) }}" required
                                maxlength="{{ $field === 'sku' ? 64 : 255 }}" @error($field) aria-invalid="true" @enderror
                                class="mt-1 min-h-11 w-full rounded-lg border border-control-line px-3 py-2">
                        </div>
                    @endforeach

                    <div class="sm:col-span-2">
                        <label for="category_id" class="block text-sm font-semibold">Categoría</label>
                        <select id="category_id" name="category_id" required @error('category_id') aria-invalid="true" @enderror
                            class="mt-1 min-h-11 w-full rounded-lg border border-control-line px-3 py-2">
                            <option value="">Selecciona una categoría</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($previous('category_id') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    @foreach (['price_cop' => 'Precio en COP', 'stock' => 'Existencias'] as $field => $label)
                        <div>
                            <label for="{{ $field }}" class="block text-sm font-semibold">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" value="{{ $previous($field) }}" inputmode="numeric"
                                pattern="[0-9]+" required @error($field) aria-invalid="true" @enderror
                                class="mt-1 min-h-11 w-full rounded-lg border border-control-line px-3 py-2">
                        </div>
                    @endforeach

                    <div class="sm:col-span-2">
                        <label for="description" class="block text-sm font-semibold">Descripción</label>
                        <textarea id="description" name="description" rows="3" required maxlength="5000"
                            @error('description') aria-invalid="true" @enderror
                            class="mt-1 w-full rounded-lg border border-control-line px-3 py-2">{{ $previous('description') }}</textarea>
                    </div>

                    <button type="submit" class="min-h-11 rounded-lg bg-pine px-4 text-sm font-semibold text-white hover:bg-pine-dark sm:col-span-2">
                        Agregar producto
                    </button>
                </form>
            @endif
        </section>

        <section class="min-w-0 rounded-xl border border-paper-line bg-white p-4 sm:p-6">
            <h2 class="text-lg font-semibold">Productos activos</h2>
            @if ($products->count() > 0)
                <p class="mt-2 text-sm text-muted-ink">Al retirar un producto se oculta del catálogo y se conserva su historial de pedidos.</p>
                <ul class="mt-3 divide-y divide-paper-line">
                    @foreach ($products as $product)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-2">
                            <div class="min-w-0 wrap-anywhere">
                                <a href="{{ route('catalog.show', $product) }}" class="font-semibold text-pine underline">{{ $product->name }}</a>
                                <p class="text-sm text-muted-ink">{{ $product->sku }} · {{ $product->stock }} en stock</p>
                            </div>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Retirar {{ $product->name }} ({{ $product->sku }})"
                                    class="min-h-11 rounded-lg border border-control-line px-3 text-sm font-semibold text-red-800 hover:bg-paper-shade">
                                    Retirar
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
                {{ $products->links() }}
            @else
                <p class="mt-3 text-sm text-muted-ink">No hay productos activos en esta página.</p>
                @if ($products->currentPage() > 1)
                    <a href="{{ route('admin.products.index') }}" class="mt-3 inline-flex min-h-11 items-center text-sm font-semibold text-pine underline">Volver al inicio de la lista</a>
                @endif
            @endif
        </section>
    </div>
</x-store-layout>
