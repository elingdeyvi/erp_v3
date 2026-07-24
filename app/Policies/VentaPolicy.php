<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Venta;

class VentaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ventas.view') || $user->can('ventas.manage');
    }

    public function view(User $user, Venta $venta): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->can('ventas.manage')
            && ($user->superadmin || $user->hasAnyRole(['Admin', 'ventas', 'direccion_general']));
    }

    public function update(User $user, Venta $venta): bool
    {
        if (! $user->can('ventas.manage')) {
            return false;
        }

        if (! ($user->superadmin || $user->hasAnyRole(['Admin', 'ventas', 'direccion_general']))) {
            return false;
        }

        if ((int) $venta->status === 0 || $venta->finalizado === 'SI') {
            return false;
        }

        if ($venta->isWorkflowAdvanced() && $venta->enviar_produccion === 'SI' && $venta->enterado_produccion === 'SI') {
            return $user->superadmin || $user->hasAnyRole(['Admin', 'direccion_general']);
        }

        if ($venta->enviar_produccion === 'SI'
            || $venta->enviar_almacen === 'SI'
            || $venta->enviar_laboratorio === 'SI'
            || $venta->enviar_logistica === 'SI'
            || $venta->enviar_contabilidad === 'SI') {
            return $user->superadmin || $user->hasAnyRole(['Admin', 'direccion_general']);
        }

        return true;
    }

    public function delete(User $user, Venta $venta): bool
    {
        if (! $user->can('ventas.manage')) {
            return false;
        }

        if (! ($user->superadmin || $user->hasAnyRole(['Admin', 'ventas', 'direccion_general']))) {
            return false;
        }

        return ! $venta->isWorkflowAdvanced();
    }

    public function enviarProduccion(User $user, Venta $venta): bool
    {
        if (! $this->canWorkflow($user, $venta)) {
            return false;
        }

        return $venta->enviar_produccion !== 'SI';
    }

    public function enviarAlmacen(User $user, Venta $venta): bool
    {
        if (! $this->canWorkflow($user, $venta)) {
            return false;
        }

        return $venta->enviar_almacen !== 'SI';
    }

    public function enviarLaboratorio(User $user, Venta $venta): bool
    {
        if (! $this->canWorkflow($user, $venta)) {
            return false;
        }

        return $venta->enviar_laboratorio !== 'SI';
    }

    public function enviarLogistica(User $user, Venta $venta): bool
    {
        if (! $this->canWorkflow($user, $venta)) {
            return false;
        }

        return $venta->enviar_logistica !== 'SI';
    }

    public function enviarContabilidad(User $user, Venta $venta): bool
    {
        if (! $this->canWorkflow($user, $venta)) {
            return false;
        }

        return $venta->enviar_contabilidad !== 'SI';
    }

    public function finalizar(User $user, Venta $venta): bool
    {
        if (! $user->can('ventas.manage')) {
            return false;
        }

        if (! ($user->superadmin || $user->hasAnyRole(['Admin', 'ventas', 'direccion_general']))) {
            return false;
        }

        return $venta->finalizado !== 'SI' && (int) $venta->status !== 0;
    }

    private function canWorkflow(User $user, Venta $venta): bool
    {
        if (! $user->can('ventas.manage')) {
            return false;
        }

        if (! ($user->superadmin || $user->hasAnyRole(['Admin', 'ventas', 'direccion_general', 'produccion']))) {
            return false;
        }

        return $venta->finalizado !== 'SI' && (int) $venta->status !== 0;
    }
}
