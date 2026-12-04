@extends('layouts.app')

@section('title', 'تعديل منتج')

@section('content')

    <div class="container">

        <h2 style="margin-bottom:20px">
            تعديل المنتج
        </h2>

        <div class="card">

            <form method="POST" action="{{ route('products.update', $product) }}">
                @csrf
                @method('PUT')

                <label>اسم المنتج</label>
                <input type="text" name="name" class="input" value="{{ old('name', $product->name) }}" required>

                @error('name')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>الوحدة</label>
                <input type="text" name="unit" class="input" value="{{ old('unit', $product->unit) }}" required>

                @error('unit')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>السعر</label>
                <input type="number" step="0.01" min="0" name="price" class="input"
                    value="{{ old('price', $product->price) }}" required>

                @error('price')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>الكمية</label>
                <input type="number" step="0.01" min="0" name="quantity" class="input"
                    value="{{ old('quantity', $product->quantity) }}" required>

                @error('quantity')
                    <div class="err">{{ $message }}</div>
                @enderror

                <button class="btn" type="submit">
                    حفظ التعديلات
                </button>

            </form>

        </div>

    </div>

@endsection
