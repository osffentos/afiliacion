<?php 

namespace App\Exports\EstadisticaLocalidad;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SheetEstadisticaLocalidad implements FromArray, WithTitle, ShouldAutoSize
{
    private $key;
    private $value;
    private $withGroup;

    public function __construct($key, $value, $withGroup)
    {
        $this->key = $key;
        $this->value = $value;
        $this->withGroup = $withGroup;
    }

    /**
     * @return Builder
     */
    public function array(): array
    {
        if ($this->withGroup) {
            $array = [['grupo_localidad', 'codigo_postal','titulares','familiares','total']];

            $totalTitulares = 0;
            $totalIntegrantes = 0;
            foreach ($this->value as $keyLocalidad => $grupo) {
                foreach ($grupo as $keyGrupo => $total) {
                    $array[] = [$keyGrupo.' - '.$keyLocalidad, $total['codigo'], $total['titulares'], $total['integrantes'], ($total['titulares'] + $total['integrantes'])];
                    $totalTitulares += $total['titulares'];
                    $totalIntegrantes += $total['integrantes'];
                }
            }

            $array[] = ['','',$totalTitulares,$totalIntegrantes,($totalTitulares+$totalIntegrantes)];
        } else {
            $array = [['localidad', 'codigo_postal','titulares','familiares','total']];

            $totalTitulares = 0;
            $totalIntegrantes = 0;
            foreach ($this->value as $localidad => $total) {
                $array[] = [$localidad, $total['codigo'], $total['titulares'], $total['integrantes'], ($total['titulares'] + $total['integrantes'])];
                $totalTitulares += $total['titulares'];
                $totalIntegrantes += $total['integrantes'];
            }

            $array[] = ['','',$totalTitulares,$totalIntegrantes,($totalTitulares+$totalIntegrantes)];
        }
        
        

        return $array;
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return $this->key;
    }
}