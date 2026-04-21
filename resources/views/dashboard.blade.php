<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-light text-2xl text-gray-800 leading-tight tracking-tight">
                {{ __('Executive Overview') }}
            </h2>
            <div class="text-sm text-gray-400 font-medium uppercase tracking-widest">
                {{ now()->format('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-white"> {{-- Menggunakan putih bersih --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-10">
                <h3 class="text-3xl font-bold text-gray-900">Halo, {{ Auth::user()->name }}! 👋</h3>
                <p class="text-gray-500 mt-1">Selamat datang di sistem manajemen dokumen aman Yota Adiwidya Center.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                {{-- Card: Total Surat --}}
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-[0_10px_30px_rgba(0,0,0,0.02)] transition hover:shadow-lg">
                    <div class="w-12 h-12 bg-lime-100 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Dokumen</span>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\Document::count() }}</p>
                </div>

                {{-- Card: Tersegel --}}
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-[0_10px_30px_rgba(0,0,0,0.02)] transition hover:shadow-lg">
                    <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">Tersegel Aman</span>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\Document::where('status', 'signed')->count() }}</p>
                </div>

                {{-- Card: Menunggu --}}
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-[0_10px_30px_rgba(0,0,0,0.02)] transition hover:shadow-lg border-t-4 border-t-lime-400">
                    <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">Menunggu TTD</span>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\Document::where('status', 'pending')->count() }}</p>
                </div>

                {{-- Quick Action Card --}}
                <a href="{{ route('surat.buat') }}" class="group bg-lime-400 p-6 rounded-3xl shadow-lg shadow-lime-100 flex flex-col justify-center items-center text-center transition hover:bg-lime-500">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center mb-2 group-hover:scale-110 transition">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <span class="text-white font-bold">Buat Surat Baru</span>
                </a>
            </div>

            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                    <h4 class="font-bold text-gray-800 text-lg">Dokumen Terbaru</h4>
                    <a href="{{ route('admin.arsip') }}" class="text-lime-600 text-sm font-semibold hover:underline">Lihat Semua →</a>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse(\App\Models\Document::latest()->take(5)->get() as $doc)
                        <div class="p-6 flex items-center justify-between hover:bg-gray-50/50 transition">
                            <div class="flex items-center gap-4">
                                <div class="p-3 bg-gray-100 rounded-xl text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">{{ $doc->title }}</p>
                                    <p class="text-xs text-gray-400">{{ $doc->created_at->diffForHumans() }} • {{ $doc->doc_type }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest {{ $doc->status == 'signed' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                {{ $doc->status }}
                            </span>
                        </div>
                    @empty
                        <div class="p-10 text-center text-gray-400 italic">Belum ada aktivitas dokumen.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
