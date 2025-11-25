<?php

namespace App\Imports;

use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use App\Models\Supervisor;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Order;
use Carbon\Carbon;

class OrderImport implements ToCollection, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    private $supervisors;
    private $suppliers;
    private $products;

    private $regionMap = [
        'المنطقة الشمالية' => 'north',
        'المنطقة الشرقية' => 'east',
        'المنطقة الجنوبية' => 'south',
        'المنطقة الغربية' => 'west',
    ];

    public function __construct()
    {
        $this->products = Product::select('id', 'code', 'unit')->get();
        $this->supervisors = Supervisor::select('id', 'name')->get();
        $this->suppliers = Supplier::select('id', 'name')->get();
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $order = Order::updateOrCreate(
                [
                    'schemeNumber' => $row['scheme_number'],
                ],
                [
                    'schemeNumber' => $row['scheme_number'],
                    'orderDate' => Carbon::instance(ExcelDate::excelToDateTimeObject($row['order_date']))->format('Y-m-d'),
                    'isFinished' => $row['order_status'] == 'Yes' ? true : false,
                    'finishedDate' => !empty($row['completion_date']) ? Carbon::instance(ExcelDate::excelToDateTimeObject($row['completion_date']))->format('Y-m-d') : null,
                    'notification_number' => $row['notification_number'] ?? null,
                    'material_reservation_number' => $row['material_reservation_number'] ?? null,
                    'region' => $this->regionMap[$row['region']],
                    'supplier_id' => $this->suppliers->first(function ($supplier) use ($row) {
                        return str_contains(
                            strtolower($supplier->name),
                            strtolower(trim($row['supplier']))
                        );
                    })->id ?? throw new \Exception("Supplier '{$row['supplier']}' not found"),
                    'supervisor_id' => $this->supervisors->first(function ($supervisor) use ($row) {
                        return str_contains(
                            strtolower($supervisor->name),
                            strtolower(trim($row['supervisor']))
                        );
                    })->id ?? throw new \Exception("Supervisor '{$row['supervisor']}' not found"),
                ],
            );

            if (empty($row['product_code'])) {
                continue;
            }

            $productCodes = array_map('trim', explode(',', $row['product_code']));
            $qtyOrderedList = array_map('trim', explode(',', $row['quantity_ordered'] ?? ''));
            $qtyBroughtList = array_map('trim', explode(',', $row['quantity_delivered'] ?? ''));
            $qtyReturnedList = array_map('trim', explode(',', $row['quantity_returned'] ?? ''));

            $qtyOrderedList = array_pad($qtyOrderedList,  count($productCodes), 0);
            $qtyBroughtList = array_pad($qtyBroughtList,  count($productCodes), 0);
            $qtyReturnedList = array_pad($qtyReturnedList, count($productCodes), 0);

            $order->products()->detach();

            foreach ($productCodes as $index => $code) {
                $product = $this->products->firstWhere('code', $code);

                if (! $product) {
                    throw new \Exception("Product code '{$code}' not found in order number {$row['scheme_number']}.");
                }

                $qtyOrdered  = (int)$qtyOrderedList[$index];
                $qtyBrought  = (int)$qtyBroughtList[$index];
                $qtyReturned = (int)$qtyReturnedList[$index];

                $order->products()->attach($product->id, [
                    'quantityOrdered'  => $qtyOrdered,
                    'quantityBrought'  => $qtyBrought,
                    'quantityReturned' => $qtyReturned,
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            '*.scheme_number' => 'required|min_digits:9|max_digits:11|integer',
            '*.order_date' => 'required',
            '*.order_status' => 'required|in:Yes,No',
            '*.completion_date' => 'sometimes|nullable',
            '*.notification_number' => 'sometimes|nullable|min_digits:7|max_digits:9|integer',
            '*.material_reservation_number' => 'sometimes|nullable|min_digits:7|max_digits:9|integer',
            '*.region' => 'required|in:المنطقة الشمالية,المنطقة الشرقية,المنطقة الجنوبية,المنطقة الغربية',
            '*.supplier' => 'required',
            '*.supervisor' => 'required',
            '*.product_code' => 'sometimes|nullable',
            '*.quantity_ordered' => 'sometimes|nullable',
            '*.quantity_delivered' => 'sometimes|nullable',
            '*.quantity_returned' => 'sometimes|nullable',
        ];
    }
}
