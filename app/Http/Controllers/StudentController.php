<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scholarship;
use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->format('Y-m-d');
        $userId = Auth::id();

        // Start the Query
        $query = Scholarship::where('is_active', true)
                            ->whereDate('deadline', '>=', $today);

        // --- CATEGORY FILTER LOGIC ---
        if ($request->has('category') && $request->category != 'All') {
            $category = $request->category;
            
            // We search both the 'study' field and the 'title' for flexibility
            $query->where(function($q) use ($category) {
                $q->where('study', 'LIKE', "%{$category}%")
                  ->orWhere('title', 'LIKE', "%{$category}%");
            });
        }

        // Finish Query
        $scholarships = $query->orderBy('deadline', 'asc')->get();

        // Get Applied IDs
        $applied_scholarships = Application::where('user_id', $userId)
                                           ->pluck('scholarship_id')
                                           ->toArray();

        // NEW: Get Bookmarked IDs (to show filled icons)
        $bookmarked_scholarships = Auth::user()->bookmarks()->pluck('scholarship_id')->toArray();

        return view('home', compact('scholarships', 'applied_scholarships', 'bookmarked_scholarships'));
    }

    public function show($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        
        // Check if the current user has already applied
        $hasApplied = Application::where('user_id', Auth::id())
                                ->where('scholarship_id', $id)
                                ->exists();

        // Specific count of applicants for this scholarship
        $applicantCount = Application::where('scholarship_id', $id)->count();

        // NEW: Check if this specific scholarship is bookmarked by the user
        $isBookmarked = Auth::user()->bookmarks()->where('scholarship_id', $id)->exists();

        return view('student.scholarship-details', compact('scholarship', 'hasApplied', 'applicantCount', 'isBookmarked'));
    }

    // Handle the Application
    public function apply($id)
    {
        $userId = Auth::id();

        // Check if already applied to avoid duplicates
        $exists = Application::where('user_id', $userId)
                             ->where('scholarship_id', $id)
                             ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'You have already applied for this scholarship.');
        }

        // Create the Application
        Application::create([
            'user_id' => $userId,
            'scholarship_id' => $id,
            'status' => 'Pending'
        ]);

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }

    public function myApplications()
    {
        $userId = Auth::id();
        
        // Fetch applications with the associated scholarship details
        $applications = Application::with('scholarship')
                                   ->where('user_id', $userId)
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        return view('student.applications', compact('applications'));
    }

    // --- NEW: BOOKMARK LOGIC ---

    // 1. Toggle Bookmark (Save/Unsave)
    public function toggleBookmark($id)
    {
        $user = Auth::user();
        $scholarship = Scholarship::findOrFail($id);
        
        // This automatically attaches if missing, or detaches if existing
        $user->bookmarks()->toggle($scholarship->id);

        return back()->with('success', 'Bookmark updated successfully.');
    }

    // 2. View Bookmarked Page
    public function bookmarked()
    {
        $user = Auth::user();
        
        // Fetch saved scholarships
        $scholarships = $user->bookmarks()->orderBy('created_at', 'desc')->get();
        
        // We still need these to render the cards correctly
        $applied_scholarships = $user->applications()->pluck('scholarship_id')->toArray();
        $bookmarked_scholarships = $scholarships->pluck('id')->toArray();

        return view('student.bookmarks', compact('scholarships', 'applied_scholarships', 'bookmarked_scholarships'));
    }
}