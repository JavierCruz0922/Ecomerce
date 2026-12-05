<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products', [
            'categories' => Category::query()->orderBy('name')->get(),
            'products' => Product::query()->orderBy('sku')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'sku' => ['bail', 'required', 'string', 'max:64', 'regex:/\A[A-Za-z0-9][A-Za-z0-9_-]*\z/', Rule::unique(Product::class)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['bail', 'required', 'integer', Rule::exists(Category::class, 'id')],
            'color' => ['required', 'string', 'max:255'],
            'material' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price_cop' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ], [
            'required' => 'Completa el campo :attribute.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'string' => 'Escribe un valor de texto en :attribute.',
            'price_cop.min' => 'El precio debe ser mayor que cero.',
            'stock.min' => 'Las existencias no pueden ser negativas.',
            'stock.max' => 'Las existencias superan el límite permitido.',
            'category_id.exists' => 'Selecciona una categoría existente.',
            'sku.regex' => 'Usa letras, números, guiones o guiones bajos en el SKU.',
            'sku.unique' => 'Este SKU ya está registrado, incluso si el producto fue retirado.',
        ], [
            'name' => 'nombre',
            'category_id' => 'categoría',
            'description' => 'descripción',
            'price_cop' => 'precio en COP',
            'stock' => 'existencias',
        ]);

        try {
            DB::transaction(fn (): Product => Product::create($attributes + ['image_path' => '']));
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'sku' => 'Este SKU ya está registrado, incluso si el producto fue retirado.',
            ]);
        }

        return to_route('admin.products.index')->with('status', 'Producto agregado al catálogo.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return to_route('admin.products.index')->with('status', 'Producto retirado del catálogo.');
    }
}
