<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - EDU-AKSYON</title>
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
<body class="bg-deep-space flex items-center justify-center min-h-screen py-10">

    <div class="bg-white p-8 rounded-lg shadow-2xl w-96 border border-gray-200">
        <h2 class="text-2xl font-bold text-center text-ink-black mb-6">Create Account</h2>

        <form action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-ink-black text-sm font-bold mb-2" for="name">Full Name</label>
                <input name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-cerulean"
                    type="text" placeholder="Juan Dela Cruz" required>
                @error('name') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-ink-black text-sm font-bold mb-2" for="email">Email Address</label>
                <input name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-cerulean"
                    type="email" placeholder="name@example.com" required>
                @error('email') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-ink-black text-sm font-bold mb-2" for="password">Password</label>
                <input name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-cerulean"
                    type="password" placeholder="********" required>
                @error('password') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-ink-black text-sm font-bold mb-2" for="password_confirmation">Confirm Password</label>
                <input name="password_confirmation" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-cerulean"
                    type="password" placeholder="********" required>
            </div>

            <div class="mb-6">
                <label class="block text-ink-black text-sm font-bold mb-2">
                    School ID / COR <span class="text-xs font-normal text-gray-500 block mt-1">(Required if using personal email like Gmail/Yahoo)</span>
                </label>

                <input type="file" name="school_id" accept="image/*,.pdf"
                    class="block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-[#e0f7fa] file:text-cerulean
                    hover:file:bg-fresh-sky hover:file:text-white
                    transition file:transition cursor-pointer">

                @error('school_id') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between mb-4">
                {{-- Updated Button Color to Cerulean --}}
                <button class="bg-cerulean hover:bg-deep-space text-white font-bold py-2 px-4 rounded w-full transition duration-200 shadow-md" type="submit">
                    Sign Up
                </button>
            </div>
        </form>

        <p class="text-center text-gray-500 text-xs mt-4">
            Already have an account? <a href="{{ route('login') }}" class="text-cerulean hover:text-deep-space font-bold">Log in</a>
        </p>
    </div>

</body>
</html>
