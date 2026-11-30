<?php

namespace App\Exports\Piramide;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Models\Provincia;

class ExcelPiramide implements WithMultipleSheets
{
    use Exportable;

    protected $provincias;
    
    public function __construct()
    {
        $this->provincias = Provincia::all();
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];

        for ($indexProvincias = 0; $indexProvincias < count($this->provincias); $indexProvincias++) {
            $sheets[] = new SheetPiramide($this->provincias[$indexProvincias]['codigo'], $this->provincias[$indexProvincias]['descripcion']);
        }

        return $sheets;
    }
}