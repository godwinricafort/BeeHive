@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        {{-- Header: Deep Space Blue --}}
        <h1 class="text-2xl font-bold text-[#003459]">Bookmarked Scholarships</h1>
        <p class="text-gray-600">Your saved opportunities.</p>
    </div>

    @if($scholarships->isEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            {{-- Icon: Cerulean with Opacity --}}
            <svg class="w-16 h-16 text-[#007EA7] opacity-50 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
            <h3 class="text-lg font-medium text-[#00171F]">No bookmarks yet.</h3>
            {{-- Link: Cerulean --}}
            <a href="{{ route('home') }}" class="mt-4 inline-block text-[#007EA7] font-bold hover:text-[#003459] hover:underline transition">Browse Scholarships</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($scholarships as $scholarship)
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-[#00A7E1] border-opacity-50 hover:border-[#007EA7] overflow-hidden flex flex-col h-full">

                <div class="p-5 border-b border-gray-100 bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div>
                            {{-- Org Badge: Fresh Sky Tint --}}
                            <span class="text-xs font-bold text-[#007EA7] uppercase tracking-wide bg-[#e0f7fa] px-2 py-1 rounded-full">
                                {{ $scholarship->org }}
                            </span>
                            <h3 class="mt-2 text-lg font-bold text-[#00171F] leading-tight">{{ $scholarship->title }}</h3>
                        </div>

                        <div class="flex flex-col items-end gap-2">
                            {{-- Amount Badge: Fresh Sky --}}
                            <div class="bg-[#00A7E1] text-white font-bold px-3 py-1 rounded-lg text-sm whitespace-nowrap">{{ $scholarship->amount }}</div>

                            <form action="{{ route('student.bookmark', $scholarship->id) }}" method="POST">
                                @csrf
                                {{-- Remove Icon: Cerulean to Red on Hover --}}
                                <button type="submit" class="text-[#007EA7] hover:text-red-500 transition transform hover:scale-110" title="Remove Bookmark">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M5 3a2 2 0 00-2 2v14l9-4.25L21 19V5a2 2 0 00-2-2H5z"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="p-5 flex-grow">
                    <div class="space-y-3">
                        <div class="flex items-center text-sm text-gray-600">
                            <span class="font-semibold w-24 text-[#007EA7]">Field:</span> {{ str_replace('All Fields, ', '', $scholarship->study) }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <span class="font-semibold w-24 text-[#007EA7]">Deadline:</span>
                            <span class="text-red-600 font-medium">{{ \Carbon\Carbon::parse($scholarship->deadline)->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-5 border-t border-gray-100 bg-gray-50 flex gap-3">
                    {{-- Details Button: White with Cerulean Hover --}}
                    <a href="{{ route('scholarship.show', $scholarship->id) }}" class="flex-1 block text-center bg-white border border-gray-300 text-[#00171F] font-bold py-2 px-4 rounded-lg hover:border-[#007EA7] hover:text-[#007EA7] transition text-sm">
                        Details
                    </a>

                    @if(in_array($scholarship->id, $applied_scholarships))
                        <button disabled class="flex-1 bg-gray-300 text-white font-bold py-2 px-4 rounded-lg cursor-not-allowed text-sm">Applied</button>
                    @else
                        <form action="{{ route('student.apply', $scholarship->id) }}" method="POST" class="flex-1">
                            @csrf
                            {{-- Apply Button: Cerulean --}}
                            <button type="submit" onclick="return confirm('Apply?')" class="w-full bg-[#007EA7] text-white font-bold py-2 px-4 rounded-lg hover:bg-[#003459] transition text-sm shadow-md">
                                Apply Now
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
