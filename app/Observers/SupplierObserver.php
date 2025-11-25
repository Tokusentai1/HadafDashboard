<?php

namespace App\Observers;

use Illuminate\Support\Facades\Storage;
use App\Models\Supplier;

class SupplierObserver
{
    public function created(Supplier $supplier): void {}

    public function updated(Supplier $supplier): void {}

    public function saved(Supplier $supplier): void
    {
        if ($supplier->isDirty('license') && ! is_null($supplier->getOriginal('license'))) {
            Storage::disk('license')->delete($supplier->getOriginal('license'));
        }
    }

    public function deleted(Supplier $supplier): void
    {
        if (! is_null($supplier->license)) {
            Storage::disk('license')->delete($supplier->license);
        }
    }

    public function restored(Supplier $supplier): void {}

    public function forceDeleted(Supplier $supplier): void {}
}
