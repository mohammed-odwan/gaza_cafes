<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Location;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $locations = Location::where('is_active', true)->get();
        $query = Cafe::with(['location', 'internetPlans'])->where('status', 'approved');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('power_source')) {
            $query->where('power_source', $request->power_source);
        }
        if ($request->boolean('private_rooms')) {
            $query->where('has_private_rooms', true);
        }

        $cafes = $query->latest()->get();
        return view('cafes.index', compact('cafes', 'locations'));
    }

    public function show(Cafe $cafe)
    {
        abort_if($cafe->status !== 'approved' && auth()->id() !== $cafe->user_id && auth()->user()?->role !== 'admin', 404);
        $cafe->load(['location', 'internetPlans', 'owner']);
        return view('cafes.show', compact('cafe'));
    }
}
