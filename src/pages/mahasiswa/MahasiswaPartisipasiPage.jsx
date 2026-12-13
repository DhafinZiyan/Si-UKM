import { useEffect, useState } from 'react';
import LabelStatus from '../../components/LabelStatus';
import { apiFetch } from '../../utils/api';

export default function MahasiswaPartisipasiPage() {
  const [items, setItems] = useState([]);
  const [options, setOptions] = useState({ kegiatan: [], lomba: [] });
  const [sourceType, setSourceType] = useState('kegiatan');
  const [selectedId, setSelectedId] = useState('');
  const [peran, setPeran] = useState('');
  const [hasilCapaian, setHasilCapaian] = useState('');
  const [editingId, setEditingId] = useState(null);
  const [refreshKey, setRefreshKey] = useState(0);
  const [feedback, setFeedback] = useState({ type: '', text: '' });

  useEffect(() => {
    let active = true;
    apiFetch('/api/mahasiswa/partisipasi')
      .then((res) => {
        if (!active) return;
        setItems(res.data || []);
        setOptions(res.options || { kegiatan: [], lomba: [] });
      })
      .catch((err) => {
        if (active) setFeedback({ type: 'error', text: err.message });
      });
    return () => {
      active = false;
    };
  }, [refreshKey]);

  function resetForm() {
    setEditingId(null);
    setSourceType('kegiatan');
    setSelectedId('');
    setPeran('');
    setHasilCapaian('');
  }

  function startEdit(item) {
    setEditingId(item.id_partisipasi);
    if (item.id_kegiatan) {
      setSourceType('kegiatan');
      setSelectedId(String(item.id_kegiatan));
    } else {
      setSourceType('lomba');
      setSelectedId(String(item.id_lomba || ''));
    }
    setPeran(item.peran);
    setHasilCapaian(item.hasil_capaian);
    setFeedback({ type: '', text: '' });
  }

  async function handleSubmit(e) {
    e.preventDefault();
    setFeedback({ type: '', text: '' });
    const payload = {
      id_kegiatan: sourceType === 'kegiatan' ? Number(selectedId) : null,
      id_lomba: sourceType === 'lomba' ? Number(selectedId) : null,
      peran,
      hasil_capaian: hasilCapaian,
    };

    try {
      if (editingId) {
        await apiFetch(`/api/mahasiswa/partisipasi/${editingId}`, {
          method: 'PUT',
          body: JSON.stringify(payload),
        });
        setFeedback({ type: 'success', text: 'Klaim partisipasi berhasil diperbarui.' });
      } else {
        await apiFetch('/api/mahasiswa/partisipasi', {
          method: 'POST',
          body: JSON.stringify(payload),
        });
        setFeedback({ type: 'success', text: 'Klaim partisipasi SKPI berhasil diajukan.' });
      }
      resetForm();
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  async function handleDelete(id) {
    if (!window.confirm('Hapus pengajuan klaim partisipasi ini?')) return;
    try {
      await apiFetch(`/api/mahasiswa/partisipasi/${id}`, { method: 'DELETE' });
      setFeedback({ type: 'success', text: 'Klaim partisipasi berhasil dihapus.' });
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  return (
    <div className="space-y-6">
      {feedback.text && (
        <div
          className={`rounded-xl border p-3.5 text-sm ${
            feedback.type === 'error'
              ? 'bg-rose-50 border-rose-200 text-rose-700'
              : 'bg-emerald-50 border-emerald-200 text-emerald-700'
          }`}
        >
          {feedback.text}
        </div>
      )}

      {/* Form Pengajuan Klaim Partisipasi */}
      <form
        onSubmit={handleSubmit}
        className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs space-y-4"
      >
        <div className="flex items-center justify-between">
          <h2 className="text-base font-bold text-slate-900">
            {editingId ? `Edit Klaim #${editingId}` : 'Ajukan Klaim Partisipasi SKPI'}
          </h2>
          {editingId && (
            <button type="button" onClick={resetForm} className="text-xs font-semibold text-slate-500">
              Batal Edit
            </button>
          )}
        </div>

        <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
          <select
            value={sourceType}
            onChange={(e) => {
              setSourceType(e.target.value);
              setSelectedId('');
            }}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white"
          >
            <option value="kegiatan">Kegiatan UKM</option>
            <option value="lomba">Lomba Eksternal</option>
          </select>

          <select
            required
            value={selectedId}
            onChange={(e) => setSelectedId(e.target.value)}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white lg:col-span-2"
          >
            <option value="">
              -- Pilih {sourceType === 'kegiatan' ? 'Kegiatan UKM Aktif Anda' : 'Lomba'} --
            </option>
            {sourceType === 'kegiatan'
              ? options.kegiatan.map((k) => (
                  <option key={k.id_kegiatan} value={k.id_kegiatan}>
                    {k.nama_kegiatan} ({k.nama_ukm} - {k.tanggal})
                  </option>
                ))
              : options.lomba.map((l) => (
                  <option key={l.id_lomba} value={l.id_lomba}>
                    {l.nama_lomba} ({l.penyelenggara})
                  </option>
                ))}
          </select>

          <input
            type="text"
            required
            placeholder="Peran (contoh: Ketua Panitia / Peserta)"
            value={peran}
            onChange={(e) => setPeran(e.target.value)}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
        </div>

        <input
          type="text"
          required
          placeholder="Hasil Capaian (contoh: Juara 2 Nasional / Terlaksana dengan 80 peserta)"
          value={hasilCapaian}
          onChange={(e) => setHasilCapaian(e.target.value)}
          className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
        />

        <div className="flex items-center justify-between">
          <span className="text-xs text-slate-500">
            Catatan: Klaim hanya dapat diubah atau dihapus selama status masih <strong>pending</strong>.
          </span>
          <button
            type="submit"
            className="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white"
          >
            {editingId ? 'Simpan Perubahan' : 'Kirim Klaim'}
          </button>
        </div>
      </form>

      {/* Tabel Riwayat Klaim */}
      <div className="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-x-auto">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
              <th className="px-4 py-3">Kegiatan / Lomba</th>
              <th className="px-4 py-3">Peran & Capaian</th>
              <th className="px-4 py-3">Poin SKPI</th>
              <th className="px-4 py-3">Status & Pemeriksa</th>
              <th className="px-4 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-slate-100">
            {items.map((item) => (
              <tr key={item.id_partisipasi} className="hover:bg-slate-50">
                <td className="px-4 py-3">
                  <div className="font-semibold text-slate-900">
                    {item.nama_kegiatan || item.nama_lomba || '-'}
                  </div>
                  <div className="text-xs text-slate-500">
                    {item.nama_ukm || item.penyelenggara}
                  </div>
                </td>
                <td className="px-4 py-3">
                  <div className="font-medium text-slate-800">{item.peran}</div>
                  <div className="text-xs text-slate-500">{item.hasil_capaian}</div>
                </td>
                <td className="px-4 py-3 font-bold text-indigo-700">{item.poin_skpi}</td>
                <td className="px-4 py-3 space-y-1">
                  <LabelStatus nilai={item.status} />
                  {item.diverifikasi_oleh_nama && (
                    <div className="text-[11px] text-slate-500">
                      Verif: {item.diverifikasi_oleh_nama}
                    </div>
                  )}
                  {item.divalidasi_oleh_nama && (
                    <div className="text-[11px] text-emerald-700">
                      Validasi: {item.divalidasi_oleh_nama}
                    </div>
                  )}
                </td>
                <td className="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                  {item.status === 'pending' ? (
                    <>
                      <button
                        onClick={() => startEdit(item)}
                        className="rounded-md bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-800"
                      >
                        Edit
                      </button>
                      <button
                        onClick={() => handleDelete(item.id_partisipasi)}
                        className="rounded-md bg-rose-50 border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-700"
                      >
                        Hapus
                      </button>
                    </>
                  ) : (
                    <span className="text-xs text-slate-400">Terkunci</span>
                  )}
                </td>
              </tr>
            ))}
            {items.length === 0 && (
              <tr>
                <td colSpan={5} className="px-4 py-6 text-center text-slate-500">
                  Belum ada pengajuan klaim partisipasi.
                </td>
              </tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}
