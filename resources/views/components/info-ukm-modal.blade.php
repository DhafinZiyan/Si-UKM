<div id="modal-info-ukm" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/65 backdrop-blur-xs p-4" onclick="if (event.target === this) window.tutupInfoUkm()">
    <div class="w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-[24px] bg-white shadow-2xl border border-slate-200">
        <div class="sticky top-0 z-10 flex items-center justify-between gap-3 border-b border-slate-200 bg-white/95 backdrop-blur px-6 py-4">
            <div class="min-w-0">
                <span id="modal-ukm-kategori" class="inline-block rounded-full bg-[#ECEFF4] px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide text-[#132238]">Detail UKM</span>
                <h2 id="modal-ukm-nama" class="font-display text-lg sm:text-xl font-bold text-slate-900 mt-1 truncate">Memuat...</h2>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="modal-ukm-halaman-penuh" href="#" class="hidden sm:inline-flex items-center rounded-full border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                    Halaman Detail ↗
                </a>
                <button type="button" onclick="window.tutupInfoUkm()" class="rounded-full bg-[#132238] hover:bg-[#1e3557] px-4 py-1.5 text-xs font-semibold text-white transition-colors">
                    Tutup ✕
                </button>
            </div>
        </div>
        <div id="modal-ukm-isi" class="p-6 space-y-5 text-sm text-slate-600">
            Memuat detail UKM...
        </div>
    </div>
</div>

<script>
    window.bukaInfoUkm = async function (idUkm) {
        const modal = document.getElementById('modal-info-ukm');
        const isi = document.getElementById('modal-ukm-isi');
        const judul = document.getElementById('modal-ukm-nama');
        const kat = document.getElementById('modal-ukm-kategori');
        const fullLink = document.getElementById('modal-ukm-halaman-penuh');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        judul.textContent = 'Memuat...';
        kat.textContent = 'Detail UKM';
        if (fullLink) fullLink.href = '/ukm/' + idUkm;
        isi.innerHTML = '<p class="text-sm text-slate-500">Memuat detail UKM...</p>';

        try {
            const res = await fetch('/ukm/' + idUkm, { headers: { Accept: 'application/json' } });
            const json = await res.json();
            const d = json.data;
            judul.textContent = d.nama_ukm;
            kat.textContent = d.kategori;

            const esc = (str) => String(str ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
            const pengurusHtml = d.pengurus.map((p) => {
                const inti = ['Ketua Umum', 'Wakil Ketua'].includes(p.jabatan);
                return `<div class="rounded-2xl p-3.5 border text-xs ${inti ? 'bg-[#132238] text-white border-[#132238]' : 'bg-[#ECEFF4] text-slate-800 border-slate-200'}">
                    <div class="font-semibold opacity-85">${esc(p.jabatan)}</div>
                    <div class="font-bold text-sm mt-0.5">${esc(p.nama)}</div>
                    <div class="opacity-80 mt-0.5">${esc(p.nim)} • ${esc(p.prodi)} (${esc(p.fakultas)})</div>
                </div>`;
            }).join('');

            const renderRows = (list) => list.map((a, i) => `
                <tr>
                    <td class="px-3 py-2 text-slate-500">${i + 1}</td>
                    <td class="px-3 py-2 font-mono">${esc(a.nim)}</td>
                    <td class="px-3 py-2 font-medium text-slate-900">${esc(a.nama)}</td>
                    <td class="px-3 py-2 text-slate-600">${esc(a.prodi)}</td>
                    <td class="px-3 py-2 font-medium text-slate-700">${esc(a.fakultas)}</td>
                    <td class="px-3 py-2 font-semibold text-indigo-700">${esc(a.jabatan)}</td>
                    <td class="px-3 py-2"><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold border bg-emerald-100 text-emerald-800 border-emerald-200 capitalize">${esc(a.status)}</span></td>
                </tr>`).join('');

            const kegiatanHtml = d.kegiatan.length === 0
                ? '<p class="text-slate-500">Belum ada kegiatan.</p>'
                : d.kegiatan.map((k) => `<div class="rounded-xl bg-[#ECEFF4] p-3"><div class="font-semibold text-slate-900">${esc(k.nama_kegiatan)}</div><div class="text-slate-500 mt-0.5">${esc(k.tanggal)} • ${esc(k.lokasi)}</div></div>`).join('');

            const lombaHtml = d.lomba.length === 0
                ? '<p class="text-slate-500">Belum ada rekomendasi.</p>'
                : d.lomba.map((l) => `<div class="rounded-xl bg-[#ECEFF4] p-3"><div class="font-semibold text-slate-900">${esc(l.nama_lomba)}</div><div class="text-slate-500 mt-0.5">${esc(l.penyelenggara)} • Tenggat: ${esc(l.tenggat_daftar)}</div></div>`).join('');

            isi.innerHTML = `
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="md:col-span-2 rounded-2xl bg-[#ECEFF4] p-4 border border-slate-200 text-sm text-slate-600">
                        <div class="font-bold text-slate-900 mb-1">Deskripsi Organisasi</div>
                        ${esc(d.deskripsi)}
                    </div>
                    <div class="rounded-2xl bg-[#8A9BB2] p-4 text-xs text-white flex flex-col justify-between">
                        <div>
                            <div class="font-semibold uppercase tracking-wider text-white/80">Dosen Pembimbing</div>
                            <div class="text-sm font-bold mt-1">${esc(d.nama_dosen)}</div>
                            <div class="text-white/85 mt-0.5">NIP: ${esc(d.nip_dosen)}</div>
                        </div>
                        <div class="mt-3 inline-flex w-fit rounded-full bg-white/20 px-3 py-1 font-semibold">
                            Anggota Aktif: ${d.jumlah_anggota_aktif} orang
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 mb-2.5">Struktur Organisasi</h3>
                    <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">${pengurusHtml}</div>
                </div>
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2.5">
                        <h3 class="text-sm font-bold text-slate-900">Daftar Anggota (${d.anggota.length})</h3>
                        <input id="modal-cari-anggota" type="text" placeholder="Cari nama, NIM, jabatan, prodi, fakultas..." class="w-full sm:w-64 rounded-full border border-slate-300 px-3.5 py-1.5 text-xs" />
                    </div>
                    <div class="max-h-60 overflow-y-auto rounded-2xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="sticky top-0 bg-slate-100 uppercase text-slate-600">
                                <tr>
                                    <th class="px-3 py-2">No</th><th class="px-3 py-2">NIM</th><th class="px-3 py-2">Nama</th>
                                    <th class="px-3 py-2">Prodi</th><th class="px-3 py-2">Fakultas</th><th class="px-3 py-2">Jabatan</th><th class="px-3 py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody id="modal-tbody-anggota" class="divide-y divide-slate-100">${renderRows(d.anggota)}</tbody>
                        </table>
                    </div>
                </div>
                <div class="grid gap-4 md:grid-cols-2 text-xs">
                    <div class="rounded-2xl border border-slate-200 p-4 space-y-2"><div class="font-bold text-slate-900">Agenda Kegiatan</div>${kegiatanHtml}</div>
                    <div class="rounded-2xl border border-slate-200 p-4 space-y-2"><div class="font-bold text-slate-900">Rekomendasi Lomba</div>${lombaHtml}</div>
                </div>`;

            document.getElementById('modal-cari-anggota').addEventListener('input', (e) => {
                const q = e.target.value.toLowerCase();
                const filtered = d.anggota.filter((a) => `${a.nama} ${a.nim} ${a.jabatan} ${a.prodi} ${a.fakultas}`.toLowerCase().includes(q));
                document.getElementById('modal-tbody-anggota').innerHTML = renderRows(filtered);
            });
        } catch (err) {
            isi.innerHTML = `<div class="rounded-lg bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">Gagal memuat detail UKM.</div>`;
        }
    };

    window.tutupInfoUkm = function () {
        const modal = document.getElementById('modal-info-ukm');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };
</script>
