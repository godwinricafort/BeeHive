@extends('layouts.app')

@section('content')

{{-- HEADER SECTION: Deep Space Blue Background --}}
<div class="bg-[#003459] text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="inline-flex items-center text-gray-300 hover:text-white mb-6 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Browse
        </a>

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                {{-- BADGE: Cerulean --}}
                <span class="bg-[#007EA7] text-white text-xs font-bold uppercase px-2 py-1 rounded shadow-sm">
                    {{ $scholarship->org }}
                </span>
                <h1 class="text-3xl font-bold mt-2 text-white">{{ $scholarship->title }}</h1>
                <div class="flex items-center mt-4 space-x-6 text-sm text-gray-200">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $scholarship->amount }}
                    </span>
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        {{ $applicantCount }} Applicants
                    </span>
                </div>
            </div>

            {{-- DEADLINE BOX: Darker Blue Transparent --}}
            <div class="mt-6 md:mt-0 text-center bg-[#00171F] bg-opacity-40 rounded-lg p-4 backdrop-blur-sm border border-[#007EA7] border-opacity-50">
                <p class="text-gray-300 text-xs uppercase tracking-wide">Deadline</p>
                <p class="text-xl font-bold mt-1 text-white">{{ \Carbon\Carbon::parse($scholarship->deadline)->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-8">

            {{-- DESCRIPTION SECTION --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-lg font-bold text-[#00171F] mb-4">About This Scholarship</h3>
                <div class="text-gray-600 leading-relaxed whitespace-pre-wrap">{!! nl2br(preg_replace("/(http[s]?:\/\/[a-zA-Z0-9.\-\/?&%=]+)/", '<a href="$1" target="_blank" class="text-[#007EA7] hover:underline font-bold break-all">$1</a>', e($scholarship->description))) !!}</div>
            </div>

            {{-- CRITERIA SECTION --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-lg font-bold text-[#00171F] mb-4">Eligibility Criteria</h3>
                <div class="text-gray-600 leading-relaxed whitespace-pre-wrap">{!! nl2br(preg_replace("/(http[s]?:\/\/[a-zA-Z0-9.\-\/?&%=]+)/", '<a href="$1" target="_blank" class="text-[#007EA7] hover:underline font-bold break-all">$1</a>', e($scholarship->criteria ?? 'No specific criteria provided.'))) !!}</div>
            </div>

            {{-- BENEFITS SECTION --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-lg font-bold text-[#00171F] mb-4">Scholarship Benefits</h3>
                <div class="text-gray-600 leading-relaxed whitespace-pre-wrap">{!! nl2br(preg_replace("/(http[s]?:\/\/[a-zA-Z0-9.\-\/?&%=]+)/", '<a href="$1" target="_blank" class="text-[#007EA7] hover:underline font-bold break-all">$1</a>', e($scholarship->benefits ?? 'No specific benefits listed.'))) !!}</div>
            </div>
        </div>

        <div class="space-y-6">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-[#00171F] font-bold mb-6">Quick Information</h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Award Amount</p>
                        <p class="text-lg font-bold text-green-600 mt-1">{{ $scholarship->amount }}</p>
                    </div>
                    <hr class="border-gray-100">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Field of Study</p>
                        <p class="font-medium text-gray-800 mt-1">{{ str_replace('All Fields, ', '', $scholarship->study) }}</p>
                    </div>
                    <hr class="border-gray-100">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">Minimum GPA</p>
                        <p class="font-medium text-gray-800 mt-1">{{ $scholarship->gwa }}</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-col gap-3">
                    @if($hasApplied)
                        <button disabled class="w-full block text-center bg-gray-100 text-gray-400 font-bold py-3 rounded-lg cursor-not-allowed">
                            Application Submitted
                        </button>
                    @else
                        <form action="{{ route('student.apply', $scholarship->id) }}" method="POST">
                            @csrf
                            {{-- APPLY BUTTON: Cerulean with Dark Blue Hover --}}
                            <button type="submit" onclick="return confirm('Confirm application?')" class="w-full block text-center bg-[#007EA7] hover:bg-[#003459] text-white font-bold py-3 rounded-lg shadow-md transition transform hover:-translate-y-0.5">
                                Apply Now
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('student.bookmark', $scholarship->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-white border border-gray-300 hover:border-[#007EA7] hover:bg-gray-50 text-[#00171F] font-bold py-3 px-4 rounded-lg transition">
                            @if($isBookmarked)
                                <svg class="w-5 h-5 text-[#007EA7]" fill="currentColor" viewBox="0 0 24 24"><path d="M5 3a2 2 0 00-2 2v14l9-4.25L21 19V5a2 2 0 00-2-2H5z"></path></svg>
                                <span>Saved</span>
                            @else
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                <span>Save</span>
                            @endif
                        </button>
                    </form>

                </div>
            </div>

            {{-- HELP SECTION: Fresh Sky Accents --}}
            <div class="bg-[#e0f7fa] rounded-xl border border-[#00A7E1] border-opacity-30 p-6">
                <h4 class="text-[#007EA7] font-bold text-sm">Need Help?</h4>
                <p class="text-[#003459] text-xs mt-2">
                    Contact the scholarship provider directly at <a href="#" class="underline hover:text-[#007EA7]">support@eduaksyon.edu</a>
                </p>
            </div>

        </div>
    </div>
</div>
@endsection
