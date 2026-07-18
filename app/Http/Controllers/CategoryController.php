<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use DB;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->paginate(15);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
            'is_active' => 'nullable|boolean'
        ]);

        try {
            Category::create([
                'name' => $request->name,
                'description' => $request->description,
                'color' => $request->color,
                'is_active' => $request->has('is_active') ? 1 : 0
            ]);

            return redirect()->route('categories.index')
                ->with('success', 'Kategori berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Category $category)
    {
        $category->load('products');
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'color' => 'required|string|max:7'
        ]);

        try {
            $category->update([
                'name' => $request->name,
                'description' => $request->description,
                'color' => $request->color,
                'is_active' => $request->has('is_active') ? 1 : 0
            ]);

            return redirect()->route('categories.index')
                ->with('success', 'Kategori berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Category $category)
    {
        DB::beginTransaction();
        try {
            // Delete all products in this category (cascade delete)
            $products = $category->products;
            foreach ($products as $product) {
                // Delete product image
                if ($product->image) {
                    Storage::disk('public')->delete('products/' . $product->image);
                }
                
                // Delete stock and stock movements
                $product->stockMovements()->delete();
                $product->stock()->delete();
                
                // Delete sale details
                $product->saleDetails()->delete();
                
                // Delete product
                $product->delete();
            }
            
            // Delete category
            $categoryName = $category->name;
            $category->delete();
            
            DB::commit();
            
            return redirect()->route('categories.index')
                ->with('success', "Kategori {$categoryName} dan semua produk di dalamnya berhasil dihapus.");
                
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
