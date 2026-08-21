<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegionController extends Controller
{
    /**
     * Display a listing of regions and branch assignments.
     */
    public function index()
    {
        $regions = Region::with(['users' => function($q) {
            $q->whereIn('role', ['staff', 'manager', 'regional']);
        }])->orderBy('name', 'asc')->get();

        $allStores = User::where('role', 'staff')->orderBy('store_name', 'asc')->get();
        $unassignedStores = User::where('role', 'staff')->whereNull('region_id')->orderBy('store_name', 'asc')->get();
        $regionalInspectors = User::where('role', 'regional')->orderBy('name', 'asc')->get();

        return view('regions.index', compact('regions', 'allStores', 'unassignedStores', 'regionalInspectors'));
    }

    /**
     * Store a newly created region.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:regions,code',
            'regional_email' => 'nullable|email|max:255',
            'regional_name' => 'nullable|string|max:255',
            'regional_pin' => 'nullable|string|size:6',
        ]);

        $region = Region::create([
            'name' => $request->name,
            'code' => strtoupper($request->code),
        ]);

        // Optionally create or assign VM Regional account
        if ($request->filled('regional_email')) {
            $pin = $request->input('regional_pin', '222222');
            $regionalName = $request->input('regional_name', 'VM Regional ' . $region->name);

            User::updateOrCreate(
                ['email' => $request->regional_email],
                [
                    'name' => $regionalName,
                    'password' => Hash::make('password'),
                    'role' => 'regional',
                    'region_id' => $region->id,
                    'pin' => $pin,
                ]
            );
        }

        return redirect()->back()->with('success', 'Wilayah Region "' . $region->name . '" berhasil ditambahkan.');
    }

    /**
     * Update the specified region.
     */
    public function update(Request $request, Region $region)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:regions,code,' . $region->id,
        ]);

        $region->update([
            'name' => $request->name,
            'code' => strtoupper($request->code),
        ]);

        return redirect()->back()->with('success', 'Wilayah Region "' . $region->name . '" berhasil diperbarui.');
    }

    /**
     * Delete the specified region.
     */
    public function destroy(Region $region)
    {
        $name = $region->name;
        
        // Remove region_id from associated users before deleting
        User::where('region_id', $region->id)->update(['region_id' => null]);
        $region->delete();

        return redirect()->back()->with('success', 'Wilayah Region "' . $name . '" berhasil dihapus.');
    }

    /**
     * Assign stores to a region.
     */
    public function assignStores(Request $request, Region $region)
    {
        $request->validate([
            'store_ids' => 'array',
            'store_ids.*' => 'exists:users,id',
        ]);

        $storeIds = $request->input('store_ids', []);

        // Reassign selected staff stores and their corresponding managers
        $selectedStores = User::whereIn('id', $storeIds)->where('role', 'staff')->get();
        foreach ($selectedStores as $store) {
            $store->update(['region_id' => $region->id]);
            // Also update manager for this store
            User::where('role', 'manager')->where('store_name', $store->store_name)->update(['region_id' => $region->id]);
        }

        return redirect()->back()->with('success', 'Daftar cabang berhasil diperbarui untuk ' . $region->name . '.');
    }
}
