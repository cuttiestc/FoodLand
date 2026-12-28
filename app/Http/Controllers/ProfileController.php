<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'store_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'store_address' => 'nullable|string',
            'open_time' => 'nullable',
            'close_time' => 'nullable',
            'store_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('store_logo')) {
            if ($user->store_logo) {
                Storage::disk('public')->delete($user->store_logo);
            }
            $validated['store_logo'] = $request->file('store_logo')->store('logos', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Profil mitra berhasil diperbarui.');
    }
}