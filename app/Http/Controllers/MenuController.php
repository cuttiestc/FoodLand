<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Tampilkan semua menu (Grid Card)
    public function index()
    {
        $menus = Menu::where('user_id', auth()->id())->latest()->get();
        return view('menus.index', compact('menus'));
    }

    // Form Tambah Menu
    public function create()
    {
        return view('menus.create');
    }

    // Simpan Menu Baru
    public function store(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'original_price' => 'required|integer|min:0',
            'discount_price' => 'required|integer|min:0|lte:original_price',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $validated['image'] =$request->file('image')->store('menus', 'public');
        }

        Menu::create($validated);

        return redirect()->route('menus.index')->with('success', 'Menu diskon berhasil ditambahkan!');
    }

    // Halaman Detail & Edit Menu (Digabung jadi 1 sesuai alur desainmu)
    public function show(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    // Update Menu
    public function update(Request $request, Menu$menu)
    {
        $validated =$request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'original_price' => 'required|integer|min:0',
            'discount_price' => 'required|integer|min:0|lte:original_price',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] =$request->has('is_active');

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] =$request->file('image')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // Hapus Menu
    public function destroy(Menu $menu)
    {
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus!');
    }
}