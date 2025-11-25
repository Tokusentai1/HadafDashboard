<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MasterProductImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Product' => new ProductImport(),
        ];
    }
}
