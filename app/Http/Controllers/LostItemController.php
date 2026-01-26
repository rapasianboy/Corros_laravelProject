<?php

namespace App\Http\Controllers;

use App\Models\LostItem;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class LostItemController extends Controller
{
    public function index(Request $request)
    {
        $query = LostItem::with('category');

        // Search
        if ($request->search) {
            $query->where('item_name', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $lostItems  = $query->latest()->get();
        $categories = ItemCategory::orderBy('name')->get();

        // Dashboard statistics (exclude trashed)
        $totalItems     = LostItem::count();
        $totalClaimed   = LostItem::where('status', 'Claimed')->count();
        $totalUnclaimed = LostItem::where('status', 'Unclaimed')->count();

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
            'item_name'         => 'required|string|max:255',
            'description'       => 'nullable|string',
            'date_found'        => 'required|date',
            'location_found'    => 'required|string|max:255',
            'status'            => 'required|in:Unclaimed,Claimed',
            'found_by'          => 'nullable|string|max:255',
            'claimant_name'     => 'nullable|string|max:255',
            'claimant_contact'  => 'nullable|string|max:255',
            'category_id'       => 'nullable|exists:item_categories,id',
            'photo'             => 'nullable|image|mimes:jpg,png|max:2048',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('lost-items', 'public');
        }

        LostItem::create($validated);

        return redirect()->back()->with('success', 'Lost item added successfully.');
    }

    public function update(Request $request, LostItem $lostItem)
    {
        $validated = $request->validate([
            'item_name'         => 'required|string|max:255',
            'description'       => 'nullable|string',
            'date_found'        => 'required|date',
            'location_found'    => 'required|string|max:255',
            'status'            => 'required|in:Unclaimed,Claimed',
            'found_by'          => 'nullable|string|max:255',
            'claimant_name'     => 'nullable|string|max:255',
            'claimant_contact'  => 'nullable|string|max:255',
            'category_id'       => 'nullable|exists:item_categories,id',
            'photo'             => 'nullable|image|mimes:jpg,png|max:2048',
        ]);

        // Replace photo if new one is uploaded
        if ($request->hasFile('photo')) {
            if ($lostItem->photo) {
                Storage::disk('public')->delete($lostItem->photo);
            }
            $validated['photo'] = $request->file('photo')->store('lost-items', 'public');
        }

        $lostItem->update($validated);

        return redirect()->back()->with('success', 'Lost item updated successfully.');
    }

    // Soft delete → Trash
    public function destroy(LostItem $lostItem)
    {
        $lostItem->delete();
        return redirect()->back()->with('success', 'Lost item moved to trash.');
    }

    // Trash page
    public function trash()
    {
        $lostItems = LostItem::onlyTrashed()->latest()->get();
        return view('lostfound.trash', compact('lostItems'));
    }

    // Restore item
    public function restore($id)
    {
        LostItem::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->back()->with('success', 'Lost item restored.');
    }

    // Permanent delete
    public function forceDelete($id)
    {
        $item = LostItem::onlyTrashed()->findOrFail($id);

        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }

        $item->forceDelete();
        return redirect()->back()->with('success', 'Lost item permanently deleted.');
    }

    // Export to PDF
    public function export(Request $request)
    {
        $items = LostItem::with('category')
            ->when($request->search, fn ($q) =>
                $q->where('item_name', 'like', '%' . $request->search . '%'))
            ->when($request->category, fn ($q) =>
                $q->where('category_id', $request->category))
            ->get();

        $pdf = Pdf::loadView('lostfound.pdf', compact('items'));

        return $pdf->download('lost_found_' . now()->format('Ymd') . '.pdf');
    }
}