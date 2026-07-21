@extends('layouts.public')

@section('title', 'Hubungi Kami - Klinik Umum')

@section('content')
<!-- ================= HERO SECTION ================= -->
<header class="relative bg-gradient-to-r from-[#eaf4f6] via-[#f7fbfb] to-white overflow-hidden min-h-[480px] flex items-center">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">

        <!-- Left Content -->
        <div class="lg:col-span-5 space-y-6">
            <span class="inline-flex items-center gap-2 bg-teal-50 border border-teal-100 text-medical-teal text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                <i class="fa-solid fa-phone"></i> HUBUNGI KAMI
            </span>
            <h1 class="text-4xl sm:text-5xl font-black text-medical-navy tracking-tight leading-tight">
                Hubungi Kami<br><span class="text-medical-teal">Kami Siap Membantu Anda</span>
            </h1>
            <p class="text-slate-500 text-sm sm:text-base font-medium leading-relaxed max-w-xl">
                Punya pertanyaan, butuh informasi, atau ingin membuat janji temu? Tim kami siap membantu Anda dengan pelayanan terbaik dan respons cepat.
            </p>

            <!-- Mini Badges -->
            <div class="pt-2 grid grid-cols-3 gap-3">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-medical-teal flex items-center justify-center text-xs shadow-sm"><i class="fa-solid fa-headset"></i></div>
                    <span class="text-[10px] font-extrabold text-medical-navy leading-tight">Respon Cepat<br><span class="text-slate-400 font-medium">Kami siap membantu Anda</span></span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-medical-teal flex items-center justify-center text-xs shadow-sm"><i class="fa-solid fa-user-shield"></i></div>
                    <span class="text-[10px] font-extrabold text-medical-navy leading-tight">Informasi Akurat<br><span class="text-slate-400 font-medium">Informasi yang valid dan terpercaya</span></span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-medical-teal flex items-center justify-center text-xs shadow-sm"><i class="fa-solid fa-heart"></i></div>
                    <span class="text-[10px] font-extrabold text-medical-navy leading-tight">Pelayanan Ramah<br><span class="text-slate-400 font-medium">Kami melayani dengan tulus dan profesional</span></span>
                </div>
            </div>
        </div>

        <!-- Right Content Backdrop -->
        <div class="lg:col-span-7 relative h-full min-h-[380px] hidden lg:block">
            <div class="absolute inset-0 rounded-l-[60px] shadow-2xl overflow-hidden">
                <!-- Menggunakan tag img biasa agar VS Code tidak mengiranya sebagai CSS -->
                <img src="{{ asset('images/sakit.jpg') }}" alt="Gedung Rumah Sakit" class="w-full h-full object-cover">

                <!-- Efek gradasi overlay di atas gambar -->
                <div class="absolute inset-0 bg-gradient-to-r from-[#eaf4f6]/40 to-transparent"></div>
            </div>
        </div>

    </div>
</header>

<!-- ================= INFORMASI KONTAK KAMI ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 pt-20 pb-12">
    <div class="text-center space-y-2 mb-16">
        <div class="flex items-center justify-center gap-2 text-medical-teal font-bold text-sm">
            <span>—</span>
            <h4>Informasi Kontak Kami</h4> <span>—</span>
        </div>
        <p class="text-slate-400 text-xs sm:text-sm">Anda dapat menghubungi kami melalui berbagai kanal berikut.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Telepon / WA -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col items-center text-center group hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center text-lg mb-4">
                <i class="fa-solid fa-phone"></i>
            </div>
            <h4 class="font-black text-medical-navy text-xs mb-2">Telepon / WhatsApp</h4>
            <p class="text-sm font-extrabold text-medical-teal mb-2">(021) 1234 5678</p>
            <p class="text-[10px] text-slate-400 font-medium leading-relaxed">Senin - Sabtu<br>08.00 - 17.00 WIB</p>
        </div>

        <!-- Email -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col items-center text-center group hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center text-lg mb-4">
                <i class="fa-regular fa-envelope"></i>
            </div>
            <h4 class="font-black text-medical-navy text-xs mb-2">Email</h4>
            <p class="text-xs font-extrabold text-medical-teal mb-3">info@klinikumum.id</p>
            <p class="text-[10px] text-slate-400 font-medium leading-relaxed">Kami akan merespons email Anda secepat mungkin.</p>
        </div>

        <!-- Alamat -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col items-center text-center group hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center text-lg mb-4">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <h4 class="font-black text-medical-navy text-xs mb-2">Alamat</h4>
            <p class="text-[10px] text-slate-400 font-medium leading-relaxed mb-4">Jl. Kesehatan No. 123<br>Setiabudi, Bandung 40162</p>
            <a href="#map-section" class="inline-flex items-center gap-2 border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-[10px] px-4 py-2 rounded-xl transition-all shadow-sm">
                Lihat di Peta <i class="fa-solid fa-arrow-right text-[8px]"></i>
            </a>
        </div>

        <!-- Jam Operasional -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col items-center text-center group hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center text-lg mb-4">
                <i class="fa-regular fa-clock"></i>
            </div>
            <h4 class="font-black text-medical-navy text-xs mb-2">Jam Operasional</h4>
            <p class="text-[10px] font-bold text-slate-700 leading-relaxed">Senin - Sabtu<br>08.00 - 17.00 WIB</p>
            <p class="text-[10px] font-bold text-rose-500 mt-2">Minggu & Libur Nasional<br>Tutup</p>
        </div>
    </div>
</section>

<!-- ================= FORM & MAP SECTION ================= -->
<section id="map-section" class="max-w-7xl mx-auto px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <!-- Form Kirim Pesan -->
    <div class="lg:col-span-5 bg-gradient-to-b from-slate-50 to-white border border-slate-100 p-8 rounded-[32px] shadow-sm space-y-6">
        <div class="space-y-1">
            <h3 class="font-black text-medical-navy text-base flex items-center gap-2">
                <i class="fa-regular fa-paper-plane text-medical-teal text-sm"></i> Kirim Pesan
            </h3>
            <p class="text-[11px] text-slate-400 font-medium">Isi formulir di bawah ini dan kami akan segera menghubungi Anda.</p>
        </div>

        <form action="#" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="relative">
                    <i class="fa-regular fa-user absolute left-4 top-3.5 text-slate-400 text-xs"></i>
                    <input type="text" name="name" placeholder="Nama Lengkap" class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-medical-teal transition-all shadow-sm">
                </div>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-4 top-3.5 text-slate-400 text-xs"></i>
                    <input type="email" name="email" placeholder="Email" class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-medical-teal transition-all shadow-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="relative">
                    <i class="fa-solid fa-phone absolute left-4 top-3.5 text-slate-400 text-xs"></i>
                    <input type="text" name="phone" placeholder="Nomor Telepon" class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-medical-teal transition-all shadow-sm">
                </div>
                <div class="relative">
                    <select name="subject" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-medical-teal text-slate-400 appearance-none transition-all shadow-sm">
                        <option value="" disabled selected>Pilih Subjek</option>
                        <option value="konsultasi">Konsultasi Umum</option>
                        <option value="janji">Janji Temu Dokter</option>
                        <option value="keluhan">Kritik & Saran</option>
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-4 top-4 text-slate-400 text-[10px] pointer-events-none"></i>
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-slate-500 uppercase tracking-wider pl-1">Pesan</label>
                <textarea name="message" rows="4" placeholder="Tulis pesan Anda di sini..." class="w-full p-4 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-medical-teal transition-all shadow-sm resize-none"></textarea>
            </div>

            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#008b9c] hover:bg-[#007280] text-white font-bold text-xs px-6 py-3 rounded-xl shadow-md transition-all">
                <i class="fa-regular fa-paper-plane text-[11px]"></i> Kirim Pesan
            </button>
        </form>
    </div>

    <!-- Google Maps Frame -->
    <div class="lg:col-span-7 h-full min-h-[380px] rounded-[32px] overflow-hidden border border-slate-100 shadow-sm relative">
        
            <iframe class="absolute inset-0 w-full h-full"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3971.7115520094076!2d122.61843889999999!3d-5.4606699!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2da476a30fcfefc7%3A0x35eeca6da4478668!2sSiloam%20Hospitals%20Buton!5e0!3m2!1sen!2sid!4v1784393497354!5m2!1sen!2sid" 
                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin">
            </iframe>"
        </iframe
    </div>
</section>

<!-- ================= PERTANYAAN YANG SERING DIAJUKAN (FAQ) ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
    <div class="text-center space-y-2 mb-12">
        <div class="flex items-center justify-center gap-2 text-medical-teal font-bold text-sm">
            <span>—</span>
            <h4>Pertanyaan yang Sering Diajukan</h4> <span>—</span>
        </div>
        <p class="text-slate-400 text-xs sm:text-sm">Temukan jawaban atas pertanyaan yang sering diajukan.</p>
    </div>

    <!-- Grid FAQ Akordeon -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
        <!-- FAQ 1 -->
        <div class="bg-[#f5f9fc] rounded-2xl border border-slate-100 overflow-hidden">
            <details class="group">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none">
                    <span class="text-xs font-bold text-medical-navy">1. Bagaimana cara membuat janji temu?</span>
                    <span class="text-medical-teal text-sm font-bold transition-transform group-open:rotate-45">+</span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-[11px] text-slate-500 font-medium leading-relaxed border-t border-slate-100/50 bg-white">
                    Anda bisa membuat janji temu secara online melalui tombol Pendaftaran di navbar halaman utama atau langsung menghubungi admin kami via WhatsApp resmi klinik.
                </div>
            </details>
        </div>

        <!-- FAQ 4 -->
        <div class="bg-[#f5f9fc] rounded-2xl border border-slate-100 overflow-hidden">
            <details class="group">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none">
                    <span class="text-xs font-bold text-medical-navy">4. Metode pembayaran apa saja yang diterima?</span>
                    <span class="text-medical-teal text-sm font-bold transition-transform group-open:rotate-45">+</span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-[11px] text-slate-500 font-medium leading-relaxed border-t border-slate-100/50 bg-white">
                    Kami menerima pembayaran tunai, kartu debit/kredit, QRIS, serta berbagai asuransi komersial yang bekerja sama dengan klinik kami.
                </div>
            </details>
        </div>

        <!-- FAQ 2 -->
        <div class="bg-[#f5f9fc] rounded-2xl border border-slate-100 overflow-hidden">
            <details class="group">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none">
                    <span class="text-xs font-bold text-medical-navy">2. Apakah klinik buka pada hari Minggu?</span>
                    <span class="text-medical-teal text-sm font-bold transition-transform group-open:rotate-45">+</span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-[11px] text-slate-500 font-medium leading-relaxed border-t border-slate-100/50 bg-white">
                    Mohon maaf, operasional reguler klinik hanya melayani dari hari Senin hingga Sabtu. Hari Minggu dan Libur Nasional operasional kami tutup.
                </div>
            </details>
        </div>

        <!-- FAQ 5 -->
        <div class="bg-[#f5f9fc] rounded-2xl border border-slate-100 overflow-hidden">
            <details class="group">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none">
                    <span class="text-xs font-bold text-medical-navy">5. Bagaimana jika ingin konsultasi online?</span>
                    <span class="text-medical-teal text-sm font-bold transition-transform group-open:rotate-45">+</span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-[11px] text-slate-500 font-medium leading-relaxed border-t border-slate-100/50 bg-white">
                    Layanan konsultasi online atau telekonsultasi terjadwal bisa diakses melalui aplikasi mobile resmi Klinik Umum yang tersedia di Google Play Store dan App Store.
                </div>
            </details>
        </div>

        <!-- FAQ 3 -->
        <div class="bg-[#f5f9fc] rounded-2xl border border-slate-100 overflow-hidden">
            <details class="group">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none">
                    <span class="text-xs font-bold text-medical-navy">3. Apakah melayani pasien BPJS?</span>
                    <span class="text-medical-teal text-sm font-bold transition-transform group-open:rotate-45">+</span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-[11px] text-slate-500 font-medium leading-relaxed border-t border-slate-100/50 bg-white">
                    Ya, klinik kami melayani pasien BPJS Kesehatan sebagai Fasilitas Kesehatan Tingkat Pertama (FKTP) sesuai dengan prosedur rujukan yang berlaku.
                </div>
            </details>
        </div>

        <!-- FAQ 6 -->
        <div class="bg-[#f5f9fc] rounded-2xl border border-slate-100 overflow-hidden">
            <details class="group">
                <summary class="flex items-center justify-between p-5 cursor-pointer list-none select-none">
                    <span class="text-xs font-bold text-medical-navy">6. Apakah bisa membatalkan janji temu?</span>
                    <span class="text-medical-teal text-sm font-bold transition-transform group-open:rotate-45">+</span>
                </summary>
                <div class="px-5 pb-5 pt-1 text-[11px] text-slate-500 font-medium leading-relaxed border-t border-slate-100/50 bg-white">
                    Bisa. Pembatalan atau perubahan jadwal diharapkan dapat dilakukan paling lambat 2 jam sebelum waktu janji temu melalui WhatsApp Admin Klinik.
                </div>
            </details>
        </div>
    </div>

    <!-- Masih ada pertanyaan? Banner -->
    <div class="mt-8 bg-gradient-to-r from-slate-50 to-white border border-slate-100 rounded-3xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-4 text-center sm:text-left">
            <div class="w-12 h-12 bg-teal-50 text-medical-teal rounded-2xl flex items-center justify-center text-xl shadow-sm"><i class="fa-regular fa-calendar-plus"></i></div>
            <div>
                <h5 class="text-xs font-black text-medical-navy">Masih ada pertanyaan lain?</h5>
                <p class="text-[10px] text-slate-400 font-medium mt-0.5">Hubungi kami langsung melalui telepon atau WhatsApp untuk mendapatkan bantuan.</p>
            </div>
        </div>
        <a href="https://wa.me/622112345678" target="_blank" class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs px-5 py-2.5 rounded-xl transition-all shadow-sm">
            <i class="fa-solid fa-phone text-medical-teal text-[11px]"></i> Hubungi Kami
        </a>
    </div>
</section>
@endsection