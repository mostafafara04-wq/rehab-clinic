@extends('layouts.app')

@section('title', 'إضافة منتج')

@section('content')

<div class="container">

    <h2 style="margin-bottom:20px">
        إضافة منتج جديد
    </h2>

    <div class="card">

        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            <label>اسم المنتج</label>
            <input
                type="text"
                name="name"
                class="input"
                value="{{ old('name') }}"
                required
            >

            @error('name')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>الوحدة</label>
            <input
                type="text"
                name="unit"
                class="input"
                value="{{ old('unit') }}"
                required
            >

            @error('unit')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>السعر</label>
            <input
                type="number"
                step="0.01"
                min="0"
                name="price"
                class="input"
                value="{{ old('price') }}"
                required
            >

            @error('price')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>الكمية</label>
            <input
                type="number"
                step="0.01"
                min="0"
                name="quantity"
                class="input"
                value="{{ old('quantity') }}"
                required
            >

            @error('quantity')
                <div class="err">{{ $message }}</div>
            @enderror

            <button class="btn" type="submit">
                حفظ
            </button>

        </form>

    </div>

</div>

@endsection
