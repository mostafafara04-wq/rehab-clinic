@extends('layouts.app')

@section('title', 'تسجيل دفعة')

@section('content')

    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">

            <h2>تسجيل دفعة جديدة</h2>

        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-danger" style="margin-bottom:15px">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">

            <form method="POST" action="{{ route('payments.store') }}" id="paymentForm">

                @csrf

                {{-- اختيار المريض --}}
                <div style="margin-bottom:20px">

                    <label>المريض</label>

                    <select id="patient_id" name="patient_id" class="input" required>
                        <option value=""></option>
                    </select>

                </div>

                {{-- اختيار الاشتراك --}}
                <div style="margin-bottom:20px">

                    <label>الاشتراك</label>

                    <select id="subscription_id" class="input" disabled required>

                        <option value="">اختر المريض أولاً</option>

                    </select>

                </div>

                {{-- اختيار القسط --}}
                <div style="margin-bottom:20px">

                    <label>القسط المستحق</label>

                    <select id="subscription_installment_id"
                        name="subscription_installment_id"
                        class="input"
                        disabled
                        required>

                        <option value="">اختر الاشتراك أولاً</option>

                    </select>

                </div>

                {{-- المبلغ --}}
                <div style="margin-bottom:20px">

                    <label>المبلغ المدفوع</label>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        class="input"
                        step="0.01"
                        min="0.01"
                        readonly
                        required
                        placeholder="سيظهر المبلغ تلقائياً">

                </div>

                {{-- تاريخ الدفع --}}
                <div style="margin-bottom:20px">

                    <label>تاريخ الدفع</label>

                    <input
                        type="date"
                        name="payment_date"
                        class="input"
                        value="{{ now()->format('Y-m-d') }}"
                        required>

                </div>

                {{-- ملاحظات --}}
                <div style="margin-bottom:20px">

                    <label>ملاحظات</label>

                    <textarea
                        name="notes"
                        rows="3"
                        class="input"
                        placeholder="ملاحظات اختيارية"></textarea>

                </div>

                <button type="submit" class="btn" id="submitBtn" disabled>
                    تسجيل الدفعة
                </button>

            </form>

        </div>

    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/select2/select2.min.css') }}">
@endpush

@push('scripts')

    <script src="{{ asset('vendor/select2/select2.min.js') }}"></script>

    <script>
        $(document).ready(function() {

            // =====================================
            // اختيار المريض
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

                    processResults: function(response) {

                        return {
                            results: response.map(function(item) {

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
            // عناصر الصفحة
            // =====================================

            const subscriptionSelect = $('#subscription_id');
            const installmentSelect = $('#subscription_installment_id');
            const amountInput = $('#amount');
            const submitBtn = $('#submitBtn');


            // =====================================
            // إعادة ضبط الأقساط
            // =====================================

            function resetInstallments() {

                installmentSelect
                    .html('<option value="">اختر الاشتراك أولاً</option>')
                    .prop('disabled', true);

                amountInput.val('');

                submitBtn.prop('disabled', true);

            }


            // =====================================
            // عند اختيار المريض
            // =====================================

            $('#patient_id').on('change', function() {

                const patientId = $(this).val();

                subscriptionSelect
                    .html('<option value="">جاري تحميل الاشتراكات...</option>')
                    .prop('disabled', true);

                resetInstallments();

                if (!patientId) {

                    subscriptionSelect.html('<option value="">اختر المريض أولاً</option>');

                    return;

                }

                $.ajax({

                    url: '/payments/patient/' + patientId + '/subscriptions',

                    type: 'GET',

                    success: function(response) {

                        subscriptionSelect.empty();

                        if (response.length === 0) {

                            subscriptionSelect.append(
                                '<option value="">لا توجد اشتراكات لهذا المريض</option>'
                            );

                            return;

                        }

                        subscriptionSelect.append(
                            '<option value="">اختر الاشتراك</option>'
                        );

                        response.forEach(function(subscription) {

                            subscriptionSelect.append(
                                $('<option>', {
                                    value: subscription.id,
                                    text: subscription.package +
                                        ' - ' +
                                        subscription.price +
                                        ' ج.م' +
                                        ' (' +
                                        subscription.status +
                                        ')'
                                })
                            );

                        });

                        subscriptionSelect.prop('disabled', false);

                    },

                    error: function() {

                        subscriptionSelect.html(
                            '<option value="">حدث خطأ أثناء تحميل الاشتراكات</option>'
                        );

                    }

                });

            });


            // =====================================
            // عند اختيار الاشتراك
            // =====================================

            subscriptionSelect.on('change', function() {

                const subscriptionId = $(this).val();

                resetInstallments();

                if (!subscriptionId) {
                    return;
                }

                installmentSelect
                    .html('<option value="">جاري تحميل الأقساط...</option>');

                $.ajax({

                    url: '/payments/subscription/' + subscriptionId + '/installments',

                    type: 'GET',

                    success: function(response) {

                        installmentSelect.empty();

                        if (response.length === 0) {

                            installmentSelect.append(
                                '<option value="">لا توجد أقساط غير مدفوعة</option>'
                            );

                            return;

                        }

                        installmentSelect.append(
                            '<option value="">اختر القسط</option>'
                        );

                        response.forEach(function(installment) {

                            installmentSelect.append(

                                $('<option>', {

                                    value: installment.id,

                                    text: 'القسط رقم ' +
                                        installment.installment_number +
                                        ' - ' +
                                        installment.amount +
                                        ' ج.م' +
                                        ' - يستحق ' +
                                        installment.due_date,

                                    'data-amount': installment.amount

                                })

                            );

                        });

                        installmentSelect.prop('disabled', false);

                    },

                    error: function() {

                        installmentSelect.html(
                            '<option value="">حدث خطأ أثناء تحميل الأقساط</option>'
                        );

                    }

                });

            });


            // =====================================
            // عند اختيار القسط
            // =====================================

            installmentSelect.on('change', function() {

                const selectedOption = $(this).find(':selected');

                const amount = selectedOption.attr('data-amount');

                amountInput.val(amount || '');

                submitBtn.prop('disabled', !amount);

            });


            // =====================================
            // منع الإرسال بدون اختيار قسط
            // =====================================

            $('#paymentForm').on('submit', function(e) {

                if (!$('#patient_id').val() ||
                    !subscriptionSelect.val() ||
                    !installmentSelect.val() ||
                    !amountInput.val()) {

                    e.preventDefault();

                    alert('من فضلك اختر المريض والاشتراك والقسط أولاً.');

                }

            });

        });
    </script>

@endpush

