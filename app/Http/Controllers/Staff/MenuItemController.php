<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $categories = MenuCategory::orderBy('sort_order')->get();

        $items = MenuItem::with('category')
            ->when($request->filled('kategori'), fn ($q) => $q->where('menu_category_id', $request->integer('kategori')))
            ->when($request->filled('cari'), fn ($q) => $q->where('name', 'like', '%'.$request->query('cari').'%'))
            ->orderBy('menu_category_id')->orderBy('name')
            ->paginate(12)->withQueryString();

        return view('staff.menu-items.index', compact('items', 'categories'));
    }

    public function create()
    {
        return view('staff.menu-items.form', [
            'item' => new MenuItem(['is_available' => true]),
            'categories' => MenuCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $request->file('image')?->store('menu', 'public');

        MenuItem::create($data);

        return redirect()->route('menu-items.index')->with('status', 'Menu ditambahkan.');
    }

    public function edit(MenuItem $menuItem)
    {
        return view('staff.menu-items.form', [
            'item' => $menuItem,
            'categories' => MenuCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $this->validated($request);
        unset($data['image']);

        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            if ($menuItem->image) {
                Storage::disk('public')->delete($menuItem->image);
            }
            $data['image'] = $request->file('image')?->store('menu', 'public');
        }

        $menuItem->update($data);

        return redirect()->route('menu-items.index')->with('status', 'Menu diperbarui.');
    }

    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->image) {
            Storage::disk('public')->delete($menuItem->image);
        }
        $menuItem->delete(); // riwayat pesanan tetap aman karena nama & harga sudah disalin

        return back()->with('status', 'Menu dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'menu_category_id' => ['required', 'exists:menu_categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ], [], ['menu_category_id' => 'kategori', 'name' => 'nama', 'description' => 'deskripsi', 'price' => 'harga', 'image' => 'foto']);

        $data['is_available'] = $request->boolean('is_available');

        return $data;
    }
}
