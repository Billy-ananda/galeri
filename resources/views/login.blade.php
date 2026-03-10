<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Ke Akun Anda - App Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Menambahkan sedikit kustomisasi font agar lebih bersih */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body class="bg-blue-50 flex items-center justify-center min-h-screen">

    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-lg border border-blue-100">
        <div class="flex justify-center mb-6">
            <div class="p-4 bg-blue-600 rounded-full shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
        </div>

        <div class="mb-10 text-center">
            <h2 class="text-4xl font-extrabold text-gray-900 trackin-tight">Masuk</h2>
            <p class="text-blue-700 mt-3 font-medium">Akses dasbor pribadi Anda dengan aman</p>
        </div>

        @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-5 py-3 rounded-lg mb-6 text-sm flex items-center">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="/login" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">Alamat Email</label>
                <div class="relative">
                    <input type="email" name="email" placeholder="contoh@domain.com" required
                        class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-full focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none transition duration-300 bg-gray-50/50">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                        </svg>
                    </span>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-semibold text-gray-800">Kata Sandi</label>
                    <a href="/forgot-password" class="text-xs text-blue-600 hover:underline">Lupa Sandi?</a>
                </div>
                <div class="relative">
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required
                        class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-full focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none transition duration-300 bg-gray-50/50">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 002 2v5a2 2 0 00-2 2H5a2 2 0 00-2-2v-5a2 2 0 002-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-full transition duration-300 shadow-lg transform hover:scale-105">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-10 pt-6 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-700">
                Belum terdaftar? 
                <a href="/register" class="text-blue-600 font-semibold hover:underline decoration-blue-400">Buat akun baru</a>
            </p>
        </div>
    </div>

</body>
</html>