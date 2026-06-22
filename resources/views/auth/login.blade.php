<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Hadrah Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background:
                radial-gradient(circle at top, rgba(255,255,255,0.95) 0%, rgba(243,244,246,1) 45%, rgba(229,231,235,1) 100%);
        }
    </style>
</head>
<body class="min-h-screen antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">
            <div class="bg-white/90 backdrop-blur-sm shadow-[0_20px_60px_rgba(0,0,0,0.12)] border border-gray-200 rounded-2xl p-8 md:p-10">

                <div class="text-center mb-8">
    <div class="flex justify-center mb-4">
        <div class="w-16 h-1 rounded-full bg-green-600"></div>
    </div>
    <h2 class="text-xl md:text-2xl font-extrabold text-gray-900 leading-relaxed tracking-wide">
        PREDIKSI PENJUALAN <br>
        HADRAH STORE LAMONGAN
    </h2>
    <p class="mt-3 text-sm text-gray-500">
        Sistem Prediksi Penjualan
    </p>
    <div class="flex justify-center mt-4">
        <div class="w-20 h-1 bg-green-600 rounded-full"></div>
    </div>
</div>>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="Masukkan email Anda"
                            class="block w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-green-500 focus:ring-4 focus:ring-green-100"
                        >
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Masukkan password Anda"
                            class="block w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-gray-900 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-green-500 focus:ring-4 focus:ring-green-100"
                        >
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2">
                            <input
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500"
                            >
                            <span class="text-sm text-gray-600">Ingat saya</span>
                        </label>

                        <a href="#" class="text-sm font-medium text-green-700 hover:text-green-800 hover:underline">
                            Lupa password?
                        </a>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-green-600 px-4 py-3.5 font-semibold text-white shadow-md transition hover:bg-green-700 focus:outline-none focus:ring-4 focus:ring-green-200"
                    >
                        Login
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
