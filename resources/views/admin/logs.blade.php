<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-[#163d27] tracking-tight">
                    Log Viewer Aplikasi
                </h1>
                <p class="text-xs text-[#435a48] font-medium mt-0.5">
                    Pantau error dan aktivitas Laravel dari <code class="font-mono">storage/logs</code> (baris terbaru di atas)
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.deploy.index') }}" class="px-4 py-2 rounded-[5px] bg-white hover:bg-[#f5f6ee] border border-[#dce1d5] text-[#163d27] text-xs font-bold transition">
                    🚀 Deployment &amp; Migrasi
                </a>
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-[5px] bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold transition">
                    Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-[#fffae3] text-[#163d27] rounded-xl border border-[#e5da85] font-bold text-sm flex items-center gap-2">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-rose-50 text-rose-800 rounded-xl border border-rose-200 text-sm font-semibold">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Filter & Controls Bar -->
            <div class="bg-white rounded-xl border border-[#dce1d5] p-5 flex flex-col lg:flex-row lg:items-end justify-between gap-4" x-data="{ confirmClear: false }">
                <form method="GET" action="{{ route('admin.logs.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 flex-1 items-end">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">File Log</label>
                        <select name="file">
                            @forelse($files as $file)
                                <option value="{{ $file }}" {{ $selectedFile === $file ? 'selected' : '' }}>{{ $file }}</option>
                            @empty
                                <option value="">Tidak ada file log</option>
                            @endforelse
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">Level</label>
                        <select name="level">
                            @foreach(['ALL' => 'Semua Level', 'ERROR' => 'ERROR', 'WARNING' => 'WARNING', 'INFO' => 'INFO', 'DEBUG' => 'DEBUG'] as $val => $label)
                                <option value="{{ $val }}" {{ $levelFilter === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">Jumlah Baris</label>
                        <select name="lines">
                            @foreach([100, 200, 500, 1000] as $count)
                                <option value="{{ $count }}" {{ $lineLimit === $count ? 'selected' : '' }}>{{ $count }} baris terakhir</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-[5px] bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold transition">
                            Terapkan Filter
                        </button>
                    </div>
                </form>

                @if($selectedFile)
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button"
                                x-show="!confirmClear"
                                @click="confirmClear = true"
                                class="py-2.5 px-4 rounded-[5px] border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">
                            Kosongkan Log
                        </button>
                        <div x-show="confirmClear" x-cloak class="flex items-center gap-2">
                            <button type="button" @click="confirmClear = false" class="py-2 px-3 rounded-[5px] border border-[#dce1d5] bg-white text-xs font-bold text-[#163d27]">
                                Batal
                            </button>
                            <form action="{{ route('admin.logs.clear') }}" method="POST">
                                @csrf
                                <input type="hidden" name="file" value="{{ $selectedFile }}">
                                <button type="submit" class="py-2 px-3 rounded-[5px] bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">
                                    Ya, Kosongkan
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <!-- File Meta -->
            @if($selectedFile)
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#435a48] px-1">
                    <div>
                        Menampilkan <strong>{{ count($lines) }}</strong> baris dari <strong class="text-[#163d27]">{{ $selectedFile }}</strong>
                    </div>
                    <div>
                        Ukuran: <strong>{{ number_format($fileSize / 1024, 1) }} KB</strong>
                        @if($lastModified)
                            &middot; Diperbarui: <strong>{{ $lastModified }}</strong>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Log Output -->
            <div class="bg-[#11291b] rounded-xl border border-[#dce1d5] overflow-hidden shadow-xs">
                @if(count($lines) > 0)
                    <div class="max-h-[65vh] overflow-y-auto divide-y divide-white/10 font-mono text-xs">
                        @foreach($lines as $line)
                            @php
                                $isError = str_contains($line, '.ERROR:') || str_contains($line, '.CRITICAL:') || str_contains($line, 'Exception');
                                $isWarn = str_contains($line, '.WARNING:');
                            @endphp
                            <div class="px-4 py-2 whitespace-pre-wrap break-words {{ $isError ? 'bg-rose-950/50 text-rose-200' : ($isWarn ? 'bg-amber-950/40 text-amber-200' : 'text-slate-200') }}">{{ $line }}</div>
                        @endforeach
                    </div>
                @else
                    <div class="p-10 text-center text-xs text-[#fff293] font-semibold">
                        Log kosong atau tidak ada entri untuk filter yang dipilih.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
