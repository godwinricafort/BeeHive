@extends('layouts.admin')

@section('header')
    Student Registrations
@endsection

@section('content')

    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-[#00171F] flex items-center">
                <span class="bg-[#00A7E1] w-3 h-3 rounded-full mr-2"></span>
                Verified Students
            </h3>

            @if(request('sort_name') || request('sort_email') || request('sort_joined'))
                <a href="{{ route('admin.registrations') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-[#00171F] font-bold py-1 px-3 rounded shadow-sm transition flex items-center text-xs">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    Clear Filters
                </a>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-200">
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-[#003459] text-white">
                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider">
                            <div class="flex items-center justify-between">
                                <span>Name</span>
                                <form action="{{ route('admin.registrations') }}" method="GET" class="ml-2">
                                    @php 
                                        $stack = collect(explode(',', request('sort_stack')))->reject(fn($s) => $s == 'name' || empty($s))->prepend('name')->join(','); 
                                    @endphp
                                    <input type="hidden" name="sort_stack" value="{{ $stack }}">

                                    <select name="sort_name" onchange="this.form.submit()" class="text-xs border-none bg-transparent focus:ring-0 cursor-pointer text-gray-300 hover:text-white font-normal">
                                        <option value="" class="text-black">Sort</option>
                                        <option value="name_asc" {{ request('sort_name') == 'name_asc' ? 'selected' : '' }} class="text-black">A-Z</option>
                                        <option value="name_desc" {{ request('sort_name') == 'name_desc' ? 'selected' : '' }} class="text-black">Z-A</option>
                                    </select>
                                    @if(request('sort_email')) <input type="hidden" name="sort_email" value="{{ request('sort_email') }}"> @endif
                                    @if(request('sort_joined')) <input type="hidden" name="sort_joined" value="{{ request('sort_joined') }}"> @endif
                                </form>
                            </div>
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider">
                            <div class="flex items-center justify-between">
                                <span>Email</span>
                                <form action="{{ route('admin.registrations') }}" method="GET" class="ml-2">
                                    @php 
                                        $stack = collect(explode(',', request('sort_stack')))->reject(fn($s) => $s == 'email' || empty($s))->prepend('email')->join(','); 
                                    @endphp
                                    <input type="hidden" name="sort_stack" value="{{ $stack }}">

                                    <select name="sort_email" onchange="this.form.submit()" class="text-xs border-none bg-transparent focus:ring-0 cursor-pointer text-gray-300 hover:text-white font-normal">
                                        <option value="" class="text-black">Sort</option>
                                        <option value="school_asc" {{ request('sort_email') == 'school_asc' ? 'selected' : '' }} class="text-black">School Domains (A-Z)</option>
                                        <option value="school_desc" {{ request('sort_email') == 'school_desc' ? 'selected' : '' }} class="text-black">School Domains (Z-A)</option>
                                    </select>
                                    
                                    @if(request('sort_name')) <input type="hidden" name="sort_name" value="{{ request('sort_name') }}"> @endif
                                    @if(request('sort_joined')) <input type="hidden" name="sort_joined" value="{{ request('sort_joined') }}"> @endif
                                </form>
                            </div>
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider">
                            <div class="flex items-center justify-between">
                                <span>Date Joined</span>
                                <form action="{{ route('admin.registrations') }}" method="GET" class="ml-2">
                                    @php 
                                        $stack = collect(explode(',', request('sort_stack')))->reject(fn($s) => $s == 'joined' || empty($s))->prepend('joined')->join(','); 
                                    @endphp
                                    <input type="hidden" name="sort_stack" value="{{ $stack }}">

                                    <select name="sort_joined" onchange="this.form.submit()" class="text-xs border-none bg-transparent focus:ring-0 cursor-pointer text-gray-300 hover:text-white font-normal">
                                        <option value="" class="text-black">Sort</option>
                                        <option value="date_newest" {{ request('sort_joined') == 'date_newest' ? 'selected' : '' }} class="text-black">Newest</option>
                                        <option value="date_oldest" {{ request('sort_joined') == 'date_oldest' ? 'selected' : '' }} class="text-black">Oldest</option>
                                    </select>
                                    @if(request('sort_name')) <input type="hidden" name="sort_name" value="{{ request('sort_name') }}"> @endif
                                    @if(request('sort_email')) <input type="hidden" name="sort_email" value="{{ request('sort_email') }}"> @endif
                                </form>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($verified_students as $student)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-4 border-b border-gray-200 text-sm font-bold text-[#00171F]">
                            {{ $student->name }}
                        </td>
                        <td class="px-5 py-4 border-b border-gray-200 text-sm text-gray-600">
                            {{ $student->email }}
                        </td>
                        <td class="px-5 py-4 border-b border-gray-200 text-sm text-gray-600">
                            {{ $student->created_at->format('M d, Y') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if($verified_students->isEmpty())
                <div class="p-6 text-center text-gray-400 text-sm">No verified students yet.</div>
            @endif
        </div>
    </div>

    <div>
        <h3 class="text-xl font-bold text-[#00171F] mb-4 flex items-center">
            <span class="bg-yellow-500 w-3 h-3 rounded-full mr-2"></span>
            To Be Verified
            <span class="ml-2 text-sm font-normal text-gray-500">({{ $pending_students->count() }} pending)</span>
        </h3>

        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-yellow-200">
            @if($pending_students->isEmpty())
                <div class="p-6 text-center text-gray-500">All clear! No students are waiting for verification.</div>
            @else
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr class="bg-yellow-50 text-yellow-900 border-b border-yellow-200">
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider">Name</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider">Email</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider">Date Registered</th>
                            <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wider">Proof</th>
                            <th class="px-5 py-3 text-center text-xs font-bold uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pending_students as $student)
                        <tr class="hover:bg-yellow-50 transition">
                            <td class="px-5 py-4 border-b border-gray-200 text-sm font-bold text-[#00171F]">{{ $student->name }}</td>
                            <td class="px-5 py-4 border-b border-gray-200 text-sm text-gray-600">
                                {{ $student->email }}
                                @if(str_contains($student->email, 'batstate-u.edu.ph'))
                                    <span class="block text-xs text-[#007EA7] mt-1 font-bold">(School Email - System Check Failed)</span>
                                @else
                                    <span class="block text-xs text-red-500 mt-1 font-semibold">(Personal Email)</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 border-b border-gray-200 text-sm text-gray-600">{{ $student->created_at->format('M d, Y') }}</td>
                            
                            <td class="px-5 py-4 border-b border-gray-200 text-sm text-center">
                            @if($student->id_proof_path)
                                <button 
                                    type="button"
                                    data-name="{{ $student->name }}"
                                    data-email="{{ $student->email }}"
                                    data-image="{{ asset('storage/' . $student->id_proof_path) }}"
                                    data-approve="{{ route('admin.registrations.approve', $student->id) }}"
                                    data-reject="{{ route('admin.registrations.reject', $student->id) }}"
                                    onclick="openModal(this)"
                                    class="bg-white border border-[#007EA7] text-[#007EA7] hover:bg-gray-50 px-3 py-1 rounded-md text-xs font-bold transition inline-flex items-center shadow-sm">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View ID
                                </button>
                            @else
                                <span class="bg-gray-100 text-gray-400 px-3 py-1 rounded-md text-xs font-bold cursor-not-allowed">No ID</span>
                            @endif
                        </td>

                            <td class="px-5 py-4 border-b border-gray-200 text-sm text-center">
                                <div class="flex justify-center gap-2">
                                    <form action="{{ route('admin.registrations.approve', $student->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-bold shadow transition">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.registrations.reject', $student->id) }}" method="POST" onsubmit="return confirm('Reject this student?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold shadow transition">Reject</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div id="idModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeModal()"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-[#003459]">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg leading-6 font-bold text-[#00171F]" id="modalStudentName">Student Name</h3>
                            <p class="text-sm text-gray-500" id="modalStudentEmail">email@example.com</p>
                        </div>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="mt-2 bg-gray-50 rounded-lg p-2 flex justify-center border border-gray-200">
                        <img id="modalProofImage" src="" alt="ID Proof" class="max-h-[60vh] object-contain rounded">
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2 border-t border-gray-100">
                    <form id="modalApproveForm" method="POST">
                        @csrf
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition">
                            Approve
                        </button>
                    </form>

                    <form id="modalRejectForm" method="POST" onsubmit="return confirm('Are you sure you want to REJECT this student?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="mt-3 w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition">
                            Reject
                        </button>
                    </form>
                    
                    <button type="button" onclick="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal(button) {
            const name = button.getAttribute('data-name');
            const email = button.getAttribute('data-email');
            const imgSrc = button.getAttribute('data-image');
            const approveUrl = button.getAttribute('data-approve');
            const rejectUrl = button.getAttribute('data-reject');

            document.getElementById('modalStudentName').textContent = name;
            document.getElementById('modalStudentEmail').textContent = email;
            document.getElementById('modalProofImage').src = imgSrc;
            
            document.getElementById('modalApproveForm').action = approveUrl;
            document.getElementById('modalRejectForm').action = rejectUrl;

            document.getElementById('idModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('idModal').classList.add('hidden');
        }
    </script>

@endsection