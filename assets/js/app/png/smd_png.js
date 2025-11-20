// assets/js/png/smd_png.js
// Utility minimalis untuk generate PNG via controller print_png (mode=json/redirect)
// Tanpa HTML & tanpa manipulasi DOM.

const SmdPng = (() => {
  // -------- helpers --------
  const truthy = (v) => {
    if (v === true) return '1';
    const s = String(v ?? '').toLowerCase();
    return ['1','true','yes','y','on',''].includes(s) ? '1' : '0';
  };

  const toParams = (obj = {}) => {
    const p = new URLSearchParams();
    Object.entries(obj).forEach(([k, v]) => {
      if (v === undefined || v === null) return;
      if (Array.isArray(v)) {
        v.forEach(item => p.append(k, String(item)));
      } else if (typeof v === 'boolean') {
        p.set(k, truthy(v));
      } else {
        p.set(k, String(v));
      }
    });
    return p;
  };

  const mergeParams = (...paramObjs) => {
    const out = new URLSearchParams();
    paramObjs.forEach(obj => {
      const p = (obj instanceof URLSearchParams) ? obj : toParams(obj);
      p.forEach((val, key) => out.set(key, val));
    });
    return out;
  };

  const ensureLayoutDefaults = (params) => {
    // Default: clean (tanpa card/outline), full-bleed
    if (!params.has('card'))            params.set('card', '0');
    if (!params.has('outline'))         params.set('outline', '0');
    if (!params.has('full_bleed'))      params.set('full_bleed', '1');
    if (!params.has('head_edge_lines')) params.set('head_edge_lines', '0');
    return params;
  };

  // -------- public api --------

  /**
   * Buat URL mode=json (controller simpan PNG & balas JSON berisi URL file)
   */
  const makeJsonUrl = (endpoint, query = {}) => {
    const base = new URL(endpoint, location.origin);
    const params = ensureLayoutDefaults(mergeParams(query, { mode: 'json' }));
    base.search = params.toString();
    return base.toString();
  };

  /**
   * Buat URL mode=redirect (controller redirect langsung ke file PNG tersimpan)
   */
  const makeRedirectUrl = (endpoint, query = {}) => {
    const base = new URL(endpoint, location.origin);
    const params = ensureLayoutDefaults(mergeParams(query, { mode: 'redirect' }));
    base.search = params.toString();
    return base.toString();
  };

  /**
   * Panggil controller (mode=json) → kembalikan URL PNG (http_url/file_url).
   * Tidak menyentuh DOM.
   */
  const renderToUrl = async (endpoint, query = {}) => {
    const url = makeJsonUrl(endpoint, query);
    const resp = await fetch(url, { method: 'GET', credentials: 'same-origin' });
    if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
    const data = await resp.json().catch(() => ({}));
    if (!data || !data.ok) throw new Error((data && data.error) || 'Gagal render PNG (mode=json)');
    const imgUrl = data.http_url || data.file_url;
    if (!imgUrl) throw new Error('URL file PNG tidak tersedia dari controller');
    return imgUrl;
  };

  /**
   * Trigger unduhan via redirect (tab/jendela baru). Tidak menyentuh DOM.
   * Return URL yang dibuka (kalau kamu ingin log).
   */
  const download = (endpoint, query = {}, target = '_blank') => {
    const url = makeRedirectUrl(endpoint, query);
    window.open(url, target, 'noopener,noreferrer');
    return url;
  };

  return { truthy, toParams, makeJsonUrl, makeRedirectUrl, renderToUrl, download };
})();

// ES module (opsional)
export default SmdPng;

// UMD-ish (kalau dipakai tanpa import)
if (typeof window !== 'undefined') {
  window.SmdPng = window.SmdPng || SmdPng;
}
