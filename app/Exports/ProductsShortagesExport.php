<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsShortagesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::where('quantity', '<', 3)
            ->orderBy('quantity')
            ->get([
                'name',
                'unit',
                'quantity',
            ]);
    }

    public function headings(): array
    {
        return [
            'اسم المنتج',
            'الوحدة',
            'الكمية المتبقية',
        ];
    }
}
