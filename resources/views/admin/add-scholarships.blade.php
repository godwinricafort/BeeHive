@extends('layouts.admin')

@section('header')
    Add New Scholarship
@endsection

@section('content')

<div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md border border-gray-100">
    
    <form action="{{ route('admin.scholarships.store') }}" method="POST">
        @csrf

        <h3 class="text-lg font-bold text-[#00171F] mb-4 border-b border-gray-200 pb-2">Basic Information</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-[#00171F] font-bold mb-2">Scholarship Title</label>
                <input type="text" name="title" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" placeholder="e.g. Academic Excellence Grant" required>
            </div>
            
            <div>
                <label class="block text-[#00171F] font-bold mb-2">Organization / Provider</label>
                <input type="text" name="org" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" placeholder="e.g. DOST, BatStateU, Private Co." required>
            </div>
        </div>

        <h3 class="text-lg font-bold text-[#00171F] mb-4 border-b border-gray-200 pb-2">Details</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-[#00171F] font-bold mb-2">Amount / Benefit</label>
                <input type="text" name="amount" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" placeholder="e.g. ₱50,000 / Sem" required>
            </div>

            <div>
                <label class="block text-[#00171F] font-bold mb-2">Application Deadline</label>
                <input type="date" name="deadline" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" required>
            </div>
        </div>

        <h3 class="text-lg font-bold text-[#00171F] mb-4 border-b border-gray-200 pb-2">Requirements</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-[#00171F] font-bold mb-2">Field of Study</label>
                <select name="study" class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition">
                    <option value="All Fields">All Fields</option>
                    <option value="Engineering">Engineering</option>
                    <option value="Technology">Technology</option>
                    <option value="Business">Business</option>
                    <option value="Medicine">Medicine</option>
                    <option value="Law">Law</option>
                    <option value="Education">Education</option>
                    <option value="Arts">Arts</option>
                </select>
            </div>

            <div>
                <label class="block text-[#00171F] font-bold mb-2">Min. GWA Requirement</label>
                <input type="number" step="0.01" name="gwa" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" placeholder="e.g. 2.00" required>
                <p class="text-xs text-gray-500 mt-1">Enter the minimum grade required (e.g., 2.00 or 1.75).</p>
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-[#00171F] font-bold mb-2">Full Description & Instructions</label>
            <textarea name="description" rows="5" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" placeholder="List the requirements, procedures, and links here..."></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-[#00171F] text-sm font-bold mb-2">Eligibility Criteria</label>
            <textarea name="criteria" rows="4" class="shadow-sm appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" placeholder="• Must be a 3rd year student...&#10;• Must be a Filipino citizen...">{{ old('criteria') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-[#00171F] text-sm font-bold mb-2">Scholarship Benefits</label>
            <textarea name="benefits" rows="4" class="shadow-sm appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" placeholder="• Tuition fee coverage...&#10;• Monthly stipend...">{{ old('benefits') }}</textarea>
        </div>

        <div class="flex justify-end gap-4 border-t border-gray-200 pt-6">
            <a href="{{ route('admin.scholarships') }}" class="px-6 py-2 rounded text-[#00171F] font-bold hover:bg-gray-100 transition border border-transparent hover:border-gray-300">
                Cancel
            </a>
            <button type="submit" class="bg-[#007EA7] hover:bg-[#003459] text-white font-bold py-2 px-8 rounded shadow-lg transition transform hover:scale-105">
                Post Scholarship
            </button>
        </div>

    </form>
</div>

@endsection