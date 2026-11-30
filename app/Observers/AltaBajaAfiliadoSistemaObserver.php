<?php

namespace App\Observers;

use App\Models\AltaBajaAfiliadoSistema;
use Illuminate\Support\Facades\Auth;

class AltaBajaAfiliadoSistemaObserver
{
    /**
     * Handle the AltaBajaSistema "creating" event.
     */
    public function creating(AltaBajaAfiliadoSistema $altaBajaSistema)
    {
        if (Auth::check()) {
            $altaBajaSistema->id_user = Auth::id();
        }
    }

    /**
     * Handle the AltaBajaSistema "updating" event.
     */
    public function updating(AltaBajaAfiliadoSistema $altaBajaSistema)
    {
        if (Auth::check()) {
            $altaBajaSistema->id_user = Auth::id();
        }
    }
}