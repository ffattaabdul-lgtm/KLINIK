@extends('layouts.dokter')

@section('title', 'Dashboard Dokter')
@section('page-title', 'Dashboard Dokter')

@section('content')

{{-- ===== WELCOME + PRAKTIK HARI INI ===== --}}
<div class="welcome-dokter">
  <div class="welcome-left">
    <h2>Selamat datang, {{ Auth::user()->name }} 👋</h2>
    <p>Semoga harimu menyenangkan dan sehat selalu.</p>
  </div>
  @php
  $jadwalHariIni = $dokter->jadwals()
  ->where('hari', \Carbon\Carbon::now()->locale('id')->isoFormat('dddd'))
  ->first();
  @endphp
  @if($jadwalHariIni)
  <div class="praktik-card">
    <div class="praktik-icon"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="praktik-info">
      <span class="praktik-label">Praktik Hari Ini</span>
      <span class="praktik-tanggal">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
      <span class="praktik-jam">{{ $jadwalHariIni->jam_mulai }} – {{ $jadwalHariIni->jam_selesai }} WIB</span>
    </div>
  </div>
  @endif
</div>

{{-- ===== STAT CARDS ===== --}}
<div class="stat-grid-dokter">

  <div class="stat-card-dokter">
    <div class="stat-icon-dokter blue"><i class="fa-solid fa-users"></i></div>
    <div class="stat-body-dokter">
      <span class="stat-label-dokter">Pasien Hari Ini</span>
      <span class="stat-value-dokter">{{ $pasienHariIni->count() }}</span>
      <span class="stat-sub-dokter">Pasien</span>
      <a href="{{ route('dokter.pasien.index') }}" class="stat-link-dokter blue">
        Lihat Pasien <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>

  <div class="stat-card-dokter">
    <div class="stat-icon-dokter green"><i class="fa-solid fa-stethoscope"></i></div>
    <div class="stat-body-dokter">
      <span class="stat-label-dokter">Pemeriksaan Hari Ini</span>
      @php
      $pemeriksaanHariIni = \App\Models\RekamMedis::where('dokter_id', $dokter->id)
      ->whereDate('tanggal_periksa', today())->count();
      @endphp
      <span class="stat-value-dokter">{{ $pemeriksaanHariIni }}</span>
      <span class="stat-sub-dokter">Pemeriksaan</span>
      <a href="{{ route('dokter.rekam-medis.index') }}" class="stat-link-dokter green">
        Lihat Pemeriksaan <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>

  <div class="stat-card-dokter">
    <div class="stat-icon-dokter orange"><i class="fa-solid fa-file-circle-plus"></i></div>
    <div class="stat-body-dokter">
      <span class="stat-label-dokter">Rekam Medis Dibuat</span>
      <span class="stat-value-dokter">{{ $totalRekamMedis }}</span>
      <span class="stat-sub-dokter">Data</span>
      <a href="{{ route('dokter.rekam-medis.index') }}" class="stat-link-dokter orange">
        Lihat Rekam Medis <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
  </div>

</div>

{{-- ===== MAIN GRID (Kiri + Kanan) ===== --}}
<div class="dokter-grid">

  {{-- ── KOLOM KIRI ── --}}
  <div class="dokter-col-left">

    {{-- Jadwal Praktik Hari Ini --}}
    @php
    $jadwalPraktik = \App\Models\PendaftaranOnline::with(['pasien','jadwal'])
    ->where('dokter_id', $dokter->id)
    ->whereDate('tanggal_daftar', today())
    ->where('status_pendaftaran', '!=', 'dibatalkan')
    ->orderBy('nomor_antrian')
    ->get();

    // Pasien dengan nomor_antrian terkecil yang statusnya 'diperiksa' dan
    // belum punya rekam medis = itulah satu-satunya yang BENAR-BENAR sedang
    // dilayani sekarang. Yang lain (walau status_pendaftaran-nya juga
    // 'diperiksa', karena sudah lunas/terverifikasi) masih menunggu giliran.
    $idSedangDilayani = \App\Models\PendaftaranOnline::sedangDilayani($dokter->id, today())->first()?->id;
    @endphp

    <div class="card-dokter">
      <div class="card-header-dokter">
        <h3>Jadwal Praktik Hari Ini</h3>
        <a href="{{ route('dokter.jadwal.index') }}" class="link-blue-dokter">
          Lihat Semua Jadwal <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <table class="table-dokter">
        <thead>
          <tr>
            <th>Waktu</th>
            <th>Pasien</th>
            <th>Keluhan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($jadwalPraktik as $jp)
          <tr>
            <td class="td-waktu">
              {{ $jp->jadwal->jam_mulai ?? '--' }} – {{ $jp->jadwal->jam_selesai ?? '--' }}
            </td>
            <td>
              <div class="pasien-cell">
                <div class="avatar-pasien">
                  {{ strtoupper(substr($jp->pasien->nama_lengkap ?? 'P', 0, 2)) }}
                </div>
                <div>
                  <p class="pasien-nama">{{ $jp->pasien->nama_lengkap ?? '-' }}</p>
                  @php
                  $tl = $jp->pasien->tanggal_lahir ?? null;
                  $umur = $tl ? \Carbon\Carbon::parse($tl)->age : '-';
                  @endphp
                  <p class="pasien-umur">{{ $umur }} Th</p>
                </div>
              </div>
            </td>
            <td class="td-keluhan">{{ Str::limit($jp->keluhan_awal, 30) }}</td>
            <td>
              @php
              $sp = $jp->status_pendaftaran;
              $label = match(true) {
                  $sp === 'selesai' => 'Selesai',
                  $sp === 'diperiksa' && $jp->id === $idSedangDilayani => 'Sedang Diperiksa',
                  $sp === 'diperiksa' => 'Menunggu Giliran',
                  default => 'Menunggu',
              };
              $badgeClass = match(true) {
                  $sp === 'selesai' => 'selesai',
                  $sp === 'diperiksa' && $jp->id === $idSedangDilayani => 'diperiksa',
                  $sp === 'diperiksa' => 'menunggu',
                  default => 'menunggu',
              };
              @endphp
              <span class="badge-dokter {{ $badgeClass }}">
                {{ $label }}
              </span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="4" class="empty-td">
              <i class="fa-solid fa-calendar-xmark"></i> Tidak ada jadwal hari ini.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Rekam Medis Terbaru --}}
    @php
    $rekamTerbaru = \App\Models\RekamMedis::with('pasien')
    ->where('dokter_id', $dokter->id)
    ->latest('tanggal_periksa')->take(3)->get();
    @endphp

    <div class="card-dokter" style="margin-top:18px;">
      <div class="card-header-dokter">
        <h3>Rekam Medis Terbaru</h3>
        <a href="{{ route('dokter.rekam-medis.index') }}" class="link-blue-dokter">
          Lihat Semua Rekam Medis <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="rekam-list-dokter">
        @forelse($rekamTerbaru as $rm)
        <div class="rekam-item-dokter">
          <div class="rekam-icon-dokter"><i class="fa-solid fa-file-medical"></i></div>
          <div class="rekam-info-dokter">
            <p class="rekam-nama">{{ $rm->pasien->nama_lengkap ?? '-' }}</p>
            <p class="rekam-waktu">{{ \Carbon\Carbon::parse($rm->tanggal_periksa)->isoFormat('D MMM YYYY, HH:mm') }}</p>
          </div>
          <div class="rekam-diagnosa-dokter">{{ $rm->diagnosa }}</div>
          <a href="{{ route('dokter.rekam-medis.edit', $rm->id) }}" class="btn-lihat-detail">
            Lihat Detail
          </a>
        </div>
        @empty
        <p class="empty-td">Belum ada rekam medis.</p>
        @endforelse
      </div>
    </div>

  </div>{{-- /kolom kiri --}}

  {{-- ── KOLOM KANAN ── --}}
  <div class="dokter-col-right">

    {{-- Pasien Menunggu --}}
    @php
    $pasienMenunggu = \App\Models\PendaftaranOnline::with('pasien')
    ->where('dokter_id', $dokter->id)
    ->whereDate('tanggal_daftar', today())
    ->where('status_pendaftaran', 'menunggu')
    ->orderBy('created_at')->take(5)->get();
    @endphp

    <div class="card-dokter">
      <div class="card-header-dokter">
        <h3>Pasien Menunggu</h3>
      </div>

      <div class="pasien-menunggu-list">
        @forelse($pasienMenunggu as $i => $pm)
        @php
        $tl = $pm->pasien->tanggal_lahir ?? null;
        $umur = $tl ? \Carbon\Carbon::parse($tl)->age : '-';
        $jk = ($pm->pasien->jenis_kelamin ?? 'L') === 'P' ? 'Perempuan' : 'Laki-laki';
        // Estimasi waktu antrian (jam_mulai + i*25 menit)
        $jamBase = $jadwalHariIni->jam_mulai ?? '08:00';
        $jamEst = \Carbon\Carbon::parse(today()->format('Y-m-d').' '.$jamBase)->addMinutes($i * 25)->format('H:i');
        @endphp
        <div class="pm-item">
          <div class="pm-nomor">{{ $i + 1 }}</div>
          <div class="pm-avatar">
            {{ strtoupper(substr($pm->pasien->nama_lengkap ?? 'P', 0, 2)) }}
          </div>
          <div class="pm-info">
            <p class="pm-nama">{{ $pm->pasien->nama_lengkap ?? '-' }}</p>
            <p class="pm-detail">{{ $umur }} Th • {{ $jk }}</p>
          </div>
          <div class="pm-keluhan">{{ Str::limit($pm->keluhan_awal, 25) }}</div>
          <div class="pm-jam">
            <span class="pm-waktu">{{ $jamEst }}</span>
            <span class="pm-label-datang">Datang</span>
          </div>
        </div>
        @empty
        <div class="empty-menunggu">
          <i class="fa-solid fa-user-check fa-2x"></i>
          <p>Tidak ada pasien yang menunggu.</p>
        </div>
        @endforelse
      </div>

      @if($pasienMenunggu->count() > 0)
      <a href="{{ route('dokter.pasien.index') }}" class="btn-lihat-semua-pasien">
        Lihat Semua Pasien <i class="fa-solid fa-arrow-right"></i>
      </a>
      @endif
    </div>

    {{-- Notifikasi --}}
    <div class="card-dokter" style="margin-top:18px;">
      <div class="card-header-dokter">
        <h3>Notifikasi</h3>
        <a href="#" class="link-blue-dokter">Lihat Semua Notifikasi <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="notif-list-dokter">

        @php $pasienBaru = $pasienHariIni->count(); @endphp
        <div class="notif-item-dokter">
          <div class="notif-icon-dokter blue"><i class="fa-solid fa-users"></i></div>
          <div class="notif-body-dokter">
            <p class="notif-title-dokter">{{ $pasienBaru }} pasien baru terdaftar hari ini</p>
            <p class="notif-sub-dokter">Lihat daftar pasien</p>
          </div>
          <span class="notif-time-dokter">{{ now()->format('H:i') }}</span>
        </div>

        @if($jadwalHariIni)
        <div class="notif-item-dokter">
          <div class="notif-icon-dokter green"><i class="fa-solid fa-calendar-days"></i></div>
          <div class="notif-body-dokter">
            <p class="notif-title-dokter">Jadwal praktik berikutnya</p>
            <p class="notif-sub-dokter">
              {{ \Carbon\Carbon::now()->addDay()->locale('id')->isoFormat('dddd, D MMMM YYYY') }},
              {{ $jadwalHariIni->jam_mulai }} – {{ $jadwalHariIni->jam_selesai }}
            </p>
          </div>
          <span class="notif-time-dokter">20:00</span>
        </div>
        @endif

        @php $rmBelumLengkap = \App\Models\PendaftaranOnline::where('dokter_id',$dokter->id)->where('status_pendaftaran','diperiksa')->doesntHave('rekamMedis')->count(); @endphp
        @if($rmBelumLengkap > 0)
        <div class="notif-item-dokter">
          <div class="notif-icon-dokter orange"><i class="fa-solid fa-file-circle-exclamation"></i></div>
          <div class="notif-body-dokter">
            <p class="notif-title-dokter">{{ $rmBelumLengkap }} rekam medis belum dilengkapi</p>
            <p class="notif-sub-dokter">Segera lengkapi data rekam medis</p>
          </div>
          <span class="notif-time-dokter">{{ now()->subMinutes(30)->format('H:i') }}</span>
        </div>
        @endif

      </div>
    </div>

  </div>{{-- /kolom kanan --}}
</div>

@endsection