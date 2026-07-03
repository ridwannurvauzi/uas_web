<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'supplier'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%'.$q.'%')
                        ->orWhere('code', 'like', '%'.$q.'%')
                        ->orWhere('brand', 'like', '%'.$q.'%')
                        ->orWhereHas('supplier', fn ($supplier) => $supplier->where('name', 'like', '%'.$q.'%'));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $editProduct = null;
        if ($request->filled('edit')) {
            $editProduct = Product::find($request->integer('edit'));
        }

        return view('admin.products.index', compact('products', 'categories', 'suppliers', 'editProduct'));
    }

    public function create()
    {
        return redirect()->route('admin.products.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = Str::slug($data['name']).'-'.Str::random(5);
        $data['code'] = $this->generateCode();
        $data['is_active'] = true;
        $data['description'] = $request->input('description', $data['name']);
        $data['image_url'] = $request->input('image_url');

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        return redirect()->route('admin.products.index', ['edit' => $product->id]);
    }

    public function edit(Product $product)
    {
        return redirect()->route('admin.products.index', ['edit' => $product->id]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['is_active'] = true;
        $data['slug'] = $product->name !== $data['name'] ? Str::slug($data['name']).'-'.Str::random(5) : $product->slug;
        $data['code'] = $product->code ?: $this->generateCode();
        $data['description'] = $request->input('description', $product->description ?: $data['name']);
        $data['image_url'] = $request->input('image_url', $product->image_url);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = collect($request->input('ids', []))
            ->filter(fn ($id) => filled($id))
            ->map(fn ($id) => (int) $id)
            ->all();

        if (empty($ids)) {
            return redirect()->route('admin.products.index')->with('error', 'Pilih produk yang akan dihapus.');
        }

        Product::whereIn('id', $ids)->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk terpilih berhasil dihapus.');
    }

    public function barcode(Request $request): View
    {
        $ids = collect(explode(',', (string) $request->query('ids')))
            ->filter(fn ($id) => filled($id))
            ->map(fn ($id) => (int) $id)
            ->all();

        $products = Product::query()
            ->when(! empty($ids), fn ($query) => $query->whereIn('id', $ids))
            ->orderBy('name')
            ->get();

        return view('admin.products.barcode', compact('products'));
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'name' => ['required', 'string', 'max:160'],
            'brand' => ['nullable', 'string', 'max:120'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount' => ['required', 'numeric', 'min:0', 'max:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_url' => ['nullable', 'url', 'max:1000'],
        ]);
    }

    private function generateCode(): string
    {
        $lastId = (Product::max('id') ?? 0) + 1;

        return 'PRD-'.str_pad((string) $lastId, 4, '0', STR_PAD_LEFT);
    }
}
