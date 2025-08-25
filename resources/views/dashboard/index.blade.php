<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-96 text-center">
        <h2 class="text-2xl font-bold mb-6">Selamat Datang, {{ session('user') }}</h2>

        <div class="flex justify-between">
            <!-- Tombol Logout -->
            <a href="/logout" class="bg-red-500 text-white p-2 rounded hover:bg-red-600">Logout</a>

            <!-- Tombol Hapus Akun -->
            <form action="{{ route('delete.account') }}" method="POST" onsubmit="return confirm('Yakin ingin hapus akun?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-gray-700 text-white p-2 rounded hover:bg-gray-900">
                    Hapus Akun
                </button>
            </form>
        </div>
    </div>
</body>
</html>
