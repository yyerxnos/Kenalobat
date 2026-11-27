// Storage Repository for Local Storage Persistence during Development

class LocalStorageRepository {
  static get(key, fallback) {
    try {
      const stored = localStorage.getItem(key);
      return stored ? JSON.parse(stored) : fallback;
    } catch (e) {
      console.warn(`[Storage] Gagal membaca key ${key}, memakai fallback.`, e);
      return fallback;
    }
  }

  static set(key, value) {
    try {
      localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
      console.warn(`[Storage] Gagal menyimpan key ${key}.`, e);
    }
  }

  static getMedicines() {
    return this.get(CONFIG.STORAGE_KEYS.MEDICINES, window.MOCK_MEDICINES || []);
  }

  static setMedicines(data) {
    this.set(CONFIG.STORAGE_KEYS.MEDICINES, data);
  }

  static getCategories() {
    return this.get(CONFIG.STORAGE_KEYS.CATEGORIES, window.MOCK_CATEGORIES || []);
  }

  static setCategories(data) {
    this.set(CONFIG.STORAGE_KEYS.CATEGORIES, data);
  }

  static getArticles() {
    return this.get(CONFIG.STORAGE_KEYS.ARTICLES, window.MOCK_ARTICLES || []);
  }

  static setArticles(data) {
    this.set(CONFIG.STORAGE_KEYS.ARTICLES, data);
  }

  static getActivities() {
    return this.get(CONFIG.STORAGE_KEYS.ACTIVITIES, window.MOCK_ACTIVITIES || []);
  }

  static setActivities(data) {
    this.set(CONFIG.STORAGE_KEYS.ACTIVITIES, data);
  }
}

if (typeof window !== 'undefined') {
  window.LocalStorageRepository = LocalStorageRepository;
}
