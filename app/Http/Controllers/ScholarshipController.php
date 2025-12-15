<?php

namespace App\Http\Controllers; // <--- CHANGED: Removed "\Admin"

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    // --- LIST SCHOLARSHIPS ---
    public function index(Request $request)
    {
        $query = Scholarship::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('org', 'like', "%{$search}%");
        }

        if ($request->has('sort_by')) {
            $query->orderBy($request->get('sort_by'), $request->get('sort_dir', 'asc'));
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $scholarships = $query->paginate(10);

        // NOTE: Ensure your view is still in 'resources/views/admin/scholarships.blade.php'
        return view('admin.scholarships', compact('scholarships'));
    }

    // --- CREATE FORM ---
    public function create()
    {
        return view('admin.add-scholarships');
    }

    // --- STORE NEW SCHOLARSHIP ---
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

    // --- EDIT FORM ---
    public function edit($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        return view('admin.edit-scholarship', compact('scholarship'));
    }

    // --- UPDATE SCHOLARSHIP ---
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

    // --- DELETE SCHOLARSHIP ---
    public function destroy($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->delete();

        return redirect()->route('admin.scholarships')->with('success', 'Scholarship deleted successfully!');
    }

    // --- APPLICANTS LIST ---
    public function applicants($id)
    {
        $scholarship = Scholarship::with('users')->findOrFail($id);
        return view('admin.applicants', compact('scholarship'));
    }

    // --- UPDATE STATUS ---
    public function updateStatus(Request $request, $scholarship_id, $user_id)
    {
        $scholarship = Scholarship::findOrFail($scholarship_id);

        $request->validate([
            'status' => 'required|in:Pending,For Evaluation,Interview,Accepted,Rejected'
        ]);

        $scholarship->users()->updateExistingPivot($user_id, [
            'status' => $request->status
        ]);

        return back()->with('success', 'Application status updated successfully!');
    }
}
