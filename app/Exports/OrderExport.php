<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use App\Models\Order;

class OrderExport implements FromView, ShouldAutoSize
{
    public function __construct(public Order $order) {}

    /**
     * Returns a view that should be used to export the order data.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function view(): View
    {
        return view('exports.order', [
            'order' => $this->order,
        ]);
    }
}
