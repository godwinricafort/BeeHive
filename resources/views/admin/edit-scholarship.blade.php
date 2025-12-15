@extends('layouts.admin')

@section('header')
    Edit Scholarship
@endsection

@section('content')

<div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md border border-gray-100">
    
    <form action="{{ route('admin.scholarships.update', $scholarship->id) }}" method="POST">
        @csrf
        @method('PUT') 

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-[#00171F] font-bold mb-2">Scholarship Title</label>
                <input type="text" name="title" value="{{ $scholarship->title }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" required>
            </div>
            <div>
                <label class="block text-[#00171F] font-bold mb-2">Organization</label>
                <input type="text" name="org" value="{{ $scholarship->org }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-[#00171F] font-bold mb-2">Amount</label>
                <input type="text" name="amount" value="{{ $scholarship->amount }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" required>
            </div>
            <div>
                <label class="block text-[#00171F] font-bold mb-2">Deadline</label>
                <input type="date" name="deadline" value="{{ $scholarship->deadline }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            
            <div class="relative" id="study-dropdown-container">
                <label class="block text-[#00171F] font-bold mb-2">Field of Study (Select Multiple)</label>
                
                <button type="button" onclick="toggleDropdown()" class="w-full bg-white border border-gray-300 rounded px-3 py-2 text-left focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] flex justify-between items-center transition">
                    <span id="study-display-text" class="text-gray-700 truncate">Select Fields...</span>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div id="study-dropdown-menu" class="hidden absolute z-10 w-full bg-white border border-gray-200 rounded shadow-lg mt-1 max-h-60 overflow-y-auto">
                    @php
                        // Convert comma-separated string back to array for checking boxes
                        $currentStudies = explode(',', $scholarship->study);
                        $currentStudies = array_map('trim', $currentStudies); // Remove whitespace
                        
                        $options = [
                            'All Fields', 
                            'Engineering', 
                            'Technology', 
                            'Business', 
                            'Medicine', 
                            'Law', 
                            'Education', 
                            'Arts', 
                        ];
                    @endphp

                    @foreach($options as $option)
                    <label class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer">
                        <input type="checkbox" 
                               value="{{ $option }}" 
                               class="study-checkbox form-checkbox h-4 w-4 text-[#007EA7] border-gray-300 rounded focus:ring-[#007EA7]"
                               {{ in_array($option, $currentStudies) ? 'checked' : '' }}
                               onchange="handleCheckboxChange(this)">
                        <span class="ml-2 text-[#00171F]">{{ $option }}</span>
                    </label>
                    @endforeach
                </div>

                <input type="hidden" name="study" id="study-real-input" value="{{ $scholarship->study }}">
            </div>

            <div>
                <label class="block text-[#00171F] font-bold mb-2">Min. GWA</label>
                <input type="number" step="0.01" name="gwa" value="{{ $scholarship->gwa }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" required>
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-[#00171F] font-bold mb-2">Description</label>
            <textarea name="description" rows="5" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition">{{ $scholarship->description }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-[#00171F] text-sm font-bold mb-2">Eligibility Criteria</label>
            <textarea name="criteria" rows="4" class="shadow-sm appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" placeholder="• Must be a 3rd year student...&#10;• Must be a Filipino citizen...">{{ old('criteria', $scholarship->criteria ?? '') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-[#00171F] text-sm font-bold mb-2">Scholarship Benefits</label>
            <textarea name="benefits" rows="4" class="shadow-sm appearance-none border border-gray-300 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:border-[#007EA7] focus:ring-1 focus:ring-[#007EA7] transition" placeholder="• Tuition fee coverage...&#10;• Monthly stipend...">{{ old('benefits', $scholarship->benefits ?? '') }}</textarea>
        </div>

        <div class="flex justify-end gap-4 border-t border-gray-200 pt-6">
            <a href="{{ route('admin.scholarships') }}" class="px-6 py-2 rounded text-[#00171F] font-bold hover:bg-gray-100 transition border border-transparent hover:border-gray-300">Cancel</a>
            <button type="submit" class="bg-[#007EA7] hover:bg-[#003459] text-white font-bold py-2 px-8 rounded shadow-lg transition transform hover:scale-105">
                Update Scholarship
            </button>
        </div>
    </form>
</div>

<script>
    function toggleDropdown() {
        const menu = document.getElementById('study-dropdown-menu');
        menu.classList.toggle('hidden');
    }

    // NEW: Handle Logic for "All Fields"
    function handleCheckboxChange(checkbox) {
        const allCheckboxes = document.querySelectorAll('.study-checkbox');
        const allOptionCheckbox = Array.from(allCheckboxes).find(cb => cb.value === 'All Fields');

        if (checkbox.value === 'All Fields') {
            // If "All Fields" is clicked, force all others to match its state
            allCheckboxes.forEach(cb => {
                cb.checked = checkbox.checked;
            });
        } else {
            // If a specific field is unchecked, uncheck "All Fields" automatically
            if (!checkbox.checked && allOptionCheckbox) {
                allOptionCheckbox.checked = false;
            }
        }
        
        // Update the UI text and hidden input
        updateStudySelection();
    }

    function updateStudySelection() {
        const checkboxes = document.querySelectorAll('.study-checkbox:checked');
        const selectedValues = Array.from(checkboxes).map(cb => cb.value);
        
        // 1. Update the display text on the button
        const displayText = document.getElementById('study-display-text');
        if (selectedValues.length === 0) {
            displayText.textContent = "Select Fields...";
        } else if (selectedValues.length <= 2) {
            displayText.textContent = selectedValues.join(', ');
        } else {
            displayText.textContent = selectedValues.length + " fields selected";
        }

        // 2. Update the hidden input value (Joined by comma)
        document.getElementById('study-real-input').value = selectedValues.join(', ');
    }

    // Initialize display text on load
    document.addEventListener('DOMContentLoaded', function() {
        updateStudySelection();

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const container = document.getElementById('study-dropdown-container');
            const menu = document.getElementById('study-dropdown-menu');
            if (!container.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    });
</script>

@endsection