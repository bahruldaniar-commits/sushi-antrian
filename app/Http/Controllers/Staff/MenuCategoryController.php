<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use Illuminate\Http\Request;

class MenuCategoryController extends Controller
{
    public function index()
    {
        $categories = MenuCategory::withCount('items')->orderBy('sort_order')->get();

        return view('staff.menu-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('staff.menu-categories.form', ['category' => new MenuCategory]);
    }

    public function store(Request $request)
    {
        MenuCategory::create($this->validated($request));

        return redirect()->route('menu-categories.index')->with('status', 'Kategori makanan ditambahkan.');
    }

    public function edit(MenuCategory $menuCategory)
    {
        return view('staff.menu-categories.form', ['category' => $menuCategory]);
    }

    public function update(Request $request, MenuCategory $menuCategory)
    {
        $menuCategory->update($this->validated($request));

        return redirect()->route('menu-categories.index')->with('status', 'Kategori makanan diperbarui.');
    }

    public function destroy(MenuCategory $menuCategory)
    {
        if ($menuCategory->items()->exists()) {
            return back()->with('error', 'Kategori masih berisi menu. Pindahkan atau hapus menunya terlebih dahulu.');
        }

        $menuCategory->delete();

        return back()->with('status', 'Kategori makanan dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [], ['name' => 'nama', 'description' => 'deskripsi', 'sort_order' => 'urutan']) + ['sort_order' => 0];
    }
}
