<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { applyEmpresaTheme, normalizeHex } from '@/composables/useTheme';

const props = defineProps({
    configuracion: { type: Object, default: () => ({}) },
    palettes: { type: Array, default: () => [] },
    storage: { type: Object, default: () => ({ linked: false }) },
});

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);
const flashError = computed(() => page.props.flash?.error);
const canManage = computed(() => !!page.props.auth?.user?.can_manage_empresa);
const storageLinked = computed(() => !!props.storage?.linked);

const c = props.configuracion;

const form = useForm({
    nombre_empresa: c.nombre_empresa ?? '',
    nombre_corto: c.nombre_corto ?? '',
    nombre_largo: c.nombre_largo ?? '',
    rfc: c.rfc ?? '',
    descripcion: c.descripcion ?? '',
    telefono: c.telefono ?? '',
    email: c.email ?? '',
    direccion: c.direccion ?? '',
    ciudad: c.ciudad ?? '',
    estado: c.estado ?? '',
    pais: c.pais ?? 'México',
    sitio_web: c.sitio_web ?? '',
    color_primario: c.color_primario ?? '#0d9488',
    color_secundario: c.color_secundario ?? '#1e293b',
    tema_modo: c.tema_modo ?? 'claro',
});

const selectedPaletteId = computed(() => {
    const match = props.palettes.find(
        (p) =>
            p.color_primario.toLowerCase() === String(form.color_primario).toLowerCase() &&
            p.color_secundario.toLowerCase() === String(form.color_secundario).toLowerCase(),
    );
    return match?.id ?? null;
});

const previewTheme = () => {
    applyEmpresaTheme({
        color_primario: form.color_primario,
        color_secundario: form.color_secundario,
        tema_modo: form.tema_modo,
    });
};

const applyPalette = (palette) => {
    form.color_primario = palette.color_primario;
    form.color_secundario = palette.color_secundario;
    previewTheme();
};

const onPrimaryInput = () => {
    form.color_primario = normalizeHex(form.color_primario);
    previewTheme();
};

const onSecondaryInput = () => {
    form.color_secundario = normalizeHex(form.color_secundario, '#1e293b');
    previewTheme();
};

const submit = () => {
    form.put(route('admin.empresa.update'), {
        preserveScroll: true,
        onSuccess: () => previewTheme(),
    });
};

const logoForm = useForm({ logo: null });
const faviconForm = useForm({ favicon: null });
const logoInput = ref(null);
const faviconInput = ref(null);

const uploadLogo = (e) => {
    logoForm.logo = e.target.files?.[0] ?? null;
    if (!logoForm.logo) return;
    logoForm.post(route('admin.empresa.logo'), {
        forceFormData: true,
        preserveScroll: true,
        onFinish: () => {
            if (logoInput.value) logoInput.value.value = '';
            logoForm.reset();
        },
    });
};

const uploadFavicon = (e) => {
    faviconForm.favicon = e.target.files?.[0] ?? null;
    if (!faviconForm.favicon) return;
    faviconForm.post(route('admin.empresa.favicon'), {
        forceFormData: true,
        preserveScroll: true,
        onFinish: () => {
            if (faviconInput.value) faviconInput.value.value = '';
            faviconForm.reset();
        },
    });
};

const deleteLogo = () => {
    if (!confirm('¿Eliminar el logotipo y volver al predeterminado?')) return;
    router.delete(route('admin.empresa.logo.destroy'), { preserveScroll: true });
};

const deleteFavicon = () => {
    if (!confirm('¿Eliminar el icono del navegador y volver al predeterminado?')) return;
    router.delete(route('admin.empresa.favicon.destroy'), { preserveScroll: true });
};

const enableStorage = () => {
    router.post(route('admin.empresa.storage-link'), {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="Apariencia y empresa — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Apariencia y empresa</h3></template>

        <div v-if="!canManage" class="alert alert-warning">
            Solo Admin o Superadmin pueden modificar la apariencia.
        </div>

        <div v-if="flashSuccess" class="alert alert-success">{{ flashSuccess }}</div>
        <div v-if="flashError" class="alert alert-danger">{{ flashError }}</div>

        <div class="row g-3">
            <div class="col-lg-8">
                <form @submit.prevent="submit">
                    <div class="card mb-3">
                        <div class="card-header"><strong>Datos de la empresa</strong></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nombre de la empresa</label>
                                    <input v-model="form.nombre_empresa" class="form-control" required :disabled="!canManage" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Nombre corto</label>
                                    <input v-model="form.nombre_corto" class="form-control" required :disabled="!canManage" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">RFC</label>
                                    <input v-model="form.rfc" class="form-control" :disabled="!canManage" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre largo / producto</label>
                                    <input v-model="form.nombre_largo" class="form-control" :disabled="!canManage" placeholder="ObraLink ERP" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Teléfono</label>
                                    <input v-model="form.telefono" class="form-control" :disabled="!canManage" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Correo</label>
                                    <input v-model="form.email" type="email" class="form-control" :disabled="!canManage" />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Dirección</label>
                                    <input v-model="form.direccion" class="form-control" :disabled="!canManage" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Ciudad</label>
                                    <input v-model="form.ciudad" class="form-control" :disabled="!canManage" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Estado</label>
                                    <input v-model="form.estado" class="form-control" :disabled="!canManage" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">País</label>
                                    <input v-model="form.pais" class="form-control" :disabled="!canManage" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Sitio web</label>
                                    <input v-model="form.sitio_web" class="form-control" :disabled="!canManage" />
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Descripción</label>
                                    <textarea v-model="form.descripcion" class="form-control" rows="2" :disabled="!canManage" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header"><strong>Colores y tema</strong></div>
                        <div class="card-body">
                            <p class="text-muted small">Afecta a todos los usuarios. Vista previa inmediata; guarda para persistir.</p>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <button
                                    v-for="p in palettes"
                                    :key="p.id"
                                    type="button"
                                    class="btn btn-sm border"
                                    :class="{ 'btn-primary': selectedPaletteId === p.id }"
                                    :disabled="!canManage"
                                    @click="applyPalette(p)"
                                >
                                    <span class="theme-swatch me-1" :style="{ background: p.color_primario, width: '14px', height: '14px', display: 'inline-block', borderRadius: '3px' }" />
                                    {{ p.nombre }}
                                </button>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Color primario</label>
                                    <div class="input-group">
                                        <input v-model="form.color_primario" type="color" class="form-control form-control-color" :disabled="!canManage" @input="onPrimaryInput" />
                                        <input v-model="form.color_primario" class="form-control" maxlength="7" :disabled="!canManage" @change="onPrimaryInput" />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Color menú / secundario</label>
                                    <div class="input-group">
                                        <input v-model="form.color_secundario" type="color" class="form-control form-control-color" :disabled="!canManage" @input="onSecondaryInput" />
                                        <input v-model="form.color_secundario" class="form-control" maxlength="7" :disabled="!canManage" @change="onSecondaryInput" />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Modo</label>
                                    <select v-model="form.tema_modo" class="form-select" :disabled="!canManage" @change="previewTheme">
                                        <option value="claro">Claro</option>
                                        <option value="oscuro">Oscuro</option>
                                        <option value="sistema">Según el sistema</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end" v-if="canManage">
                            <button type="submit" class="btn btn-primary" :disabled="form.processing">
                                Guardar apariencia
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header"><strong>Logotipo</strong></div>
                    <div class="card-body text-center">
                        <img :src="configuracion.logo_url" alt="Logotipo" class="img-fluid mb-3" style="max-height: 96px" />
                        <input v-if="canManage" ref="logoInput" type="file" accept="image/*" class="form-control form-control-sm mb-2" @change="uploadLogo" />
                        <button v-if="canManage && configuracion.logo_path" type="button" class="btn btn-sm btn-outline-danger" @click="deleteLogo">Eliminar logotipo</button>
                        <p class="small text-muted mt-2 mb-0">PNG/JPG/SVG · máx. 2 MB</p>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-header"><strong>Icono del navegador</strong></div>
                    <div class="card-body text-center">
                        <img :src="configuracion.favicon_url" alt="Icono" class="mb-3" style="width: 48px; height: 48px; object-fit: contain" />
                        <input v-if="canManage" ref="faviconInput" type="file" accept="image/*,.ico" class="form-control form-control-sm mb-2" @change="uploadFavicon" />
                        <button v-if="canManage && configuracion.favicon_path" type="button" class="btn btn-sm btn-outline-danger" @click="deleteFavicon">Eliminar icono</button>
                        <p class="small text-muted mt-2 mb-0">ICO/PNG · máx. 1 MB</p>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-header"><strong>Storage público</strong></div>
                    <div class="card-body">
                        <p class="small mb-2">
                            Necesario para servir logos y archivos subidos
                            (<code>php artisan storage:link</code>).
                        </p>
                        <div v-if="storageLinked" class="alert alert-success py-2 mb-2">
                            Enlace activo · {{ storage.url_prefix }}
                        </div>
                        <div v-else class="alert alert-warning py-2 mb-2">
                            Enlace no encontrado. Los archivos en <code>storage/app/public</code> no serán visibles por URL.
                        </div>
                        <button
                            v-if="canManage && !storageLinked"
                            type="button"
                            class="btn btn-sm btn-primary"
                            @click="enableStorage"
                        >
                            Habilitar storage
                        </button>
                        <button
                            v-else-if="canManage"
                            type="button"
                            class="btn btn-sm btn-outline-secondary"
                            @click="enableStorage"
                        >
                            Verificar / recrear
                        </button>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body small text-muted">
                        <p class="mb-1"><Link :href="route('admin.configuracion.index')">Configuración (clave/valor)</Link> sigue disponible para parámetros técnicos.</p>
                        <p class="mb-0">Esta pantalla controla marca visible: nombre, colores, logo e iconos.</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
