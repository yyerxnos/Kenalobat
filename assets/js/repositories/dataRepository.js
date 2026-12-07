// Klien data KenalObat Frontend.
// Sumber data produksi = REST API Backend. Tidak ada mock, tidak ada localStorage.
// Semua kegagalan dikembalikan sebagai hasil terstruktur ({ success: false, error: { kind } })
// agar halaman dapat membedakan: data kosong, HTTP error, network error, contract error, not-found.

class ApiError extends Error {
  constructor(kind, message, detail) {
    super(message);
    this.name = 'ApiError';
    this.kind = kind; // 'network' | 'timeout' | 'http' | 'contract' | 'notfound'
    this.detail = detail || null;
  }
}

const KO_API_BASE_URL = (() => {
  if (typeof CONFIG !== 'undefined' && CONFIG && typeof CONFIG.API_BASE_URL === 'string') {
    return CONFIG.API_BASE_URL.replace(/\/+$/, '');
  }
  return '/api';
})();

const KO_HTTP_ERROR_MESSAGES = {
  network: 'Tidak dapat menghubungi server.',
  timeout: 'Server tidak merespons tepat waktu.',
  http: 'Server mengembalikan kesalahan.',
  contract: 'Format data dari server tidak sesuai.',
  notfound: 'Data tidak ditemukan.'
};

class DataRepository {
  static get isApi() {
    return typeof CONFIG === 'undefined' || !CONFIG || CONFIG.DATA_SOURCE !== 'mock';
  }

  // Request mentah + klasifikasi kegagalan. Tidak pernah mengembalikan data contoh.
  static async request(endpoint, options = {}) {
    const url = `${KO_API_BASE_URL}${endpoint}`;
    const timeout = Number(options.timeout ?? (typeof CONFIG !== 'undefined' ? CONFIG.TIMEOUT : 8000)) || 8000;
    const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
    const timer = controller ? setTimeout(() => controller.abort(), timeout) : null;

    // Sinyal opsional dari pemanggil (mis. autocomplete) agar request lama bisa dibatalkan.
    const externalSignal = options.signal && typeof options.signal.addEventListener === 'function' ? options.signal : null;
    const relayAbort = () => {
      if (controller) controller.abort();
    };
    if (controller && externalSignal) {
      if (externalSignal.aborted) relayAbort();
      else externalSignal.addEventListener('abort', relayAbort, { once: true });
    }
    const detachSignal = () => {
      if (externalSignal) externalSignal.removeEventListener('abort', relayAbort);
    };

    let response;
    try {
          response = await fetch(url, {
            method: options.method || 'GET',
            headers: { Accept: 'application/json', ...(options.headers || {}) },
            body: options.body,
            signal: controller ? controller.signal : undefined
          });
    } catch (err) {
      if (timer) clearTimeout(timer);
      detachSignal();
      if (externalSignal && externalSignal.aborted) {
        throw new ApiError('aborted', 'Permintaan dibatalkan.', { url });
      }
      const isAbort = err && err.name === 'AbortError';
      throw new ApiError(isAbort ? 'timeout' : 'network', KO_HTTP_ERROR_MESSAGES[isAbort ? 'timeout' : 'network'], { url });
    }
    if (timer) clearTimeout(timer);
    detachSignal();

    // 404 hanya dianggap "data tidak ditemukan" bila server benar-benar menjawab JSON.
    // 404 HTML berarti endpoint belum tersedia -> itu error, bukan data kosong.
    if (response.status === 404) {
      const type = (response.headers.get('content-type') || '').toLowerCase();
      if (type.includes('application/json')) {
        throw new ApiError('notfound', KO_HTTP_ERROR_MESSAGES.notfound, { url, status: 404 });
      }
      throw new ApiError('http', KO_HTTP_ERROR_MESSAGES.http, { url, status: 404, reason: 'endpoint-missing' });
    }
    if (!response.ok) {
      throw new ApiError('http', KO_HTTP_ERROR_MESSAGES.http, { url, status: response.status });
    }

    let body;
    try {
      body = await response.json();
    } catch (err) {
      throw new ApiError('contract', KO_HTTP_ERROR_MESSAGES.contract, { url, reason: 'invalid-json' });
    }

    if (!body || typeof body !== 'object' || Array.isArray(body)) {
      throw new ApiError('contract', KO_HTTP_ERROR_MESSAGES.contract, { url, reason: 'body-not-object' });
    }
    if (body.success === false) {
      const kind = body.error && body.error.kind === 'notfound' ? 'notfound' : 'contract';
      throw new ApiError(kind, KO_HTTP_ERROR_MESSAGES[kind], { url, reason: 'success-false' });
    }
    if (!Object.prototype.hasOwnProperty.call(body, 'data')) {
      throw new ApiError('contract', KO_HTTP_ERROR_MESSAGES.contract, { url, reason: 'missing-data' });
    }
    return body;
  }

  // Normalisasi metadata pagination. Wajib berasal dari server, tidak dihitung dari jumlah item.
  static normalizeMeta(meta, fallback = {}) {
    const total = Number(meta && meta.total);
    const page = Number(meta && meta.page);
    const limit = Number(meta && meta.limit);
    const totalPages = Number(meta && meta.total_pages);

    if (!Number.isFinite(total) || !Number.isFinite(page) || !Number.isFinite(limit) || !Number.isFinite(totalPages)) {
      throw new ApiError('contract', KO_HTTP_ERROR_MESSAGES.contract, { reason: 'meta-incomplete' });
    }

    return {
      total: Math.max(0, Math.trunc(total)),
      page: Math.max(1, Math.trunc(page)),
      limit: Math.max(1, Math.trunc(limit)),
      total_pages: Math.max(0, Math.trunc(totalPages)),
      ...fallback
    };
  }

  // Daftar data dengan metadata pagination wajib.
  static async list(endpoint, { query = {}, requireMeta = true, signal = null } = {}) {
    const search = new URLSearchParams();
    Object.entries(query).forEach(([key, value]) => {
      if (value === undefined || value === null || value === '') return;
      search.set(key, String(value));
    });
    const suffix = search.toString() ? `?${search.toString()}` : '';

    try {
      const body = await DataRepository.request(`${endpoint}${suffix}`, signal ? { signal } : {});
      if (!Array.isArray(body.data)) {
        throw new ApiError('contract', KO_HTTP_ERROR_MESSAGES.contract, { endpoint, reason: 'data-not-array' });
      }
      const meta = requireMeta
        ? DataRepository.normalizeMeta(body.meta)
        : {
            total: body.meta && Number.isFinite(Number(body.meta.total)) ? Number(body.meta.total) : body.data.length,
            page: 1,
            limit: body.data.length,
            total_pages: body.data.length > 0 ? 1 : 0
          };
      return { success: true, data: body.data, meta };
    } catch (err) {
      return DataRepository.failure(err);
    }
  }

  // Satu entitas berdasarkan id.
  static async item(endpoint) {
    try {
      const body = await DataRepository.request(endpoint);
      if (!body.data || typeof body.data !== 'object' || Array.isArray(body.data)) {
        throw new ApiError('contract', KO_HTTP_ERROR_MESSAGES.contract, { endpoint, reason: 'data-not-object' });
      }
      return { success: true, data: body.data };
    } catch (err) {
      return DataRepository.failure(err);
    }
  }

  static failure(err) {
    const kind = err && err.kind ? err.kind : 'contract';
    // Detail teknis hanya untuk debugging lokal, tidak pernah ditampilkan ke pengunjung.
    if (typeof console !== 'undefined' && console.debug) {
      console.debug('[Data] request gagal:', kind, err && err.detail ? err.detail : '');
    }
    return {
      success: false,
      data: kind === 'notfound' ? null : [],
      meta: null,
      error: { kind, message: KO_HTTP_ERROR_MESSAGES[kind] || KO_HTTP_ERROR_MESSAGES.contract }
    };
  }
}

if (typeof window !== 'undefined') {
  window.DataRepository = DataRepository;
  window.ApiError = ApiError;
}
