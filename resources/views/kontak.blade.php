@extends('layouts.public')

@section('title', 'Kontak Kami - Klinik Sehat')

@section('content')
<main style="background-color: #F8FAFC; font-family: 'Inter', sans-serif; overflow-x: hidden;">

    <!-- ==========================================
         1. HERO SECTION & CONTACT INFO BADGES
         ========================================== -->
    <section style="padding: 60px 0 40px; background: #fff;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; flex-wrap: wrap;">
                
                <!-- Kiri: Heading & Info -->
                <div style="position: relative; z-index: 2;">
                    <span style="display: inline-block; background: #E6F4EA; color: #16A34A; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 20px;">
                        <span style="display: inline-block; width: 6px; height: 6px; background: #16A34A; border-radius: 50%; margin-right: 6px; vertical-align: middle;"></span>Hubungi Kami
                    </span>
                    <h1 style="font-size: 42px; font-weight: 800; color: #0F172A; line-height: 1.2; margin-bottom: 20px;">
                        Kami Siap <span style="color: #2563EB;">Membantu Kesehatan</span> Anda
                    </h1>
                    <p style="color: #64748B; font-size: 15px; line-height: 1.6; margin-bottom: 40px; max-width: 500px;">
                        Punya pertanyaan, butuh informasi, atau ingin melakukan konsultasi? Tim kami siap membantu Anda kapan saja.
                    </p>

                    <!-- Row Kotak Info (Melayang Tipis) -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 12px; margin-top: 20px;">
                        <!-- Telepon -->
                        <div style="background: #fff; padding: 16px; border-radius: 12px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
                            <div style="width: 36px; height: 36px; background: #E6F4EA; color: #16A34A; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; font-size: 16px;"><i class="fa-solid fa-phone"></i></div>
                            <h4 style="font-size: 12px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">Telepon</h4>
                            <p style="font-size: 11px; font-weight: 700; color: #1E293B; margin-bottom: 6px;">(022) 1234 5678</p>
                            <p style="font-size: 10px; color: #64748B; line-height: 1.3;">Senin - Sabtu<br>08.00 - 20.00</p>
                        </div>
                        <!-- Email -->
                        <div style="background: #fff; padding: 16px; border-radius: 12px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
                            <div style="width: 36px; height: 36px; background: #EFF6FF; color: #2563EB; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; font-size: 16px;"><i class="fa-solid fa-envelope"></i></div>
                            <h4 style="font-size: 12px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">Email</h4>
                            <p style="font-size: 11px; font-weight: 700; color: #1E293B; margin-bottom: 6px; word-break: break-all;">info@kliniksehat.co.id</p>
                            <p style="font-size: 10px; color: #64748B; line-height: 1.3;">Respon cepat<br>setiap hari</p>
                        </div>
                        <!-- Alamat -->
                        <div style="background: #fff; padding: 16px; border-radius: 12px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
                            <div style="width: 36px; height: 36px; background: #F3E8FF; color: #8B5CF6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; font-size: 16px;"><i class="fa-solid fa-location-dot"></i></div>
                            <h4 style="font-size: 12px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">Alamat</h4>
                            <p style="font-size: 11px; font-weight: 700; color: #1E293B; margin-bottom: 4px;">Jl. Kesehatan No. 123</p>
                            <p style="font-size: 10px; color: #64748B; line-height: 1.3;">Sukajadi, Bandung 40162</p>
                        </div>
                        <!-- Jam Operasional -->
                        <div style="background: #fff; padding: 16px; border-radius: 12px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
                            <div style="width: 36px; height: 36px; background: #FEF3C7; color: #D97706; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; font-size: 16px;"><i class="fa-regular fa-clock"></i></div>
                            <h4 style="font-size: 12px; font-weight: 700; color: #0F172A; margin-bottom: 4px;">Jam Operasional</h4>
                            <p style="font-size: 10px; color: #475569; line-height: 1.3; margin-bottom: 2px;"><span style="font-weight: 700; color:#1E293B;">Senin - Jumat</span><br>08.00 - 20.00</p>
                            <p style="font-size: 10px; color: #475569; line-height: 1.3;"><span style="font-weight: 700; color:#1E293B;">Sabtu</span><br>08.00 - 15.00</p>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Gambar Gedung Klinik Sehat -->
                <div style="position: relative; display: flex; justify-content: center;">
                    <div style="width: 100%; max-width: 550px; height: 380px; background: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&q=80&w=600') center/cover no-repeat; border-radius: 24px; box-shadow: 0 20px 40px -15px rgba(0,0,0,0.15); position: relative; overflow: hidden;">
                        <!-- Mini Plang/Signage di depan Gedung -->
                        <div style="position: absolute; bottom: 24px; right: 24px; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(8px); padding: 16px; border-radius: 12px; color: #fff; border: 1px solid rgba(255,255,255,0.1); width: 160px;">
                            <div style="font-size: 12px; font-weight: 800; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;"><i class="fa-solid fa-house-medical" style="color: #3B82F6;"></i> KLINIK SEHAT</div>
                            <div style="font-size: 10px; color: #94A3B8; display: flex; flex-direction: column; gap: 4px;">
                                <span>• Poli Umum</span>
                                <span>• Poli Gigi</span>
                                <span>• Laboratorium</span>
                                <span>• Apotek</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================
         2. LOKASI MAPS & FORM KIRIM PESAN
         ========================================== -->
    <section style="padding: 60px 0;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            <div style="display: grid; grid-template-columns: 1fr 1.1fr; gap: 32px; align-items: start;">
                
                <!-- Kiri: Peta Lokasi -->
                <div style="background: #fff; padding: 32px; border-radius: 20px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01);">
                    <h3 style="font-size: 20px; font-weight: 800; color: #0F172A; margin-bottom: 6px;">Lokasi Kami</h3>
                    <p style="font-size: 13px; color: #64748B; margin-bottom: 24px;">Temukan lokasi kami dengan mudah melalui peta di bawah ini.</p>
                    
                    <!-- Frame Mockup Google Maps -->
                    <div style="width: 100%; height: 280px; border-radius: 12px; overflow: hidden; position: relative; border: 1px solid #E2E8F0;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.0317539077243!2d107.59124437430588!3d-6.886811467387401!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6f1406e6907%3A0x88f6af2cb0b0!2sSukajadi%2C%20Bandung%20City%2C%20West%20Java!5e0!3m2!1sen!2sid!4v1710000000000!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <!-- Petunjuk Arah Multi Platform -->
                    <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 40px; height: 40px; background: #EFF6FF; color: #2563EB; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px;"><i class="fa-solid fa-map-location-dot"></i></div>
                            <div>
                                <h4 style="font-size: 13px; font-weight: 700; color: #0F172A;">Petunjuk Arah</h4>
                                <p style="font-size: 11px; color: #64748B;">Dapatkan rute terbaik menuju Klinik Sehat.</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <a href="https://maps.google.com" target="_blank" style="padding: 10px 16px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 12px; font-weight: 700; color: #334155; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; background: #fff;">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Google_Maps_icon_2020.svg" width="14" alt=""> Google Maps
                            </a>
                            <a href="https://waze.com" target="_blank" style="padding: 10px 16px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 12px; font-weight: 700; color: #334155; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; background: #fff;">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/6/66/Waze_icon.svg" width="14" alt=""> Waze
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Form Kirim Pesan -->
                <div style="background: #fff; padding: 32px; border-radius: 20px; border: 1px solid #E2E8F0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); position: relative;">
                    <!-- Ilustrasi Surat Melayang di Atas Kanan -->
                    <div style="position: absolute; top: -15px; right: 20px; width: 80px; height: 80px; background: url('https://illustrations.popsy.co/blue/sending-messages.svg') center/contain no-repeat; pointer-events: none;"></div>
                    
                    <h3 style="font-size: 20px; font-weight: 800; color: #0F172A; margin-bottom: 6px;">Kirim Pesan</h3>
                    <p style="font-size: 13px; color: #64748B; margin-bottom: 24px;">Isi formulir di bawah ini dan kami akan segera menghubungi Anda.</p>

                    <form action="#" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
                        @csrf
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">Nama Lengkap</label>
                                <input type="text" placeholder="Masukkan nama lengkap Anda" style="width: 100%; padding: 12px 16px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">Email</label>
                                <input type="email" placeholder="Masukkan email Anda" style="width: 100%; padding: 12px 16px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box;">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">Nomor Telepon</label>
                                <input type="text" placeholder="Masukkan nomor telepon Anda" style="width: 100%; padding: 12px 16px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">Subjek</label>
                                <select style="width: 100%; padding: 12px 16px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; color: #475569; background: #fff; outline: none; box-sizing: border-box;">
                                    <option value="">Pilih subjek</option>
                                    <option value="konsultasi">Konsultasi Medis</option>
                                    <option value="keluhan">Kritik & Saran</option>
                                    <option value="kemitraan">Kemitraan/Kerjasama</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">Pesan</label>
                            <textarea rows="4" placeholder="Tuliskan pesan Anda di sini..." style="width: 100%; padding: 12px 16px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; resize: none; box-sizing: border-box;"></textarea>
                        </div>

                        <button type="submit" style="width: 100%; background: #2563EB; color: #fff; border: none; padding: 14px; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 8px;">
                            Kirim Pesan <i class="fa-solid fa-paper-plane" style="font-size: 12px;"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================
         3. FAQ (PERTANYAAN SEPUTAR KLINIK) & SOSMED
         ========================================== -->
    <section style="padding: 40px 0 60px;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 32px; align-items: start;">
                
                <!-- Kiri: FAQ Accordion -->
                <div>
                    <h3 style="font-size: 22px; font-weight: 800; color: #0F172A; margin-bottom: 24px;">Pertanyaan yang Sering Diajukan</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <!-- FAQ Item 1 (Open by Default) -->
                        <div class="faq-item" style="background: #fff; border-radius: 12px; border: 1px solid #E2E8F0; overflow: hidden;">
                            <div class="faq-trigger" style="padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; background: #FFF;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="color: #2563EB; font-size: 16px;"><i class="fa-solid fa-user-gear"></i></div>
                                    <h4 style="font-size: 14px; font-weight: 700; color: #0F172A;">Bagaimana cara melakukan pendaftaran online?</h4>
                                </div>
                                <span class="faq-icon" style="font-size: 14px; color: #64748B; font-weight: bold;">−</span>
                            </div>
                            <div class="faq-content" style="padding: 0 24px 20px 52px; font-size: 13px; color: #64748B; line-height: 1.6; display: block;">
                                Anda dapat melakukan pendaftaran online dengan menekan menu Pendaftaran Online pada website atau aplikasi utama kami. Pilih dokter spesialis, tanggal, dan jam yang masih tersedia, lalu selesaikan input data diri Anda.
                            </div>
                        </div>

                        <!-- FAQ Item 2 -->
                        <div class="faq-item" style="background: #fff; border-radius: 12px; border: 1px solid #E2E8F0; overflow: hidden;">
                            <div class="faq-trigger" style="padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; background: #FFF;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="color: #2563EB; font-size: 16px;"><i class="fa-solid fa-calendar-xmark"></i></div>
                                    <h4 style="font-size: 14px; font-weight: 700; color: #0F172A;">Apakah bisa membatalkan jadwal konsultasi?</h4>
                                </div>
                                <span class="faq-icon" style="font-size: 14px; color: #64748B; font-weight: bold;">+</span>
                            </div>
                            <div class="faq-content" style="padding: 0 24px 20px 52px; font-size: 13px; color: #64748B; line-height: 1.6; display: none;">
                                Ya, pembatalan jadwal dapat dilakukan selambat-lambatnya 2 jam sebelum jadwal konsultasi dimulai melalui dashboard akun Anda atau menghubungi call center.
                            </div>
                        </div>

                        <!-- FAQ Item 3 -->
                        <div class="faq-item" style="background: #fff; border-radius: 12px; border: 1px solid #E2E8F0; overflow: hidden;">
                            <div class="faq-trigger" style="padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; background: #FFF;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="color: #2563EB; font-size: 16px;"><i class="fa-solid fa-credit-card"></i></div>
                                    <h4 style="font-size: 14px; font-weight: 700; color: #0F172A;">Metode pembayaran apa saja yang tersedia?</h4>
                                </div>
                                <span class="faq-icon" style="font-size: 14px; color: #64748B; font-weight: bold;">+</span>
                            </div>
                            <div class="faq-content" style="padding: 0 24px 20px 52px; font-size: 13px; color: #64748B; line-height: 1.6; display: none;">
                                Kami menerima pembayaran tunai, debit, kartu kredit, transfer bank via Mandiri Tabungan, serta integrasi berbagai asuransi kesehatan utama nasional.
                            </div>
                        </div>

                        <!-- FAQ Item 4 -->
                        <div class="faq-item" style="background: #fff; border-radius: 12px; border: 1px solid #E2E8F0; overflow: hidden;">
                            <div class="faq-trigger" style="padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; background: #FFF;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="color: #2563EB; font-size: 16px;"><i class="fa-solid fa-file-medical"></i></div>
                                    <h4 style="font-size: 14px; font-weight: 700; color: #0F172A;">Bagaimana cara mengakses rekam medis saya?</h4>
                                </div>
                                <span class="faq-icon" style="font-size: 14px; color: #64748B; font-weight: bold;">+</span>
                            </div>
                            <div class="faq-content" style="padding: 0 24px 20px 52px; font-size: 13px; color: #64748B; line-height: 1.6; display: none;">
                                Rekam medis pasien terenkripsi secara aman dan dapat Anda akses langsung kapan saja melalui aplikasi web ini setelah melakukan proses autentikasi akun resmi Anda.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ranan: Ikuti Kami & Live Chat -->
                <div style="display: flex; flex-direction: column; gap: 24px;">
                    <!-- Kotak Sosmed -->
                    <div style="background: #fff; padding: 28px; border-radius: 20px; border: 1px solid #E2E8F0;">
                        <h3 style="font-size: 16px; font-weight: 800; color: #0F172A; margin-bottom: 6px;">Ikuti Kami</h3>
                        <p style="font-size: 12px; color: #64748B; margin-bottom: 24px;">Dapatkan informasi kesehatan terbaru dan promo menarik melalui media sosial kami.</p>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; text-align: center;">
                            <a href="#" style="text-decoration: none; color: #0F172A; display: flex; flex-direction: column; items: center; gap: 6px; font-size: 11px; font-weight: 600;">
                                <div style="width: 44px; height: 44px; background: #FDF2F8; color: #DB2777; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; margin: 0 auto;"><i class="fa-brands fa-instagram"></i></div>
                                Instagram
                            </a>
                            <a href="#" style="text-decoration: none; color: #0F172A; display: flex; flex-direction: column; items: center; gap: 6px; font-size: 11px; font-weight: 600;">
                                <div style="width: 44px; height: 44px; background: #EFF6FF; color: #1D4ED8; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; margin: 0 auto;"><i class="fa-brands fa-facebook"></i></div>
                                Facebook
                            </a>
                            <a href="#" style="text-decoration: none; color: #0F172A; display: flex; flex-direction: column; items: center; gap: 6px; font-size: 11px; font-weight: 600;">
                                <div style="width: 44px; height: 44px; background: #FEF2F2; color: #DC2626; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; margin: 0 auto;"><i class="fa-brands fa-youtube"></i></div>
                                YouTube
                            </a>
                            <a href="#" style="text-decoration: none; color: #0F172A; display: flex; flex-direction: column; items: center; gap: 6px; font-size: 11px; font-weight: 600;">
                                <div style="width: 44px; height: 44px; background: #E6F4EA; color: #16A34A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; margin: 0 auto;"><i class="fa-brands fa-whatsapp"></i></div>
                                WhatsApp
                            </a>
                        </div>
                    </div>

                    <!-- Kotak Urgent Bantuan WhatsApp -->
                    <div style="background: #fff; padding: 28px; border-radius: 20px; border: 1px solid #E2E8F0; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 16px;">
                        <div style="position: relative; z-index: 2;">
                            <div style="font-size: 12px; font-weight: 800; color: #1E3A8A; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;"><i class="fa-solid fa-headset" style="color: #2563EB;"></i> Butuh Bantuan Segera?</div>
                            <p style="font-size: 11px; color: #64748B; line-height: 1.4; margin-bottom: 16px; max-width: 200px;">Hubungi layanan pelanggan kami melalui WhatsApp untuk respon lebih cepat.</p>
                            <a href="https://wa.me/62812345678" target="_blank" style="padding: 10px 18px; background: #fff; border: 1px solid #16A34A; border-radius: 8px; font-size: 12px; font-weight: 700; color: #16A34A; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                                <i class="fa-brands fa-whatsapp" style="font-size: 14px;"></i> Chat via WhatsApp
                            </a>
                        </div>
                        <!-- Ilustrasi Headset Customer Service Transparan Menghadap ke Kiri -->
                        <div style="width: 100px; height: 100px; background: url('https://illustrations.popsy.co/blue/customer-support.svg') center/contain no-repeat; opacity: 0.15; pointer-events: none; transform: scaleX(-1);"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ==========================================
         4. FOOTER CALL TO ACTION (CTA BLUE BANNER)
         ========================================== -->
    <section style="padding: 20px 0 60px;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            <div style="background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); padding: 36px 48px; border-radius: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px; color: #fff; position: relative; overflow: hidden;">
                <!-- Efek Hiasan Plus (+) Rumah Sakit di Background -->
                <div style="position: absolute; left: 3%; top: 20%; font-size: 40px; color: rgba(255,255,255,0.06); pointer-events: none;"><i class="fa-solid fa-plus"></i></div>
                <div style="position: absolute; right: 5%; bottom: 10%; font-size: 56px; color: rgba(255,255,255,0.06); pointer-events: none;"><i class="fa-solid fa-plus"></i></div>

                <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
                    <!-- Ilustrasi Dokter Perempuan -->
                    <img src="https://illustrations.popsy.co/blue/medical-care.svg" style="width: 110px; height: 110px; margin-top: -20px; margin-bottom: -20px; object-fit: contain;" alt="Dokter">
                    <div>
                        <h3 style="font-size: 22px; font-weight: 800; margin-bottom: 6px;">Kami selalu siap membantu Anda</h3>
                        <p style="font-size: 13px; color: #BFDBFE; max-width: 480px; line-height: 1.5;">Kesehatan Anda adalah prioritas utama kami. Jangan ragu untuk menghubungi kami kapan saja.</p>
                    </div>
                </div>
                <a href="#" style="background: #fff; color: #2563EB; padding: 14px 24px; border-radius: 8px; font-weight: 700; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);">
                    Hubungi Kami Sekarang <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                </a>
            </div>
        </div>
    </section>

</main>

<!-- ==========================================
     5. JAVASCRIPT VANILLA UNTUK ACCORDION FAQ
     ========================================== -->
<script>
    document.querySelectorAll('.faq-trigger').forEach(trigger => {
        trigger.addEventListener('click', () => {
            const content = trigger.nextElementSibling;
            const icon = trigger.querySelector('.faq-icon');
            
            // Toggle open/close item yang diklik
            if (content.style.display === 'block') {
                content.style.display = 'none';
                icon.textContent = '+';
            } else {
                content.style.display = 'block';
                icon.textContent = '−';
            }
        });
    });
</script>
@endsection