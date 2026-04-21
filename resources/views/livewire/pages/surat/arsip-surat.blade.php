<?php
use Livewire\Volt\Component;
use App\Models\Document;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public function delete($id) {
        Document::find($id)->delete();
        session()->flash('message', 'Dokumen berhasil dihapus dari arsip.');
    }

    public function goToStepTwo($id) {
        return redirect()->route('documents.double-check', $id);
    }
}; ?>

<div class="archive-container py-12 px-6 bg-slate-50 min-h-screen">
    <style>
        .archive-container {
            font-family: 'Inter', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }
        .btn-primary {
            background: #000;
            color: #fff;
            transition: all 0.3s ease;
            letter-spacing: -0.02em;
        }
        .btn-primary:hover {
            background: #1aed0e; /* Lime Green sesuai tema Yota */
            color: #000;
            box-shadow: 0 10px 15px -3px rgba(26, 237, 14, 0.3);
        }
        .status-badge {
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-size: 0.65rem;
        }
        .ultra-secret-badge {
            background: #000;
            color: #1aed0e;
            border: 1px solid #1aed0e;
            animation: pulse-border 2s infinite;
        }
        @keyframes pulse-border {
            0% { border-color: rgba(26, 237, 14, 0.3); }
            50% { border-color: rgba(26, 237, 14, 1); }
            100% { border-color: rgba(26, 237, 14, 0.3); }
        }
        table thead th {
            border-bottom: 1px solid #f1f5f9;
        }
    </style>

    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
            <div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tighter italic">VAULT <span class="font-extralight text-slate-400">ARCHIVE</span></h1>
                <p class="text-slate-500 mt-2 font-medium">Digital Cryptographic Inventory System</p>
            </div>
            <a href="{{ route('documents.create') }}" class="btn-primary px-8 py-4 rounded-2xl text-xs font-bold uppercase tracking-widest shadow-2xl">
                + New Document
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="glass-card p-8 rounded-[2.5rem]">
                <span class="text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black">Gross Inventory</span>
                <p class="text-4xl font-black text-slate-900 mt-2 tracking-tighter">{{ App\Models\Document::count() }}</p>
            </div>
            <div class="glass-card p-8 rounded-[2.5rem] border-l-4 border-l-lime-500">
                <span class="text-lime-500 text-[10px] uppercase tracking-[0.2em] font-black">Ultra Secret Ready</span>
                <p class="text-4xl font-black text-slate-900 mt-2 tracking-tighter">{{ App\Models\Document::where('status', 'ultra_secret')->count() }}</p>
            </div>
            <div class="glass-card p-8 rounded-[2.5rem] border-l-4 border-l-amber-400">
                <span class="text-amber-500 text-[10px] uppercase tracking-[0.2em] font-black">Stage 1 Pending</span>
                <p class="text-4xl font-black text-slate-900 mt-2 tracking-tighter">{{ App\Models\Document::where('status', 'pending')->count() }}</p>
            </div>
        </div>

        <div class="glass-card rounded-[3rem] overflow-hidden border border-slate-200">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Document Registry</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Authorized Official</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Security Clearance</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Operations</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach(App\Models\Document::with('official')->latest()->get() as $doc)
                        <tr class="group hover:bg-slate-50/80 transition-all duration-300">
                            <td class="px-8 py-7">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 {{ $doc->status == 'ultra_secret' ? 'bg-black text-lime-400 border border-lime-400' : 'bg-slate-100 text-slate-400' }} rounded-2xl flex items-center justify-center mr-5 transition-transform group-hover:scale-110 duration-500">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-slate-900 tracking-tight">{{ $doc->title }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold tracking-wider uppercase mt-1">{{ $doc->doc_type }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-7">
                                <p class="text-sm font-bold text-slate-700">{{ $doc->official->name }}</p>
                                <p class="text-[9px] text-slate-400 font-black uppercase tracking-tighter">{{ $doc->official->position }}</p>
                            </td>
                            <td class="px-8 py-7">
                                @if($doc->status == 'ultra_secret')
                                    <span class="status-badge ultra-secret-badge px-4 py-2 rounded-full inline-flex items-center">
                                        <span class="w-1 h-1 bg-lime-400 rounded-full mr-2 animate-ping"></span>
                                        SECURED LEVEL 2
                                    </span>
                                @elseif($doc->status == 'signed')
                                    <span class="status-badge px-4 py-2 rounded-full bg-blue-50 text-blue-600 border border-blue-100 inline-flex items-center">
                                        STAGE 1 COMPLETE
                                    </span>
                                @else
                                    <span class="status-badge px-4 py-2 rounded-full bg-amber-50 text-amber-500 border border-amber-100 inline-flex items-center font-bold">
                                        PENDING AUTH
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-7 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    @if($doc->status == 'signed')
                                        <a href="{{ route('documents.double-check', $doc->id) }}"
                                           class="bg-lime-400 hover:bg-black text-black hover:text-lime-400 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                            ACTIVATE T2
                                        </a>
                                    @endif

                                    @if($doc->signed_file_path)
                                        <a href="{{ Storage::url($doc->signed_file_path) }}" target="_blank" class="w-10 h-10 flex items-center justify-center bg-slate-50 text-slate-400 hover:text-black hover:bg-white border border-slate-100 rounded-xl transition-all shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        </a>
                                    @endif

                                    <button wire:click="delete({{ $doc->id }})" wire:confirm="Wipe this data from vault?" class="w-10 h-10 flex items-center justify-center bg-red-50 text-red-300 hover:text-red-600 hover:bg-red-100 rounded-xl transition-all shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
