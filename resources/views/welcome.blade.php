<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EDU-AKSYON</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'fresh-sky': '#00A7E1',
                        'ink-black': '#00171F',
                        'deep-space': '#003459',
                        'cerulean': '#007EA7',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-deep-space flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-lg shadow-2xl w-96 border border-gray-200">
        <h2 class="text-2xl font-bold text-center text-ink-black mb-6">Welcome Back</h2>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="bg-[#e0f7fa] border border-fresh-sky text-cerulean px-4 py-3 rounded relative mb-4">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            {{-- Error Message (Kept slightly red for alert visibility, but softer) --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded relative mb-4">
                    <strong class="font-bold">Whoops!</strong>
                    <span class="block sm:inline">{{ $errors->first('email') }}</span>
                </div>
            @endif

            <div class="mb-4">
                <label class="block text-ink-black text-sm font-bold mb-2" for="email">
                    Email Address
                </label>
                <input name="email" value="{{ old('email') }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-cerulean @error('email') border-red-500 @enderror"
                    id="email" type="email" placeholder="name@example.com" required>
            </div>

            <div class="mb-6">
                <label class="block text-ink-black text-sm font-bold mb-2" for="password">
                    Password
                </label>
                <input name="password"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:ring-2 focus:ring-cerulean"
                    id="password" type="password" placeholder="******************" required>
            </div>

            <div class="flex items-center justify-between mb-4">
                {{-- Primary Sign In Button: CERULEAN --}}
                <button class="bg-cerulean hover:bg-deep-space text-white font-bold py-2 px-4 rounded w-full transition duration-200 shadow-md" type="submit">
                    Sign In
                </button>
            </div>
        </form>

        <div class="relative flex py-5 items-center">
            <div class="flex-grow border-t border-gray-300"></div>
            <span class="flex-shrink mx-4 text-gray-400 text-sm">Or continue with</span>
            <div class="flex-grow border-t border-gray-300"></div>
        </div>

        {{-- Google Button: FRESH SKY (Replaces Red) --}}
        <a href="{{ route('google.login') }}" class="flex items-center justify-center w-full bg-fresh-sky hover:bg-cerulean text-white font-bold py-2 px-4 rounded transition duration-200 shadow-md">
            <svg class="h-5 w-5 mr-2" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12.545,10.239v3.821h5.445c-0.712,2.315-2.647,3.972-5.445,3.972c-3.332,0-6.033-2.701-6.033-6.032s2.701-6.032,6.033-6.032c1.498,0,2.866,0.549,3.921,1.453l2.814-2.814C17.503,2.988,15.139,2,12.545,2C7.021,2,2.543,6.477,2.543,12s4.478,10,10.002,10c8.396,0,10.249-7.85,9.426-11.748L12.545,10.239z"/>
            </svg>
            Login with Google
        </a>

        <p class="text-center text-gray-500 text-xs mt-6">
            Don't have an account? <a href="{{ route('register') }}" class="text-cerulean hover:text-deep-space font-bold">Sign up</a>
        </p>
    </div>

</body>
</html>
