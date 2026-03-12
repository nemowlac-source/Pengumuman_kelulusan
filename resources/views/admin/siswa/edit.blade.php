<x-app-layout>
    <x-slot name="header">
        <h2 class="font-klasik font-bold text-2xl text-[#D4AF37] leading-tight uppercase tracking-widest">
            {{ __('Edit Data Siswa: ') }} {{ $siswa->nama_lengkap }}
        </h2>
    </x-slot>

    <div class="py-12 font-teks">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-[0_0_15px_rgba(212,175,55,0.15)] rounded-sm border border-[#D4AF37]/40 p-8">

                <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-8">
                        <div>
                            <h3 class="font-klasik font-bold text-xl text-[#D4AF37] mb-6 border-b border-[#D4AF37]/30 pb-2 uppercase tracking-wider">Identitas Siswa</h3>

                            <div class="mb-5">
                                <label class="block text-gray-300 text-sm font-semibold mb-2">NISN</label>
                                <input type="number" name="nisn" value="{{ $siswa->nisn }}" required class="w-full bg-gray-900 border border-gray-600 rounded-none text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] p-3">
                            </div>

                            <div class="mb-5">
                                <label class="block text-gray-300 text-sm font-semibold mb-2">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" value="{{ $siswa->nama_lengkap }}" required class="w-full bg-gray-900 border border-gray-600 rounded-none text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] p-3">
                            </div>

                            <div class="mb-5">
                                <label class="block text-gray-300 text-sm font-semibold mb-2">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" value="{{ $siswa->tanggal_lahir }}" required style="color-scheme: dark;" class="w-full bg-gray-900 border border-gray-600 rounded-none text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] p-3">
                            </div>

                            <div class="mb-5">
                                <label class="block text-gray-300 text-sm font-semibold mb-2">Token (Opsional)</label>
                                <input type="text" name="token" value="{{ $siswa->token }}" class="w-full bg-gray-900 border border-gray-600 rounded-none text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] p-3">
                            </div>
                        </div>

                        <div>
                            <h3 class="font-klasik font-bold text-xl text-[#D4AF37] mb-6 border-b border-[#D4AF37]/30 pb-2 uppercase tracking-wider">Data Kelulusan</h3>

                            <div class="mb-5">
                                <label class="block text-gray-300 text-sm font-semibold mb-2">Status Kelulusan</label>
                                <select name="status" required class="w-full bg-gray-900 border border-gray-600 rounded-none text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] p-3">
                                    <option value="LULUS" {{ ($siswa->kelulusan->status ?? '') == 'LULUS' ? 'selected' : '' }}>LULUS</option>
                                    <option value="TIDAK LULUS" {{ ($siswa->kelulusan->status ?? '') == 'TIDAK LULUS' ? 'selected' : '' }}>TIDAK LULUS</option>
                                </select>
                            </div>

                            <div class="mb-5">
                                <label class="block text-gray-300 text-sm font-semibold mb-2">Nilai Akhir (Opsional)</label>
                                <input type="number" step="0.01" name="nilai_akhir" value="{{ $siswa->kelulusan->nilai_akhir ?? '' }}" class="w-full bg-gray-900 border border-gray-600 rounded-none text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] p-3">
                            </div>

                            <div class="mb-5">
                                <label class="block text-gray-300 text-sm font-semibold mb-2">Pesan Khusus (Opsional)</label>
                                <textarea name="pesan_khusus" rows="4" class="w-full bg-gray-900 border border-gray-600 rounded-none text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] p-3">{{ $siswa->kelulusan->pesan_khusus ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 border-t border-gray-700 pt-6">
                        <a href="{{ route('dashboard') }}" class="border border-gray-500 text-gray-300 hover:bg-gray-600 hover:text-white font-bold py-3 px-8 rounded-none uppercase tracking-widest text-xs transition duration-300">
                            Batal
                        </a>
                        <button type="submit" class="bg-[#D4AF37] hover:bg-[#b5952f] text-gray-900 font-bold py-3 px-8 rounded-none uppercase tracking-widest text-xs transition duration-300 shadow-[0_4px_14px_0_rgba(212,175,55,0.39)]">
                            Update Data
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
