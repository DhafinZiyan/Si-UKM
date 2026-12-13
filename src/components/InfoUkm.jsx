import { useEffect, useState } from 'react';
import { apiFetch } from '../utils/api';
import { getFakultasByProdi } from '../constants/prodiUpi';
import LabelStatus from './LabelStatus';

export default function InfoUkm({ idUkm, onTutup }) {
  if (!idUkm) return null;
  return <IsiInfoUkm key={idUkm} idUkm={idUkm} onTutup={onTutup} />;
}

function IsiInfoUkm({ idUkm, onTutup }) {
  const [data, setData] = useState(null);
  const [memuat, setMemuat] = useState(true);
  const [galat, setGalat] = useState('');
  const [cari, setCari] = useState('');

  useEffect(() => {
    let aktif = true;
    apiFetch(`/api/public/ukm/${idUkm}`)
      .then((res) => aktif && setData(res.data))
      .catch((err) => aktif && setGalat(err.message))
      .finally(() => aktif && setMemuat(false));
    return () => { aktif = false; };
  }, [idUkm]);

  const anggotaSaring = (data?.anggota || []).filter((a) =>
    `${a.nama} ${a.nim} ${a.jabatan} ${a.prodi} ${getFakultasByProdi(a.prodi)}`
      .toLowerCase()
      .includes(cari.toLowerCase())
  );

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
      <div className="w-full max-w-4xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-2xl border border-slate-200">
        <div className="sticky top-0 z-10 flex items-center justify-between border-b bg-white px-6 py-4">
          <div>
            <span className="text-xs font-semibold uppercase text-indigo-600">{data?.kategori || 'Detail UKM'}</span>
            <h2 className="text-lg font-bold text-slate-900">{data?.nama_ukm || 'Memuat...'}</h2>
          </div>
          <button onClick={onTutup} className="rounded-lg border px-3 py-1.5 text-sm text-slate-600 hover:bg-slate-100">
            Tutup
          </button>
        </div>

        <div className="p-6 space-y-5">
          {memuat && <p className="text-sm text-slate-500">Memuat detail UKM...</p>}
          {galat && <div className="rounded-lg bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">{galat}</div>}

          {!memuat && !galat && data && (
            <>
              <div className="grid gap-4 md:grid-cols-3">
                <div className="md:col-span-2 rounded-xl bg-slate-50 p-4 border text-sm text-slate-600">
                  <div className="font-semibold text-slate-800 mb-1">Deskripsi</div>
                  {data.deskripsi}
                </div>
                <div className="rounded-xl bg-indigo-50 p-4 border border-indigo-100 text-xs">
                  <div className="font-semibold uppercase text-indigo-700">Dosen Pembimbing</div>
                  <div className="text-sm font-bold text-slate-900 mt-1">{data.nama_dosen}</div>
                  <div className="text-slate-600">NIP: {data.nip_dosen}</div>
                  <div className="text-indigo-700 font-semibold mt-2">Anggota Aktif: {data.jumlah_anggota_aktif} orang</div>
                </div>
              </div>

              <div>
                <h3 className="text-sm font-bold text-slate-900 mb-2">Struktur Organisasi</h3>
                <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                  {data.pengurus.map((p) => (
                    <div
                      key={p.id_keanggotaan}
                      className={`rounded-xl p-3 border text-xs ${
                        ['Ketua Umum', 'Wakil Ketua'].includes(p.jabatan)
                          ? 'bg-indigo-600 text-white border-indigo-600'
                          : 'bg-slate-50 text-slate-800 border-slate-200'
                      }`}
                    >
                      <div className="font-semibold opacity-90">{p.jabatan}</div>
                      <div className="font-bold text-sm mt-0.5">{p.nama}</div>
                      <div className="opacity-80">{p.nim} • {p.prodi} ({getFakultasByProdi(p.prodi)})</div>
                    </div>
                  ))}
                </div>
              </div>

              <div>
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                  <h3 className="text-sm font-bold text-slate-900">Daftar Anggota ({data.anggota.length})</h3>
                  <input
                    type="text"
                    value={cari}
                    onChange={(e) => setCari(e.target.value)}
                    placeholder="Cari nama, NIM, jabatan, prodi, fakultas..."
                    className="w-full sm:w-64 rounded-lg border border-slate-300 px-3 py-1.5 text-xs"
                  />
                </div>
                <div className="max-h-60 overflow-y-auto rounded-xl border">
                  <table className="w-full text-left text-xs">
                    <thead className="sticky top-0 bg-slate-100 uppercase text-slate-600">
                      <tr>
                        <th className="px-3 py-2">No</th>
                        <th className="px-3 py-2">NIM</th>
                        <th className="px-3 py-2">Nama</th>
                        <th className="px-3 py-2">Prodi</th>
                        <th className="px-3 py-2">Fakultas</th>
                        <th className="px-3 py-2">Jabatan</th>
                        <th className="px-3 py-2">Status</th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                      {anggotaSaring.map((a, i) => (
                        <tr key={a.id_keanggotaan}>
                          <td className="px-3 py-2 text-slate-500">{i + 1}</td>
                          <td className="px-3 py-2 font-mono">{a.nim}</td>
                          <td className="px-3 py-2 font-medium text-slate-900">{a.nama}</td>
                          <td className="px-3 py-2 text-slate-600">{a.prodi}</td>
                          <td className="px-3 py-2 font-medium text-slate-700">{getFakultasByProdi(a.prodi)}</td>
                          <td className="px-3 py-2 font-semibold text-indigo-700">{a.jabatan}</td>
                          <td className="px-3 py-2"><LabelStatus nilai={a.status} /></td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>

              <div className="grid gap-4 md:grid-cols-2 text-xs">
                <div className="rounded-xl border p-3.5 space-y-2">
                  <div className="font-bold text-slate-900">Agenda Kegiatan</div>
                  {data.kegiatan.length === 0 ? <p className="text-slate-500">Belum ada kegiatan.</p> : data.kegiatan.map((k) => (
                    <div key={k.id_kegiatan} className="rounded-lg bg-slate-50 p-2">
                      <div className="font-semibold text-slate-900">{k.nama_kegiatan}</div>
                      <div className="text-slate-500">{k.tanggal} • {k.lokasi}</div>
                    </div>
                  ))}
                </div>
                <div className="rounded-xl border p-3.5 space-y-2">
                  <div className="font-bold text-slate-900">Rekomendasi Lomba</div>
                  {data.lomba.length === 0 ? <p className="text-slate-500">Belum ada rekomendasi.</p> : data.lomba.map((l) => (
                    <div key={l.id_lomba} className="rounded-lg bg-slate-50 p-2">
                      <div className="font-semibold text-slate-900">{l.nama_lomba}</div>
                      <div className="text-slate-500">{l.penyelenggara} • Tenggat: {l.tenggat_daftar}</div>
                    </div>
                  ))}
                </div>
              </div>
            </>
          )}
        </div>
      </div>
    </div>
  );
}
