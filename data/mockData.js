// Central Mock Data Repository for KenalObat Frontend Development

const MOCK_CATEGORIES = [
  { id: 1, nama_kategori: 'Analgesik', slug: 'analgesik', total_obat: 2, created_at: '2026-01-10T08:00:00Z', updated_at: '2026-01-10T08:00:00Z' },
  { id: 2, nama_kategori: 'Antibiotik', slug: 'antibiotik', total_obat: 2, created_at: '2026-01-11T09:30:00Z', updated_at: '2026-01-11T09:30:00Z' },
  { id: 3, nama_kategori: 'Antihistamin', slug: 'antihistamin', total_obat: 1, created_at: '2026-01-12T10:15:00Z', updated_at: '2026-01-12T10:15:00Z' },
  { id: 4, nama_kategori: 'Rehidrasi', slug: 'rehidrasi', total_obat: 1, created_at: '2026-01-13T11:00:00Z', updated_at: '2026-01-13T11:00:00Z' }
];

const MOCK_MEDICINES = [
  {
    id: 1,
    nama_obat: 'Paracetamol',
    kategori_id: 1,
    nama_kategori: 'Analgesik',
    deskripsi_singkat: 'Meredakan demam dan nyeri ringan hingga sedang.',
    gambar_obat: 'assets/obat/paracetamol.png',
    zat_aktif: 'Paracetamol 500 mg',
    dosis_atau_kekuatan: '500 mg',
    manfaat_obat: 'Membantu menurunkan demam dan meredakan nyeri ringan hingga sedang seperti sakit kepala dan sakit gigi.',
    aturan_pakai: 'Dewasa: 1-2 kaplet, 3-4 kali sehari setelah makan. Perhatikan dosis maksimal harian.',
    efek_samping: 'Penggunaan berlebihan dapat meningkatkan risiko gangguan fungsi hati.',
    peringatan_obat: 'Jangan melebihi dosis yang dianjurkan dan perhatikan obat lain yang juga mengandung Paracetamol.',
    is_featured: true,
    created_at: '2026-02-01T10:00:00Z',
    updated_at: '2026-02-01T10:00:00Z'
  },
  {
    id: 2,
    nama_obat: 'Amoxicillin',
    kategori_id: 2,
    nama_kategori: 'Antibiotik',
    deskripsi_singkat: 'Antibiotik untuk meredakan infeksi bakteri tertentu.',
    gambar_obat: 'assets/obat/amoxcillin.jpg',
    zat_aktif: 'Amoxicillin Trihydrate 500 mg',
    dosis_atau_kekuatan: '500 mg',
    manfaat_obat: 'Digunakan untuk mengatasi infeksi saluran pernapasan, kulit, dan kemih akibat bakteri peka.',
    aturan_pakai: 'Diminum sesuai resep dokter, wajib dihabiskan sesuai durasi yang ditentukan.',
    efek_samping: 'Dapat menyebabkan mual, diare ringan, atau reaksi alergi pada pasien sensitif.',
    peringatan_obat: 'Harus dengan resep dokter. Hindari jika memiliki riwayat alergi terhadap antibiotik penisilin.',
    is_featured: true,
    created_at: '2026-02-05T14:20:00Z',
    updated_at: '2026-02-05T14:20:00Z'
  },
  {
    id: 3,
    nama_obat: 'Cetirizine',
    kategori_id: 3,
    nama_kategori: 'Antihistamin',
    deskripsi_singkat: 'Membantu meredakan gejala alergi dan gatal.',
    gambar_obat: 'assets/obat/cetirezine.jpg',
    zat_aktif: 'Cetirizine HCI 10 mg',
    dosis_atau_kekuatan: '10 mg',
    manfaat_obat: 'Membantu meredakan bersin-bersin, hidung tersumbat, gatal kulit, dan mata berair.',
    aturan_pakai: 'Dewasa dan anak >12 tahun: 1 tablet (10 mg) sekali sehari malam hari.',
    efek_samping: 'Mengantuk, lelah, mulut kering, atau sakit kepala ringan.',
    peringatan_obat: 'Hindari mengemudi atau mengoperasikan mesin berat setelah mengonsumsi obat ini.',
    is_featured: true,
    created_at: '2026-02-08T09:15:00Z',
    updated_at: '2026-02-08T09:15:00Z'
  },
  {
    id: 4,
    nama_obat: 'Oralit',
    kategori_id: 4,
    nama_kategori: 'Rehidrasi',
    deskripsi_singkat: 'Mengganti cairan dan elektrolit tubuh yang hilang.',
    gambar_obat: 'assets/obat/oralit.jpg',
    zat_aktif: 'Elektrolit Oral (Natrium, Kalium, Sitrat, Glukosa)',
    dosis_atau_kekuatan: 'Sachet 4.1 gram',
    manfaat_obat: 'Mencegah dan mengatasi dehidrasi akibat diare atau muntah-muntah.',
    aturan_pakai: 'Larutkan 1 sachet ke dalam 200 ml air matang. Minum sedikit demi sedikit.',
    efek_samping: 'Rasa mual jika diminum terlalu cepat.',
    peringatan_obat: 'Segera cari bantuan medis jika dehidrasi berat atau gejala tidak membaik dalam 24 jam.',
    is_featured: false,
    created_at: '2026-02-10T11:45:00Z',
    updated_at: '2026-02-10T11:45:00Z'
  },
  {
    id: 5,
    nama_obat: 'Ibuprofen',
    kategori_id: 1,
    nama_kategori: 'Analgesik',
    deskripsi_singkat: 'Meredakan nyeri, demam, dan peradangan ringan.',
    gambar_obat: 'assets/obat/ibuprofen.png',
    zat_aktif: 'Ibuprofen 400 mg',
    dosis_atau_kekuatan: '400 mg',
    manfaat_obat: 'Membantu meredakan sakit gigi, nyeri haid, nyeri otot, serta peradangan sendi ringan.',
    aturan_pakai: 'Dewasa: 1 tablet 3 kali sehari sesudah makan.',
    efek_samping: 'Nyeri lambung, mual, rasa tidak nyaman di perut.',
    peringatan_obat: 'Hindari penggunaan jika memiliki riwayat maag berat, tukak lambung, atau alergi NSAID.',
    is_featured: false,
    created_at: '2026-02-12T16:00:00Z',
    updated_at: '2026-02-12T16:00:00Z'
  },
  {
    id: 6,
    nama_obat: 'Azithromycin',
    kategori_id: 2,
    nama_kategori: 'Antibiotik',
    deskripsi_singkat: 'Antibiotik makrolida untuk infeksi bakteri.',
    gambar_obat: 'assets/obat/Azithromycin.png',
    zat_aktif: 'Azithromycin Dihydrate 500 mg',
    dosis_atau_kekuatan: '500 mg',
    manfaat_obat: 'Pengobatan infeksi saluran napas atas dan bawah, kulit, serta infeksi serviks.',
    aturan_pakai: 'Dewasa: 1 tablet sehari selama 3 hari berturut-turut sesuai resep dokter.',
    efek_samping: 'Diare, mual, sakit perut, gangguan pencernaan.',
    peringatan_obat: 'Obat keras. Wajib dengan resep dokter. Jangan menghentikan pengobatan secara sepihak.',
    is_featured: false,
    created_at: '2026-02-15T13:10:00Z',
    updated_at: '2026-02-15T13:10:00Z'
  }
];

const MOCK_ARTICLES = [
  {
    id: 1,
    judul_artikel: 'Panduan Membaca Label Obat dengan Benar dan Aman',
    deskripsi_singkat: 'Pahami simbol, aturan dosis, serta tanggal kadaluarsa sebelum mengonsumsi obat apa pun.',
    isi_artikel: 'Membaca label obat merupakan langkah paling krusial sebelum memulai pengobatan. Pastikan memeriksa nama zat aktif, indikasi, dosis yang disarankan, hingga efek samping potensial.\n\nBeberapa poin utama yang harus diperhatikan:\n1. Nama Zat Aktif vs Nama Dagang\n2. Aturan Pakai (sebelum atau sesudah makan)\n3. Tanggal Kadaluarsa (EXP Date)\n4. Simbol Lingkaran Obat (Hijau, Biru, Merah K, dll).',
    kategori_artikel: 'Edukasi Obat',
    gambar_thumbnail: '/KenalObat/assets/edukasi-hero.webp',
    tanggal_publikasi: '2026-02-18',
    waktu_baca: '4 menit',
    status_publikasi: 'published',
    is_featured: true,
    created_at: '2026-02-18T08:00:00Z',
    updated_at: '2026-02-18T08:00:00Z'
  },
  {
    id: 2,
    judul_artikel: 'Bahaya Penggunaan Antibiotik Tanpa Resep Dokter',
    deskripsi_singkat: 'Penggunaan antibiotik yang tidak tepat memicu resistensi bakteri berbahaya bagi kesehatan.',
    isi_artikel: 'Antibiotik hanya efektif melawan infeksi bakteri, bukan virus seperti flu atau batuk biasa. Mengonsumsi antibiotik tanpa konsultasi dokter dapat menyebabkan resistensi antimikroba (AMR), di mana bakteri menjadi kebal terhadap pengobatan standar.',
    kategori_artikel: 'Keamanan Obat',
    gambar_thumbnail: '/KenalObat/assets/edukasi-1.webp',
    tanggal_publikasi: '2026-02-15',
    waktu_baca: '5 menit',
    status_publikasi: 'published',
    is_featured: false,
    created_at: '2026-02-15T10:00:00Z',
    updated_at: '2026-02-15T10:00:00Z'
  },
  {
    id: 3,
    judul_artikel: 'Tips Menyimpan Obat di Rumah Agar Efektivitas Terjaga',
    deskripsi_singkat: 'Hindari tempat lembap dan paparan sinar matahari langsung yang dapat merusak zat aktif obat.',
    isi_artikel: 'Penyimpanan obat yang salah dapat menurunkan mutu dan efektivitas zat aktif. Simpan obat di tempat sejuk, kering, dan jauh dari jangkauan anak-anak. Jangan menyimpan sirup atau tablet di dalam mobil yang panas.',
    kategori_artikel: 'Tips Sehat',
    gambar_thumbnail: '/KenalObat/assets/edukasi-2.webp',
    tanggal_publikasi: '2026-02-12',
    waktu_baca: '3 menit',
    status_publikasi: 'published',
    is_featured: false,
    created_at: '2026-02-12T09:00:00Z',
    updated_at: '2026-02-12T09:00:00Z'
  },
  {
    id: 4,
    judul_artikel: 'Mengenal Efek Samping Obat dan Cara Mengatasinya',
    deskripsi_singkat: 'Setiap obat memiliki potensi efek samping. Pelajari kapan harus berkonsultasi dengan apoteker.',
    isi_artikel: 'Efek samping adalah respon yang tidak diinginkan dari pengobatan. Sebagian besar efek samping bersifat ringan seperti mengantuk atau sakit perut ringan. Namun, jika terjadi reaksi alergi hebat seperti sesak napas, segera hubungi fasilitas kesehatan.',
    kategori_artikel: 'Edukasi Obat',
    gambar_thumbnail: '/KenalObat/assets/edukasi-3.webp',
    tanggal_publikasi: '2026-02-10',
    waktu_baca: '4 menit',
    status_publikasi: 'published',
    is_featured: false,
    created_at: '2026-02-10T14:00:00Z',
    updated_at: '2026-02-10T14:00:00Z'
  }
];

const MOCK_ACTIVITIES = [
  { id: 1, tipe: 'obat_tambah', judul: 'Obat baru ditambahkan', deskripsi: 'Azithromycin ditambahkan ke katalog obat.', waktu: '10 menit lalu', created_at: '2026-02-20T10:00:00Z' },
  { id: 2, tipe: 'kategori_update', judul: 'Kategori diperbarui', deskripsi: 'Kategori Analgesik diperbarui.', waktu: '1 jam lalu', created_at: '2026-02-20T09:00:00Z' },
  { id: 3, tipe: 'artikel_tambah', judul: 'Artikel edukasi ditambahkan', deskripsi: 'Panduan Membaca Label Obat diterbitkan.', waktu: '3 jam lalu', created_at: '2026-02-20T07:00:00Z' }
];

if (typeof window !== 'undefined') {
  window.MOCK_CATEGORIES = MOCK_CATEGORIES;
  window.MOCK_MEDICINES = MOCK_MEDICINES;
  window.MOCK_ARTICLES = MOCK_ARTICLES;
  window.MOCK_ACTIVITIES = MOCK_ACTIVITIES;
}
