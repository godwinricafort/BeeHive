@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-6">
        {{-- Header: Deep Space Blue --}}
        <h1 class="text-2xl font-bold text-[#003459]">My Applications</h1>
        <p class="text-gray-600">Track the status of your scholarship applications.</p>
    </div>

    @if($applications->isEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            {{-- Icon: Light Cerulean --}}
            <svg class="w-16 h-16 text-[#007EA7] opacity-50 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <h3 class="text-lg font-medium text-[#00171F]">You haven't applied to any scholarships yet.</h3>
            {{-- Link: Cerulean with Dark Blue Hover --}}
            <a href="{{ route('home') }}" class="mt-4 inline-block text-[#007EA7] font-bold hover:text-[#003459] hover:underline transition">Browse Scholarships</a>
        </div>
    @else
        <div class="bg-white shadow-sm overflow-hidden border-b border-gray-200 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        {{-- Table Headers: Ink Black / Dark Gray --}}
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-[#00171F] uppercase tracking-wider">Scholarship</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-[#00171F] uppercase tracking-wider">Organization</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-[#00171F] uppercase tracking-wider">Date Applied</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-[#00171F] uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-[#00171F] uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($applications as $app)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-[#003459]">{{ $app->scholarship->title }}</div>
                            <div class="text-xs text-gray-500">{{ $app->scholarship->amount }}</div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{-- Org Badge: Fresh Sky Tint --}}
                            <span class="px-2 inline-flex text-xs leading-5 font-bold rounded-full bg-[#e0f7fa] text-[#007EA7]">
                                {{ $app->scholarship->org }}
                            </span>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $app->created_at->format('M d, Y') }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($app->status == 'Pending')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Pending Review
                                </span>
                            @elseif($app->status == 'Approved' || $app->status == 'Accepted')
                                {{-- Approved: Green/Teal mix for success --}}
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Approved
                                </span>
                            @elseif($app->status == 'Rejected')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Rejected
                                </span>
                            @elseif($app->status == 'For Evaluation')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    For Evaluation
                                </span>
                            @elseif($app->status == 'Interview')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    Interview
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                    {{ $app->status }}
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            {{-- Action Link: Cerulean --}}
                            <a href="{{ route('scholarship.show', $app->scholarship->id) }}" class="text-[#007EA7] hover:text-[#003459] font-bold hover:underline transition">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
