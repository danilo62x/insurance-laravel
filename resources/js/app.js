import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;
Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const IN = window.IN || {};

// ─── Formatting — ported from insurance/react src/lib/format.ts ──────────────
const LOCALE_MAP = { 'pt-BR': 'pt-BR', en: 'en-US', es: 'es-ES' };
const CURRENCY_BY_LANG = { 'pt-BR': 'BRL', en: 'USD', es: 'EUR' };

function formatCurrency(value, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  const currency = CURRENCY_BY_LANG[lang] || 'BRL';
  return new Intl.NumberFormat(locale, {
    style: 'currency',
    currency,
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(value);
}
function formatCurrencyShort(value, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  const currency = CURRENCY_BY_LANG[lang] || 'BRL';
  return new Intl.NumberFormat(locale, {
    style: 'currency',
    currency,
    notation: 'compact',
    maximumFractionDigits: 1,
  }).format(value);
}
function formatCompact(value, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  return new Intl.NumberFormat(locale, { notation: 'compact', maximumFractionDigits: 1 }).format(value);
}
function formatPercent(value, lang = 'pt-BR', digits = 1) {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  const n = new Intl.NumberFormat(locale, { minimumFractionDigits: 0, maximumFractionDigits: digits }).format(value);
  return `${n}%`;
}
function formatDate(iso, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  return new Intl.DateTimeFormat(locale, { dateStyle: 'medium' }).format(new Date(iso));
}
function formatMonth(iso, lang = 'pt-BR') {
  const locale = LOCALE_MAP[lang] || 'pt-BR';
  return new Intl.DateTimeFormat(locale, { month: 'short', year: 'numeric' }).format(new Date(iso));
}
function daysUntil(iso) {
  const ms = new Date(iso).getTime() - Date.now();
  return Math.ceil(ms / 86400000);
}
function lossRatioColor(value) {
  if (value < 60) return 'text-success-600 dark:text-success-500';
  if (value < 80) return 'text-warning-600 dark:text-warning-500';
  return 'text-error-600 dark:text-error-500';
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};
Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('currencyShort', () => (value) => {
  touchLang();
  return formatCurrencyShort(value, i18n.lang);
});
Alpine.magic('percent', () => (value, digits) => {
  touchLang();
  return formatPercent(value, i18n.lang, digits);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return formatDate(iso, i18n.lang);
});
Alpine.magic('month', () => (iso) => {
  touchLang();
  return formatMonth(iso, i18n.lang);
});

// ─── UI store — key: in-ui (theme, lang, sidebar, toasts, cookies) ───────────
let toastId = 0;
const savedUi = load('in-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('in-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: in-auth (demo corretor@seguros.com / demo123) ─────────
Alpine.store('auth', {
  user: load('in-auth', { user: null }).user ?? null,

  init() {
    if (IN.user && !this.user) {
      this.user = IN.user;
    }
    Alpine.effect(() => {
      this.user;
      save('in-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Insurance store — key: in-insurance ─────────────────────────────────────
// Mirrors insurance/react stores/insurance.ts: products/policies/quotes/claims/
// clients/payments + createQuote/moveQuoteStage/convertQuoteToPolicy/
// setPolicyStatus/openClaim/setClaimStatus.
const PRODUCT_PREFIX = { auto: 'AUT', vida: 'VID', residencial: 'RES', saude: 'SAU', viagem: 'VIA' };
let policySeq = 1000;
let quoteSeq = 1000;
let claimSeq = 1000;
const nextPolicyId = () => ++policySeq;
const nextQuoteId = () => ++quoteSeq;
const nextClaimId = () => ++claimSeq;
const today = () => new Date().toISOString().slice(0, 10);

const savedInsurance = load('in-insurance', {});
Alpine.store('insurance', {
  products: IN.products || [],
  policies: savedInsurance.policies ?? (IN.policies || []),
  quotes: savedInsurance.quotes ?? (IN.quotes || []),
  claims: savedInsurance.claims ?? (IN.claims || []),
  clients: savedInsurance.clients ?? (IN.clients || []),
  payments: IN.payments || [],
  premiumSeries: IN.premiumSeries || [],

  init() {
    Alpine.effect(() => {
      this.policies.length;
      this.quotes.length;
      this.claims.length;
      this.clients.length;
      // touch nested mutations for persistence
      this.quotes.map((q) => q.stage).join();
      this.policies.map((p) => p.status).join();
      this.claims.map((c) => c.status).join();
      save('in-insurance', {
        policies: this.policies,
        quotes: this.quotes,
        claims: this.claims,
        clients: this.clients,
      });
    });
  },

  getProduct(type) {
    return this.products.find((p) => p.type === type) || this.products[0];
  },

  // ---- Quotes (pipeline) ----
  createQuote(input) {
    const id = nextQuoteId();
    const quote = {
      ...input,
      id,
      ref: `COT-2024-${String(id).padStart(4, '0')}`,
      stage: input.stage || 'nova',
      createdAt: today(),
    };
    this.quotes.unshift(quote);
    return quote;
  },
  moveQuoteStage(id, stage) {
    const q = this.quotes.find((x) => x.id === id);
    if (q) q.stage = stage;
  },
  convertQuoteToPolicy(id) {
    const quote = this.quotes.find((q) => q.id === id);
    if (!quote) return null;

    let clientId = quote.clientId;
    if (clientId == null) {
      const newId = Math.max(0, ...this.clients.map((c) => c.id)) + 1;
      const handle = quote.leadName.toLowerCase().replace(/[^a-z]+/g, '.');
      this.clients.unshift({
        id: newId,
        name: quote.leadName,
        kind: 'pf',
        email: quote.leadEmail || `${handle}@email.com`,
        phone: '(11) 90000-0000',
        document: '000.000.000-00',
        city: 'São Paulo',
        uf: 'SP',
        since: today(),
      });
      clientId = newId;
    }

    const start = today();
    const end = new Date();
    end.setFullYear(end.getFullYear() + 1);
    const product = this.getProduct(quote.product);
    const count = quote.product === 'viagem' ? 1 : 12;
    const each = Math.round((quote.estimatedPremium / count) * 100) / 100;
    const pid = nextPolicyId();
    const policy = {
      id: pid,
      number: `${PRODUCT_PREFIX[quote.product]}-2024-${String(pid).padStart(5, '0')}`,
      product: quote.product,
      clientId,
      startDate: start,
      endDate: end.toISOString().slice(0, 10),
      status: 'ativa',
      premium: quote.estimatedPremium,
      insuredAmount: quote.insuredAmount,
      installments: Array.from({ length: count }, (_, i) => {
        const d = new Date(start);
        d.setMonth(d.getMonth() + i);
        return { number: i + 1, dueDate: d.toISOString().slice(0, 10), amount: each, paid: i === 0 };
      }),
      coverages: (product.coverages || []).map((c) => c.key),
    };

    this.policies.unshift(policy);
    quote.stage = 'aceita';
    quote.clientId = clientId;
    return policy;
  },

  // ---- Policies ----
  setPolicyStatus(id, status) {
    const p = this.policies.find((x) => x.id === id);
    if (p) p.status = status;
  },

  // ---- Claims ----
  openClaim(input) {
    const id = nextClaimId();
    const status = input.status || 'aberto';
    const claim = {
      ...input,
      id,
      number: `SIN-2024-${String(id).padStart(4, '0')}`,
      status,
      timeline: [
        { status: 'registrado', date: today(), note: 'opened' },
        { status, date: today(), note: status },
      ],
    };
    this.claims.unshift(claim);
    return claim;
  },
  setClaimStatus(id, status, note) {
    const c = this.claims.find((x) => x.id === id);
    if (!c) return;
    c.status = status;
    c.timeline.push({ status, date: today(), note: note || status });
  },
});

// ─── Quote draft store — key: in-quote-draft (public quote form) ─────────────
const EMPTY_DRAFT = {
  product: 'auto',
  age: 35,
  insuredAmount: 80000,
  tier: 'intermediario',
  name: '',
  email: '',
  estimate: null,
};
const savedDraft = load('in-quote-draft', {});
Alpine.store('quoteDraft', {
  draft: savedDraft.draft ?? { ...EMPTY_DRAFT },

  init() {
    Alpine.effect(() => {
      JSON.stringify(this.draft);
      save('in-quote-draft', { draft: this.draft });
    });
  },
  update(patch) {
    this.draft = { ...this.draft, ...patch };
  },
  compute() {
    const d = this.draft;
    const estimate = estimatePremium({
      product: d.product,
      age: d.age,
      insuredAmount: d.insuredAmount,
      tier: d.tier,
    });
    this.draft = { ...d, estimate };
    return estimate;
  },
  reset() {
    this.draft = { ...EMPTY_DRAFT };
  },
});

// ─── Domain helpers — ported from insurance/react src/data/{query,products}.ts ─

// Premium estimator (public quote form).
const TIER_FACTOR = { basico: 1, intermediario: 1.45, completo: 1.95 };
const PRODUCT_BASE = {
  auto: { base: 900, valueRate: 0.018, ageRate: 6 },
  vida: { base: 360, valueRate: 0.004, ageRate: 14 },
  residencial: { base: 240, valueRate: 0.0026, ageRate: 1.5 },
  saude: { base: 1500, valueRate: 0.0008, ageRate: 22 },
  viagem: { base: 180, valueRate: 0.0012, ageRate: 3 },
};
function estimatePremium({ product, age, insuredAmount, tier }) {
  const cfg = PRODUCT_BASE[product] || PRODUCT_BASE.auto;
  const ageOver25 = Math.max(0, age - 25);
  const raw = (cfg.base + insuredAmount * cfg.valueRate + ageOver25 * cfg.ageRate) * (TIER_FACTOR[tier] || 1);
  return Math.round(raw / 10) * 10;
}

// Quote pipeline stages, in order.
const QUOTE_STAGES = [
  { id: 'nova', color: '#465fff' },
  { id: 'enviada', color: '#f79009' },
  { id: 'aceita', color: '#12b76a' },
  { id: 'recusada', color: '#f04438' },
];

const EMPTY_POLICY_FILTERS = { query: '', product: '', status: '' };
const EMPTY_CLAIM_FILTERS = { query: '', product: '', status: '' };

function clientNameOf(clients, id) {
  return (clients.find((c) => c.id === id)?.name || '').toLowerCase();
}
function filterPolicies(list, clients, f) {
  const q = (f.query || '').trim().toLowerCase();
  return list.filter((p) => {
    if (f.product && p.product !== f.product) return false;
    if (f.status && p.status !== f.status) return false;
    if (q && !(p.number.toLowerCase().includes(q) || clientNameOf(clients, p.clientId).includes(q))) return false;
    return true;
  });
}
function filterClaims(list, clients, f) {
  const q = (f.query || '').trim().toLowerCase();
  return list.filter((c) => {
    if (f.product && c.product !== f.product) return false;
    if (f.status && c.status !== f.status) return false;
    if (q && !(c.number.toLowerCase().includes(q) || clientNameOf(clients, c.clientId).includes(q))) return false;
    return true;
  });
}
function quotesByStage(list) {
  const grouped = { nova: [], enviada: [], aceita: [], recusada: [] };
  for (const q of list) grouped[q.stage].push(q);
  return grouped;
}
function paginate(list, page, pageSize) {
  const total = list.length;
  const pageCount = Math.max(1, Math.ceil(total / pageSize));
  const safePage = Math.min(Math.max(1, page), pageCount);
  const start = (safePage - 1) * pageSize;
  return { rows: list.slice(start, start + pageSize), total, page: safePage, pageCount };
}
function clientName(clients, id) {
  if (id == null) return '—';
  return clients.find((c) => c.id === id)?.name || '—';
}
function clientById(clients, id) {
  return clients.find((c) => c.id === id) || null;
}
function policyNumber(policies, id) {
  return policies.find((p) => p.id === id)?.number || '—';
}
function policyById(policies, id) {
  return policies.find((p) => p.id === id) || null;
}
function policiesForClient(policies, clientId) {
  return policies.filter((p) => p.clientId === clientId);
}
function claimsForClient(claims, clientId) {
  return claims.filter((c) => c.clientId === clientId);
}
function claimsForPolicy(claims, policyId) {
  return claims.filter((c) => c.policyId === policyId);
}

const OPEN_CLAIM_STATUSES = ['aberto', 'analise'];
function upcomingRenewals(policies, days = 45) {
  return policies
    .filter((p) => p.status === 'ativa' && daysUntil(p.endDate) >= 0 && daysUntil(p.endDate) <= days)
    .sort((a, b) => +new Date(a.endDate) - +new Date(b.endDate));
}
function metrics(policies, claims) {
  const active = policies.filter((p) => p.status === 'ativa');
  const totalPremium = active.reduce((s, p) => s + p.premium, 0);
  const open = claims.filter((c) => OPEN_CLAIM_STATUSES.includes(c.status));
  const paidClaims = claims
    .filter((c) => c.status === 'pago' || c.status === 'aprovado')
    .reduce((s, c) => s + c.amount, 0);
  const lossRatio = totalPremium === 0 ? 0 : (paidClaims / totalPremium) * 100;
  return {
    activePolicies: active.length,
    totalPremium,
    openClaims: open.length,
    upcomingRenewals: upcomingRenewals(policies).length,
    lossRatio: Math.round(lossRatio * 10) / 10,
  };
}
function premiumByProduct(policies) {
  const map = new Map();
  for (const p of policies) {
    if (p.status !== 'ativa') continue;
    const cur = map.get(p.product) || { product: p.product, count: 0, premium: 0 };
    cur.count += 1;
    cur.premium += p.premium;
    map.set(p.product, cur);
  }
  return [...map.values()].sort((a, b) => b.premium - a.premium);
}
function financeTotals(payments) {
  let premiumsPaid = 0;
  let premiumsPending = 0;
  let premiumsOverdue = 0;
  let commissions = 0;
  for (const p of payments) {
    if (p.kind === 'comissao') {
      commissions += p.amount;
      continue;
    }
    if (p.status === 'pago') premiumsPaid += p.amount;
    else if (p.status === 'atrasado') premiumsOverdue += p.amount;
    else premiumsPending += p.amount;
  }
  return { premiumsPaid, premiumsPending, premiumsOverdue, commissions };
}
function recentPolicies(policies, n = 5) {
  return [...policies].sort((a, b) => +new Date(b.startDate) - +new Date(a.startDate)).slice(0, n);
}

// Status pill tones (mirror components/ins/StatusPill.tsx).
const POLICY_STATUS_TONE = {
  ativa: 'success',
  pendente: 'warning',
  vencida: 'error',
  cancelada: 'gray',
};
const CLAIM_STATUS_TONE = {
  aberto: 'brand',
  analise: 'warning',
  aprovado: 'success',
  negado: 'error',
  pago: 'success',
};
const PAYMENT_STATUS_TONE = { pago: 'success', pendente: 'warning', atrasado: 'error' };
const PRODUCT_ICON = {
  auto: 'car',
  vida: 'shield-check',
  residencial: 'home',
  saude: 'heart-pulse',
  viagem: 'plane',
};
const PRODUCT_COLOR = {
  auto: '#465fff',
  vida: '#12b76a',
  residencial: '#f79009',
  saude: '#f04438',
  viagem: '#0ba5ec',
};

const PILL_CLASSES = {
  success: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400',
  warning: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-400',
  error: 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-400',
  brand: 'bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400',
  gray: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
};

window.inHelpers = {
  EMPTY_POLICY_FILTERS,
  EMPTY_CLAIM_FILTERS,
  QUOTE_STAGES,
  estimatePremium,
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCurrencyShort: (v) => formatCurrencyShort(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatPercent: (v, d) => formatPercent(v, i18n.lang, d),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatMonth: (iso) => formatMonth(iso, i18n.lang),
  daysUntil,
  lossRatioColor,
  filterPolicies,
  filterClaims,
  quotesByStage,
  paginate,
  clientName,
  clientById,
  policyNumber,
  policyById,
  policiesForClient,
  claimsForClient,
  claimsForPolicy,
  metrics,
  upcomingRenewals,
  premiumByProduct,
  financeTotals,
  recentPolicies,
  policyStatusTone: (s) => POLICY_STATUS_TONE[s] || 'gray',
  claimStatusTone: (s) => CLAIM_STATUS_TONE[s] || 'gray',
  paymentStatusTone: (s) => PAYMENT_STATUS_TONE[s] || 'gray',
  pillClass: (tone) => PILL_CLASSES[tone] || PILL_CLASSES.gray,
  productIcon: (t) => PRODUCT_ICON[t] || 'shield',
  productColor: (t) => PRODUCT_COLOR[t] || '#465fff',
};

// ─── ApexCharts theme-aware factory (mirrors ui/ApexChart.tsx) ───────────────
// ApexCharts is loaded via CDN per chart page (@push('head')). This builds a
// merged options object with the brand palette + dark-mode foreground.
window.inChart = {
  base() {
    const dark = !!(Alpine.store('ui') && Alpine.store('ui').darkMode);
    const fg = dark ? '#98a2b3' : '#667085';
    const grid = dark ? '#1f2937' : '#e4e7ec';
    return {
      chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
      colors: ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec'],
      grid: { borderColor: grid, strokeDashArray: 4 },
      tooltip: { theme: dark ? 'dark' : 'light' },
      legend: { labels: { colors: fg } },
      dataLabels: { enabled: false },
      stroke: { curve: 'smooth', width: 2 },
    };
  },
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
