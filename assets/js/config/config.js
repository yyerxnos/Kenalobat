// Konfigurasi KenalObat Frontend.
// Sumber data produksi = REST API Backend. Mock data & localStorage tidak dipakai sebagai fallback.

// Base path aplikasi diturunkan sekali dari lokasi file ini (tanpa hardcode domain).
const KO_APP_BASE_PATH = (() => {
  const marker = '/assets/js/config/config.js';
  const toPath = src => {
    try {
      return new URL(src, window.location.href).pathname;
    } catch (err) {
      return '';
    }
  };
  try {
    const current = document.currentScript && document.currentScript.src ? toPath(document.currentScript.src) : '';
    if (current.endsWith(marker)) return current.slice(0, current.length - marker.length);

    const tag = document.querySelector('script[src*="assets/js/config/config.js"]');
    if (tag && tag.src) {
      const path = toPath(tag.src);
      if (path.endsWith(marker)) return path.slice(0, path.length - marker.length);
    }
  } catch (err) {
    // Lanjut ke fallback di bawah.
  }

  const dir = window.location.pathname.replace(/\/[^/]*$/, '');
  return dir.replace(/\/(pages|admin)$/, '').replace(/\/+$/, '');
})();

const CONFIG = {
  // Sumber data aktif. Hanya 'api' yang sah untuk halaman publik produksi.
  DATA_SOURCE: 'api',

  // Kompatibilitas: pemakaian mock hanya boleh lewat nilai ini dan harus 'false' di produksi.
  USE_MOCK: false,

  // Base path aset (dipakai UIComponents untuk resolve gambar).
  ASSET_BASE_PATH: KO_APP_BASE_PATH,

  // Endpoint REST Backend. Default mengikuti XAMPP lokal: /KenalObat/api
  // Bisa dioverride tanpa mengubah kode lewat window.ENV.API_BASE_URL.
  API_BASE_URL: (typeof window !== 'undefined' && window.ENV && window.ENV.API_BASE_URL)
    || `${KO_APP_BASE_PATH}/api`,

  // Batas waktu request (ms).
  TIMEOUT: 8000,

  // Jumlah item per halaman pada Daftar Obat.
  PAGE_SIZE: 6,

  // Jumlah kartu Obat Populer di Beranda.
  HOME_POPULAR_LIMIT: 4,

  // Jumlah kartu kategori yang tampil sebelum tombol "Lihat Semua Kategori".
  HOME_CATEGORY_LIMIT: 8,

  // Jumlah artikel per halaman pada halaman Edukasi.
  EDUCATION_PAGE_SIZE: 12
};

if (typeof window !== 'undefined') {
  window.CONFIG = CONFIG;
}
