<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
class AdminController extends Controller
{
    public function dashboard()
    {
        $pendingCafes = Cafe::with(['location', 'owner', 'internetPlans'])->where('status', 'pending')->latest()->get();
        $allCafes = Cafe::with(['location', 'owner'])->latest()->get();
        $locations = Location::latest()->get();
        return view('admin.dashboard', compact('pendingCafes', 'allCafes', 'locations'));
    }

    public function storeLocation(Request $request)
    {
        $validated = $request->validate([
            'city' => 'required|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
        ]);
        Location::create($validated);
        return back()->with('success', 'تمت إضافة المنطقة الجغرافية بنجاح.');
    }

   public function destroyLocation(Location $location)
{
    if ($location->cafes()->exists()) {
        return back()->withErrors([
            'location' => 'لا يمكن حذف هذه المنطقة لأنها تحتوي على كافيهات مسجلة. احذف الكافيهات التابعة لها أولاً.'
        ]);
    }

    $location->delete();
    return back()->with('success', 'تم حذف المنطقة الجغرافية بنجاح.');
}


    public function storeCafe(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'street' => 'required|string|max:255',
            'landmark' => 'required|string|max:255',
            'power_source' => 'required|in:generator,solar,both,none',
            'power_hours' => 'required|string|max:100',
            'whatsapp' => 'nullable|string|max:30',
        ]);

        Cafe::create([
            'user_id' => auth()->id(),
            'location_id' => $validated['location_id'],
            'name' => $validated['name'],
            'street' => $validated['street'],
            'landmark' => $validated['landmark'],
            'power_source' => $validated['power_source'],
            'power_hours' => $validated['power_hours'],
            'has_private_rooms' => $request->boolean('has_private_rooms'),
            'whatsapp' => $validated['whatsapp'],
            'status' => 'approved',
        ]);

        return back()->with('success', 'تمت إضافة الكافيه مباشرة إلى صفحة الزبون.');
    }

    public function approve(Cafe $cafe)
    {
        $cafe->update(['status' => 'approved', 'rejection_reason' => null]);
        return back()->with('success', "تم قبول ونشر {$cafe->name}.");
    }

    public function reject(Request $request, Cafe $cafe)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);
        $cafe->update(['status' => 'rejected', 'rejection_reason' => $request->rejection_reason]);
        return back()->with('success', 'تم رفض الكافيه وإرسال السبب.');
    }

    public function toggleVisibility(Cafe $cafe)
    {
        $newStatus = $cafe->status === 'approved' ? 'hidden' : 'approved';
        $cafe->update(['status' => $newStatus]);
        return back()->with('success', $newStatus === 'approved' ? 'تم إظهار الكافيه للزبون.' : 'تم إخفاء الكافيه عن الزبون.');
    }

    public function destroyCafe(Cafe $cafe)
    {
        $cafe->delete();
        return back()->with('success', 'تم حذف الكافيه نهائياً.');
    }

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

    // 1. البحث عن المنطقة أو إنشاؤها ديناميكياً
    $location = Location::firstOrCreate([
        'city' => trim($validated['city']),
        'neighborhood' => !empty($validated['neighborhood']) ? trim($validated['neighborhood']) : null,
    ]);

    $validated['location_id'] = $location->id;
    $validated['has_private_rooms'] = $request->has('has_private_rooms');
    unset($validated['city'], $validated['neighborhood']);

    // 2. تحديث الصورة إن تم رفع صورة جديدة
    if ($request->hasFile('image')) {
        if ($cafe->image) {
            Storage::disk('public')->delete($cafe->image);
        }
        $validated['image'] = $request->file('image')->store('cafes', 'public');
    }

    // 3. حفظ التعديلات
    $cafe->update($validated);

    return redirect()->route('admin.dashboard')->with('success', 'تم تعديل بيانات الكافيه بنجاح.');
}
}
