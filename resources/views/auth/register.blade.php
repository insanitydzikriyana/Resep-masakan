<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Register</h2>

        {{-- Pesan error --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-4">
                <label class="block mb-1">Nama</label>
                <input type="text" name="nama" class="w-full p-2 border rounded focus:ring focus:ring-green-300" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Email</label>
                <input type="email" name="email" class="w-full p-2 border rounded focus:ring focus:ring-green-300" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Password</label>
                <input type="password" name="password" class="w-full p-2 border rounded focus:ring focus:ring-green-300" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full p-2 border rounded focus:ring focus:ring-green-300" required>
            </div>
            <button class="bg-green-500 hover:bg-green-600 text-white w-full p-2 rounded transition">
                Register
            </button>
        </form>

        <p class="mt-4 text-center text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Login</a>
        </p>
    </div>
</body>
</html>
