<?php

namespace App\Policies;

use App\Models\OrdenCompra;
use App\Models\User;

class OrdenCompraPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ordenes_compras.view') || $user->can('ordenes_compras.manage');
    }

    public function view(User $user, OrdenCompra $ordenCompra): bool
    {
        if (! $this->viewAny($user)) {
            return false;
        }

        if ($user->superadmin || $user->hasAnyRole(['Admin', 'compras', 'contabilidad', 'direccion_general'])) {
            return true;
        }

        return (int) $ordenCompra->id_departamento === (int) $user->departamento_id;
    }

    public function create(User $user): bool
    {
        return $user->can('ordenes_compras.manage');
    }

    public function update(User $user, OrdenCompra $ordenCompra): bool
    {
        if (! $user->can('ordenes_compras.manage')) {
            return false;
        }

        if ((int) $ordenCompra->status === 0) {
            return false;
        }

        if (filled($ordenCompra->firma_autoriza) || filled($ordenCompra->firma_general)) {
            return false;
        }

        if ($user->superadmin || $user->hasAnyRole(['Admin', 'compras', 'contabilidad', 'direccion_general'])) {
            return true;
        }

        return (int) $ordenCompra->id_departamento === (int) $user->departamento_id;
    }

    public function delete(User $user, OrdenCompra $ordenCompra): bool
    {
        if (! $user->can('ordenes_compras.manage')) {
            return false;
        }

        if ((int) $ordenCompra->status === 0) {
            return false;
        }

        if (filled($ordenCompra->firma_autoriza) || filled($ordenCompra->firma_general)) {
            return false;
        }

        if ($user->superadmin || $user->hasAnyRole(['Admin', 'compras', 'contabilidad', 'direccion_general'])) {
            return true;
        }

        return (int) $ordenCompra->id_departamento === (int) $user->departamento_id;
    }

    public function cancelar(User $user, OrdenCompra $ordenCompra): bool
    {
        if (! $user->can('ordenes_compras.manage')) {
            return false;
        }

        if ((int) $ordenCompra->status === 0) {
            return false;
        }

        return $user->superadmin || $user->hasAnyRole(['Admin', 'compras', 'contabilidad', 'direccion_general']);
    }

    public function firmarSolicita(User $user, OrdenCompra $ordenCompra): bool
    {
        return $this->canFirmarBase($user, $ordenCompra) && empty($ordenCompra->firma_solicita);
    }

    public function firmarAutoriza(User $user, OrdenCompra $ordenCompra): bool
    {
        if (! $this->canFirmarBase($user, $ordenCompra) || filled($ordenCompra->firma_autoriza)) {
            return false;
        }

        return $user->superadmin || $user->hasAnyRole(['Admin', 'compras', 'direccion_general']);
    }

    public function firmarGeneral(User $user, OrdenCompra $ordenCompra): bool
    {
        if (! $this->canFirmarBase($user, $ordenCompra) || filled($ordenCompra->firma_general)) {
            return false;
        }

        return $user->superadmin || $user->hasAnyRole(['Admin', 'contabilidad', 'direccion_general']);
    }

    private function canFirmarBase(User $user, OrdenCompra $ordenCompra): bool
    {
        if (! $user->can('ordenes_compras.manage')) {
            return false;
        }

        return (int) $ordenCompra->status !== 0;
    }
}
