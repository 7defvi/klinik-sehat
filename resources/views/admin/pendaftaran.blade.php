@extends('layouts.app')

@section('title', 'Pendaftaran & Kunjungan')
@section('page_title', 'Pendaftaran Pasien & Antrean Kunjungan')
@section('page_subtitle', 'Cari data pasien berdasarkan NIK, daftarkan pasien baru, cek jadwal dokter, dan terbitkan nomor antrean')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <!-- FORM PENDAFTARAN (KIRI) -->
    <div class="xl:col-span-7 space-y-6">
        <!-- Cari Pasien by NIK / Nama -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-bold text-slate-900">1. Cari Data Pasien Terdaftar</h3>
                <span id="status-cari-pasien" class="text-xs font-semibold text-slate-400">Ketik NIK atau pilih dari daftar</span>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text" id="nik-search-input" value="{{ $cari }}" placeholder="Masukkan No. Identitas (NIK) atau Nama Pasien..."
                    class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 focus:bg-white outline-none transition">
                <button type="button" onclick="cariPasienAjax()" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition shrink-0">
                    Cari Pasien
                </button>
                <button type="button" onclick="resetFormPasien()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition shrink-0">
                    Pasien Baru
                </button>
            </div>

            <!-- Quick Select Existing Patient -->
            @if($pasiens->isNotEmpty())
                <div class="mt-3 flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] font-semibold text-slate-400 mr-1">Pasien cepat:</span>
                    @foreach($pasiens->take(6) as $p)
                        <button type="button" onclick="pilihPasienCepat('{{ $p->no_identitas }}')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-teal-50 hover:text-teal-700 text-[11px] font-semibold text-slate-600 border border-slate-200 transition">
                            {{ $p->nama }}
                        </button>
                    @endforeach
                </div>
            @endif

            <div id="info-polis-pasien" class="mt-3 hidden p-3 rounded-xl bg-teal-50 border border-teal-200 text-xs text-teal-800"></div>
        </div>

        <!-- Form Input Pasien & Kunjungan -->
        <form action="/admin/pendaftaran" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-6">
            @csrf

            <div>
                <div class="flex items-center space-x-2 border-b border-slate-100 pb-3 mb-4">
                    <span class="w-6 h-6 rounded-lg bg-teal-600 text-white text-xs font-bold flex items-center justify-center">A</span>
                    <h3 class="text-sm font-bold text-slate-900">Data Identitas Pasien</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">No. Identitas (NIK) *</label>
                        <input type="text" id="no_identitas" name="no_identitas" value="{{ old('no_identitas', $foundPasien->no_identitas ?? '') }}" required placeholder="357101xxxxxxxxxx"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono focus:ring-2 focus:ring-teal-500/40 focus:bg-white outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $foundPasien->nama ?? '') }}" required placeholder="Nama sesuai KTP"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/40 focus:bg-white outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/40 focus:bg-white outline-none">
                            <option value="Laki-laki" {{ old('jenis_kelamin', $foundPasien->jenis_kelamin ?? '') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $foundPasien->jenis_kelamin ?? '') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Tanggal Lahir *</label>
                        <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir', isset($foundPasien->tgl_lahir) ? $foundPasien->tgl_lahir->format('Y-m-d') : '') }}" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/40 focus:bg-white outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">No. Telepon *</label>
                        <input type="text" id="no_telp" name="no_telp" value="{{ old('no_telp', $foundPasien->no_telp ?? '') }}" required placeholder="08xxxxxxxxxx"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/40 focus:bg-white outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Alamat Domisili *</label>
                        <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $foundPasien->alamat ?? '') }}" required placeholder="Jl. Contoh No. 10, Kediri"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500/40 focus:bg-white outline-none">
                    </div>
                </div>

                <!-- Optional tambah polis baru saat pendaftaran -->
                <div class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200/70">
                    <p class="text-xs font-bold text-slate-700 mb-2">Tambah Polis Asuransi (Opsional — jika pasien memiliki polis baru)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <select name="asuransi_id" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none">
                            <option value="">-- Perusahaan Asuransi --</option>
                            @foreach($asuransis as $asr)
                                <option value="{{ $asr->id }}">{{ $asr->nama_perusahaan }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="no_polis" placeholder="Nomor Polis (opsional)" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-mono outline-none">
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center space-x-2 border-b border-slate-100 pb-3 mb-4">
                    <span class="w-6 h-6 rounded-lg bg-sky-600 text-white text-xs font-bold flex items-center justify-center">B</span>
                    <h3 class="text-sm font-bold text-slate-900">Jadwal & Tujuan Kunjungan</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Tanggal Kunjungan *</label>
                        <input type="date" name="tgl_kunjungan" value="{{ old('tgl_kunjungan', $tanggal) }}" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-sky-500/40 focus:bg-white outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Biaya Pendaftaran (Rp)</label>
                        <input type="number" name="biaya_pendaftaran" value="{{ old('biaya_pendaftaran', 25000) }}" min="0" required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-mono focus:ring-2 focus:ring-sky-500/40 focus:bg-white outline-none">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Pilih Dokter & Cek Jadwal ({{ $hariIni }}) *</label>
                    <select name="dokter_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-sky-500/40 focus:bg-white outline-none">
                        <option value="">-- Pilih Dokter Tujuan --</option>
                        @foreach($dokters as $d)
                            @php
                                $jadwalHari = $d->jadwalPraktiks->firstWhere('hari', $hariIni);
                                $kehadiran = $d->kehadiranDokters->first();
                                $statusHadir = $kehadiran ? $kehadiran->status_kehadiran : $d->status_kehadiran;
                                $bisaDipilih = $jadwalHari && $statusHadir === 'Hadir / Praktek';
                            @endphp
                            <option value="{{ $d->id }}" {{ old('dokter_id') == $d->id ? 'selected' : '' }}>
                                {{ $d->nama_dokter }} ({{ $d->spesialis }}) —
                                @if(!$jadwalHari)
                                    [Tidak ada jadwal {{ $hariIni }}]
                                @elseif($statusHadir !== 'Hadir / Praktek')
                                    [{{ $statusHadir }}]
                                @else
                                    [Praktek {{ substr($jadwalHari->jam_mulai, 0, 5) }}-{{ substr($jadwalHari->jam_selesai, 0, 5) }} • Hadir]
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1">Keluhan Awal (Opsional)</label>
                    <textarea name="keluhan_awal" rows="2" placeholder="Catatan keluhan singkat pasien saat mendaftar..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-sky-500/40 focus:bg-white outline-none">{{ old('keluhan_awal') }}</textarea>
                </div>
            </div>

            <button type="submit" class="w-full py-3 bg-gradient-to-r from-teal-600 to-sky-600 hover:from-teal-700 hover:to-sky-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-teal-500/20 transition">
                Daftarkan Kunjungan & Terbitkan Nomor Antrean
            </button>
        </form>
    </div>

    <!-- ANTREAN KUNJUNGAN TANGGAL TERPILIH (KANAN) -->
    <div class="xl:col-span-5 space-y-4">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Antrean Kunjungan</h3>
                    <p class="text-xs text-slate-500">{{ $hariIni }}, {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d M Y') }}</p>
                </div>
                <form action="/admin/pendaftaran" method="GET" class="flex items-center space-x-2">
                    <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                        class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold outline-none">
                </form>
            </div>

            <div class="space-y-3 max-h-[680px] overflow-y-auto custom-scrollbar pr-1">
                @forelse($kunjungans as $k)
                    @php
                        $badge = match($k->status_kunjungan) {
                            'Terdaftar' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'Sedang Diperiksa' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'Selesai Diperiksa' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            default => 'bg-rose-50 text-rose-700 border-rose-200',
                        };
                    @endphp
                    <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50 hover:bg-white transition">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center space-x-2.5">
                                <span class="w-9 h-9 rounded-xl bg-teal-600 text-white font-mono font-bold text-xs flex items-center justify-center shrink-0">
                                    #{{ $k->no_antrian }}
                                </span>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $k->pasien->nama ?? '-' }}</p>
                                    <p class="text-[11px] font-mono text-slate-400">{{ $k->id_kunjungan }} • NIK {{ $k->pasien->no_identitas ?? '-' }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge }}">{{ $k->status_kunjungan }}</span>
                        </div>

                        <div class="mt-3 pt-3 border-t border-slate-200/60 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-semibold text-slate-700">{{ $k->dokter->nama_dokter ?? '-' }}</p>
                                @if($k->pemindahanDokters->isNotEmpty())
                                    <p class="text-[11px] text-amber-700 font-medium">Dipindah dari {{ $k->pemindahanDokters->last()->dokterAsal->nama_dokter ?? '-' }}</p>
                                @endif
                            </div>

                            @if($k->status_kunjungan === 'Terdaftar')
                                <form action="/admin/kunjungan/{{ $k->id }}/batal" method="POST" onsubmit="return confirm('Batalkan kunjungan pasien ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-bold rounded-lg border border-rose-200 transition">
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400 border border-dashed border-slate-200 rounded-2xl">
                        Belum ada kunjungan terdaftar pada tanggal ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function cariPasienAjax(keywordOverride = null) {
        const input = document.getElementById('nik-search-input');
        const q = (keywordOverride ?? input.value).trim();
        const statusEl = document.getElementById('status-cari-pasien');
        const polisBox = document.getElementById('info-polis-pasien');

        if (!q) {
            statusEl.textContent = 'Masukkan NIK atau nama terlebih dahulu';
            statusEl.className = 'text-xs font-semibold text-amber-600';
            return;
        }

        statusEl.textContent = 'Mencari...';
        const res = await fetch('/admin/pasien/cari?q=' + encodeURIComponent(q));
        const json = await res.json();

        if (json.found && json.data) {
            const p = json.data;
            document.getElementById('no_identitas').value = p.no_identitas || '';
            document.getElementById('nama').value = p.nama || '';
            if (p.jenis_kelamin) document.getElementById('jenis_kelamin').value = p.jenis_kelamin;
            document.getElementById('tgl_lahir').value = p.tgl_lahir || '';
            document.getElementById('no_telp').value = p.no_telp || '';
            document.getElementById('alamat').value = p.alamat || '';

            statusEl.textContent = 'Pasien ditemukan (' + (p.id_pasien || 'Terdaftar') + ')';
            statusEl.className = 'text-xs font-bold text-emerald-600';

            if (p.polis && p.polis.length > 0) {
                polisBox.classList.remove('hidden');
                polisBox.innerHTML = '<strong>Polis Asuransi Aktif:</strong> ' + p.polis.map(item => `${item.asuransi} (${item.no_polis})`).join(', ');
            } else {
                polisBox.classList.remove('hidden');
                polisBox.innerHTML = 'Pasien terdaftar sebagai pasien umum (belum memiliki polis asuransi aktif).';
            }
        } else {
            statusEl.textContent = 'Pasien tidak ditemukan — silakan isi form sebagai pasien baru';
            statusEl.className = 'text-xs font-bold text-rose-600';
            polisBox.classList.add('hidden');
            if (/^\d+$/.test(q)) {
                document.getElementById('no_identitas').value = q;
            }
        }
    }

    function pilihPasienCepat(nik) {
        document.getElementById('nik-search-input').value = nik;
        cariPasienAjax(nik);
    }

    function resetFormPasien() {
        document.getElementById('nik-search-input').value = '';
        ['no_identitas', 'nama', 'tgl_lahir', 'no_telp', 'alamat'].forEach(id => {
            document.getElementById(id).value = '';
        });
        document.getElementById('status-cari-pasien').textContent = 'Mode input pasien baru';
        document.getElementById('status-cari-pasien').className = 'text-xs font-semibold text-teal-600';
        document.getElementById('info-polis-pasien').classList.add('hidden');
    }
</script>
@endpush
