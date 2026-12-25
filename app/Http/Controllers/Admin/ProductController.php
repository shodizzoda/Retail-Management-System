<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Products\AdminProductStoreRequest;
use App\Http\Requests\Products\AdminProductUpdateRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    public function __construct(private ProductService $productService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = $this->productService->getFilteredProducts(
            filters: $request->only(['search', 'category_id', 'is_active']),
            user: $request->user()
        );

        $categories = Category::orderBy('name')->get(['id', 'name', 'is_active']);

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get(['id', 'name', 'is_active']);
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminProductStoreRequest $request)
    {
        $data = $request->validated();
        Product::create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'min_stock_quantity' => $data['min_stock_quantity'],
            'sale_price' => $data['sale_price'],
            'unit' => $data['unit'],
            'is_active' => true,
            'barcode' => $data['barcode'],
        ]);

        return redirect()->route('products.index')->with('success', 'Товар успешно создан!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)
            ->orWhere('id', $product->category_id)
            ->orderBy('name')
            ->get(['id', 'name', 'is_active']);
            
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminProductUpdateRequest $request, Product $product)
    {
        $data = $request->validated();
        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Товар успешно изменен!');
    }

    public function toggleStatus(Product $product)
    {
        if ($product->is_active == true) {
            $product->update([
                'is_active' => false
            ]);
            return redirect()->route('products.index')->with('success', 'Товар деактивирован!');
        }

        if ($product->is_active == false) {
            $product->update([
                'is_active' => true
            ]);
            return redirect()->route('products.index')->with('success', 'Товар активирован!');
        }
    }
}
