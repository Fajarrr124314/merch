<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VmProp;
use App\Models\StorePropInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VmPropController extends Controller
{
    /**
     * Display props inventory & master management page.
     */
    public function index(Request $request)
    {
        // Seed default props if empty
        if (VmProp::count() === 0) {
            $this->seedDefaultProps();
        }

        $user = Auth::user();
        $isAdmin = $user->isAdmin();

        $props = VmProp::orderBy('category')->orderBy('name')->get();
        $categories = VmProp::select('category')->distinct()->pluck('category');

        $stores = User::where('role', '!=', 'admin')->orderBy('store_name', 'asc')->get();

        if ($isAdmin) {
            // Selected store filter for admin rekap view
            $selectedStoreId = $request->query('store_id', $stores->first()->id ?? null);
            $selectedCategory = $request->query('category', 'all');

            // 9-Store Overview Status Matrix with Prop Details for Floating Modal
            $storeSummaries = $stores->map(function ($st) use ($props) {
                $inventories = StorePropInventory::where('store_id', $st->id)->get()->keyBy('vm_prop_id');
                $hasFilled = $inventories->count() > 0 && $inventories->sum(function($i) { return $i->good_condition + $i->damaged_condition; }) > 0;
                $goodCount = $inventories->sum('good_condition');
                $damagedCount = $inventories->sum('damaged_condition');
                $lastUpdated = $inventories->max('updated_at');

                $propDetails = $props->map(function ($p) use ($inventories) {
                    $inv = $inventories->get($p->id);
                    $good = $inv->good_condition ?? 0;
                    $damaged = $inv->damaged_condition ?? 0;
                    return [
                        'prop_id' => $p->id,
                        'code' => $p->code,
                        'name' => $p->name,
                        'category' => $p->category,
                        'unit' => $p->unit,
                        'description' => $p->description ?: '-',
                        'good_condition' => $good,
                        'damaged_condition' => $damaged,
                        'total' => $good + $damaged,
                        'notes' => $inv->notes ?? '-',
                    ];
                });

                return [
                    'store' => $st,
                    'has_filled' => $hasFilled,
                    'good_count' => $goodCount,
                    'damaged_count' => $damagedCount,
                    'total_count' => $goodCount + $damagedCount,
                    'last_updated' => $lastUpdated ? \Carbon\Carbon::parse($lastUpdated)->translatedFormat('d M Y, H:i') . ' WIB' : '-',
                    'prop_details' => $propDetails,
                ];
            });

            $filledStoreCount = $storeSummaries->where('has_filled', true)->count();
            $unfilledStoreCount = $stores->count() - $filledStoreCount;

            $inventoriesQuery = StorePropInventory::with(['store', 'prop']);
            if ($selectedStoreId) {
                $inventoriesQuery->where('store_id', $selectedStoreId);
            }
            if ($selectedCategory !== 'all') {
                $inventoriesQuery->whereHas('prop', function ($q) use ($selectedCategory) {
                    $q->where('category', $selectedCategory);
                });
            }
            $inventories = $inventoriesQuery->get()->keyBy('vm_prop_id');

            // Summary stats for admin
            $totalMasterProps = $props->count();
            $totalGoodCount = StorePropInventory::sum('good_condition');
            $totalDamagedCount = StorePropInventory::sum('damaged_condition');

            return view('props.index', compact(
                'isAdmin',
                'props',
                'categories',
                'stores',
                'selectedStoreId',
                'selectedCategory',
                'inventories',
                'storeSummaries',
                'filledStoreCount',
                'unfilledStoreCount',
                'totalMasterProps',
                'totalGoodCount',
                'totalDamagedCount'
            ));
        } else {
            // Store Staff view
            $myInventories = StorePropInventory::where('store_id', $user->id)
                ->get()
                ->keyBy('vm_prop_id');

            return view('props.index', compact(
                'isAdmin',
                'props',
                'categories',
                'myInventories'
            ));
        }
    }

    /**
     * Admin: Store a new Master Prop.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:vm_props,code',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
        ]);

        VmProp::create($validated);

        return redirect()->route('props.index')->with('success', 'Prop display baru berhasil ditambahkan.');
    }

    /**
     * Admin: Update Master Prop details.
     */
    public function update(Request $request, VmProp $prop)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:vm_props,code,' . $prop->id,
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
        ]);

        $prop->update($validated);

        return redirect()->route('props.index')->with('success', 'Data prop display berhasil diperbarui.');
    }

    /**
     * Admin: Delete Master Prop.
     */
    public function destroy(VmProp $prop)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $prop->delete();

        return redirect()->route('props.index')->with('success', 'Prop display berhasil dihapus dari sistem.');
    }

    /**
     * Staff/Admin: Update physical stock inventory for a store.
     */
    public function updateInventory(Request $request)
    {
        $user = Auth::user();
        $storeId = $user->isAdmin() ? $request->input('store_id') : $user->id;

        if (!$storeId) {
            return redirect()->back()->with('error', 'Toko tidak valid.');
        }

        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.prop_id' => 'required|exists:vm_props,id',
            'items.*.good_condition' => 'required|integer|min:0',
            'items.*.damaged_condition' => 'required|integer|min:0',
            'items.*.notes' => 'nullable|string',
        ]);

        foreach ($validated['items'] as $item) {
            StorePropInventory::updateOrCreate(
                [
                    'store_id' => $storeId,
                    'vm_prop_id' => $item['prop_id'],
                ],
                [
                    'good_condition' => $item['good_condition'],
                    'damaged_condition' => $item['damaged_condition'],
                    'notes' => $item['notes'] ?? null,
                    'last_updated_by' => $user->id,
                ]
            );
        }

        return redirect()->back()->with('success', 'Stok fisik inventaris props toko berhasil disimpan!');
    }

    /**
     * Seed initial demo VM props if database table is empty.
     */
    private function seedDefaultProps()
    {
        $defaults = [
            [
                'name' => 'Mannequin Pria Full Body',
                'code' => 'PR-MAN-01',
                'category' => 'Fixture',
                'description' => 'Patung mannequin pria berbahan fiberglass matte white untuk window & focal point',
                'unit' => 'Unit',
            ],
            [
                'name' => 'Mannequin Wanita Full Body',
                'code' => 'PR-MAN-02',
                'category' => 'Fixture',
                'description' => 'Patung mannequin wanita berbahan fiberglass matte white untuk window & focal point',
                'unit' => 'Unit',
            ],
            [
                'name' => 'Acrylic Signage Holder A4',
                'code' => 'PR-POS-01',
                'category' => 'POSM',
                'description' => 'Frame mika acrylic bening A4 berdiri untuk meletakkan harga promo & flyer',
                'unit' => 'Pcs',
            ],
            [
                'name' => 'Standing Banner Frame 60x160cm',
                'code' => 'PR-POS-02',
                'category' => 'POSM',
                'description' => 'Rangka tiang besi penyangga standing banner promo kampanye toko',
                'unit' => 'Set',
            ],
            [
                'name' => 'Tangki Modul Coin Drop Water',
                'code' => 'PR-INT-01',
                'category' => 'Interactive',
                'description' => 'Properti akuarium kaca game Coin Drop Water interaktif tema promo',
                'unit' => 'Unit',
            ],
            [
                'name' => 'Spotlight Track LED 20W',
                'code' => 'PR-LGT-01',
                'category' => 'Lighting',
                'description' => 'Lampu sorot sorot panggung display window & area mannequin 3000K warm white',
                'unit' => 'Pcs',
            ],
        ];

        foreach ($defaults as $prop) {
            VmProp::create($prop);
        }
    }
}
