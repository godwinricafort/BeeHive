@extends('layouts.admin')

@section('header')
    Manage Scholarships
@endsection

@section('content')

    <div class="mb-6 flex justify-between items-center">
        <p class="text-gray-600">Here are the scholarships currently listed on the platform.</p>

        <a href="{{ route('admin.scholarships.create') }}" class="bg-[#007EA7] hover:bg-[#003459] text-white font-bold py-2 px-4 rounded shadow-lg transition flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Scholarship
        </a>
    </div>

    <div class="flex gap-2">
        @if(request('sort') || request('status'))
            <a href="{{ route('admin.scholarships') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-[#00171F] font-bold py-2 px-4 rounded shadow-sm transition flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                Clear Filters
            </a>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden mt-4">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-[#00171F] bg-[#003459] text-left text-xs font-semibold text-white uppercase tracking-wider">
                        <div class="flex items-center justify-between">
                            <span>Title</span>
                            <form action="{{ route('admin.scholarships') }}" method="GET" class="ml-2">
                                @php $stack = collect(explode(',', request('sort_stack')))->reject(fn($s) => $s == 'title' || empty($s))->prepend('title')->join(','); @endphp
                                <input type="hidden" name="sort_stack" value="{{ $stack }}">

                                <select name="sort_title" onchange="this.form.submit()" class="text-xs border-none bg-transparent focus:ring-0 cursor-pointer text-gray-300 hover:text-white">
                                    <option value="" class="text-black">Sort</option>
                                    <option value="title_asc" {{ request('sort_title') == 'title_asc' ? 'selected' : '' }} class="text-black">A-Z</option>
                                    <option value="title_desc" {{ request('sort_title') == 'title_desc' ? 'selected' : '' }} class="text-black">Z-A</option>
                                </select>
                                @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                                @if(request('sort_amount')) <input type="hidden" name="sort_amount" value="{{ request('sort_amount') }}"> @endif
                                @if(request('sort_deadline')) <input type="hidden" name="sort_deadline" value="{{ request('sort_deadline') }}"> @endif
                            </form>
                        </div>
                    </th>

                    <th class="px-5 py-3 border-b-2 border-[#00171F] bg-[#003459] text-left text-xs font-semibold text-white uppercase tracking-wider">
                        <div class="flex items-center justify-between">
                            <span>Amount</span>
                            <form action="{{ route('admin.scholarships') }}" method="GET" class="ml-2">
                                @php $stack = collect(explode(',', request('sort_stack')))->reject(fn($s) => $s == 'amount' || empty($s))->prepend('amount')->join(','); @endphp
                                <input type="hidden" name="sort_stack" value="{{ $stack }}">

                                <select name="sort_amount" onchange="this.form.submit()" class="text-xs border-none bg-transparent focus:ring-0 cursor-pointer text-gray-300 hover:text-white">
                                    <option value="" class="text-black">Sort</option>
                                    <option value="amount_asc" {{ request('sort_amount') == 'amount_asc' ? 'selected' : '' }} class="text-black">Lowest</option>
                                    <option value="amount_desc" {{ request('sort_amount') == 'amount_desc' ? 'selected' : '' }} class="text-black">Highest</option>
                                </select>
                                @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                                @if(request('sort_title')) <input type="hidden" name="sort_title" value="{{ request('sort_title') }}"> @endif
                                @if(request('sort_deadline')) <input type="hidden" name="sort_deadline" value="{{ request('sort_deadline') }}"> @endif
                            </form>
                        </div>
                    </th>

                    <th class="px-5 py-3 border-b-2 border-[#00171F] bg-[#003459] text-left text-xs font-semibold text-white uppercase tracking-wider">
                        <div class="flex items-center justify-between">
                            <span>Deadline</span>
                            <form action="{{ route('admin.scholarships') }}" method="GET" class="ml-2">
                                @php $stack = collect(explode(',', request('sort_stack')))->reject(fn($s) => $s == 'deadline' || empty($s))->prepend('deadline')->join(','); @endphp
                                <input type="hidden" name="sort_stack" value="{{ $stack }}">

                                <select name="sort_deadline" onchange="this.form.submit()" class="text-xs border-none bg-transparent focus:ring-0 cursor-pointer text-gray-300 hover:text-white">
                                    <option value="" class="text-black">Sort</option>
                                    <option value="deadline_soonest" {{ request('sort_deadline') == 'deadline_soonest' ? 'selected' : '' }} class="text-black">Soonest</option>
                                    <option value="deadline_latest" {{ request('sort_deadline') == 'deadline_latest' ? 'selected' : '' }} class="text-black">Latest</option>
                                </select>
                                @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                                @if(request('sort_title')) <input type="hidden" name="sort_title" value="{{ request('sort_title') }}"> @endif
                                @if(request('sort_amount')) <input type="hidden" name="sort_amount" value="{{ request('sort_amount') }}"> @endif
                            </form>
                        </div>
                    </th>

                    <th class="px-5 py-3 border-b-2 border-[#00171F] bg-[#003459] text-left text-xs font-semibold text-white uppercase tracking-wider">
                        <div class="flex items-center justify-between">
                            <span>Status</span>
                            <form action="{{ route('admin.scholarships') }}" method="GET" class="ml-2">
                                <select name="status" onchange="this.form.submit()" class="text-xs border-none bg-transparent focus:ring-0 cursor-pointer text-gray-300 hover:text-white">
                                    <option value="" class="text-black">All</option>
                                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }} class="text-black">Active</option>
                                    <option value="Expired" {{ request('status') == 'Expired' ? 'selected' : '' }} class="text-black">Expired</option>
                                    <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }} class="text-black">Closed</option>
                                </select>
                                <input type="hidden" name="sort_stack" value="{{ request('sort_stack') }}">
                                @if(request('sort_title')) <input type="hidden" name="sort_title" value="{{ request('sort_title') }}"> @endif
                                @if(request('sort_amount')) <input type="hidden" name="sort_amount" value="{{ request('sort_amount') }}"> @endif
                                @if(request('sort_deadline')) <input type="hidden" name="sort_deadline" value="{{ request('sort_deadline') }}"> @endif
                            </form>
                        </div>
                    </th>

                    <th class="px-5 py-3 border-b-2 border-[#00171F] bg-[#003459] text-center text-xs font-semibold text-white uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($scholarships as $scholarship)
                <tr>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <div class="flex items-center">
                            <div class="ml-3">
                                <p class="text-[#00171F] whitespace-no-wrap font-bold">
                                    {{ $scholarship->title }}
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <p class="text-[#00171F] whitespace-no-wrap font-semibold">{{ $scholarship->amount }}</p>
                        <p class="text-gray-500 text-xs">{{ $scholarship->type }}</p>
                    </td>

                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <p class="text-[#00171F] whitespace-no-wrap">{{ $scholarship->deadline }}</p>
                    </td>

                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        @php
                            $isExpired = \Carbon\Carbon::parse($scholarship->deadline)->endOfDay()->isPast();
                        @endphp

                        @if(! $scholarship->is_active)
                            <span class="relative inline-block px-3 py-1 font-semibold text-red-900 leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 bg-red-200 opacity-50 rounded-full"></span>
                                <span class="relative">Closed</span>
                            </span>

                        @elseif($isExpired)
                            <span class="relative inline-block px-3 py-1 font-semibold text-orange-900 leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 bg-orange-200 opacity-50 rounded-full"></span>
                                <span class="relative">Expired</span>
                            </span>

                        @else
                            <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                <span aria-hidden="true" class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                                <span class="relative">Active</span>
                            </span>
                        @endif
                    </td>

                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                        <div class="flex items-center justify-center gap-2">

                            {{-- ADDED: Applicants Button --}}
                            <a href="{{ route('admin.scholarships.applicants', $scholarship->id) }}" class="bg-[#007EA7] text-white hover:bg-[#003459] px-3 py-1 rounded-md text-xs font-bold transition flex items-center shadow-sm">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                Applicants ({{ $scholarship->users->count() }})
                            </a>

                            <a href="{{ route('admin.scholarships.edit', $scholarship->id) }}" class="bg-[#00A7E1] bg-opacity-20 text-[#007EA7] hover:bg-opacity-30 px-3 py-1 rounded-md text-xs font-bold transition">
                                Edit
                            </a>

                            <form action="{{ route('admin.scholarships.destroy', $scholarship->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this scholarship?');">
                                @csrf
                                @method('DELETE') <button type="submit" class="bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1 rounded-md text-xs font-bold transition">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($scholarships->isEmpty())
            <div class="p-10 text-center">
                <div class="text-gray-400 mb-2">
                    <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <p class="text-gray-500 text-lg">No scholarships found.</p>
                <p class="text-gray-400 text-sm">Click "Add New Scholarship" to create one.</p>
            </div>
        @endif
    </div>

@endsection
