@extends('layouts.public') {{-- Sesuaikan jika nama file layout indukmu bukan app.blade.php --}}

@section('title', 'Layanan Kesehatan')

@section('content')
<main>
    <section style="padding: 60px 0; background: linear-gradient(135deg, #EFF6FF 0%, #F8FAFC 100%); overflow: hidden;">
        <div class="container" style="display: flex; align-items: center; justify-content: space-between; gap: 40px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 320px;">
                <span class="section-label" style="display: inline-block; background: #E0F2FE; padding: 4px 12px; border-radius: 20px; font-size: 11px; margin-bottom: 16px; text-align: left;"><i class="fa-solid fa-circle-info"></i> Layanan Kami</span>
                <h1 style="font-size: 38px; font-weight: 800; color: #0F172A; line-height: 1.2; margin-bottom: 20px;">
                    Layanan Kesehatan <br>Lengkap & <span style="color: #2563EB;">Terpercaya</span>
                </h1>
                <p style="color: #64748B; font-size: 15px; margin-bottom: 30px; max-width: 480px;">
                    Klinik Sehat menyediakan berbagai layanan kesehatan berkualitas dengan dukungan dokter profesional dan fasilitas modern untuk kebutuhan Anda dan keluarga.
                </p>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 36px; height: 36px; background: #DCFCE7; color: #16A34A; border-radius: 50%; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-check"></i></div>
                        <span style="font-size: 13.5px; font-weight: 600; color: #334155;">Pelayanan Berkualitas</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 36px; height: 36px; background: #E0F2FE; color: #2563EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-user-doctor"></i></div>
                        <span style="font-size: 13.5px; font-weight: 600; color: #334155;">Dokter Profesional</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 36px; height: 36px; background: #F3E8FF; color: #9333EA; border-radius: 50%; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-microscope"></i></div>
                        <span style="font-size: 13.5px; font-weight: 600; color: #334155;">Fasilitas Modern</span>
                    </div>
                </div>
            </div>
            <div style="flex: 1; min-width: 320px; display: flex; justify-content: center;">
                <div class="ph" style="width: 100%; max-width: 500px; height: 320px; background: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80&w=600') center/cover no-repeat; border: none;">
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 80px 0;">
        <div class="container">
            <div class="section-label">Layanan Unggulan Kami</div>
            <h2 class="section-title">Kami berkomitmen memberikan layanan kesehatan terbaik untuk Anda.</h2>
            <p class="section-sub">Pilih poliklinik atau layanan pemeriksaan yang sesuai dengan kebutuhan kesehatan Anda.</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-top: 40px;">
                @php
                    $layanan = [
                        ['icon' => 'fa-stethoscope', 'title' => 'Poli Umum', 'desc' => 'Pemeriksaan dan pengobatan penyakit umum oleh dokter berpengalaman.', 'color' => '#10B981', 'bg' => '#E6F4EA'],
                        ['icon' => 'fa-baby', 'title' => 'Poli Anak', 'desc' => 'Layanan kesehatan khusus anak mulai dari bayi, balita hingga remaja.', 'color' => '#EC4899', 'bg' => '#FCE7F3'],
                        ['icon' => 'fa-brain', 'title' => 'Poli Saraf', 'desc' => 'Penanganan gangguan sistem saraf seperti sakit kepala, vertigo, dan kesemutan.', 'color' => '#8B5CF6', 'bg' => '#EDE9FE'],
                        ['icon' => 'fa-tooth', 'title' => 'Poli Gigi', 'desc' => 'Perawatan kesehatan gigi dan mulut untuk senyum yang sehat dan percaya diri.', 'color' => '#3B82F6', 'bg' => '#DBEAFE'],
                        ['icon' => 'fa-users', 'title' => 'Pelayanan KB', 'desc' => 'Konsultasi dan layanan program keluarga berencana dengan metode yang aman.', 'color' => '#059669', 'bg' => '#D1FAE5'],
                        ['icon' => 'fa-syringe', 'title' => 'Imunisasi', 'desc' => 'Pemberian vaksin untuk bayi, anak, dan dewasa sesuai kebutuhan.', 'color' => '#D97706', 'bg' => '#FEF3C7'],
                        ['icon' => 'fa-flask', 'title' => 'Pemeriksaan Laboratorium', 'desc' => 'Pemeriksaan penunjang dengan peralatan modern dan hasil yang akurat.', 'color' => '#06B6D4', 'bg' => '#ECFEFF'],
                        ['icon' => 'fa-heart-pulse', 'title' => 'Medical Check Up', 'desc' => 'Pemeriksaan kesehatan menyeluruh untuk mengetahui kondisi tubuh Anda.', 'color' => '#EF4444', 'bg' => '#FEE2E2']
                    ];
                @endphp

                @foreach($layanan as $l)
                <div style="background: #fff; padding: 32px 24px; border-radius: 16px; border: 1px solid #E2E8F0; text-align: center; transition: all 0.3s ease; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
                    <div style="width: 56px; height: 56px; background: {{ $l['bg'] }}; color: {{ $l['color'] }}; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 22px;">
                        <i class="fa-solid {{ $l['icon'] }}"></i>
                    </div>
                    <h3 style="font-size: 16px; font-weight: 700; color: #0F172A; margin-bottom: 12px;">{{ $l['title'] }}</h3>
                    <p style="color: #64748B; font-size: 13px; line-height: 1.6; margin-bottom: 20px; height: 60px; overflow: hidden;">{{ $l['desc'] }}</p>
                    <a href="#" style="font-size: 13px; font-weight: 700; color: #2563EB; display: inline-flex; align-items: center; gap: 6px;">Selengkapnya <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i></a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

   <section style="padding: 80px 0; background: #F8FAFC;">
        <div class="container" style="display: grid; grid-template-columns: 1.2fr 1fr 1fr; gap: 24px; align-items: start;">
            
            <div>
                <span class="section-label" style="text-align: left; margin: 0 0 12px 0; display: inline-block; background: #E6F4EA; color: #14532D; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700;"><i class="fa-solid fa-arrow-right-to-bracket"></i> Mengapa Memilih Kami?</span>
                <h2 style="font-size: 28px; font-weight: 800; color: #0F172A; line-height: 1.3; margin-bottom: 32px; text-align: left;">
                    Pelayanan Kesehatan <br>Yang Membuat Anda <span style="color: #2563EB;">Nyaman</span>
                </h2>
                
                <div style="display: flex; flex-direction: column; gap: 24px;">
                    <div style="display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 44px; height: 44px; background: #E6F4EA; color: #16A34A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;"><i class="fa-solid fa-user-user"></i></div>
                        <div>
                            <h4 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">Dokter Profesional</h4>
                            <p style="font-size: 13px; color: #64748B; line-height: 1.4;">Dokter berpengalaman dan bersertifikasi di bidangnya.</p>
                        </div>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 44px; height: 44px; background: #EFF6FF; color: #2563EB; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <h4 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">Fasilitas Modern</h4>
                            <p style="font-size: 13px; color: #64748B; line-height: 1.4;">Didukung peralatan medis modern dan ruang yang nyaman.</p>
                        </div>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 44px; height: 44px; background: #FEF3C7; color: #D97706; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;"><i class="fa-solid fa-hand-holding-heart"></i></div>
                        <div>
                            <h4 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">Pelayanan Ramah</h4>
                            <p style="font-size: 13px; color: #64748B; line-height: 1.4;">Tim kami siap melayani dengan ramah dan penuh empati.</p>
                        </div>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 16px;">
                        <div style="width: 44px; height: 44px; background: #F3E8FF; color: #9333EA; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;"><i class="fa-solid fa-tags"></i></div>
                        <div>
                            <h4 style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">Harga Terjangkau</h4>
                            <p style="font-size: 13px; color: #64748B; line-height: 1.4;">Layanan berkualitas dengan biaya yang terjangkau.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div style="background: #fff; padding: 32px; border-radius: 16px; border: 1px solid #EEF2F7; box-shadow: 0 4px 20px rgba(0,0,0,0.01); height: 100%; display: flex; flex-direction: column; justify-content: space-between; gap: 24px;">
                <div>
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                        <div style="width: 36px; height: 36px; background: #EFF6FF; color: #2563EB; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px;"><i class="fa-regular fa-clock"></i></div>
                        <h3 style="font-size: 16px; font-weight: 700; color: #0F172A;">Jam Operasional</h3>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid #F1F5F9; font-size: 13.5px;">
                        <span style="color: #475569; font-weight: 500;">Senin - Jumat</span>
                        <span style="color: #0F172A; font-weight: 700;">08.00 - 20.00</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid #F1F5F9; font-size: 13.5px;">
                        <span style="color: #475569; font-weight: 500;">Sabtu</span>
                        <span style="color: #0F172A; font-weight: 700;">08.00 - 15.00</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 14px 0; font-size: 13.5px;">
                        <span style="color: #475569; font-weight: 500;">Minggu & Hari Libur</span>
                        <span style="color: #EF4444; font-weight: 700;"><i class="fa-solid fa-circle" style="font-size: 6px; vertical-align: middle; margin-right: 6px;"></i>Tutup</span>
                    </div>
                </div>

                <div style="background: #EFF6FF; padding: 20px; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                    <div>
                        <div style="font-size: 12px; font-weight: 700; color: #2563EB; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;"><i class="fa-solid fa-truck-medical"></i> Layanan Gawat Darurat</div>
                        <div style="font-size: 16px; font-weight: 800; color: #1E3A8A;">(022) 1234 5678</div>
                    </div>
                    <span style="font-size: 10.5px; background: #2563EB; color: #fff; padding: 5px 10px; border-radius: 6px; font-weight: 600; white-space: nowrap;">Tersedia 24 Jam</span>
                </div>
            </div>

            <div style="background: #fff; border-radius: 16px; border: 1px solid #EEF2F7; box-shadow: 0 4px 20px rgba(0,0,0,0.01); height: 100%; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden;">
                <div style="padding: 32px 32px 10px 32px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: #0F172A; margin-bottom: 20px;">Keunggulan Kami</h3>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 12px;">
                        <li style="display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #475569;">
                            <i class="fa-solid fa-circle-check" style="color: #16A34A;"></i> Waktu tunggu minimal
                        </li>
                        <li style="display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #475569;">
                            <i class="fa-solid fa-circle-check" style="color: #16A34A;"></i> Sistem antrean online
                        </li>
                        <li style="display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #475569;">
                            <i class="fa-solid fa-circle-check" style="color: #16A34A;"></i> Rekam medis terintegrasi
                        </li>
                        <li style="display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #475569;">
                            <i class="fa-solid fa-circle-check" style="color: #16A34A;"></i> Privasi pasien terjamin
                        </li>
                        <li style="display: flex; align-items: center; gap: 10px; font-size: 13.5px; color: #475569;">
                            <i class="fa-solid fa-circle-check" style="color: #16A34A;"></i> Konsultasi mudah & cepat
                        </li>
                    </ul>
                </div>
                <div style="width: 100%; height: 135px; background: url('https://images.unsplash.com/photo-1581579186913-45ac3e6efe93?auto=format&fit=crop&q=80&w=500') center/top no-repeat; background-size: cover;"></div>
            </div>

        </div>
    </section>

    <section style="padding: 40px 0;">
        <div class="container">
            <div style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); padding: 40px; border-radius: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px; color: #fff;">
                <div>
                    <span style="font-size: 12px; font-weight: 700; background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; display: inline-block; margin-bottom: 12px;">Butuh Layanan Kesehatan?</span>
                    <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 8px;">Daftar Sekarang Secara Online</h2>
                    <p style="font-size: 13.5px; color: #BFDBFE; max-width: 500px; line-height: 1.5;">Pilih layanan yang Anda butuhkan dan booking jadwal dengan mudah kapan saja, di mana saja melalui sistem kami.</p>
                </div>
                <a href="{{ route('register') }}" class="btn" style="background: #fff; color: #2563EB; padding: 14px 28px; border-radius: 9px; font-weight: 700; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;">
                    Daftar Sekarang <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
</main>
@endsection