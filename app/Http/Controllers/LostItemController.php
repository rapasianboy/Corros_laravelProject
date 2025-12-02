<?php

namespace App\Http\Controllers;

use App\Models\LostItem;
use App\Models\ItemCategory;
use Illuminate\Http\Request;

class LostItemController extends Controller
{
    public function index()
    {
        $lostItems   = LostItem::with('category')->latest()->get();
        $categories  = ItemCategory::orderBy('name')->get();

        // dashboard statistics
        $totalItems      = LostItem::count();
        $totalClaimed    = LostItem::where('status', 'Claimed')->count();
        $totalUnclaimed  = LostItem::where('status', 'Unclaimed')->count();

        return view('lostfound.dashboard', compact(
            'lostItems',
            'categories',
            'totalItems',
            'totalClaimed',
            'totalUnclaimed'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name'      => 'required|string|max:255',
            'description'    => 'nullable|string',
            'date_found'     => 'required|date',
            'location_found' => 'required|string|max:255',
            'status'         => 'required|in:Unclaimed,Claimed',
            'found_by'       => 'nullable|string|max:255',
            'claimant_name'  => 'nullable|string|max:255',
            'claimant_contact' => 'nullable|string|max:255',
            'category_id'    => 'nullable|exists:item_categories,id',
        ]);

        LostItem::create($validated);

        return redirect()->back()->with('success', 'Lost item added successfully.');
    }

    public function update(Request $request, LostItem $lostItem)
    {
        $validated = $request->validate([
            'item_name'      => 'required|string|max:255',
            'description'    => 'nullable|string',
            'date_found'     => 'required|date',
            'location_found' => 'required|string|max:255',
            'status'         => 'required|in:Unclaimed,Claimed',
            'found_by'       => 'nullable|string|max:255',
            'claimant_name'  => 'nullable|string|max:255',
            'claimant_contact' => 'nullable|string|max:255',
            'category_id'    => 'nullable|exists:item_categories,id',
        ]);

        $lostItem->update($validated);

        return redirect()->back()->with('success', 'Lost item updated successfully.');
    }

    public function destroy(LostItem $lostItem)
    {
        $lostItem->delete();

        return redirect()->back()->with('success', 'Lost item deleted successfully.');
    }
}