<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumina | Premium Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .photo-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .photo-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        /* Styling Modal Pop-up */
        #uploadModal {
            display: none;
            align-items: center;
            justify-content: center;
            position: fixed;
            inset: 0;
            z-index: 100;
        }

        #uploadModal.active {
            display: flex;
        }

        .modal-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            position: relative;
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.3s ease-out;
        }

        #uploadModal.active .modal-content {
            transform: scale(1);
            opacity: 1;
        }
    </style>
</head>

<body class="bg-[#f8fafc] font-sans antialiased text-slate-900">

    <nav class="glass-nav border-b border-slate-200 sticky top-0 z-50 py-4">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div
                    class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-purple-500 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-200">
                    <i class="fas fa-camera-retro text-white"></i>
                </div>
                <span
                    class="text-xl font-black bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600 tracking-tight">LUMINA</span>
            </div>

            <div class="flex items-center gap-4">
                <a href="/album"
                    class="hidden md:block font-semibold text-slate-600 hover:text-indigo-600 transition">Koleksi
                    Album</a>

                <button onclick="toggleModal()"
                    class="bg-indigo-600 text-white px-6 py-2.5 rounded-full font-bold hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-200 transition-all flex items-center gap-2">
                    <i class="fas fa-plus-circle"></i> Upload
                </button>

                <div class="h-6 w-[1px] bg-slate-200 hidden md:block"></div>
                <a href="/logout" class="text-slate-400 hover:text-red-500 transition-colors"><i
                        class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <header class="mb-12">
            <h1 class="text-3xl font-bold text-slate-800">Halo, <span
                    class="text-indigo-600">{{ Auth::user()->namalengkap }}</span> ✨</h1>
            <p class="text-slate-500 mt-2 font-medium italic">"Tangkap momen, simpan selamanya."</p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($foto as $f)
                <div
                    class="photo-card bg-white rounded-[2.5rem] overflow-hidden border border-slate-100 shadow-sm relative group">
                    <div class="relative aspect-square overflow-hidden cursor-pointer bg-slate-200">
                        <a href="{{ asset('storage/foto/' . $f->LokasiFile) }}" target="_blank">
                            <img src="{{ asset('storage/foto/' . $f->LokasiFile) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                alt="{{ $f->JudulFoto }}">
                        </a>
                        <div
                            class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <form action="/like/{{$f->FotoID}}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="flex items-center gap-2 px-4 py-2 bg-rose-50 hover:bg-rose-500 text-rose-500 hover:text-white rounded-full transition-all duration-300 font-bold text-sm">
                                    <i class="fas fa-heart"></i>
                                    <span>{{$f->likes->count()}}</span>
                                </button>
                            </form>

                            <div class="text-[11px] text-slate-400 font-medium">
                                @php $waktu = $f->created_at; @endphp

                                @if($waktu)
                                    {{-- Jika waktu ada, jalankan logika --}}
                                    @if($waktu->diffInDays() > 7)
                                        {{ $waktu->format('d F Y') }}
                                    @else
                                        {{ $waktu->diffForHumans() }}
                                    @endif
                                @else
                                    {{-- Jika waktu null, tampilkan teks cadangan --}}
                                    Baru saja
                                @endif
                            </div>
                        </div>

                        <form action="/komentar/{{$f->FotoID}}" method="POST" class="relative group/input mb-4">
                            @csrf
                            <input type="text" name="komentar" required
                                class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3 pr-12 text-sm focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:bg-white focus:border-indigo-400 transition-all outline-none"
                                placeholder="Tulis kesan Anda...">
                            <button type="submit"
                                class="absolute right-2 top-2 w-8 h-8 bg-indigo-600 text-white rounded-xl flex items-center justify-center hover:bg-indigo-700 hover:rotate-12 transition-all shadow-lg shadow-indigo-100">
                                <i class="fas fa-paper-plane text-[10px]"></i>
                            </button>
                        </form>

                        <div class="mt-4 space-y-2 border-t border-slate-50 pt-4">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Komentar:</h4>
                            <div class="max-h-32 overflow-y-auto space-y-2 pr-2 custom-scrollbar">
                                @foreach($f->komentar as $k)
                                    <p class="text-sm text-slate-600 leading-relaxed">
                                        <b class="text-indigo-600">{{ $k->user->namalengkap }}</b> :
                                        {{ $k->IsiKomentar }}
                                    </p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <div id="uploadModal">
        <div class="modal-overlay" onclick="toggleModal()"></div>
        <div class="modal-content w-full max-w-2xl bg-white rounded-[2.5rem] shadow-2xl overflow-hidden mx-4">
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-3">
                        <i class="fas fa-cloud-upload-alt text-indigo-600"></i> Upload Foto
                    </h2>
                    <button onclick="toggleModal()"
                        class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-100 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form action="/foto/upload" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-bold text-slate-400 uppercase ml-2 tracking-widest">Judul
                                    Foto</label>
                                <input type="text" name="judul" required placeholder="Apa judulnya?"
                                    class="w-full mt-2 bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all">
                            </div>
                            <div>
                                <label
                                    class="text-xs font-bold text-slate-400 uppercase ml-2 tracking-widest">Album</label>
                                <select name="album" required
                                    class="w-full mt-2 bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all cursor-pointer appearance-none">
                                    <option value="">-- Pilih Album --</option>
                                    @foreach($album as $a)
                                        <option value="{{$a->AlbumID}}">{{$a->NamaAlbum}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label
                                    class="text-xs font-bold text-slate-400 uppercase ml-2 tracking-widest">Deskripsi</label>
                                <textarea name="deskripsi" placeholder="Tulis cerita di balik foto ini..." rows="1"
                                    class="w-full mt-2 bg-slate-50 border border-slate-100 rounded-2xl px-5 py-3.5 text-sm focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all"></textarea>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-400 uppercase ml-2 tracking-widest">File
                                    Gambar</label>
                                <input type="file" name="foto" required
                                    class="w-full mt-2 text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit"
                            class="w-full md:w-auto bg-indigo-600 text-white font-bold px-10 py-4 rounded-2xl hover:bg-indigo-700 shadow-xl shadow-indigo-200 transition-all active:scale-95">
                            <i class="fas fa-paper-plane mr-2"></i> Publikasikan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="text-center py-12 text-slate-400 text-sm font-medium uppercase tracking-[0.3em]">
        &mdash; Lumina Premium Dashboard &mdash;
    </footer>

    <script>
        function toggleModal() {
            const modal = document.getElementById('uploadModal');
            modal.classList.toggle('active');
            document.body.style.overflow = modal.classList.contains('active') ? 'hidden' : 'auto';
        }
    </script>
</body>

</html>