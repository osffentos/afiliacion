<?php

namespace App\Exports\EstadisticaLocalidad;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ExcelEstadisticaLocalidad implements WithMultipleSheets
{
    use Exportable;

    protected $result;
    protected $withGroup;
    
    public function __construct($result, $withGroup)
    {
        $this->result = $result;
        $this->withGroup = $withGroup;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->result as $key => $value) {
            $sheets[] = new SheetEstadisticaLocalidad($key, $value, $this->withGroup);
        }

        return $sheets;
    }
}