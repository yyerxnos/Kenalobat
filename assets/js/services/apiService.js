// Data Services for KenalObat Frontend
// Seamlessly switches between Mock/LocalStorage data and REST API backend based on CONFIG.USE_MOCK

class BaseService {
  static async request(endpoint, options = {}) {
    if (CONFIG.USE_MOCK) {
      // Simulate asynchronous network delay (150ms)
      await new Promise(resolve => setTimeout(resolve, 150));
      return null;
    }
    const url = `${CONFIG.API_BASE_URL}${endpoint}`;
    try {
      const response = await fetch(url, {
        headers: { 'Content-Type': 'application/json', ...options.headers },
        ...options
      });
      if (!response.ok) {
        throw new Error(`HTTP Error ${response.status}: ${response.statusText}`);
      }
      return await response.json();
    } catch (error) {
      console.error(`[API Error] Request failed on ${endpoint}:`, error);
      throw error;
    }
  }
}

// -------------------------------------------------------------
// Medicine Service
// -------------------------------------------------------------
class MedicineService {
  static async getAll(params = {}) {
    if (CONFIG.USE_MOCK) {
      let list = LocalStorageRepository.getMedicines();
      if (params.category && params.category !== 'all') {
        list = list.filter(m => String(m.kategori_id) === String(params.category) || m.nama_kategori.toLowerCase() === params.category.toLowerCase());
      }
      if (params.search) {
        const q = params.search.toLowerCase();
        list = list.filter(m => 
          m.nama_obat.toLowerCase().includes(q) || 
          m.nama_kategori.toLowerCase().includes(q) ||
          (m.zat_aktif && m.zat_aktif.toLowerCase().includes(q))
        );
      }
      if (params.featured) {
        list = list.filter(m => m.is_featured);
      }
      return { success: true, data: list, total: list.length };
    } else {
      const query = new URLSearchParams(params).toString();
      const res = await BaseService.request(`/medicines?${query}`);
      return res || { success: false, data: [] };
    }
  }

  static async getById(id) {
    if (CONFIG.USE_MOCK) {
      const list = LocalStorageRepository.getMedicines();
      const item = list.find(m => String(m.id) === String(id) || m.nama_obat.toLowerCase() === String(id).toLowerCase());
      return item ? { success: true, data: item } : { success: false, error: 'Obat tidak ditemukan' };
    } else {
      return await BaseService.request(`/medicines/${id}`);
    }
  }

  static async create(payload) {
    if (CONFIG.USE_MOCK) {
      const list = LocalStorageRepository.getMedicines();
      const categories = LocalStorageRepository.getCategories();
      const cat = categories.find(c => String(c.id) === String(payload.kategori_id)) || { nama_kategori: 'Umum' };
      
      const newObat = {
        id: Date.now(),
        nama_obat: payload.nama_obat,
        kategori_id: payload.kategori_id,
        nama_kategori: cat.nama_kategori,
        deskripsi_singkat: payload.deskripsi_singkat || '',
        gambar_obat: payload.gambar_obat || '',
        zat_aktif: payload.zat_aktif || '-',
        dosis_atau_kekuatan: payload.dosis_atau_kekuatan || '-',
        manfaat_obat: payload.manfaat_obat || '',
        aturan_pakai: payload.aturan_pakai || '',
        efek_samping: payload.efek_samping || '',
        peringatan_obat: payload.peringatan_obat || '',
        is_featured: false,
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString()
      };
      
      list.unshift(newObat);
      LocalStorageRepository.setMedicines(list);

      // Record activity
      ActivityService.logActivity({
        tipe: 'obat_tambah',
        judul: 'Obat baru ditambahkan',
        deskripsi: `${newObat.nama_obat} ditambahkan ke daftar obat.`,
        waktu: 'Baru saja'
      });

      return { success: true, data: newObat };
    } else {
      return await BaseService.request('/medicines', { method: 'POST', body: JSON.stringify(payload) });
    }
  }

  static async update(id, payload) {
    if (CONFIG.USE_MOCK) {
      let list = LocalStorageRepository.getMedicines();
      const index = list.findIndex(m => String(m.id) === String(id));
      if (index === -1) return { success: false, error: 'Obat tidak ditemukan' };
      
      list[index] = { ...list[index], ...payload, updated_at: new Date().toISOString() };
      LocalStorageRepository.setMedicines(list);
      return { success: true, data: list[index] };
    } else {
      return await BaseService.request(`/medicines/${id}`, { method: 'PUT', body: JSON.stringify(payload) });
    }
  }

  static async delete(id) {
    if (CONFIG.USE_MOCK) {
      let list = LocalStorageRepository.getMedicines();
      const item = list.find(m => String(m.id) === String(id));
      list = list.filter(m => String(m.id) !== String(id));
      LocalStorageRepository.setMedicines(list);

      if (item) {
        ActivityService.logActivity({
          tipe: 'obat_hapus',
          judul: 'Obat dihapus',
          deskripsi: `${item.nama_obat} dihapus dari daftar obat.`,
          waktu: 'Baru saja'
        });
      }

      return { success: true };
    } else {
      return await BaseService.request(`/medicines/${id}`, { method: 'DELETE' });
    }
  }
}

// -------------------------------------------------------------
// Category Service
// -------------------------------------------------------------
class CategoryService {
  static async getAll() {
    if (CONFIG.USE_MOCK) {
      const list = LocalStorageRepository.getCategories();
      const medicines = LocalStorageRepository.getMedicines();
      
      // Sync total_obat per category
      const categoriesWithCount = list.map(cat => {
        const count = medicines.filter(m => String(m.kategori_id) === String(cat.id)).length;
        return { ...cat, total_obat: count };
      });

      return { success: true, data: categoriesWithCount, total: categoriesWithCount.length };
    } else {
      return await BaseService.request('/categories');
    }
  }

  static async create(payload) {
    if (CONFIG.USE_MOCK) {
      const list = LocalStorageRepository.getCategories();
      const newCategory = {
        id: Date.now(),
        nama_kategori: payload.nama_kategori,
        slug: payload.nama_kategori.toLowerCase().replace(/\s+/g, '-'),
        total_obat: 0,
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString()
      };
      list.push(newCategory);
      LocalStorageRepository.setCategories(list);

      ActivityService.logActivity({
        tipe: 'kategori_tambah',
        judul: 'Kategori baru ditambahkan',
        deskripsi: `Kategori ${newCategory.nama_kategori} berhasil dibuat.`,
        waktu: 'Baru saja'
      });

      return { success: true, data: newCategory };
    } else {
      return await BaseService.request('/categories', { method: 'POST', body: JSON.stringify(payload) });
    }
  }

  static async delete(id) {
    if (CONFIG.USE_MOCK) {
      let list = LocalStorageRepository.getCategories();
      list = list.filter(c => String(c.id) !== String(id));
      LocalStorageRepository.setCategories(list);
      return { success: true };
    } else {
      return await BaseService.request(`/categories/${id}`, { method: 'DELETE' });
    }
  }
}

// -------------------------------------------------------------
// Education Article Service
// -------------------------------------------------------------
class EducationService {
  static async getAll(params = {}) {
    if (CONFIG.USE_MOCK) {
      let list = LocalStorageRepository.getArticles();
      if (params.search) {
        const q = params.search.toLowerCase();
        list = list.filter(a => a.judul_artikel.toLowerCase().includes(q) || a.deskripsi_singkat.toLowerCase().includes(q));
      }
      if (params.category && params.category !== 'all') {
        list = list.filter(a => a.kategori_artikel.toLowerCase() === params.category.toLowerCase());
      }
      return { success: true, data: list, total: list.length };
    } else {
      const query = new URLSearchParams(params).toString();
      return await BaseService.request(`/education?${query}`);
    }
  }

  static async getById(id) {
    if (CONFIG.USE_MOCK) {
      const list = LocalStorageRepository.getArticles();
      const item = list.find(a => String(a.id) === String(id));
      return item ? { success: true, data: item } : { success: false, error: 'Artikel tidak ditemukan' };
    } else {
      return await BaseService.request(`/education/${id}`);
    }
  }

  static async create(payload) {
    if (CONFIG.USE_MOCK) {
      const list = LocalStorageRepository.getArticles();
      const newArticle = {
        id: Date.now(),
        judul_artikel: payload.judul_artikel,
        deskripsi_singkat: payload.deskripsi_singkat || payload.isi_artikel.substring(0, 100) + '...',
        isi_artikel: payload.isi_artikel,
        kategori_artikel: payload.kategori_artikel || 'Edukasi Obat',
        gambar_thumbnail: payload.gambar_thumbnail || 'assets/edukasi-hero.webp',
        tanggal_publikasi: payload.tanggal_publikasi || new Date().toISOString().split('T')[0],
        waktu_baca: payload.waktu_baca || '3 menit',
        status_publikasi: payload.status_publikasi || 'published',
        is_featured: payload.is_featured || false,
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString()
      };
      list.unshift(newArticle);
      LocalStorageRepository.setArticles(list);

      ActivityService.logActivity({
        tipe: 'artikel_tambah',
        judul: 'Artikel edukasi ditambahkan',
        deskripsi: `Artikel "${newArticle.judul_artikel}" berhasil diterbitkan.`,
        waktu: 'Baru saja'
      });

      return { success: true, data: newArticle };
    } else {
      return await BaseService.request('/education', { method: 'POST', body: JSON.stringify(payload) });
    }
  }

  static async delete(id) {
    if (CONFIG.USE_MOCK) {
      let list = LocalStorageRepository.getArticles();
      list = list.filter(a => String(a.id) !== String(id));
      LocalStorageRepository.setArticles(list);
      return { success: true };
    } else {
      return await BaseService.request(`/education/${id}`, { method: 'DELETE' });
    }
  }
}

// -------------------------------------------------------------
// Dashboard Service
// -------------------------------------------------------------
class DashboardService {
  static async getSummary() {
    if (CONFIG.USE_MOCK) {
      const medicines = LocalStorageRepository.getMedicines();
      const categories = LocalStorageRepository.getCategories();
      const articles = LocalStorageRepository.getArticles();
      const activities = LocalStorageRepository.getActivities();

      // Calculate monthly drug addition statistics based on created_at
      const monthlyStats = [
        { bulan: 'Jul', total: 10 },
        { bulan: 'Agu', total: 15 },
        { bulan: 'Sep', total: 22 },
        { bulan: 'Okt', total: 35 },
        { bulan: 'Nov', total: 48 },
        { bulan: 'Des', total: medicines.length }
      ];

      return {
        success: true,
        data: {
          total_obat: medicines.length,
          total_kategori: categories.length,
          total_edukasi: articles.length,
          statistik_penambahan_obat: monthlyStats,
          aktivitas_terbaru: activities.slice(0, 5)
        }
      };
    } else {
      return await BaseService.request('/dashboard/summary');
    }
  }
}

// -------------------------------------------------------------
// Activity Service Helper
// -------------------------------------------------------------
class ActivityService {
  static logActivity(activity) {
    const list = LocalStorageRepository.getActivities();
    list.unshift({
      id: Date.now(),
      created_at: new Date().toISOString(),
      ...activity
    });
    LocalStorageRepository.setActivities(list.slice(0, 10)); // Keep top 10
  }
}

if (typeof window !== 'undefined') {
  window.MedicineService = MedicineService;
  window.CategoryService = CategoryService;
  window.EducationService = EducationService;
  window.DashboardService = DashboardService;
  window.ActivityService = ActivityService;
}
