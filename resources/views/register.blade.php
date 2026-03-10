<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - App Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body class="bg-blue-50 flex items-center justify-center min-h-screen py-10">

    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-lg border border-blue-100">
        <div class="mb-8 text-center">
            <h2 class="text-4xl font-extrabold text-gray-900 tracking-tight">Daftar Akun</h2>
            <p class="text-blue-700 mt-3 font-medium">Bergabunglah dengan komunitas kami sekarang</p>
        </div>

        <form method="POST" action="/register" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">Nama Lengkap</label>
                <div class="relative">
                    <input type="text" name="NamaLengkap" placeholder="Masukkan nama lengkap" required
                        class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-full focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none transition duration-300 bg-gray-50/50">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">Username</label>
                <div class="relative">
                    <input type="text" name="username" placeholder="pilih_username" required
                        class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-full focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none transition duration-300 bg-gray-50/50">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <span class="font-bold text-lg">@</span>
                    </span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-2">Alamat Email</label>
                <div class="relative">
                    <input type="email" name="email" placeholder="nama@email.com" required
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
                <label class="block text-sm font-semibold text-gray-800 mb-2">Kata Sandi</label>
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
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-full transition duration-300 shadow-lg transform hover:scale-[1.02] mt-4">
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-700">
                Sudah punya akun? 
                <a href="/login" class="text-blue-600 font-semibold hover:underline">Masuk ke sini</a>
            </p>
        </div>
    </div>

</body>
</html>