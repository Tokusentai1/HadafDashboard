<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use App\Models\Product;

class ProductImport implements ToCollection, WithHeadingRow, WithValidation
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            Product::updateOrCreate(
                [
                    'code' => $row['product_code'],
                ],
                [
                    'code' => $row['product_code'],
                    'name' => $row['product_name'],
                    'quantity' => $row['quantity'],
                    'column' => $row['shelf_column'],
                    'row' => $row['shelf_row'],
                    'unit' => $row['unit'],
                    'unit_value' => $row['unit_value'],
                ],
            );
        }
    }

    public function rules(): array
    {
        return [
            '*.product_code' => 'required|min_digits:7|max_digits:7|integer',
            '*.product_name' => 'required|string|min:5|max:255',
            '*.quantity' => 'required|integer|min_digits:1|max_digits:6',
        ];
    }
}
