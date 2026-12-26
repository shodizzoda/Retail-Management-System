<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Suppliers\AdminSupplierStoreRequest;
use App\Http\Requests\Suppliers\AdminSupplierUpdateRequest;
use App\Models\Supplier;
use App\Services\SupplierService;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct(private SupplierService $supplierService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'is_active']);
        $suppliers = $this->supplierService->getFilteredSuppliers($filters);

        return view('admin.suppliers.index', compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminSupplierStoreRequest $request)
    {
        $data = $request->validated();

        Supplier::create([
            'name' => $data['name'],
            'contacts' => $data['contacts'],
        ]);

        return redirect()->route('suppliers.index')->with('success', 'Поставщик успешно создан!');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminSupplierUpdateRequest $request, Supplier $supplier)
    {
        $data = $request->validated();

        $supplier->update($data);
        return redirect()->route('suppliers.index')->with('success', 'Поставщик успешно изменен!');
    }

    public function toggleStatus(Supplier $supplier)
    {
        if ($supplier->is_active == true) {
            $supplier->update([
                'is_active' => false
            ]);
            return redirect()->route('suppliers.index')->with('success', 'Поставщик деактивирован!');
        }

        if ($supplier->is_active == false) {
            $supplier->update([
                'is_active' => true
            ]);
            return redirect()->route('suppliers.index')->with('success', 'Поставщик активирован!');
        }
    }
}
