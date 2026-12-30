<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OwnerCafeController extends Controller
{
    public function index()
    {
        $cafe = Cafe::with(['location', 'internetPlans'])->where('user_id', auth()->id())->first();
        $locations = Location::where('is_active', true)->get();
        return view('owner.dashboard', compact('cafe', 'locations'));
    }

    public function update(Request $request, Cafe $cafe)
    {
        abort_if($cafe->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'neighborhood' => 'nullable|string|max:100',            'street' => 'required|string|max:255',
            'landmark' => 'required|string|max:255',
            'power_source' => 'required|in:generator,solar,both,none',
            'power_hours' => 'required|string|max:100',
            'whatsapp' => 'nullable|string|max:30',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cafes', 'public');
        }

        $validated['has_private_rooms'] = $request->boolean('has_private_rooms');
        
        $location = Location::firstOrCreate([
    'city' => trim($validated['city']),
    'neighborhood' => !empty($validated['neighborhood']) ? trim($validated['neighborhood']) : null,
]);

$validated['location_id'] = $location->id;
unset($validated['city'], $validated['neighborhood']);


        $cafe->update($validated);

        // تحديث باقات الإنترنت
        $cafe->internetPlans()->delete();
        foreach ($request->input('plans', []) as $plan) {
            if (!empty($plan['speed_label']) && isset($plan['price'])) {
                $cafe->internetPlans()->create($plan);
            }
        }

        return back()->with('success', 'تم حفظ التعديلات على بيانات كافيهك بنجاح.');
    }
}
