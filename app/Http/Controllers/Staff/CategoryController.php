<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('tickets')->orderBy('min_people')->get();

        return view('staff.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('staff.categories.form', ['category' => new Category]);
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('categories.index')->with('status', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('staff.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('categories.index')->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->tickets()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh antrian, tidak bisa dihapus.');
        }

        $category->delete();

        return back()->with('status', 'Kategori dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'prefix' => ['required', 'alpha', 'size:1', Rule::unique('categories')->ignore($category)],
            'min_people' => ['required', 'integer', 'min:1', 'max:50'],
            'max_people' => ['nullable', 'integer', 'gte:min_people', 'max:50'],
        ], [], ['name' => 'nama', 'prefix' => 'awalan', 'min_people' => 'minimal orang', 'max_people' => 'maksimal orang']);

        $data['prefix'] = strtoupper($data['prefix']);

        return $data;
    }
}
