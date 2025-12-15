@extends('layouts.app') 

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p class="font-bold">Success!</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p class="font-bold">Error</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-[#003459] rounded-lg shadow-lg p-6 mb-8 text-white flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold">Welcome, {{ Auth::user()->name }}!</h2>
            <p class="opacity-90 mt-1">Here are the latest scholarship opportunities available for you.</p>
        </div>
        <div class="hidden md:block">
            <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div class="flex overflow-x-auto space-x-3 pb-2 scrollbar-hide w-full md:w-auto">
            <a href="{{ route('home') }}" class="px-5 py-2 rounded-full text-sm font-medium border transition whitespace-nowrap {{ !request('category') ? 'bg-[#007EA7] text-white border-[#007EA7] shadow-md' : 'bg-white text-[#00171F] border-gray-300 hover:bg-gray-50' }}">All</a>
            <a href="{{ route('home', ['category' => 'Engineering']) }}" class="px-5 py-2 rounded-full text-sm font-medium border transition whitespace-nowrap {{ request('category') == 'Engineering' ? 'bg-[#007EA7] text-white border-[#007EA7] shadow-md' : 'bg-white text-[#00171F] border-gray-300 hover:bg-gray-50' }}">Engineering</a>
            <a href="{{ route('home', ['category' => 'Technology']) }}" class="px-5 py-2 rounded-full text-sm font-medium border transition whitespace-nowrap {{ request('category') == 'Technology' ? 'bg-[#007EA7] text-white border-[#007EA7] shadow-md' : 'bg-white text-[#00171F] border-gray-300 hover:bg-gray-50' }}">Technology</a>
            <a href="{{ route('home', ['category' => 'Business']) }}" class="px-5 py-2 rounded-full text-sm font-medium border transition whitespace-nowrap {{ request('category') == 'Business' ? 'bg-[#007EA7] text-white border-[#007EA7] shadow-md' : 'bg-white text-[#00171F] border-gray-300 hover:bg-gray-50' }}">Business</a>
            <a href="{{ route('home', ['category' => 'Medicine']) }}" class="px-5 py-2 rounded-full text-sm font-medium border transition whitespace-nowrap {{ request('category') == 'Medicine' ? 'bg-[#007EA7] text-white border-[#007EA7] shadow-md' : 'bg-white text-[#00171F] border-gray-300 hover:bg-gray-50' }}">Medicine</a>
            <a href="{{ route('home', ['category' => 'Law']) }}" class="px-5 py-2 rounded-full text-sm font-medium border transition whitespace-nowrap {{ request('category') == 'Law' ? 'bg-[#007EA7] text-white border-[#007EA7] shadow-md' : 'bg-white text-[#00171F] border-gray-300 hover:bg-gray-50' }}">Law</a>
            <a href="{{ route('home', ['category' => 'Education']) }}" class="px-5 py-2 rounded-full text-sm font-medium border transition whitespace-nowrap {{ request('category') == 'Education' ? 'bg-[#007EA7] text-white border-[#007EA7] shadow-md' : 'bg-white text-[#00171F] border-gray-300 hover:bg-gray-50' }}">Education</a>
            <a href="{{ route('home', ['category' => 'Arts']) }}" class="px-5 py-2 rounded-full text-sm font-medium border transition whitespace-nowrap {{ request('category') == 'Arts' ? 'bg-[#007EA7] text-white border-[#007EA7] shadow-md' : 'bg-white text-[#00171F] border-gray-300 hover:bg-gray-50' }}">Arts</a>
        </div>

        <div class="flex bg-white rounded-lg shadow-sm border border-gray-200 p-1">
            <button onclick="setView('grid')" id="gridBtn" class="p-2 rounded hover:bg-gray-100 text-[#007EA7] transition" title="Grid View">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            </button>
            <button onclick="setView('list')" id="listBtn" class="p-2 rounded hover:bg-gray-100 text-[#007EA7] transition" title="List View">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>
    </div>

    @if($scholarships->isEmpty())
        <div class="text-center py-16 bg-white rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-lg font-medium text-[#00171F]">No scholarships found.</h3>
            <p class="text-gray-500 mt-2">Try selecting a different category or check back later.</p>
            @if(request('category'))
                <a href="{{ route('home') }}" class="inline-block mt-4 text-[#007EA7] font-bold hover:underline">View All Scholarships</a>
            @endif
        </div>
    @else
        
        <div id="gridView" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($scholarships as $scholarship)
            @php
                // Logic to remove 'All Fields'
                $rawStudies = array_map('trim', explode(',', $scholarship->study));
                $filteredStudies = array_diff($rawStudies, ['All Fields']);
                $displayStudy = empty($filteredStudies) ? 'All Fields' : implode(', ', $filteredStudies);
            @endphp

            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-[#00A7E1] border-opacity-50 hover:border-[#007EA7] hover:border-opacity-100 overflow-hidden flex flex-col h-full">
                
                <div class="p-5 border-b border-gray-100 bg-gray-50 relative">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs font-bold text-[#007EA7] uppercase tracking-wide bg-[#00A7E1] bg-opacity-10 px-2 py-1 rounded-full">
                                {{ $scholarship->org }}
                            </span>
                            <h3 class="mt-2 text-lg font-bold text-[#00171F] leading-tight">
                                {{ $scholarship->title }}
                            </h3>
                        </div>
                        
                        <div class="flex flex-col items-end gap-2">
                            <div class="bg-[#00A7E1] text-white font-bold px-3 py-1 rounded-lg text-sm whitespace-nowrap">
                                {{ $scholarship->amount }}
                            </div>

                            <form action="{{ route('student.bookmark', $scholarship->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="focus:outline-none transition transform hover:scale-110 p-1" title="Bookmark this scholarship">
                                    @if(in_array($scholarship->id, $bookmarked_scholarships))
                                        <svg class="w-6 h-6 text-[#007EA7]" fill="currentColor" viewBox="0 0 24 24"><path d="M5 3a2 2 0 00-2 2v14l9-4.25L21 19V5a2 2 0 00-2-2H5z"></path></svg>
                                    @else
                                        <svg class="w-6 h-6 text-gray-400 hover:text-[#007EA7]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="p-5 flex-grow">
                    <div class="space-y-3">
                        <div class="flex items-center text-sm text-gray-600">
                            <span class="font-semibold w-24 text-[#007EA7]">Field:</span> {{ $displayStudy }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <span class="font-semibold w-24 text-[#007EA7]">Min. GWA:</span> {{ $scholarship->gwa }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <span class="font-semibold w-24 text-red-500">Deadline:</span> 
                            <span class="text-red-600 font-medium">{{ \Carbon\Carbon::parse($scholarship->deadline)->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-5 border-t border-gray-100 bg-gray-50 flex gap-3">
                    <a href="{{ route('scholarship.show', $scholarship->id) }}" 
                       class="flex-1 block text-center bg-white border border-gray-300 text-[#00171F] font-bold py-2 px-4 rounded-lg hover:bg-gray-50 transition text-sm">
                        Details
                    </a>
                    @if(in_array($scholarship->id, $applied_scholarships))
                        <button disabled class="flex-1 bg-gray-300 text-white font-bold py-2 px-4 rounded-lg cursor-not-allowed text-sm">
                            Applied
                        </button>
                    @else
                        <form action="{{ route('student.apply', $scholarship->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" onclick="return confirm('Apply for {{ $scholarship->title }}?')" 
                                class="w-full bg-[#007EA7] text-white font-bold py-2 px-4 rounded-lg hover:bg-[#003459] transition shadow-md text-sm">
                                Apply Now
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div id="listView" class="hidden space-y-4">
            @foreach($scholarships as $scholarship)
            @php
                $rawStudies = array_map('trim', explode(',', $scholarship->study));
                $filteredStudies = array_diff($rawStudies, ['All Fields']);
                $displayStudy = empty($filteredStudies) ? 'All Fields' : implode(', ', $filteredStudies);
            @endphp

            <div class="block bg-white rounded-lg shadow-sm border border-[#00A7E1] border-opacity-50 hover:shadow-md hover:border-[#007EA7] hover:border-opacity-100 transition duration-200 p-4 group relative">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    
                    <div class="flex-grow">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-bold text-[#007EA7] uppercase tracking-wide bg-[#00A7E1] bg-opacity-10 px-2 py-0.5 rounded-full">
                                {{ $scholarship->org }}
                            </span>
                        </div>
                        <a href="{{ route('scholarship.show', $scholarship->id) }}" class="text-lg font-bold text-[#00171F] group-hover:text-[#007EA7] transition">
                            {{ $scholarship->title }}
                        </a>
                        <p class="text-sm text-gray-500 mt-1">
                            <span class="font-medium text-[#007EA7]">Field of Study:</span> {{ $displayStudy }}
                        </p>
                    </div>

                    <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                        <div class="text-right">
                            <span class="block font-bold text-[#00171F] text-lg">{{ $scholarship->amount }}</span>
                            <span class="text-xs text-red-500 font-medium">Due {{ \Carbon\Carbon::parse($scholarship->deadline)->format('M d') }}</span>
                        </div>
                        
                        <form action="{{ route('student.bookmark', $scholarship->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="focus:outline-none p-2 rounded-full hover:bg-gray-100 transition" title="Bookmark">
                                @if(in_array($scholarship->id, $bookmarked_scholarships))
                                    <svg class="w-6 h-6 text-[#007EA7]" fill="currentColor" viewBox="0 0 24 24"><path d="M5 3a2 2 0 00-2 2v14l9-4.25L21 19V5a2 2 0 00-2-2H5z"></path></svg>
                                @else
                                    <svg class="w-6 h-6 text-gray-400 group-hover:text-[#007EA7]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                @endif
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const currentView = localStorage.getItem('scholarshipView') || 'grid';
        setView(currentView);
    });

    function setView(view) {
        localStorage.setItem('scholarshipView', view);

        const gridView = document.getElementById('gridView');
        const listView = document.getElementById('listView');
        const gridBtn = document.getElementById('gridBtn');
        const listBtn = document.getElementById('listBtn');

        if (!gridView || !listView) return;

        if (view === 'list') {
            gridView.classList.add('hidden');
            listView.classList.remove('hidden');
            listBtn.classList.add('bg-[#007EA7]', 'text-white');
            listBtn.classList.remove('text-[#007EA7]', 'hover:bg-gray-100');
            gridBtn.classList.remove('bg-[#007EA7]', 'text-white');
            gridBtn.classList.add('text-[#007EA7]', 'hover:bg-gray-100');
        } else {
            listView.classList.add('hidden');
            gridView.classList.remove('hidden');
            gridBtn.classList.add('bg-[#007EA7]', 'text-white');
            gridBtn.classList.remove('text-[#007EA7]', 'hover:bg-gray-100');
            listBtn.classList.remove('bg-[#007EA7]', 'text-white');
            listBtn.classList.add('text-[#007EA7]', 'hover:bg-gray-100');
        }
    }
</script>

@endsection