import Alpine from 'alpinejs';
import { getStoredTheme, setTheme } from './modules/theme';

/**
 * Sidebar: shared between the sidebar partial and the header's toggle
 * buttons via Alpine scope inheritance (x-data lives on the outer wrapper
 * in layouts/app.blade.php).
 */
Alpine.data('sidebar', () => ({
    mobileOpen: false,
    collapsed: localStorage.getItem('sidebar-collapsed') === 'true',

    toggleMobile() {
        this.mobileOpen = !this.mobileOpen;
    },

    toggleCollapsed() {
        this.collapsed = !this.collapsed;
        localStorage.setItem('sidebar-collapsed', this.collapsed);
    },
}));

/**
 * Theme toggle: cycles light -> dark -> system, persisting via
 * resources/js/modules/theme.js.
 */
Alpine.data('themeToggle', () => ({
    theme: getStoredTheme(),
    themes: ['light', 'dark', 'system'],

    cycle() {
        const next = this.themes[(this.themes.indexOf(this.theme) + 1) % this.themes.length];
        this.theme = next;
        setTheme(next);
    },
}));

window.Alpine = Alpine;
Alpine.start();