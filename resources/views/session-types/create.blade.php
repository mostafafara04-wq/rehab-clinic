@extends('layouts.app')

@section('title', 'إضافة نوع جلسة')

@section('content')

    <div class="container">

        <h2 style="margin-bottom:20px">
            إضافة نوع جلسة
        </h2>

        <div class="card">

            <form method="POST" action="{{ route('session-types.store') }}">

                @csrf

                <label>اسم الجلسة</label>
                <input type="text" name="name" class="input" value="{{ old('name') }}" required>

                @error('name')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>تصنيف الجلسة</label>

                <select name="category" class="input" required>
                    <option value="">اختر تصنيف الجلسة</option>
                    <option value="recovery" {{ old('category') == 'recovery' ? 'selected' : '' }}>
                        ريكفري
                    </option>
                    <option value="rehabilitation" {{ old('category') == 'rehabilitation' ? 'selected' : '' }}>
                        تأهيل
                    </option>
                    <option value="physical_therapy" {{ old('category') == 'physical_therapy' ? 'selected' : '' }}>
                        علاج طبيعي
                    </option>
                </select>

                @error('category')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>مدة الجلسة (بالدقائق)</label>

                <input type="number" name="duration" class="input" min="1" value="{{ old('duration') }}" required>

                @error('duration')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>السعر</label>

                <input type="number" step="0.01" min="0" name="price" class="input"
                    value="{{ old('price') }}" required>

                @error('price')
                    <div class="err">{{ $message }}</div>
                @enderror

                <hr style="margin:30px 0">

                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px">

                    <h3 style="margin:0">
                        المنتجات المستخدمة
                    </h3>

                    <button type="button" id="add-product" class="btn">
                        + إضافة منتج
                    </button>

                </div>

                <div id="products-container">

                </div>

                <button type="submit" class="btn" style="margin-top:20px">
                    حفظ
                </button>

            </form>

        </div>

    </div>

    <template id="product-template">

        <div class="product-row"
            style="
            display:flex;
            gap:10px;
            margin-bottom:10px;
            align-items:center;
        ">

            <div style="flex:3">

                <select name="products[INDEX][product_id]" class="input product-select" required>
                    <option value=""></option>
                </select>

            </div>

            <div style="flex:1">

                <input type="number" step="0.01" min="0" class="input" placeholder="الكمية"
                    name="products[INDEX][quantity]">

            </div>

            <div>

                <button type="button" class="btn remove-product" style="background:#dc2626">
                    حذف
                </button>

            </div>

        </div>

    </template>

    <script>
        let productIndex = 0;

        const container = document.getElementById('products-container');

        function initializeProductSelect(select) {

            $(select).select2({
                placeholder: 'ابحث عن المنتج',
                allowClear: true,
                width: '100%',
                dir: 'rtl',
                minimumInputLength: 1,

                ajax: {
                    url: '/api/products/search',
                    dataType: 'json',
                    delay: 300,

                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },

                    processResults: function(data) {
                        return {
                            results: data.map(function(product) {
                                return {
                                    id: product.id,
                                    text: product.name
                                };
                            })
                        };
                    },

                    cache: true
                }
            });
        }

        document.getElementById('add-product').addEventListener('click', function() {

            let template = document.getElementById('product-template').innerHTML;

            template = template.replaceAll('INDEX', productIndex);

            container.insertAdjacentHTML('beforeend', template);

            const row = container.lastElementChild;
            const select = row.querySelector('.product-select');

            initializeProductSelect(select);

            productIndex++;
        });

        document.addEventListener('click', function(event) {

            if (event.target.classList.contains('remove-product')) {

                const row = event.target.closest('.product-row');

                $(row).find('.product-select').select2('destroy');

                row.remove();
            }
        });
    </script>

@endsection
