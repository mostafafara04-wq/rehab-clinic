<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Mpdf\Mpdf;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $products = Product::query()
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('unit', 'like', "%{$search}%");

                });

            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'products.index',
            compact('products', 'search')
        );
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'unit' => [
                'required',
                'string',
                'max:100',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
            ],
        ]);

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function edit(Product $product)
    {
        return view(
            'products.edit',
            compact('product')
        );
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'unit' => [
                'required',
                'string',
                'max:100',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
            ],
        ]);

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'تم تعديل المنتج بنجاح');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'تم حذف المنتج');
    }

    public function search(Request $request)
    {
        $search = $request->input('search', $request->input('term'));

        return Product::query()
            ->when($search, function ($query) use ($search) {

                $query->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                );

            })
            ->limit(20)
            ->get([
                'id',
                'name'
            ]);
    }

    // صفحة المنتجات الناقصة
    public function shortages()
    {
        $products = Product::where('quantity', '<', 3)
            ->orderBy('quantity')
            ->get();

        return view('products.shortages', compact('products'));
    }

    // صفحة معاينة التقرير
    public function shortagesPreview()
    {
        return view('products.shortages-preview');
    }

    // إنشاء ملف PDF باستخدام mPDF
    public function shortagesPdf()
    {
        $products = Product::where('quantity', '<', 3)
            ->orderBy('quantity')
            ->get();

        $pdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'directionality' => 'rtl',
            'default_font' => 'dejavusans',
        ]);

        $html = view(
            'products.shortages-pdf',
            compact('products')
        )->render();

        $pdf->WriteHTML($html);

        return response($pdf->Output('products-shortages.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="products-shortages.pdf"');
    }
}
