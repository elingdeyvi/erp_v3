<?php

namespace App\Policies;

use App\Models\Requisicion;
use App\Models\User;

class RequisicionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('requisiciones.view') || $user->can('requisiciones.manage');
    }

    public function view(User $user, Requisicion $requisicion): bool
    {
        if (! $this->viewAny($user)) {
            return false;
        }

        if ($user->superadmin || $user->hasAnyRole(['Admin', 'compras', 'direccion_general', 'produccion'])) {
            return true;
        }

        return (int) $requisicion->id_departamento === (int) $user->departamento_id;
    }

    public function create(User $user): bool
    {
        return $user->can('requisiciones.manage');
    }

    public function update(User $user, Requisicion $requisicion): bool
    {
        if (! $user->can('requisiciones.manage')) {
            return false;
        }

        if ((int) $requisicion->status === 0) {
            return false;
        }

        if ($requisicion->enviar_compra === 'SI' || $requisicion->autoriza_produccion === 'SI') {
            return false;
        }

        if ($user->superadmin || $user->hasAnyRole(['Admin', 'compras'])) {
            return true;
        }

        return (int) $requisicion->id_departamento === (int) $user->departamento_id;
    }

    public function delete(User $user, Requisicion $requisicion): bool
    {
        if (! $user->can('requisiciones.manage')) {
            return false;
        }

        if ($requisicion->enviar_compra === 'SI') {
            return false;
        }

        if ($requisicion->hasActiveOrdenesCompra()) {
            return false;
        }

        if ($user->superadmin || $user->hasAnyRole(['Admin', 'compras'])) {
            return true;
        }

        return (int) $requisicion->id_departamento === (int) $user->departamento_id;
    }

    public function cancelar(User $user, Requisicion $requisicion): bool
    {
        if (! $user->can('requisiciones.manage') || (int) $requisicion->status === 0) {
            return false;
        }

        if ($requisicion->hasActiveOrdenesCompra()) {
            return false;
        }

        if ($user->superadmin || $user->hasAnyRole(['Admin', 'compras'])) {
            return true;
        }

        return (int) $requisicion->id_departamento === (int) $user->departamento_id;
    }

    public function enviarCompra(User $user, Requisicion $requisicion): bool
    {
        if (! $user->can('requisiciones.manage')) {
            return false;
        }

        if ((int) $requisicion->status === 0 || $requisicion->enviar_compra === 'SI') {
            return false;
        }

        return $user->superadmin || $user->hasAnyRole(['Admin', 'compras', 'produccion', 'direccion_general']);
    }

    public function autorizarProduccion(User $user, Requisicion $requisicion): bool
    {
        if (! $user->can('requisiciones.manage')) {
            return false;
        }

        if ((int) $requisicion->status === 0 || $requisicion->autoriza_produccion === 'SI') {
            return false;
        }

        return $user->superadmin || $user->hasAnyRole(['Admin', 'produccion', 'direccion_general']);
    }

    public function firmarSolicita(User $user, Requisicion $requisicion): bool
    {
        if (! $user->can('requisiciones.manage')) {
            return false;
        }

        if ((int) $requisicion->status === 0 || filled($requisicion->firma_solicita)) {
            return false;
        }

        if ($user->superadmin || $user->hasAnyRole(['Admin', 'compras'])) {
            return true;
        }

        return (int) $requisicion->id_departamento === (int) $user->departamento_id;
    }
}
