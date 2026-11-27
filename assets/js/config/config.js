// Configuration for KenalObat API & Mock Mode

const CONFIG = {
  // Flag switch: set to false when connecting to live backend API
  USE_MOCK: true,
  
  // Base URL proposal for backend API (can be overridden by window.ENV or runtime config)
  API_BASE_URL: window.ENV?.API_BASE_URL || 'https://api.kenalobat.local/v1',
  
  // Request timeout in milliseconds
  TIMEOUT: 5000,
  
  // Storage key for local storage fallback / state persistence
  STORAGE_KEYS: {
    MEDICINES: 'kenalobat_mock_medicines',
    CATEGORIES: 'kenalobat_mock_categories',
    ARTICLES: 'kenalobat_mock_articles',
    ACTIVITIES: 'kenalobat_mock_activities'
  }
};

if (typeof window !== 'undefined') {
  window.CONFIG = CONFIG;
}
