/**
 * Tema / apariencia ObraLink ERP.
 * Fuente de verdad: props.empresa (BD). Solo Admin/Superadmin pueden editar.
 */
export const THEME_PRESETS = [
    { id: 'teal', label: 'Teal', color: '#0d9488', secondary: '#1e293b' },
    { id: 'navy', label: 'Navy', color: '#1a2744', secondary: '#0f172a' },
    { id: 'azul', label: 'Azul', color: '#0070c0', secondary: '#1e293b' },
    { id: 'verde', label: 'Verde', color: '#0f766e', secondary: '#134e4a' },
    { id: 'ambar', label: 'Ámbar', color: '#d97706', secondary: '#1c1917' },
    { id: 'rojo', label: 'Rojo', color: '#b91c1c', secondary: '#450a0a' },
    { id: 'slate', label: 'Pizarra', color: '#334155', secondary: '#0f172a' },
    { id: 'indigo', label: 'Índigo', color: '#4f46e5', secondary: '#1e1b4b' },
];

const DEFAULT_COLOR = THEME_PRESETS[0].color;
const DEFAULT_SECONDARY = THEME_PRESETS[0].secondary;

function hexToRgb(hex) {
    const clean = hex.replace('#', '');
    const full = clean.length === 3
        ? clean.split('').map((c) => c + c).join('')
        : clean;
    const n = parseInt(full, 16);
    if (Number.isNaN(n) || full.length !== 6) return null;
    return {
        r: (n >> 16) & 255,
        g: (n >> 8) & 255,
        b: n & 255,
    };
}

function clamp(n) {
    return Math.max(0, Math.min(255, Math.round(n)));
}

function rgbToHex({ r, g, b }) {
    return `#${[r, g, b].map((v) => clamp(v).toString(16).padStart(2, '0')).join('')}`;
}

function mix(hex, amount, towardWhite) {
    const rgb = hexToRgb(hex);
    if (!rgb) return hex;
    const t = towardWhite ? 255 : 0;
    return rgbToHex({
        r: rgb.r + (t - rgb.r) * amount,
        g: rgb.g + (t - rgb.g) * amount,
        b: rgb.b + (t - rgb.b) * amount,
    });
}

function relativeLuminance(hex) {
    const rgb = hexToRgb(hex);
    if (!rgb) return 0;
    const toLin = (c) => {
        const s = c / 255;
        return s <= 0.03928 ? s / 12.92 : ((s + 0.055) / 1.055) ** 2.4;
    };
    return 0.2126 * toLin(rgb.r) + 0.7152 * toLin(rgb.g) + 0.0722 * toLin(rgb.b);
}

function contrastText(hex) {
    return relativeLuminance(hex) > 0.45 ? '#212529' : '#ffffff';
}

export function normalizeHex(color, fallback = DEFAULT_COLOR) {
    if (!color || typeof color !== 'string') return fallback;
    let c = color.trim();
    if (!c.startsWith('#')) c = `#${c}`;
    if (/^#[0-9a-fA-F]{3}$/.test(c)) {
        c = `#${c[1]}${c[1]}${c[2]}${c[2]}${c[3]}${c[3]}`;
    }
    if (!/^#[0-9a-fA-F]{6}$/.test(c)) return fallback;
    return c.toLowerCase();
}

export function shadeHex(hex, percent = -15) {
    const raw = normalizeHex(hex).replace('#', '');
    if (raw.length !== 6) return hex;
    const num = parseInt(raw, 16);
    let r = (num >> 16) & 0xff;
    let g = (num >> 8) & 0xff;
    let b = num & 0xff;
    const t = percent < 0 ? 0 : 255;
    const p = Math.abs(percent) / 100;
    r = Math.round((t - r) * p + r);
    g = Math.round((t - g) * p + g);
    b = Math.round((t - b) * p + b);
    return `#${((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1)}`;
}

/** Aplica colores de marca (primario + sidebar) y modo claro/oscuro. */
export function applyEmpresaTheme(empresa = {}) {
    const primary = normalizeHex(empresa.color_primario, DEFAULT_COLOR);
    const secondary = normalizeHex(empresa.color_secundario, DEFAULT_SECONDARY);
    const rgb = hexToRgb(primary);
    if (!rgb) return primary;

    const hover = mix(primary, 0.12, false);
    const active = mix(primary, 0.2, false);
    const subtle = mix(primary, 0.85, true);
    const borderSubtle = mix(primary, 0.6, true);
    const textEmphasis = mix(primary, 0.4, false);
    const onPrimary = contrastText(primary);
    const rgbStr = `${rgb.r}, ${rgb.g}, ${rgb.b}`;
    const root = document.documentElement;

    root.style.setProperty('--app-primary', primary);
    root.style.setProperty('--app-primary-rgb', rgbStr);
    root.style.setProperty('--app-primary-hover', hover);
    root.style.setProperty('--app-primary-active', active);
    root.style.setProperty('--app-primary-subtle', subtle);
    root.style.setProperty('--app-primary-border-subtle', borderSubtle);
    root.style.setProperty('--app-primary-text-emphasis', textEmphasis);
    root.style.setProperty('--app-on-primary', onPrimary);
    root.style.setProperty('--app-secondary', secondary);
    root.style.setProperty('--app-sidebar-bg', secondary);
    root.style.setProperty('--app-sidebar-hover', shadeHex(secondary, 12));

    root.style.setProperty('--bs-primary', primary);
    root.style.setProperty('--bs-primary-rgb', rgbStr);
    root.style.setProperty('--bs-primary-bg-subtle', subtle);
    root.style.setProperty('--bs-primary-border-subtle', borderSubtle);
    root.style.setProperty('--bs-primary-text-emphasis', textEmphasis);
    root.style.setProperty('--bs-link-color', primary);
    root.style.setProperty('--bs-link-hover-color', hover);
    root.style.setProperty('--bs-link-color-rgb', rgbStr);

    root.setAttribute('data-theme-color', primary);

    const modo = empresa.tema_modo || 'claro';
    let dark = modo === 'oscuro';
    if (modo === 'sistema' && window.matchMedia) {
        dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    }
    root.setAttribute('data-bs-theme', dark ? 'dark' : 'light');

    return primary;
}

/** @deprecated prefer applyEmpresaTheme — alias para compatibilidad */
export function applyThemeColor(color) {
    return applyEmpresaTheme({ color_primario: color, color_secundario: DEFAULT_SECONDARY, tema_modo: 'claro' });
}

export function getStoredThemeColor() {
    return DEFAULT_COLOR;
}

export function setThemeColor(color) {
    return applyThemeColor(color);
}

export function initThemeFromStorage() {
    return applyEmpresaTheme({});
}

export function initThemeFromEmpresa(empresa) {
    return applyEmpresaTheme(empresa || {});
}
