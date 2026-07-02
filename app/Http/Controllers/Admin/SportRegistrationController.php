<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportRegistration;
use App\Models\Sport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SportRegistrationController extends Controller
{
    /**
     * Display a listing of all sport registrations.
     */
    public function index(Request $request)
    {
        $query = SportRegistration::with(['student.user', 'sport', 'captain.user', 'reviewer']);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by sport type
        if ($request->has('sport_type') && $request->sport_type !== 'all') {
            $query->where('sport_type', $request->sport_type);
        }

        // Filter by sport
        if ($request->has('sport_id') && $request->sport_id !== 'all') {
            $query->where('sport_id', $request->sport_id);
        }

        // Search by student name or registration number
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('registration_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $registrations = $query->orderBy('created_at', 'desc')->paginate(15);
        $sports = Sport::orderBy('name')->get();

        // Get statistics
        $stats = [
            'total' => SportRegistration::count(),
            'pending' => SportRegistration::pending()->count(),
            'approved' => SportRegistration::approved()->count(),
            'rejected' => SportRegistration::rejected()->count(),
            'individual' => SportRegistration::individual()->count(),
            'team' => SportRegistration::team()->count(),
        ];

        return view('admin.sport-registrations.index', compact('registrations', 'sports', 'stats'));
    }

    /**
     * Display the specified sport registration.
     */
    public function show(SportRegistration $sportRegistration)
    {
        $sportRegistration->load(['student.user', 'student.department', 'sport', 'captain.user', 'reviewer']);
        
        return view('admin.sport-registrations.show', compact('sportRegistration'));
    }

    /**
     * Approve a sport registration.
     */
    public function approve(SportRegistration $sportRegistration)
    {
        if ($sportRegistration->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending registrations can be approved.');
        }

        $sportRegistration->approve(Auth::id());

        return redirect()->back()
            ->with('success', 'Registration approved successfully.');
    }

    /**
     * Reject a sport registration.
     */
    public function reject(Request $request, SportRegistration $sportRegistration)
    {
        if ($sportRegistration->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending registrations can be rejected.');
        }

        $request->validate([
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $sportRegistration->reject(Auth::id(), $request->rejection_reason);

        return redirect()->back()
            ->with('success', 'Registration rejected successfully.');
    }

    /**
     * Bulk approve registrations.
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'registration_ids' => 'required|array',
            'registration_ids.*' => 'exists:sport_registrations,id',
        ]);

        $count = 0;
        foreach ($request->registration_ids as $id) {
            $registration = SportRegistration::find($id);
            if ($registration && $registration->status === 'pending') {
                $registration->approve(Auth::id());
                $count++;
            }
        }

        return redirect()->back()
            ->with('success', "{$count} registration(s) approved successfully.");
    }

    /**
     * Bulk reject registrations.
     */
    public function bulkReject(Request $request)
    {
        $request->validate([
            'registration_ids' => 'required|array',
            'registration_ids.*' => 'exists:sport_registrations,id',
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $count = 0;
        foreach ($request->registration_ids as $id) {
            $registration = SportRegistration::find($id);
            if ($registration && $registration->status === 'pending') {
                $registration->reject(Auth::id(), $request->rejection_reason);
                $count++;
            }
        }

        return redirect()->back()
            ->with('success', "{$count} registration(s) rejected successfully.");
    }

    /**
     * Delete a sport registration.
     */
    public function destroy(SportRegistration $sportRegistration)
    {
        $sportRegistration->delete();

        return redirect()->route('admin.sport-registrations.index')
            ->with('success', 'Registration deleted successfully.');
    }
}
