<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Verifikasi Dokumen | YOTA Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        .premium-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.04);
            border-radius: 2.5rem;
        }

        .gradient-success {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }

        .gradient-standard {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        }

        .step-line {
            position: relative;
        }

        .step-line::before {
            content: '';
            position: absolute;
            left: 11px;
            top: 24px;
            bottom: -24px;
            width: 2px;
            background: #f1f5f9;
        }

        .step-line:last-child::before {
            display: none;
        }
    </style>
</head>
<body class="antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-8">

        <div class="mb-10 transform transition-hover hover:scale-105 duration-300">
            <img src="https://siyota.org/image/logo.png" alt="YOTA Logo" class="h-16 w-auto">
        </div>

        <div class="max-w-md w-full premium-card overflow-hidden transition-all">

            <div class="p-8 sm:p-10 text-center border-b border-slate-50">
                @if($document->status === 'ultra_secret')
                    <div class="w-20 h-20 gradient-success rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-emerald-100 transform -rotate-2">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04a11.357 11.357 0 00-1.173 4.593a11.703 11.703 0 005.615 10.158L12 22l3.176-1.248a11.703 11.703 0 005.615-10.158a11.357 11.357 0 00-1.173-4.593z"></path>
                        </svg>
                    </div>
                    <span class="inline-block px-4 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-4">High-Security Seal</span>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dokumen Tersegel</h1>
@else
    <div class="w-20 h-20 gradient-success rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-emerald-100 transform rotate-2">
        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04a11.357 11.357 0 00-1.173 4.593a11.703 11.703 0 005.615 10.158L12 22l3.176-1.248a11.703 11.703 0 005.615-10.158a11.357 11.357 0 00-1.173-4.593z"></path>
        </svg>
    </div>

    <span class="inline-block px-4 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-4">
        Identity Verified
    </span>

    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dokumen Terverifikasi</h1>
@endif
                <p class="text-slate-500 mt-2 text-sm">Informasi identitas tervalidasi oleh sistem YOTA.</p>
            </div>

            <div class="p-8 sm:p-10 space-y-6">

                <div class="bg-slate-50 rounded-[2rem] p-6 border border-slate-100 space-y-4">
                    <div>
                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Judul Dokumen</span>
                        <p class="text-sm font-bold text-slate-800 leading-snug">{{ $document->title }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-200/50">
                        <div>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Jenis</span>
                            <p class="text-[11px] font-semibold text-slate-700">{{ $document->doc_type }}</p>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Waktu Sah</span>
                            <p class="text-[11px] font-semibold text-slate-700">{{ $document->updated_at->translatedFormat('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200/50">
                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Penandatangan</span>
                        <p class="text-sm font-bold text-slate-800">{{ $document->official->name }}</p>
                        <p class="text-[10px] text-slate-500 font-medium">{{ $document->official->position ?? 'Pejabat Berwenang' }}</p>
                    </div>
                </div>

                <div class="space-y-5 px-1">
                    <h3 class="text-[10px] font-black text-slate-300 uppercase tracking-[0.25em]">Audit Keamanan</h3>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4 step-line">
                            <div class="relative z-10 w-6 h-6 rounded-full bg-emerald-500 flex-shrink-0 flex items-center justify-center border-4 border-emerald-50">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Tanda Tangan Digital</p>
                                <p class="text-[10px] text-slate-500">Tervalidasi secara sistem pada tahap awal.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 step-line">
                            <div class="relative z-10 w-6 h-6 rounded-full {{ $document->status === 'ultra_secret' ? 'bg-emerald-500 border-emerald-50' : 'bg-slate-200 border-slate-50' }} flex-shrink-0 flex items-center justify-center border-4">
                                @if($document->status === 'ultra_secret')
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-bold {{ $document->status === 'ultra_secret' ? 'text-slate-800' : 'text-slate-300' }}">Proteksi Ultra Seal</p>
                                <p class="text-[10px] {{ $document->status === 'ultra_secret' ? 'text-slate-500' : 'text-slate-300' }}">
                                    {{ $document->status === 'ultra_secret' ? 'Integritas file terkunci permanen.' : 'Otentikasi tambahan tidak diaktifkan.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                @if($document->status === 'ultra_secret')
                <div class="pt-6 border-t border-slate-100">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 text-center">Verifikasi Integritas File</h3>

                    @if(session('integrity_status') === 'match')
                        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 mb-4 flex items-center gap-3 animate-pulse">
                            <div class="text-emerald-600 font-bold text-lg">✓</div>
                            <p class="text-[11px] font-bold text-emerald-800 uppercase tracking-tight">File 100% Identik & Asli</p>
                        </div>
                    @elseif(session('integrity_status') === 'mismatch')
                        <div class="bg-red-50 border border-red-100 rounded-2xl p-4 mb-4 flex items-center gap-3">
                            <div class="text-red-600 font-bold text-lg">✕</div>
                            <p class="text-[11px] font-bold text-red-800 uppercase tracking-tight">Peringatan: File Tidak Cocok!</p>
                        </div>
                    @endif

                    <form action="{{ route('verify.file-check', $document->verification_token) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="document_file" id="file_input" class="hidden" onchange="this.form.submit()" accept="application/pdf">
                        <label for="file_input" class="w-full flex items-center justify-center gap-3 py-4 rounded-2xl border-2 border-dashed border-slate-200 text-slate-400 font-bold text-[10px] uppercase tracking-[0.2em] cursor-pointer hover:border-emerald-400 hover:text-emerald-600 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            Unggah PDF untuk Dicocokkan
                        </label>
                    </form>
                    <p class="text-[8px] text-slate-400 text-center mt-4 leading-relaxed uppercase tracking-tighter">
                        Wajib bagi dokumen High-Security untuk validasi isi dokumen.
                    </p>
                </div>
                @else
                <div class="pt-6 border-t border-slate-100 text-center">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-slate-50 rounded-xl">
                        <div class="w-1.5 h-1.5 rounded-full bg-slate-300"></div>
                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">End of Record</p>
                    </div>
                </div>
                @endif

                <div class="text-center pt-4">
                    <p class="text-[9px] font-black text-slate-800 uppercase tracking-[0.3em]">&copy; 2026 YOTA ADIWIDYA CENTER</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
