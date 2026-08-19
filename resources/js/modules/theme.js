/**
 * Theme (light / dark / system) persistence and application.
 *
 * The initial "no-flash" application of the stored preference happens in an
 * inline <script> in resources/views/layouts/partials/head.blade.php, since
 * this module (loaded via the bundled Vite entry) only runs after the page
 * has started parsing. This module is used for everything *after* that
 * first paint: the header's theme toggle button reads/writes through it.
 */

const STORAGE_KEY = 'theme';

function systemPrefersDark() {
    return window.matchMedia('(prefers-color-scheme: dark)').matches;
}

export function getStoredTheme() {
    return localStorage.getItem(STORAGE_KEY) ?? 'system';
}

export function applyTheme(theme) {
    const isDark = theme === 'dark' || (theme === 'system' && systemPrefersDark());
    document.documentElement.classList.toggle('dark', isDark);
}

export function setTheme(theme) {
    localStorage.setItem(STORAGE_KEY, theme);
    applyTheme(theme);
}