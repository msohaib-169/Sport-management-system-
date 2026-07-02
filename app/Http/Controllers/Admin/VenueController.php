<?php
namespace App\Http\Controllers\Admin;

use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends AdminController
{
    public function index(Request $request)
    {
        $venues = Venue::query()
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('admin.venues.index', compact('venues'));
    }

    public function create()
    {
        return view('admin.venues.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'location' => 'nullable',
            'status' => 'required|in:available,unavailable',
            'availability_start' => 'nullable|date',
            'availability_end' => 'nullable|date|after_or_equal:availability_start',
        ]);

        Venue::create($data);

        return redirect()->route('admin.venues.index')->with('success', 'Venue created successfully.');
    }

    public function show(Venue $venue)
    {
        return view('admin.venues.show', compact('venue'));
    }

    public function edit(Venue $venue)
    {
        return view('admin.venues.edit', compact('venue'));
    }

    public function update(Request $request, Venue $venue)
    {
        $data = $request->validate([
            'name' => 'required',
            'location' => 'nullable',
            'status' => 'required|in:available,unavailable',
        ]);

        $venue->update($data);

        return redirect()->route('admin.venues.index')->with('success', 'Venue updated successfully.');
    }

    public function destroy(Venue $venue)
    {
        $venue->delete();
        return redirect()->route('admin.venues.index')->with('success', 'Venue deleted successfully.');
    }

    public function updateAvailability(Request $request, Venue $venue)
    {
        // Availability dates are no longer used in the venue admin flow.
        return redirect()->route('admin.venues.show', $venue->id)->with('success', 'No availability changes needed.');
    }
}
