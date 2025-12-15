<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Beehive</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased text-[#00171F]">

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-[#00171F] text-white flex flex-col flex-shrink-0 transition-all duration-300">
            
            <div class="h-16 flex items-center justify-center bg-[#003459] shadow-md border-b border-[#00171F]">
                <span class="text-xl font-bold text-[#00A7E1] tracking-wider">BEEHIVE ADMIN</span>
            </div>

            <nav class="flex-1 px-2 py-4 space-y-2 overflow-y-auto">

                <a href="{{ route('admin.scholarships') }}" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors 
                   {{ request()->routeIs('admin.scholarships*') 
                      ? 'bg-[#007EA7] text-white shadow-lg'  /* Active: Cerulean */
                      : 'text-gray-400 hover:bg-[#003459] hover:text-white' /* Inactive Hover: Deep Space Blue */
                   }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    Scholarships
                </a>

                <a href="{{ route('admin.registrations') }}" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors 
                   {{ request()->routeIs('admin.registrations') 
                      ? 'bg-[#007EA7] text-white shadow-lg' 
                      : 'text-gray-400 hover:bg-[#003459] hover:text-white' 
                   }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Student Registrations
                </a>

            </nav>

            <div class="p-4 border-t border-[#003459]">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-gray-400 hover:text-[#00A7E1] transition">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-[#00171F]">
                    @yield('header') 
                </h2>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">Admin Mode</span>
                    <div class="h-8 w-8 rounded-full bg-[#00A7E1] flex items-center justify-center text-white font-bold text-xs shadow-sm">A</div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

    </div>

</body>
</html>