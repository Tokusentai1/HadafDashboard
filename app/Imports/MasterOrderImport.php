<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MasterOrderImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Order' => new OrderImport(),
        ];
    }
}
