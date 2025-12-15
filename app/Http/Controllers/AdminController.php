<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Scholarship;

class AdminController extends Controller
{
    // 1. Show the "Registrations" Tab (Default View)
    public function registrations(Request $request)
    {
        // 1. PENDING (Unchanged)
        $pending_students = User::where('is_admin', false)
                                ->where('is_student_verified', false)
                                ->orderBy('created_at', 'asc')
                                ->get();

        // 2. VERIFIED STUDENTS (With Stacked Sorting)
        $query = User::where('is_admin', false)->where('is_student_verified', true);

        // Get the Sort Stack (e.g., "name,email,joined")
        $stack = $request->input('sort_stack', '');
        $sortKeys = array_filter(explode(',', $stack));

        // Default sort if stack is empty
        if (empty($sortKeys)) {
            $query->orderBy('created_at', 'desc');
        }

        // Apply Sorts in the Order of the Stack
        foreach ($sortKeys as $key) {
            
            // NAME SORT
            if ($key === 'name' && $request->has('sort_name')) {
                $query->orderBy('name', $request->sort_name === 'name_asc' ? 'asc' : 'desc');
            }

            // JOINED SORT
            if ($key === 'joined' && $request->has('sort_joined')) {
                $query->orderBy('created_at', $request->sort_joined === 'date_newest' ? 'desc' : 'asc');
            }

            // EMAIL SORT (School First Logic: A-Z and Z-A)
            if ($key === 'email' && $request->has('sort_email')) {
                $schoolDomains = ['g.batstate-u.edu.ph', 'up.edu.ph', 'ust.edu.ph', 'dlsu.edu.ph', 'pup.edu.ph'];
                $domainList = implode("','", $schoolDomains);
                
                // Determine Direction
                $direction = $request->sort_email === 'school_desc' ? 'desc' : 'asc';

                // 1. Grouping: School (1) vs Personal (2)
                $query->orderByRaw("CASE WHEN SUBSTRING_INDEX(email, '@', -1) IN ('$domainList') THEN 1 ELSE 2 END ASC")
                // 2. Sort the Domains (e.g., UP vs BatState)
                      ->orderByRaw("SUBSTRING_INDEX(email, '@', -1) $direction")
                // 3. TIE-BREAKER: Sort the full email in the SAME direction
                      ->orderBy('email', $direction);
            }
        }

        $verified_students = $query->get();

        return view('admin.registrations', compact('pending_students', 'verified_students'));
    }

    // 2. Approve a Student
    public function approveStudent($id)
    {
        $student = User::findOrFail($id);
        
        $student->is_student_verified = true;
        $student->save();

        return redirect()->route('admin.registrations')->with('success', 'Student has been successfully verified!');
    }

    // 3. Reject/Delete a Student
    public function rejectStudent($id)
    {
        $student = User::findOrFail($id);
        $student->delete();

        return redirect()->route('admin.registrations')->with('success', 'Student registration rejected.');
    }

    // 4. Show the ID Proof (View Only)
    public function viewProof($id)
    {
        $student = User::findOrFail($id);
        return view('admin.view-proof', compact('student'));
    }

    // ==========================================
    // SCHOLARSHIPS TAB LOGIC
    // ==========================================

    // 5. Show the "Scholarships" Tab (List View)
    public function scholarships(Request $request)
    {
        $query = Scholarship::query();

        // 1. FILTER: STATUS (Filters always run before sorts)
        if ($request->has('status') && $request->status !== '') {
            $status = $request->status;
            if ($status === 'Active') {
                $query->where('is_active', true)->whereDate('deadline', '>=', now());
            } elseif ($status === 'Expired') {
                $query->whereDate('deadline', '<', now());
            } elseif ($status === 'Closed') {
                $query->where('is_active', false);
            }
        }

        // 2. STACKED SORTING
        $stack = $request->input('sort_stack', '');
        $sortKeys = array_filter(explode(',', $stack));

        if (empty($sortKeys)) {
            $query->orderBy('created_at', 'desc');
        }

        foreach ($sortKeys as $key) {

            // TITLE SORT
            if ($key === 'title' && $request->has('sort_title')) {
                $query->orderBy('title', $request->sort_title === 'title_asc' ? 'asc' : 'desc');
            }

            // AMOUNT SORT
            if ($key === 'amount' && $request->has('sort_amount')) {
                $direction = $request->sort_amount === 'amount_asc' ? 'asc' : 'desc';
                // Cast to unsigned to sort numbers correctly (not strings)
                $query->orderByRaw("CAST(amount AS UNSIGNED) $direction");
            }

            // DEADLINE SORT
            if ($key === 'deadline' && $request->has('sort_deadline')) {
                $query->orderBy('deadline', $request->sort_deadline === 'deadline_soonest' ? 'asc' : 'desc');
            }
        }

        $scholarships = $query->get();

        return view('admin.scholarships', compact('scholarships'));
    }

    // 6. Show the "Create New Scholarship" Form
    public function create()
    {
        return view('admin.add-scholarships');
    }

    // 7. Store the new Scholarship in the Database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'org'         => 'required|string|max:255',
            'amount'      => 'required|string|max:100',
            'deadline'    => 'required|string|max:100',
            'study'       => 'required|string|max:255',
            'gwa'         => 'required|numeric|between:1.00,5.00',
            'description' => 'nullable|string',
            'criteria'    => 'nullable|string',
            'benefits'    => 'nullable|string',
        ]);

        Scholarship::create($validated);

        return redirect()->route('admin.scholarships')->with('success', 'Scholarship created successfully!');
    }

    // 8. Show the "Edit" Form
    public function edit($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        return view('admin.edit-scholarship', compact('scholarship'));
    }

    // 9. Update the existing scholarship
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'org'         => 'required|string|max:255',
            'amount'      => 'required|string|max:100',
            'deadline'    => 'required|string|max:100',
            'study'       => 'required|string|max:255',
            'gwa'         => 'required|numeric|between:1.00,5.00',
            'description' => 'nullable|string',
            'criteria'    => 'nullable|string',
            'benefits'    => 'nullable|string',
        ]);

        $scholarship = Scholarship::findOrFail($id);
        $scholarship->update($validated);

        return redirect()->route('admin.scholarships')->with('success', 'Scholarship updated successfully!');
    }

    // 10. Delete the scholarship
    public function destroy($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->delete();

        return redirect()->route('admin.scholarships')->with('success', 'Scholarship deleted successfully!');
    }
}