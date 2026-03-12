<x-app-layout>
    <x-slot name="header">
        <h2 class="font-klasik font-bold text-2xl text-[#D4AF37] leading-tight uppercase tracking-widest">
            {{ __('Log Aktivitas Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12 font-teks">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-[0_0_15px_rgba(212,175,55,0.15)] rounded-sm border border-[#D4AF37]/40">
                <div class="p-6 text-gray-200">

                    <div class="flex justify-between items-center mb-8 border-b border-gray-700 pb-6">
                        <h3 class="text-xl font-klasik font-bold text-[#D4AF37] uppercase tracking-wider">Riwayat Pengecekan Kelulusan</h3>
                        <a href="{{ route('dashboard') }}" class="border border-gray-500 text-gray-300 hover:bg-gray-600 hover:text-white font-bold py-2 px-6 rounded-none uppercase tracking-widest text-xs transition duration-300">
                            Kembali ke Dashboard
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap">
                            <thead>
                                <tr class="bg-gray-900 border-b-2 border-[#D4AF37]">
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">Waktu</th>
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">IP Address</th>
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">Siswa (NISN)</th>
                                    <th class="p-4 text-[#D4AF37] font-klasik uppercase tracking-wider text-sm font-semibold">Aktivitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $log)
                                <tr class="hover:bg-gray-700/40 border-b border-gray-700 transition duration-200">
                                    <td class="p-4 text-sm text-gray-300">
                                        {{ \Carbon\Carbon::parse($log->created_at)->translatedFormat('d F Y - H:i:s') }}
                                    </td>
                                    <td class="p-4 text-sm font-mono text-gray-400">{{ $log->ip_address }}</td>
                                    <td class="p-4 text-sm">
                                        @if($log->siswa)
                                        <span class="font-bold text-[#D4AF37]">{{ $log->siswa->nama_lengkap }}</span> <br>
                                        <span class="text-xs text-gray-500 tracking-wider">{{ $log->siswa->nisn }}</span>
                                        @else
                                        <span class="text-gray-500 italic">Tidak Ditemukan</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-sm">
                                        @if(str_contains($log->aktivitas, 'berhasil'))
                                        <span class="text-green-500 font-semibold uppercase tracking-wider text-xs">{{ $log->aktivitas }}</span>
                                        @else
                                        <span class="text-red-500 font-semibold uppercase tracking-wider text-xs">{{ $log->aktivitas }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-gray-500 italic font-teks">Belum ada riwayat aktivitas.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $logs->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
