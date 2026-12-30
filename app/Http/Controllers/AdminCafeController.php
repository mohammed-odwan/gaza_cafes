<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class AdminCafeController extends Controller
{
    public function edit(Cafe $cafe)
    {
        $cafe->load('location');
        return view('admin.cafes.edit', compact('cafe'));
    }

    public function update(Request $request, Cafe $cafe)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'street' => 'required|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'power_source' => 'required|string|max:100',
            'power_hours' => 'required|string|max:100',
            'has_private_rooms' => 'nullable|boolean',
            'whatsapp' => 'required|string|max:30',
            'status' => 'required|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $location = Location::firstOrCreate([
            'city' => trim($validated['city']),
            'neighborhood' => !empty($validated['neighborhood']) ? trim($validated['neighborhood']) : null,
        ]);

        $validated['location_id'] = $location->id;
        $validated['has_private_rooms'] = $request->has('has_private_rooms');
        unset($validated['city'], $validated['neighborhood']);

        if ($request->hasFile('image')) {
            if ($cafe->image) {
                Storage::disk('public')->delete($cafe->image);
            }
            $validated['image'] = $request->file('image')->store('cafes', 'public');
        }

        $cafe->update($validated);

        return redirect()->route('admin.dashboard')->with('success', 'تم تعديل بيانات الكافيه بنجاح.');
    }
}
