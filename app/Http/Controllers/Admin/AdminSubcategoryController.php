<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminSubcategoryController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::with('category')->orderBy('name')->get();
        return view('admin.subcategories.index', compact('subcategories'));
    }

    public function create()
    {
        return view('admin.subcategories.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        Subcategory::create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . time(),
        ]);

        return redirect()->route('admin.subcategories.index')->with('success', 'Подкатегория создана');
    }

    public function edit(Subcategory $subcategory)
    {
        return view('admin.subcategories.edit', [
            'subcategory' => $subcategory,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Subcategory $subcategory)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $subcategory->update([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
        ]);

        return redirect()->route('admin.subcategories.index')->with('success', 'Подкатегория обновлена');
    }

    public function destroy(Subcategory $subcategory)
    {
        $subcategory->delete();
        return redirect()->route('admin.subcategories.index')->with('success', 'Подкатегория удалена');
    }
}
