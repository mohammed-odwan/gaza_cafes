<?php

namespace App\Http\Controllers;

use App\Models\Cafe;
use App\Models\User;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class OwnerAuthController extends Controller
{
    public function showLogin()
    {
        $locations = Location::where('is_active', true)->get();
        return view('owner.login', compact('locations'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'role' => 'owner',
        ])) {
            $request->session()->regenerate();
            return redirect()->route('owner.dashboard');
        }

        return back()->withErrors(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة.']);
    }

    public function registerCafe(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:users,username|max:50',
            'password' => 'required|string|min:6',
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'neighborhood' => 'nullable|string|max:100',
            'street' => 'required|string|max:255',
            'landmark' => 'required|string|max:255',
            'power_source' => 'required|in:generator,solar,both,none',
            'power_hours' => 'required|string|max:100',
            'whatsapp' => 'nullable|string|max:30',
            'image' => 'nullable|image|max:2048',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['username'] . '@cafe.local',
            'password' => Hash::make($validated['password']),
            'role' => 'owner',
        ]);

        $imagePath = $request->hasFile('image') ? $request->file('image')->store('cafes', 'public') : null;

        $location = Location::firstOrCreate([
       'city' => trim($validated['city']),
       'neighborhood' => $validated['neighborhood'] ? trim($validated['neighborhood']) : null,
        ]);


        $cafe = Cafe::create([
            'user_id' => $user->id,
           'location_id' => $location->id,
            'name' => $validated['name'],
            'image' => $imagePath,
            'street' => $validated['street'],
            'landmark' => $validated['landmark'],
            'power_source' => $validated['power_source'],
            'power_hours' => $validated['power_hours'],
            'has_private_rooms' => $request->boolean('has_private_rooms'),
            'whatsapp' => $validated['whatsapp'],
            'status' => 'pending',
        ]);

        foreach ($request->input('plans', []) as $plan) {
            if (!empty($plan['speed_label']) && isset($plan['price'])) {
                $cafe->internetPlans()->create($plan);
            }
        }

        Auth::login($user);
        return redirect()->route('owner.dashboard')->with('success', 'تم تسجيل الكافيه بنجاح! بانتظار موافقة مدير النظام.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
