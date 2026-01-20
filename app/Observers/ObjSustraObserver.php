<?php 

namespace App\Observers;

use App\Models\Inventarioinsumos;
use App\Models\Objetossustraidos;
use App\Models\Reporteresguardo;

class ObjSustraObserver
{
    public function created(Objetossustraidos $objetossustraidos): void
    {
        $this->actualizaStock($objetossustraidos, 1);
    }

    public function updated(Objetossustraidos $objetossustraidos): void
    {
        $this->actualizaStock($objetossustraidos, 1);
    }
    public function updating(Objetossustraidos $objetossustraidos): void
    {
        $this->actualizaStock($objetossustraidos->getOriginal(), -1);
    }

    public function deleting(Objetossustraidos $objetossustraidos): void
    {
        $this->actualizaStock($objetossustraidos, -1);
    }

    public function restored(Objetossustraidos $objetossustraidos): void
    {
    }

    public function forceDeleted(Objetossustraidos $objetossustraidos): void
    {
        //
    }

    public function actualizaStock(Objetossustraidos $objetossustraidos, int $signo)
    {
        // $signo = 1; para restar ,  $signo = -1; para sumar
        $resguardo = Reporteresguardo::findOrFail($objetossustraidos
            ->id_objeto_inventario);
        if ($resguardo->tipo_resguardo == "1"){
            $objeto_inventario = $resguardo->inventarioinsumo;
            $objeto_inventario->cantidad -= ($objetossustraidos->cantidad * $signo);
            $objeto_inventario->save();
        }
    }
}
