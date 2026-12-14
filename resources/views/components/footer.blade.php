@props(['ringkas' => false])

@if ($ringkas)
    <footer class="border-t border-slate-200 bg-white px-4 sm:px-6 py-3 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
        <span>© 2026 SI-UKM • Universitas Pendidikan Indonesia</span>
        <span>Portal Kemahasiswaan & Poin SKPI</span>
    </footer>
@else
    <footer class="border-t border-slate-200 bg-white mt-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid gap-8 md:grid-cols-3 text-sm">
            <div class="space-y-3">
                <div class="flex items-center gap-2.5">
                    <x-logo-ukm />
                    <div>
                        <div class="font-display font-bold text-slate-900 tracking-tight">SI-UKM UPI</div>
                        <div class="text-xs text-slate-500">Universitas Pendidikan Indonesia</div>
                    </div>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed max-w-sm">
                    Portal terpadu untuk melihat profil UKM, struktur kepengurusan, agenda kegiatan terbuka,
                    informasi lomba, serta pengelolaan poin SKPI mahasiswa.
                </p>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-3">Navigasi Cepat</h3>
                <ul class="space-y-2 text-xs text-slate-600">
                    <li><a href="{{ route('guest.index') }}#daftar-ukm" class="hover:text-[#132238] font-medium transition-colors">Profil UKM UPI</a></li>
                    <li><a href="{{ route('guest.index') }}#jadwal-kegiatan" class="hover:text-[#132238] font-medium transition-colors">Jadwal Kegiatan Terbuka</a></li>
                    <li><a href="{{ route('guest.index') }}#info-lomba" class="hover:text-[#132238] font-medium transition-colors">Informasi Lomba</a></li>
                    <li><a href="{{ route('guest.index') }}#alur-skpi" class="hover:text-[#132238] font-medium transition-colors">Alur Poin SKPI</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-3">Sekretariat & Kontak</h3>
                <div class="space-y-1.5 text-xs text-slate-600 leading-relaxed">
                    <p class="font-semibold text-slate-800">Gedung Pusat Kegiatan Mahasiswa (PKM) UPI</p>
                    <p>Jl. Dr. Setiabudhi No. 229, Isola, Kec. Sukasari, Kota Bandung 40154</p>
                    <p>Email: kemahasiswaan@upi.edu</p>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-100 py-4 px-4 sm:px-6">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <span>© 2026 SI-UKM • Universitas Pendidikan Indonesia.</span>
                <span>Bumi Siliwangi • Sistem Informasi Unit Kegiatan Mahasiswa</span>
            </div>
        </div>
    </footer>
@endif
