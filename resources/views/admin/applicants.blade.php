@extends('layouts.admin')

@section('header')
    <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Applicants for {{ $scholarship->title }}
        </h2>
        <p class="text-sm text-gray-500 mt-1">Manage and evaluate student applications.</p>
    </div>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">

    {{-- DUPLICATE MESSAGE BLOCK REMOVED --}}

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Applied</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($scholarship->users as $applicant)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-gray-900">{{ $applicant->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $applicant->email }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $applicant->pivot->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $status = $applicant->pivot->status;
                            $color = match($status) {
                                'Accepted' => 'bg-green-100 text-green-800',
                                'Rejected' => 'bg-red-100 text-red-800',
                                'For Evaluation' => 'bg-blue-100 text-blue-800',
                                'Interview' => 'bg-purple-100 text-purple-800',
                                default => 'bg-yellow-100 text-yellow-800',
                            };
                        @endphp
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                            {{ $status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <form action="{{ route('admin.scholarships.updateStatus', [$scholarship->id, $applicant->id]) }}" method="POST">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="block w-full pl-3 pr-10 py-1 text-sm border-gray-300 focus:outline-none focus:ring-[#007EA7] focus:border-[#007EA7] rounded-md cursor-pointer hover:bg-gray-50 border">
                                <option value="Pending" {{ $status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="For Evaluation" {{ $status == 'For Evaluation' ? 'selected' : '' }}>For Evaluation</option>
                                <option value="Interview" {{ $status == 'Interview' ? 'selected' : '' }}>Interview</option>
                                <option value="Accepted" {{ $status == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="Rejected" {{ $status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                        No applicants found for this scholarship.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 flex justify-end pb-10">
    <a href="{{ route('admin.scholarships') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Back to Scholarships
    </a>
</div>

@endsection
