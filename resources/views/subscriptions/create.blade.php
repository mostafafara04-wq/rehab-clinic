@extends('layouts.app')

@section('title', 'إضافة اشتراك')

@section('content')

    <div class="container">

        <h2 style="margin-bottom:20px">
            إضافة اشتراك جديد
        </h2>

        <div class="card">

            <form method="POST" action="{{ route('subscriptions.store') }}">

                @csrf

                {{-- المريض --}}

                <label>المريض</label>

                <select id="patient_id" name="patient_id" class="input patient-select" required>
                    <option value=""></option>
                </select>

                @error('patient_id')
                    <div class="err">{{ $message }}</div>
                @enderror


                {{-- الباقة --}}

                <label>الباقة</label>

                <select id="package_id" name="package_id" class="input package-select" required>
                    <option value=""></option>
                </select>

                @error('package_id')
                    <div class="err">{{ $message }}</div>
                @enderror


                {{-- تفاصيل الباقة --}}

                <div id="package-preview" class="card" style="display:none;margin-top:15px">
                </div>


                {{-- السعر --}}

                <label>قيمة الاشتراك</label>

                <input type="number" step="0.01" min="0.01" name="price" id="price" class="input"
                    value="{{ old('price') }}" required>

                @error('price')
                    <div class="err">{{ $message }}</div>
                @enderror


                {{-- تاريخ البداية --}}

                <label>تاريخ البداية</label>

                <input type="date" name="start_date" class="input" value="{{ old('start_date') }}" required>

                @error('start_date')
                    <div class="err">{{ $message }}</div>
                @enderror


                {{-- تاريخ النهاية --}}

                <label>تاريخ النهاية</label>

                <input type="date" name="end_date" class="input" value="{{ old('end_date') }}" required>

                @error('end_date')
                    <div class="err">{{ $message }}</div>
                @enderror


                {{-- عدد الدفعات --}}

                <label>عدد الدفعات</label>

                <input type="number" min="1" name="installments_count" id="installments_count" class="input"
                    value="{{ old('installments_count', 1) }}" required>

                @error('installments_count')
                    <div class="err">{{ $message }}</div>
                @enderror


                {{-- الأقساط --}}

                <div class="card" style="margin-top:15px">

                    <h3 style="margin-bottom:15px">
                        تفاصيل الأقساط
                    </h3>

                    <div id="installments-container"></div>

                    @error('installments')
                        <div class="err">{{ $message }}</div>
                    @enderror

                    @error('installments.*.amount')
                        <div class="err">{{ $message }}</div>
                    @enderror

                    @error('installments.*.due_date')
                        <div class="err">{{ $message }}</div>
                    @enderror

                    <div
                        style="
                        display:flex;
                        justify-content:space-between;
                        align-items:center;
                        margin-top:15px;
                        padding-top:15px;
                        border-top:1px solid #ddd;
                        font-weight:bold;
                    ">
                        <span>إجمالي الأقساط</span>

                        <span id="installments-total">0.00 جنيه</span>
                    </div>

                    <div id="installments-difference" style="margin-top:8px"></div>

                </div>


                {{-- أيام التجميد --}}

                <label>أيام التجميد المسموح بها</label>

                <input type="number" min="0" name="freeze_days_allowed" class="input"
                    value="{{ old('freeze_days_allowed', 0) }}" required>

                @error('freeze_days_allowed')
                    <div class="err">{{ $message }}</div>
                @enderror


                {{-- الحالة --}}

                <label>الحالة</label>

                <select name="status" class="input" required>

                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>
                        نشط
                    </option>

                    <option value="frozen" {{ old('status') == 'frozen' ? 'selected' : '' }}>
                        مجمد
                    </option>

                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                        مكتمل
                    </option>

                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                        ملغي
                    </option>

                    <option value="refunded" {{ old('status') == 'refunded' ? 'selected' : '' }}>
                        مسترجع
                    </option>

                </select>

                @error('status')
                    <div class="err">{{ $message }}</div>
                @enderror


                {{-- ملاحظات --}}

                <label>ملاحظات</label>

                <textarea name="notes" rows="4" class="input">{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="err">{{ $message }}</div>
                @enderror


                {{-- حفظ --}}

                <button type="submit" class="btn" style="margin-top:20px">
                    حفظ الاشتراك
                </button>

            </form>

        </div>

    </div>


    <script>
        $(document).ready(function() {

            // =====================================
            // قائمة المرضى - Select2
            // =====================================

            $('#patient_id').select2({
                placeholder: 'ابحث باسم المريض أو رقم الهاتف',
                allowClear: true,
                width: '100%',
                dir: 'rtl',
                minimumInputLength: 1,

                ajax: {
                    url: '/api/patients/search',
                    dataType: 'json',
                    delay: 300,

                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },

                    processResults: function(data) {
                        return {
                            results: data.map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.name + ' - ' + (item.phone || 'بدون رقم')
                                };
                            })
                        };
                    },

                    cache: true
                }
            });


            // =====================================
            // قائمة الباقات - Select2
            // =====================================

            $('#package_id').select2({
                placeholder: 'ابحث عن الباقة',
                allowClear: true,
                width: '100%',
                dir: 'rtl',
                minimumInputLength: 1,

                ajax: {
                    url: '/api/packages/search',
                    dataType: 'json',
                    delay: 300,

                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },

                    processResults: function(data) {
                        return {
                            results: data.map(function(item) {
                                return {
                                    id: item.id,
                                    text: item.name,
                                    price: item.price
                                };
                            })
                        };
                    },

                    cache: true
                }
            });


            // =====================================
            // عند اختيار باقة
            // =====================================

            $('#package_id').on('select2:select', function(e) {

                const item = e.params.data;

                if (item.price !== undefined) {
                    $('#price').val(item.price).trigger('input');
                }

                loadPackageDetails(item.id);
            });


            // عند مسح الباقة

            $('#package_id').on('select2:clear', function() {
                clearPackagePreview();
            });


            // =====================================
            // تحميل تفاصيل الباقة
            // =====================================

            let packageRequestId = 0;

            async function loadPackageDetails(packageId) {

                const preview = document.getElementById('package-preview');
                const requestId = ++packageRequestId;

                preview.style.display = 'block';
                preview.innerHTML = 'جاري تحميل تفاصيل الباقة...';

                try {

                    const response = await fetch(`/packages/${packageId}/details`);

                    if (!response.ok) {
                        throw new Error('فشل تحميل تفاصيل الباقة');
                    }

                    const data = await response.json();

                    if (requestId !== packageRequestId) {
                        return;
                    }

                    if ($('#package_id').val() != packageId) {
                        return;
                    }

                    let html = `
                        <h4>${escapeHtml(data.name)}</h4>
                        <hr>
                    `;

                    let totalSessions = 0;

                    if (Array.isArray(data.sessions)) {

                        data.sessions.forEach(session => {

                            const quantity = Number(session.quantity) || 0;

                            totalSessions += quantity;

                            html += `
                                <div style="
                                    display:flex;
                                    justify-content:space-between;
                                    margin-bottom:8px;
                                ">
                                    <span>${escapeHtml(session.name)}</span>
                                    <span>x ${quantity}</span>
                                </div>
                            `;

                        });

                    }

                    html += `
                        <hr>
                        <div style="
                            display:flex;
                            justify-content:space-between;
                            font-weight:bold;
                        ">
                            <span>إجمالي الجلسات</span>
                            <span>${totalSessions}</span>
                        </div>
                    `;

                    preview.innerHTML = html;

                } catch (error) {

                    if (requestId !== packageRequestId) {
                        return;
                    }

                    console.error(error);

                    preview.innerHTML = 'حدث خطأ أثناء تحميل تفاصيل الباقة';
                }
            }


            // =====================================
            // مسح تفاصيل الباقة
            // =====================================

            function clearPackagePreview() {

                packageRequestId++;

                const preview = document.getElementById('package-preview');

                preview.style.display = 'none';
                preview.innerHTML = '';
            }


            // =====================================
            // نظام إنشاء الأقساط
            // =====================================

            const installmentsContainer = $('#installments-container');

            const installmentsCountInput = $('#installments_count');

            const priceInput = $('#price');

            const oldInstallments = @json(old('installments', []));

            function createInstallmentRow(index, amount = '', dueDate = '') {

                const row = $('<div>', {
                    class: 'installment-row',
                    'data-index': index,
                    style: 'margin-bottom:15px;padding-bottom:15px;border-bottom:1px solid #ddd;'
                });

                const title = $('<h4>', {
                    text: `القسط رقم ${index + 1}`,
                    style: 'margin-bottom:10px'
                });

                const amountLabel = $('<label>', {
                    text: 'مبلغ القسط'
                });

                const amountInput = $('<input>', {
                    type: 'number',
                    name: `installments[${index}][amount]`,
                    class: 'input installment-amount',
                    step: '0.01',
                    min: '0.01',
                    required: true,
                    value: amount
                });

                const dateLabel = $('<label>', {
                    text: 'تاريخ الاستحقاق'
                });

                const dateInput = $('<input>', {
                    type: 'date',
                    name: `installments[${index}][due_date]`,
                    class: 'input installment-date',
                    required: true,
                    value: dueDate
                });

                row.append(
                    title,
                    amountLabel,
                    amountInput,
                    dateLabel,
                    dateInput
                );

                return row;
            }


            // =====================================
            // تحديث إجمالي الأقساط
            // =====================================

            function updateInstallmentsTotal() {

                let total = 0;

                $('.installment-amount').each(function() {

                    const amount = Number($(this).val()) || 0;

                    total += Math.round(amount * 100);
                });

                total = total / 100;

                $('#installments-total').text(
                    total.toFixed(2) + ' جنيه'
                );

                const price = Number(priceInput.val()) || 0;

                const difference = Math.round(price * 100) - Math.round(total * 100);

                const message = $('#installments-difference');

                if (difference === 0 && price > 0) {

                    message
                        .text('مجموع الأقساط مطابق لقيمة الاشتراك')
                        .css('color', 'green');

                } else if (difference > 0) {

                    message
                        .text('المتبقي لتوزيعه على الأقساط: ' + (difference / 100).toFixed(2) + ' جنيه')
                        .css('color', 'orange');

                } else if (difference < 0) {

                    message
                        .text('مجموع الأقساط أكبر من قيمة الاشتراك بمبلغ: ' + (Math.abs(difference) / 100).toFixed(
                            2) + ' جنيه')
                        .css('color', 'red');

                } else {

                    message
                        .text('أدخل قيمة الاشتراك أولاً')
                        .css('color', 'inherit');
                }
            }


            // =====================================
            // إنشاء الأقساط حسب العدد
            // =====================================

            function renderInstallments(count, values = []) {

                installmentsContainer.empty();

                count = Math.max(1, Math.min(100, parseInt(count) || 1));

                for (let i = 0; i < count; i++) {

                    let amount = '';
                    let dueDate = '';

                    if (values[i]) {

                        amount = values[i].amount ?? '';
                        dueDate = values[i].due_date ?? '';

                    } else if (count === 1) {

                        amount = priceInput.val();

                    }

                    installmentsContainer.append(
                        createInstallmentRow(i, amount, dueDate)
                    );
                }

                updateInstallmentsTotal();
            }


            // =====================================
            // تغيير عدد الأقساط
            // =====================================

            installmentsCountInput.on('input change', function() {

                const currentValues = [];

                $('.installment-row').each(function() {

                    currentValues.push({
                        amount: $(this).find('.installment-amount').val(),
                        due_date: $(this).find('.installment-date').val()
                    });

                });

                const count = parseInt($(this).val()) || 1;

                renderInstallments(count, currentValues);
            });


            // =====================================
            // تغيير سعر الاشتراك
            // =====================================

            priceInput.on('input', function() {

                if (parseInt(installmentsCountInput.val()) === 1) {

                    $('.installment-amount').first().val($(this).val());
                }

                updateInstallmentsTotal();
            });


            // =====================================
            // تغيير مبلغ أي قسط
            // =====================================

            installmentsContainer.on('input', '.installment-amount', function() {
                updateInstallmentsTotal();
            });


            // =====================================
            // استعادة القيم القديمة أو إنشاء قسط أول
            // =====================================

            const initialCount = parseInt(installmentsCountInput.val()) || 1;

            if (Array.isArray(oldInstallments) && oldInstallments.length > 0) {

                renderInstallments(initialCount, oldInstallments);

            } else {

                renderInstallments(initialCount);
            }


            // =====================================
            // حماية النصوص المعروضة
            // =====================================

            function escapeHtml(value) {

                return String(value ?? '').replace(/[&<>"']/g, function(char) {

                    const entities = {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    };

                    return entities[char];
                });
            }

        });
    </script>

@endsection
