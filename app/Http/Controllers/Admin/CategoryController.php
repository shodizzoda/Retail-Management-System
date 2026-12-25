<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminCategoryStoreRequest;
use App\Http\Requests\Categories\AdminCategoriesUpdateRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminCategoryStoreRequest $request)
    {
        $data = $request->validated();
        Category::create([
            'name' => $data['name'],
        ]);

        return redirect()->route('categories.index')->with('success', 'Категория успешно создана!');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminCategoriesUpdateRequest $request, Category $category)
    {
        $data = $request->validated();
        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Категория успешно изменена!');
    }

    public function toggleStatus(Category $category)
    {
        if ($category->is_active == true) {
            $category->update([
                'is_active' => false
            ]);
            return redirect()->route('categories.index')->with('success', 'Категория деактивирована!');
        }

        if ($category->is_active == false) {
            $category->update([
                'is_active' => true
            ]);
            return redirect()->route('categories.index')->with('success', 'Категория активирована!');
        }
    }
}
