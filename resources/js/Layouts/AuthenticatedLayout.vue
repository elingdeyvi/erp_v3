<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import SidebarMenu from '@/Components/SidebarMenu.vue';
import ThemeSwitcher from '@/Components/ThemeSwitcher.vue';
import { getStoredThemeColor } from '@/composables/useTheme';

const page = usePage();
const user = computed(() => page.props.auth.user);
const empresa = computed(() => page.props.empresa || {});
const flashSuccess = computed(() => page.props.flash?.success);
const flashError = computed(() => page.props.flash?.error);
const sessionExpired = computed(() => {
    const err = page.props.errors?.sesion;
    return Array.isArray(err) ? err[0] : err || null;
});
const themeHex = ref((empresa.value.color_primario || getStoredThemeColor()).replace('#', ''));
const brandName = computed(() => empresa.value.nombre_corto || 'ObraLink');
const brandSub = computed(() => (empresa.value.nombre_largo || 'ERP').replace(brandName.value, '').trim() || 'ERP');
const brandLogo = computed(() => empresa.value.logo_url || '/branding/logo-mark.png');
const avatarUrl = computed(
    () =>
        `https://ui-avatars.com/api/?name=${encodeURIComponent(user.value?.name || 'U')}&background=${themeHex.value}&color=fff`,
);
const avatarLightUrl = computed(
    () =>
        `https://ui-avatars.com/api/?name=${encodeURIComponent(user.value?.name || 'U')}&background=ffffff&color=${themeHex.value}`,
);

const MOBILE_MQ = '(max-width: 991.98px)';
const isMobile = () => window.matchMedia(MOBILE_MQ).matches;

const syncThemeFromDom = () => {
    const fromAttr = document.documentElement.getAttribute('data-theme-color');
    themeHex.value = (fromAttr || getStoredThemeColor()).replace('#', '');
};

/** AdminLTE 4: móvil usa sidebar-open; desktop usa sidebar-collapse */
const toggleSidebar = () => {
    const body = document.body;
    if (isMobile()) {
        const opening = !body.classList.contains('sidebar-open');
        body.classList.toggle('sidebar-open', opening);
        body.classList.toggle('sidebar-collapse', !opening);
    } else {
        body.classList.toggle('sidebar-collapse');
        body.classList.remove('sidebar-open');
    }
};

const closeMobileSidebar = () => {
    if (!isMobile()) return;
    document.body.classList.remove('sidebar-open');
    document.body.classList.add('sidebar-collapse');
};

const syncSidebarToViewport = () => {
    const body = document.body;
    if (isMobile()) {
        if (!body.classList.contains('sidebar-open')) {
            body.classList.add('sidebar-collapse');
        }
    } else {
        body.classList.remove('sidebar-open');
        body.classList.remove('sidebar-collapse');
    }
};

let themeObserver = null;
let removeInertiaListener = null;

onMounted(() => {
    document.body.classList.add('layout-fixed', 'sidebar-expand-lg', 'bg-body-tertiary');
    syncSidebarToViewport();
    syncThemeFromDom();
    window.addEventListener('storage', syncThemeFromDom);
    window.addEventListener('resize', syncSidebarToViewport);
    themeObserver = new MutationObserver(syncThemeFromDom);
    themeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme-color'],
    });
    removeInertiaListener = router.on('navigate', () => closeMobileSidebar());
});

onUnmounted(() => {
    window.removeEventListener('storage', syncThemeFromDom);
    window.removeEventListener('resize', syncSidebarToViewport);
    themeObserver?.disconnect();
    removeInertiaListener?.();
});

watch(
    () => page.url,
    () => closeMobileSidebar(),
);
</script>

<template>
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body border-bottom">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="#"
                            role="button"
                            aria-label="Abrir o cerrar menú"
                            data-lte-toggle="sidebar"
                            @click.prevent="toggleSidebar"
                        >
                            <i class="fa-solid fa-bars"></i>
                        </a>
                    </li>
                    <li class="nav-item d-none d-md-block">
                        <Link :href="route('dashboard')" class="nav-link">Inicio</Link>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <ThemeSwitcher />
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img :src="avatarUrl" class="user-image rounded-circle shadow" alt="User" width="32" height="32" />
                            <span class="d-none d-md-inline">{{ user?.name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="user-header text-bg-primary">
                                <img :src="avatarLightUrl" class="rounded-circle shadow" alt="User" />
                                <p>
                                    {{ user?.name }}
                                    <small>{{ user?.email }}</small>
                                </p>
                            </li>
                            <li class="user-footer d-flex flex-wrap gap-2 justify-content-between">
                                <Link :href="route('profile.edit')" class="btn btn-default btn-flat">
                                    Ver perfil
                                </Link>
                                <Link
                                    :href="route('profile.edit') + '#cambiar-password'"
                                    class="btn btn-default btn-flat"
                                >
                                    Contraseña
                                </Link>
                                <Link
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                    class="btn btn-default btn-flat"
                                >
                                    Salir
                                </Link>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="sidebar-overlay" aria-hidden="true" @click="closeMobileSidebar"></div>

        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <Link :href="route('dashboard')" class="brand-link d-flex align-items-center gap-2" @click="closeMobileSidebar">
                    <img :src="brandLogo" :alt="brandName" class="brand-logo" />
                    <span class="brand-text app-brand-text">
                        <span class="brand-name">{{ brandName }}</span>
                        <span class="brand-sub">{{ brandSub }}</span>
                    </span>
                </Link>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <SidebarMenu />
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div v-if="flashSuccess" class="alert alert-success m-3 mb-0">{{ flashSuccess }}</div>
            <div v-if="flashError" class="alert alert-danger m-3 mb-0">{{ flashError }}</div>
            <div v-if="sessionExpired" class="alert alert-warning m-3 mb-0">
                {{ sessionExpired }}
            </div>

            <div class="app-content-header" v-if="$slots.header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <slot name="header" />
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end" v-if="$slots.breadcrumb">
                                <slot name="breadcrumb" />
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <slot />
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">ObraLink ERP</div>
            <strong>
                Copyright &copy; {{ new Date().getFullYear() }}
                <a href="#">ObraLink ERP</a>.
            </strong>
        </footer>
    </div>
</template>
