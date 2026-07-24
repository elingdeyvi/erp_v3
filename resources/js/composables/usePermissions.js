import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function usePermissions() {
    const page = usePage();
    const permissions = computed(() => page.props.auth?.permissions ?? []);
    const roles = computed(() => page.props.auth?.roles ?? []);

    const can = (perm) => {
        if (!perm) return false;
        if (permissions.value.includes(perm)) return true;
        const [mod] = String(perm).split('.');
        return permissions.value.includes(`${mod}.*`);
    };

    const hasRole = (role) => roles.value.includes(role);
    const hasAnyRole = (list) => list.some((r) => roles.value.includes(r));

    return { permissions, roles, can, hasRole, hasAnyRole };
}
