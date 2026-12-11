
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Perpustakaan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .login-card {
            box-shadow: 0 15px 45px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-5">

    <div class="login-card bg-white rounded-2xl p-8 w-full max-w-md">

        <div class="text-center mb-8">

            <div class="bg-blue-600 text-white w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                📚
            </div>

            <h1 class="text-2xl font-bold text-gray-800">
                LIBRARY ADMIN
            </h1>

            <p class="text-gray-500 text-sm mt-2">
                Sistem Informasi Absensi Perpustakaan
            </p>

        </div>

        @if(session('error'))
            <div class="bg-red-100 text-red-600 p-3 rounded-lg text-sm mb-5">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-3 rounded-lg text-sm mb-5">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">

            @csrf

            <div class="mb-5">

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Email Admin
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan email admin"
                    value="{{ old('email') }}"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-blue-500"
                >

            </div>

            <div class="mb-6">

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-blue-500"
                >

            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition"
            >
                Login Sekarang
            </button>

        </form>

        <p class="text-center text-xs text-gray-400 mt-8">
            © 2026 Sistem Informasi Perpustakaan
        </p>

    </div>

</body>
</html>
