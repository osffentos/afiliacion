<?php 

namespace App\Exports\Piramide;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

use App\Helpers\HelperPiramide;

class SheetPiramide implements FromArray, WithTitle
{
    private $provinciaCode;
    private $provinciaDescripcion;

    public function __construct($provinciaCode,$provinciaDescripcion)
    {
        $this->provinciaCode = $provinciaCode;
        $this->provinciaDescripcion = $provinciaDescripcion;
    }

    /**
     * @return Builder
     */
    public function array(): array
    {
        return HelperPiramide::hoja($this->provinciaCode);
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return $this->provinciaDescripcion;
    }
}