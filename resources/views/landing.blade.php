<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edu-Aksyon</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#003459] m-0 p-0">

    {{-- Main Container --}}
    <div class="relative w-full">

        {{-- THE IMAGE --}}
        <img src="{{ asset('images/landing_page.png') }}" alt="Welcome" class="w-full h-auto block">

        {{-- INVISIBLE LINKS (No hover effects) --}}

        {{-- 1. "FIND SCHOLARSHIPS NOW" --}}
        <a href="{{ route('login') }}"
           class="absolute z-10 top-[71%] left-[6%] w-[24%] h-[8%] cursor-pointer">
        </a>

        {{-- 2. "LOGIN" --}}
        <a href="{{ route('login') }}"
           class="absolute z-10 top-[6%] right-[19%] w-[9%] h-[6%] cursor-pointer">
        </a>

        {{-- 3. "SIGN UP" --}}
        <a href="{{ route('register') }}"
           class="absolute z-10 top-[6%] right-[8%] w-[9%] h-[6%] cursor-pointer">
        </a>

    </div>

</body>
</html>
