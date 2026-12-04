@extends('layouts.app')

@section('title', 'معاينة نواقص المنتجات')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <h2>معاينة تقرير النواقص</h2>

            <div style="display:flex;gap:10px">

                <button onclick="printReport()" class="btn">
                    <i class="bi bi-printer"></i>
                    طباعة
                </button>

                <a href="{{ route('products.index') }}" class="btn">
                    <i class="bi bi-x-lg"></i>
                    إغلاق
                </a>

            </div>

        </div>

        <div class="card" style="padding:0;overflow:hidden">

            <iframe
                id="pdf-preview"
                src="{{ route('products.shortages.pdf') }}"
                style="width:100%;height:750px;border:0">
            </iframe>

        </div>

    </div>

    <script>
        function printReport() {
            const frame = document.getElementById('pdf-preview');

            frame.contentWindow.focus();
            frame.contentWindow.print();
        }
    </script>

@endsection
