<script>
(function () {
    const namaInput    = document.getElementById('namaPoli');
    const tarifDisplay = document.getElementById('tarifDisplay');
    const tarifHidden  = document.getElementById('tarifKonsultasi');
    const radioAktif   = document.getElementById('statusAktif');
    const radioNonaktif= document.getElementById('statusNonaktif');
    const statusHint   = document.getElementById('statusHint');

    const ppIcon  = document.getElementById('ppIcon');
    const ppName  = document.getElementById('ppName');
    const ppDesc  = document.getElementById('ppDesc');
    const ppBadge = document.getElementById('ppBadge');

    // Mapping ikon + warna per kata kunci nama poli (mirror dari PoliController)
    // Mapping ikon + warna per nama poli
const ICONS = [
    [/umum/i,                 'fa-stethoscope',      '#3B82F6', '#EFF6FF'],
    [/gigi/i,                 'fa-tooth',            '#14B8A6', '#F0FDFA'],
    [/anak/i,                 'fa-baby',             '#EC4899', '#FDF2F8'],
    [/penyakit dalam/i,       'fa-user-doctor',      '#2563EB', '#DBEAFE'],
    [/saraf/i,                'fa-brain',            '#A855F7', '#FAF5FF'],
    [/jantung/i,              'fa-heart-pulse',      '#EF4444', '#FEF2F2'],
    [/paru/i,                 'fa-lungs',            '#06B6D4', '#ECFEFF'],
    [/kandungan/i,            'fa-person-pregnant',  '#8B5CF6', '#F5F3FF'],
    [/bedah/i,                'fa-user-doctor',      '#DC2626', '#FEF2F2'],
    [/mata/i,                 'fa-eye',              '#0EA5E9', '#F0F9FF'],
    [/tht/i,                  'fa-ear-listen',       '#10B981', '#ECFDF5'],
    [/kulit/i,                'fa-hand-sparkles',    '#F59E0B', '#FFFBEB'],
    [/ortopedi/i,             'fa-bone',             '#7C3AED', '#F5F3FF'],
    [/urologi/i,              'fa-kidneys',          '#0891B2', '#ECFEFF'],
    [/psikiatri/i,            'fa-head-side-virus',  '#9333EA', '#FAF5FF'],
    [/gizi/i,                 'fa-apple-whole',      '#22C55E', '#F0FDF4'],
    [/rehabilitasi/i,         'fa-person-walking',   '#0F766E', '#F0FDFA'],
    [/anestesi/i,             'fa-syringe',          '#6366F1', '#EEF2FF'],
    [/laboratorium/i,         'fa-flask',            '#EAB308', '#FEFCE8'],
    [/radiologi/i,            'fa-x-ray',            '#475569', '#F8FAFC'],
    [/fisioterapi/i,          'fa-dumbbell',         '#F97316', '#FFF7ED'],
    [/hemodialisa/i,          'fa-droplet',          '#2563EB', '#EFF6FF'],
    [/vaksinasi/i,            'fa-syringe',          '#10B981', '#ECFDF5'],
    [/mcu|medical check up/i, 'fa-notes-medical',    '#0EA5E9', '#F0F9FF'],
    [/telemedicine/i,         'fa-laptop-medical',   '#6366F1', '#EEF2FF'],
];

// Mapping deskripsi otomatis
const DESC = [
    [/umum/i,                 'Pemeriksaan dan pengobatan penyakit umum.'],
    [/gigi/i,                 'Pemeriksaan, perawatan, dan konsultasi kesehatan gigi dan mulut.'],
    [/anak/i,                 'Layanan kesehatan khusus bayi, anak, dan remaja.'],
    [/penyakit dalam/i,       'Menangani penyakit pada organ dalam orang dewasa.'],
    [/saraf/i,                'Menangani gangguan pada sistem saraf pusat dan tepi.'],
    [/jantung/i,              'Pemeriksaan, konsultasi, dan pengobatan penyakit jantung.'],
    [/paru/i,                 'Menangani penyakit pada sistem pernapasan dan paru-paru.'],
    [/kandungan/i,            'Layanan kesehatan ibu hamil, persalinan, dan reproduksi wanita.'],
    [/bedah/i,                'Konsultasi dan tindakan pembedahan sesuai indikasi medis.'],
    [/mata/i,                 'Pemeriksaan dan pengobatan gangguan kesehatan mata.'],
    [/tht/i,                  'Menangani penyakit telinga, hidung, dan tenggorokan.'],
    [/kulit/i,                'Pemeriksaan dan pengobatan penyakit kulit serta kelamin.'],
    [/ortopedi/i,             'Menangani gangguan tulang, sendi, dan otot.'],
    [/urologi/i,              'Pemeriksaan dan pengobatan gangguan saluran kemih dan reproduksi pria.'],
    [/psikiatri/i,            'Layanan konsultasi kesehatan jiwa dan gangguan mental.'],
    [/gizi/i,                 'Konsultasi pola makan dan terapi gizi sesuai kondisi pasien.'],
    [/rehabilitasi/i,         'Pemulihan fungsi tubuh melalui terapi medis.'],
    [/anestesi/i,             'Pelayanan anestesi dan manajemen nyeri pasien.'],
    [/laboratorium/i,         'Pemeriksaan laboratorium sebagai penunjang diagnosis.'],
    [/radiologi/i,            'Pemeriksaan pencitraan seperti rontgen, USG, CT Scan, dan MRI.'],
    [/fisioterapi/i,          'Terapi fisik untuk memulihkan fungsi gerak tubuh.'],
    [/hemodialisa/i,          'Pelayanan cuci darah bagi pasien dengan gangguan ginjal.'],
    [/vaksinasi/i,            'Pelayanan imunisasi dan vaksinasi bagi masyarakat.'],
    [/mcu|medical check up/i, 'Pemeriksaan kesehatan menyeluruh untuk evaluasi kondisi tubuh.'],
    [/telemedicine/i,         'Layanan konsultasi kesehatan secara daring dengan dokter.'],
];

    function formatRupiah(value) {
        const digits = value.replace(/\D/g, '');
        if (!digits) return '';
        return Number(digits).toLocaleString('id-ID');
    }

    function updatePreview() {
        const nama = namaInput.value.trim();
        ppName.textContent = nama || 'Nama Poli';

        const iconMatch = ICONS.find(([re]) => re.test(nama));
        const [, icon, color, bg] = iconMatch || [null, 'fa-hospital', '#3B82F6', '#EFF6FF'];
        ppIcon.style.background = bg;
        ppIcon.style.color = color;
        ppIcon.innerHTML = `<i class="fa-solid ${icon}"></i>`;

        const descMatch = DESC.find(([re]) => re.test(nama));
        ppDesc.textContent = nama
            ? (descMatch ? descMatch[1] : `Pemeriksaan dan pelayanan kesehatan di ${nama}.`)
            : 'Deskripsi poli akan muncul di sini secara otomatis.';
    }

    function updateStatus() {
        const aktif = radioAktif.checked;
        if (statusHint) {
            statusHint.textContent = aktif
                ? 'Aktif — tampil di pendaftaran pasien'
                : 'Nonaktif — disembunyikan dari pendaftaran pasien';
        }
        if (ppBadge) {
            ppBadge.textContent = aktif ? 'Aktif' : 'Nonaktif';
            ppBadge.classList.toggle('pc-badge-aktif', aktif);
            ppBadge.classList.toggle('pc-badge-nonaktif', !aktif);
        }
    }

    // ── Nama poli → update preview ──
    namaInput.addEventListener('input', updatePreview);

    // ── Tarif: format ribuan saat mengetik, simpan angka mentah di hidden input ──
    tarifDisplay.value = tarifHidden.value ? formatRupiah(tarifHidden.value) : '';
    tarifDisplay.addEventListener('input', function () {
        const digits = this.value.replace(/\D/g, '');
        tarifHidden.value = digits;
        this.value = formatRupiah(this.value);
    });

    // ── Toggle status (radio Aktif / Nonaktif) ──
    radioAktif.addEventListener('change', updateStatus);
    radioNonaktif.addEventListener('change', updateStatus);

    // Inisialisasi saat halaman dimuat (penting untuk halaman Edit)
    updatePreview();
    updateStatus();
})();
</script>