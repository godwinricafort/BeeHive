<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    // --- EXISTING FEATURES (List, Create, Edit, Delete) ---

    public function index(Request $request)
    {
        $query = Scholarship::query();

        // Search logic
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('org', 'like', "%{$search}%");
        }

        // Sorting logic
        if ($request->has('sort_by')) {
            $query->orderBy($request->get('sort_by'), $request->get('sort_dir', 'asc'));
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $scholarships = $query->paginate(10);

        return view('admin.scholarships', compact('scholarships'));
    }

    public function create()
    {
        return view('admin.add-scholarships');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'org' => 'required|string|max:255',
            'amount' => 'required|string',
            'deadline' => 'required|date',
            'study' => 'nullable|string',
            'gwa' => 'required|numeric',
            'description' => 'nullable|string',
            'criteria' => 'nullable|string',
            'benefits' => 'nullable|string',
        ]);

        $validated['is_active'] = true;

        Scholarship::create($validated);

        return redirect()->route('admin.scholarships')->with('success', 'Scholarship added successfully!');
    }

    public function edit($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        return view('admin.edit-scholarship', compact('scholarship'));
    }

    public function update(Request $request, $id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'org' => 'required|string|max:255',
            'amount' => 'required|string',
            'deadline' => 'required|date',
            'study' => 'nullable|string',
            'gwa' => 'required|numeric',
            'description' => 'nullable|string',
            'criteria' => 'nullable|string',
            'benefits' => 'nullable|string',
        ]);

        $scholarship->update($validated);

        return redirect()->route('admin.scholarships')->with('success', 'Scholarship updated successfully!');
    }

    public function destroy($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->delete();

        return redirect()->route('admin.scholarships')->with('success', 'Scholarship deleted successfully!');
    }


    // --- NEW FEATURES (Applicants Management) ---

    // 1. Show the list of applicants for a specific scholarship
    public function applicants($id)
    {
        // We use 'users' because that is the function name in your Scholarship model
        $scholarship = Scholarship::with('users')->findOrFail($id);

        return view('admin.applicants', compact('scholarship'));
    }

    // 2. Update the status of a specific applicant
    public function updateStatus(Request $request, $scholarship_id, $user_id)
    {
        $scholarship = Scholarship::findOrFail($scholarship_id);

        // Validate that the status is valid
        $request->validate([
            'status' => 'required|in:Pending,For Evaluation,Interview,Accepted,Rejected'
        ]);

        // This updates the 'status' column in your 'applications' pivot table
        $scholarship->users()->updateExistingPivot($user_id, [
            'status' => $request->status
        ]);

        return back()->with('success', 'Application status updated successfully!');
    }
}
